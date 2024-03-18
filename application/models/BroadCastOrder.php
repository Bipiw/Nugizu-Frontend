<?php

class BroadCastOrder extends FatModel
{

    private $pageSize = 30;

    public function __construct()
    {
        parent::__construct();
    }

    public function execute()
    {
        /* if (CONF_LAUNCHED_WITH_DELIVERY_APP == true) {
            $this->toDeliveryStaff();
        } */
        // Fetch all the orders for broadcasting
        // check shipped by admin/shop
        // applied
    }

    public function toDeliveryStaff(int $langId = 0)
    {
        $srch = $this->getOrderListObj($langId);
        $rs = $srch->getResultSet();
        $orders = FatApp::getDb()->fetchAll($rs);
        foreach ($orders as $order) {
            $shopServicableZipCodes = $this->getShopZipCodes($order['shop_user_id'], $order['oua_zip']);
            if (empty($shopServicableZipCodes)) {
                continue;
            }

            if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
                $deliveryStaff = $this->getDeliveryUsersBasedOnZipCode($order['opshipping_by_seller_user_id'], $order['oua_zip'], $order['shop_postalcode']);
                foreach ($deliveryStaff as $dUserId => $duServicableZipCodes) {
                    if (!in_array($order['oua_zip'], $duServicableZipCodes) || !in_array($order['shop_postalcode'], $duServicableZipCodes)) {
                        continue;
                    }
                    $this->notifyToDeliveryStaff($order['order_id'], $order['os_shop_id'], $dUserId);
                }
            }

            if (Shipping::DLV_HANDLING_TYPE_RADIUS == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
                
            }
        }
    }

    public function notifyToDeliveryStaff($orderId, $shopId, $dUserId)
    {
        $str = $orderId . '-' . $shopId . '-' . $dUserId;
        CommonHelper::logData($str);
    }

    public function getOrderListObj(int $langId = 0, int $orderType = 0)
    {
        $srch = new OrderProductSearch($langId, true, true);
        $srch->addCountsOfOrderedShopProducts();
        $srch->joinShippingCharges();
        $srch->joinShippingUsers();
        $srch->joinShop();
        $srch->joinOrderShop();
        $srch->joinPaymentMethod();
        $srch->joinOrderAddress();

        $srch->joinTable(
            OrderReturnRequest::DB_TBL,
            'LEFT OUTER JOIN',
            'orr.orrequest_op_id = op.op_id',
            'orr'
        );
        $srch->joinTable(
            OrderCancelRequest::DB_TBL,
            'LEFT OUTER JOIN',
            'ocr.ocrequest_op_id = op.op_id',
            'ocr'
        );

        $srch->addCondition('opshipping_fulfillment_type', '=', Shipping::FULFILMENT_INSTANT_DELIVERY);
        $srch->addDirectCondition("(((plugin_code = 'CashOnDelivery' or plugin_code = 'PayAtStore') and order_payment_status = 0) or order_payment_status = 1)");

        $srch->addDirectCondition('orrequest_id is NULL');
        $srch->addDirectCondition('ocrequest_op_id is NULL');
        $srch->addGroupBy('os_shop_id');
        $srch->addGroupBy('order_id');

        if (0 == $orderType) {
            $srch->addDirectCondition('optsu_user_id is NULL');
            $srch->addCondition('op_status_id', '=', FatApp::getConfig("CONF_DEFAULT_PAID_ORDER_STATUS", FatUtility::VAR_INT, 0));
        }

        $srch->addMultipleFields(['order_id', 'shop_delivery_radius', 'os_shop_id', 'oua_zip', 'shop_postalcode', 'shop_user_id']);

        return $srch;
    }

    public function getDeliveryUsersBasedOnZipCode($sellerId, $shipToZip, $shopPostalCode)
    {
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
        $srch->joinTable(User::DB_TBL, 'LEFT JOIN', 'u.user_id = dz.dz_record_id', 'u');
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
        $srch->addCondition('u.user_parent', '=', $sellerId);
        $srch->addMultipleFields(['dz_id', 'dz_zip_code']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addGroupBy('dz_record_id');
        $cnd = $srch->addCondition('dz_zip_code', '=', $shipToZip);
        $cnd->attachCondition('dz_zip_code', '=', $shopPostalCode, 'OR');
        $users = FatApp::getDb()->fetchAll($srch->getResultSet());

        $deliveryStaff = [];
        foreach ($users as $user) {
            $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
            $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
            $srch->addCondition('dz_record_id', '=', $user['dz_record_id']);
            $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
            $srch->doNotCalculateRecords();
            $srch->doNotLimitRecords();
            $deliveryStaff[$user['dz_record_id']] = FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
        }

        return $deliveryStaff;
    }

    public function getShopZipCodes(int $shopId, $zipCode = ''): array
    {
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
        $srch->addCondition('dz_record_id', '=', $shopId);
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
        $srch->addCondition('shop_ship_by_me', '=', applicationConstants::YES);
        if (!empty($zipCode)) {
            $srch->addCondition('dz_zip_code', '=', $zipCode);
        }
        $srch->doNotLimitRecords();
        $srch->doNotCalculateRecords();
        $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
        $srch->addGroupBy('dz_zip_code');
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }
}
