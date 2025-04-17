<?php

class BroadCastOrder extends FatModel
{

    private $pageSize = 30;

    public function __construct()
    {
        parent::__construct();
    }

    public static function notify()
    {
        if (false == CONF_LAUNCHED_WITH_DELIVERY_APP) {
            return 'Delivery APP is not enabled';
        }

        $obj = new self();
        $obj->toDeliveryStaff(CommonHelper::getLangId());

        echo "Orders Broadcasted";
    }

    public function toDeliveryStaff(int $langId = 0)
    {
        $srch = $this->getOrderListObj($langId);
        $srch->setPageSize($this->pageSize);
        $srch->addOrder('o.order_id', 'DESC');
        $rs = $srch->getResultSet();
        $orders = FatApp::getDb()->fetchAll($rs);
        foreach ($orders as $order) {
            $shopServicableZipCodes = $this->getShopZipCodes($order['os_shop_id'], $order['oua_zip']);
            if (empty($shopServicableZipCodes)) {
                continue;
            }

            $deliveryStaff = [];
            if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
                $deliveryStaff = $this->getDeliveryUsersBasedOnZipCode($order['oua_zip'], $order['shop_postalcode'], $order['opshipping_by_seller_user_id']);
            }

            if (Shipping::DLV_HANDLING_TYPE_RADIUS == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
                $deliveryStaff = $this->getDeliveryuserBasedOnRadius($order['oua_lat'], $order['oua_lng'], $order['shop_lat'], $order['shop_lng'], $order['opshipping_by_seller_user_id'], $order['shop_delivery_radius']);
            }

            foreach ($deliveryStaff as $dUserId) {
                $this->notifyToDeliveryStaff($dUserId, $order);
            }
        }
    }

    public function notifyToDeliveryStaff($dUserId, $order)
    {
        $langId = CommonHelper::getLangId();
        $notiArrReplacements = array(
            '{ORDERID}' => $order['order_number'],
            '{SHOP-NAME}' => $order['shop_name']
        );

        $appNotification = CommonHelper::replaceStringData(Labels::getLabel('APP_NEW_ORDER_{ORDERID}_FROM_{SHOP-NAME}_HAS_PLACED', $langId), $notiArrReplacements);

        $notificationObj = new Notifications();
        $notificationDataArr = array(
            'unotification_user_id' => $dUserId,
            'unotification_body' => $appNotification,
            'unotification_type' => 'BROADCAST_ORDERS',
            'unotification_data' => json_encode(array('orderId' => $order['order_id'])),
        );

        if (!$notificationObj->addNotification($notificationDataArr)) {
            $this->error = $notificationObj->getError();
            return false;
        }
    }

    public function getOrderListObj(int $langId = 0, int $orderType = 0)
    {
        $srch = new OrderProductSearch($langId, true, true);
        $srch->addCountsOfOrderedShopProducts();
        $srch->joinShippingCharges();
        $srch->joinShippingUsers();
        $srch->joinShop();
        $srch->joinShopSpecifics();
        $srch->joinOrderShop(true);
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
        $srch->addGroupBy('os_id');

        $adminOrderBroadcast = FatApp::getConfig('CONF_ORDER_BROADCASTING', FatUtility::VAR_INT, 0);
        $shipByAdminOnly = FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0);
        if ($shipByAdminOnly) {
            $srch->addDirectCondition($adminOrderBroadcast . " > 0");
        } else {
            $srch->addDirectCondition("(if(shop_ship_by_me = 1,shop_order_broadcasting > 0," . $adminOrderBroadcast . " > 0))");
        }

        if (0 == $orderType) {
            $srch->addDirectCondition('optsu_user_id is NULL');
            $srch->addDirectCondition("(op_status_id <=  " . FatApp::getConfig("CONF_DEFAULT_PAID_ORDER_STATUS", FatUtility::VAR_INT, 0) . " or op_status_id = " . FatApp::getConfig("CONF_COD_ORDER_STATUS", FatUtility::VAR_INT, 0) . ")");
        }

        $srch->addMultipleFields(['order_id', 'order_number', 'shop_delivery_radius', 'os_shop_id', 'oua_zip', 'shop_postalcode', 'shop_user_id', 'oua_lat', 'oua_lng', 'shop_lat', 'shop_lng', 'opshipping_by_seller_user_id', 'coalesce(shop_name, shop_identifier) as shop_name']);
        return $srch;
    }

    public function getDeliveryUsersBasedOnZipCode($shipToZip, $shopPostalCode, $sellerId = 0)
    {
        if (empty($shipToZip) || empty($shopPostalCode)) {
            return [];
        }

        $tSrch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'ts');
        $tSrch->joinTable(User::DB_TBL, 'LEFT JOIN', 'u.user_id = dz_record_id', 'u');
        $tSrch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
        $tSrch->addCondition('dz_zip_code', '=', $shopPostalCode);
        $tSrch->addCondition('u.user_parent', '=', $sellerId);
        $tSrch->addMultipleFields(['dz_record_id as id', 'dz_record_id']);
        $tSrch->doNotCalculateRecords();
        $tSrch->doNotLimitRecords();
        $usersAsPerShopZip = FatApp::getDb()->fetchAllAssoc($tSrch->getResultSet());
        if (empty($usersAsPerShopZip)) {
            return [];
        }

        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'ts');
        $srch->joinTable(User::DB_TBL, 'LEFT JOIN', 'u.user_id = dz_record_id', 'u');
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
        $srch->addCondition('dz_zip_code', '=', $shipToZip);
        $srch->addCondition('u.user_parent', '=', $sellerId);
        $srch->addMultipleFields(['dz_record_id as id', 'dz_record_id']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $usersAsPerShipLocZip = FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
        return array_intersect($usersAsPerShopZip, $usersAsPerShipLocZip);

        /* $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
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

        return $deliveryStaff; */
    }

    public function getDeliveryuserBasedOnRadius($ouaLat, $ouaLng, $shopLat, $shopLng, $shipBySeller, $shopDeliveryRadius)
    {
        $deliveryRadius = FatApp::getConfig('CONF_DELIVERY_RADIUS', FatUtility::VAR_FLOAT, 0);

        $srch = new SearchBase(User::DB_TBL_SHIPPING_USR_CONF, 'suc');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addCondition('suc_online', '=', applicationConstants::YES);
        $srch->addMultipleFields(['suc_user_id as user_id', 'suc_user_id']);
        $srch->addDirectCondition("ROUND(
            6371 * acos (
                cos (radians('" . $ouaLat . "')) * cos(radians(suc_current_lat)) * cos(
                    radians(suc_current_lng) - radians('" . $ouaLng . "')
                ) + sin (radians('" . $ouaLat . "')) * sin(radians(suc_current_lat))
            )
        ) <=  if(" . $shipBySeller . " = 0,LEAST(" . $deliveryRadius . ",suc_delivery_radius),LEAST(" . $shopDeliveryRadius . ",suc_delivery_radius))");
        $usersAsPerShipLocRadius = FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
        if (empty($usersAsPerShipLocRadius)) {
            return [];
        }


        $srch = new SearchBase(User::DB_TBL_SHIPPING_USR_CONF, 'suc');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addCondition('suc_online', '=', applicationConstants::YES);
        $srch->addMultipleFields(['suc_user_id as user_id', 'suc_user_id']);
        $srch->addDirectCondition("ROUND(
            6371 * acos (
                cos (radians(suc_current_lat)) * cos(radians('" . $shopLat . "')) * cos(
                    radians('" . $shopLng . "') - radians(suc_current_lng)
                ) + sin (radians(suc_current_lat)) * sin(radians('" . $shopLat . "'))
            )
        ) <=  if(" . $shipBySeller . " = 0,LEAST(" . $deliveryRadius . ",suc_delivery_radius),LEAST(" . $shopDeliveryRadius . ",suc_delivery_radius))");
        $usersAsPerShopRadius = FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
        if (empty($usersAsPerShopRadius)) {
            return [];
        }

        return array_intersect($usersAsPerShipLocRadius, $usersAsPerShopRadius);
    }

    public function getShopZipCodes(int $shopId, $zipCode = ''): array
    {
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
        $srch->addCondition('dz_record_id', '=', $shopId);
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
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
