<?php

class DataController extends MyAppController
{
    public function productCallback()
    {
        $product = file_get_contents('php://input');
        $product = json_decode($product);
        $action = FatApp::getQueryStringData('action');
        $pluginCode = FatApp::getQueryStringData('pluginCode');
        SystemLog::plugin('data from webhook', json_encode($product), $pluginCode . '-' . $action, SystemLog::TYPE_INFO);
        $userId = FatApp::getQueryStringData('userId');

        $srch = Plugin::getSearchObject(0, false, false);
        $srch->joinTable(
            Plugin::DB_TBL_PLUGIN_TO_USER,
            'INNER JOIN',
            'plgu.' . Plugin::DB_TBL_PLUGIN_TO_USER_PREFIX . Plugin::tblFld('id') . ' = plg.' . Plugin::tblFld('id') . ' and plg.' . Plugin::tblFld('type') . '=' . Plugin::TYPE_DATA_MIGRATION,
            'plgu'
        );
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'seller_user.user_id = plgu.pu_user_id AND seller_user.user_deleted = ' . applicationConstants::NO, 'seller_user');
        $srch->joinTable(User::DB_TBL_CRED, 'INNER JOIN', 'credential_user_id = seller_user.user_id and credential_active = ' . applicationConstants::ACTIVE . ' and credential_verified = ' . applicationConstants::YES, 'seller_user_cred');
        $srch->addCondition('plugin_code', '=', $pluginCode);
        $srch->addCondition('pu_user_id', '=', $userId);
        $srch->addCondition('pu_active', '=', Plugin::ACTIVE);
        $srch->addFld('pu_plugin_id');
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $rs = $srch->getResultSet();
        $result = FatApp::getDb()->fetch($rs);
        if (!$result) {
            exit;
        }

        if ($pluginCode == 'Woocommerce') {

            $srch = new SearchBase(PluginSetting::DB_TBL, 'ps');
            $srch->addCondition('pluginsetting_plugin_id', '=', $result['pu_plugin_id']);
            $srch->addCondition('pluginsetting_record_id', '=', $userId);
            $srch->addCondition('pluginsetting_key', '=', 'webhook_secret');
            $srch->addFld('pluginsetting_value');
            $srch->doNotCalculateRecords();
            $srch->setPageSize(1);
            $rs = $srch->getResultSet();
            $row = FatApp::getDb()->fetch($rs);
            if ($row) {
                $signature = $_SERVER['HTTP_X_WC_WEBHOOK_SIGNATURE'] ?? '';
                $calculated_hmac = base64_encode(hash_hmac('sha256',  json_encode($product), $row['pluginsetting_value'], true));

                if (!hash_equals($signature, $calculated_hmac)) {
                    SystemLog::plugin('data from webhook', 'signature failed', $pluginCode . '-' . $action);
                    http_response_code(401);
                    die('Invalid signature');
                }
            }

            if ($product->type === 'variation') {
                SystemLog::plugin('data from webhook', 'This was a seller product', $pluginCode . '-' . $action, SystemLog::TYPE_INFO);
                return true;
            }
        }

        $dataMigrate = new DataMigration();
        if ($action == 'create' || $action == 'update') {
            if (!$dataMigrate->saveProductViaWebhook($userId, $pluginCode, $product)) {
                SystemLog::plugin('data from webhook',"Error_" . $dataMigrate->getError());
                exit;
            }
        } else if ($action == 'delete') {
            if (!$dataMigrate->deleteProductViaWebhook($userId, $pluginCode, $product)) {
                SystemLog::plugin('data from webhook',"Error_" . $dataMigrate->getError());
                exit;
            }
        }
        return true;
    }
}
