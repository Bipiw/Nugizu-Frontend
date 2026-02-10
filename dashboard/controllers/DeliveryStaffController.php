<?php
class DeliveryStaffController extends DeliveryStaffBaseController
{
    private const ORDERS_ACCEPTED = 1;
    private const ORDERS_SHIPPED = 2;
    public function __construct($action)
    {
        parent::__construct($action);
    }

    public function index()
    {
        $srch = $this->getNewOrderListObj(self::ORDERS_ACCEPTED);
        $srch->getResultSet();
        $this->set('acceptedOrders', $srch->recordCount());

        $srch = $this->getNewOrderListObj(self::ORDERS_SHIPPED);
        $srch->getResultSet();
        $this->set('shippedOrders', $srch->recordCount());

        $srch = $this->getOrderSearchListingObj(FatApp::getConfig('CONF_DEFAULT_DEIVERED_ORDER_STATUS', FatUtility::VAR_INT, 0));
        $srch->getResultSet();
        $this->set('deliveredOrders', $srch->recordCount());

        $this->set('userWalletBalance', User::getUserBalance($this->userId));
        $this->set('todayEarning', $this->getTodayEarnings());
        $this->newOrderSearchListing(true);
        $this->_template->render(true, true, NULL, false, false);
    }

    public function newOrders()
    {
        $frmSearch = $this->getOrderSearchForm($this->siteLangId);
        $this->set('frmSearch', $frmSearch);
        $this->set('ordersType', FatApp::getPostedData('orders_type', FatUtility::VAR_INT, 0));
        $this->_template->render(true, true);
    }

    private function getNewOrderListObj(int $orderType = 0)
    {
        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->addCountsOfOrderedShopProducts();
        $srch->joinShippingCharges();
        $srch->joinShippingUsers();
        $srch->joinShop();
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

        $orderType = FatApp::getPostedData('orders_type', FatUtility::VAR_INT, $orderType);
        if (0 < $orderType) {
            $srch->addCondition('optsu_user_id', '=', $this->userId);
            if (self::ORDERS_SHIPPED == $orderType) {
                $srch->addCondition('op_status_id', '=', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
            }

            if (self::ORDERS_ACCEPTED == $orderType) {
                // $srch->addCondition('op_status_id', '<', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
                $orderStatusArrToInclude = [FatApp::getConfig("CONF_PICKUP_READY_ORDER_STATUS", FatUtility::VAR_INT, 0), FatApp::getConfig("CONF_COD_ORDER_STATUS", FatUtility::VAR_INT, 0)];
                $srch->addDirectCondition("(op_status_id <  " . FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT, 0) . " or op_status_id in (" . implode(',', $orderStatusArrToInclude) . "))");
            }
        } else {
            $srch->addDirectCondition('optsu_user_id is NULL');
            $srch->addDirectCondition("(op_status_id <=  " . FatApp::getConfig("CONF_DEFAULT_PAID_ORDER_STATUS", FatUtility::VAR_INT, 0) . " or op_status_id = " . FatApp::getConfig("CONF_COD_ORDER_STATUS", FatUtility::VAR_INT, 0) . ")");

            if (true === MOBILE_APP_API_CALL) {
                $shippingUserConf = User::getShippingConf($this->userId);
                $isOnline = $shippingUserConf['suc_online'] ?? 0;
                if (1 > $isOnline) {
                    LibHelper::exitWithError(Labels::getLabel('MSG_PLEASE_BE_ONLINE_TO_VIEW_NEW_ORDERS', $this->siteLangId), true);
                }
            }
        }

        if ($this->userParentId != $this->userId) {
            $srch->addCondition('opshipping_by_seller_user_id', '=', $this->userParentId);
        } else {
            $srch->addCondition('opshipping_by_seller_user_id', '=', 0);
        }

        $userShippingConf = User::getShippingConf($this->userId);
        if (0 == $orderType && Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
            $duServicableZipCodes = $this->getServicableZipCodes($this->userId, Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
            $duServicableZipCodes = !empty($duServicableZipCodes) ? $duServicableZipCodes : ['-1'];
            $srch->addCondition('oua_zip', 'in', $duServicableZipCodes);
            $srch->addCondition('shop_postalcode', 'in', $duServicableZipCodes);

            if ($this->userParentId != $this->userId) {
                $shopId = Shop::getAttributesByUserId($this->userParentId, 'shop_id');
                $shopServicableZipCodes = $this->getServicableZipCodes($shopId, Address::DLV_ZIP_CODE_FOR_SHOP);
                $shopServicableZipCodes = !empty($shopServicableZipCodes) ? $shopServicableZipCodes : ['-1'];
                $srch->addCondition('oua_zip', 'in', $shopServicableZipCodes);
            } else {
                $zSrch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
                $zSrch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
                $zSrch->addMultipleFields(['dz_record_id', 'dz_zip_code']);
                $zSrch->doNotCalculateRecords();
                $zSrch->doNotLimitRecords();
                $qryOtherCharges = $zSrch->getQuery();
                $srch->joinTable('(' . $qryOtherCharges . ')', 'INNER JOIN', 'tmp.dz_record_id = os_shop_id and tmp.dz_zip_code = oua_zip', 'tmp');
            }
        }

        if (0 == $orderType && Shipping::DLV_HANDLING_TYPE_RADIUS == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE', FatUtility::VAR_INT, 0)) {
            if (empty($userShippingConf['suc_delivery_radius']) || empty($userShippingConf['suc_current_lat'])) {
                $message = Labels::getLabel('MSG_PLEASE_CONFIGURE_DELIVERY_SETTINGS', $this->siteLangId);
                LibHelper::exitWithError($message, false, true);
                FatApp::redirectUser(UrlHelper::generateUrl('DeliveryStaff', 'settings', [], CONF_WEBROOT_DASHBOARD));
            }

            $deliveryRadius = FatApp::getConfig('CONF_DELIVERY_RADIUS', FatUtility::VAR_FLOAT, 0);

            $userCurrentLat = !empty($userShippingConf['suc_current_lat']) ? $userShippingConf['suc_current_lat'] : 0;
            $userCurrentLng = !empty($userShippingConf['suc_current_lng']) ? $userShippingConf['suc_current_lng'] : 0;
            $srch->addDirectCondition("ROUND(
                6371 * acos (
                    cos (radians(oua_lat)) * cos(radians('" . $userCurrentLat . "')) * cos(
                        radians('" . $userCurrentLng . "') - radians(oua_lng)
                    ) + sin (radians(oua_lat)) * sin(radians('" . $userCurrentLat . "'))
                )
            ) <=  if(opshipping_by_seller_user_id = 0,LEAST(" . $deliveryRadius . "," . $userShippingConf['suc_delivery_radius'] . "),LEAST(shop_delivery_radius," . $userShippingConf['suc_delivery_radius'] . "))");

            $srch->addDirectCondition("ROUND(
                6371 * acos (
                    cos (radians('" . $userCurrentLat . "')) * cos(radians(shop_lat)) * cos(
                        radians(shop_lng) - radians('" . $userCurrentLng . "')
                    ) + sin (radians('" . $userCurrentLat . "')) * sin(radians(shop_lat))
                )
            ) <=  if(opshipping_by_seller_user_id = 0,LEAST(" . $deliveryRadius . "," . $userShippingConf['suc_delivery_radius'] . "),LEAST(shop_delivery_radius," . $userShippingConf['suc_delivery_radius'] . "))");
        }
        $srch->addMultipleFields(['order_id', 'shop_delivery_radius', 'shop_id']);
        return $srch;
    }

    public function newOrderSearchListing(bool $return = false)
    {
        $frm = $this->getOrderSearchForm($this->siteLangId);
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        $page = (empty($post['page']) || $post['page'] <= 0) ? 1 : FatUtility::int($post['page']);
        $pagesize = FatApp::getConfig('conf_page_size', FatUtility::VAR_INT, 10);

        $ocSrch = new SearchBase(OrderProduct::DB_TBL_CHARGES, 'opc');
        $ocSrch->doNotCalculateRecords();
        $ocSrch->doNotLimitRecords();
        $ocSrch->addMultipleFields(array('opcharge_op_id', 'sum(opcharge_amount) as op_other_charges'));
        $ocSrch->addGroupBy('opc.opcharge_op_id');
        $qryOtherCharges = $ocSrch->getQuery();

        $srch = $this->getNewOrderListObj();
        $srch->joinTable('(' . $qryOtherCharges . ')', 'LEFT OUTER JOIN', 'op.op_id = opcc.opcharge_op_id', 'opcc');
        $this->setRecordCount(clone $srch, $pagesize, $page, $post, true);
        $srch->doNotCalculateRecords();
        $srch->addOrder("op_id", "DESC");
        $srch->setPageNumber($page);
        $srch->setPageSize($pagesize);
        $srch->addMultipleFields(
            array(
                'order_number',
                'order_id',
                'order_user_id',
                'order_date_added',
                'sum(op_unit_price*op_qty) as totalAmount',
                'sum(op_other_charges) as totalCharges',
                'order_net_amount',
                'totCombinedOrders as totOrders',
                'op_id',
                'op_invoice_number',
                'op_selprod_id',
                'op_shop_name',
                'op_status_id',
                'op_product_type',
                'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name',
                'orderstatus_color_class',
                'order_pmethod_id',
                'order_status',
                'plugin_name',
                'IFNULL(orrequest_id, 0) as return_request',
                'IFNULL(ocrequest_id, 0) as cancel_request',
                'order_payment_status',
                'order_deleted',
                'plugin_code',
                'opshipping_fulfillment_type',
                'op_rounding_off',
                'orderstatus_id',
                'os_invoice_number',
                'shop_lat',
                'shop_lng',
                'oua_lat',
                'oua_lng',
                'opshipping_date',
                'opshipping_time_slot_from',
                'opshipping_time_slot_to'
            )
        );
        /* 
            To convert to miles, multiply by 3971.
            To convert to kilometers, multiply by 6373.
            To convert to meters, multiply by 6373000.
        */
        $orders = FatApp::getDb()->fetchAll($srch->getResultSet());

        $oObj = new Orders();
        foreach ($orders as &$order) {
            $charges = $oObj->getOrderProductChargesArr($order['op_id'], MOBILE_APP_API_CALL);
            $order['charges'] = $charges;
            $order['orderstatus_color_code'] = applicationConstants::getClassColor((int) $order['orderstatus_color_class']);
            $order['product_image_url'] = UrlHelper::generateFullUrl('image', 'product', array($order['selprod_product_id'] ?? 0, ImageDimension::VIEW_THUMB, $order['op_selprod_id'], 0, $this->siteLangId), CONF_WEBROOT_FRONTEND);

            if (true === MOBILE_APP_API_CALL) {
                $address = $oObj->getOrderAddresses($order['order_id']);
                $order['billingAddress'] = $address[Orders::BILLING_ADDRESS_TYPE] ?? [];
                $order['shippingAddress'] = $address[Orders::SHIPPING_ADDRESS_TYPE] ?? [];

                $pickUpAddress = $oObj->getOrderAddresses($order['order_id'], $order['op_id']);
                $order['pickupAddress'] = $pickUpAddress[Orders::PICKUP_ADDRESS_TYPE] ?? [];
            }
            $order['shopOrderCharges'] = $order['totalAmount'] + $order['totalCharges'];
        }

        $this->set('orders', $orders);
        $this->set('orderStatusArr', Orders::getOrderPaymentStatusArr($this->siteLangId));
        $this->set('postedData', $post);
        $this->set('classArr', applicationConstants::getClassArr());

        if ($return) {
            $this->set('hidePagination', true);
            $this->set('newOrdersHtml', $this->_template->render(false, false, 'delivery-staff/new-order-search-listing.php', true));
            return;
        }

        if (true === MOBILE_APP_API_CALL) {
            $orderStatuses = Orders::getOrderProductStatusArr($this->siteLangId, unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS")), 0, 0, false);
            $this->set('orderStatuses', $orderStatuses);
            $this->_template->render();
        }
        $this->_template->render(false, false);
    }

    public function orders()
    {
        $frmSearch = $this->getOrderSearchForm($this->siteLangId);
        $status = FatApp::getPostedData('status', FatUtility::VAR_INT, 0);
        if (0 < $status) {
            $frmSearch->fill(['status' => $status]);
        }
        $this->set('frmSearch', $frmSearch);
        $this->set('keywordPlaceholder', Labels::getLabel('FRM_SEARCH_BY_ORDER_ID,_PRODUCT_NAME_OR_SHOP_NAME', $this->siteLangId));
        $this->_template->render();
    }

    private function getOrderSearchListingObj(int $orderStatusId = 0)
    {
        $ocSrch = new SearchBase(OrderProduct::DB_TBL_CHARGES, 'opc');
        $ocSrch->doNotCalculateRecords();
        $ocSrch->doNotLimitRecords();
        $ocSrch->addMultipleFields(array('opcharge_op_id', 'sum(opcharge_amount) as op_other_charges'));
        $ocSrch->addGroupBy('opc.opcharge_op_id');
        $qryOtherCharges = $ocSrch->getQuery();

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->addCountsOfOrderedShopProducts();
        $srch->joinShippingCharges();
        $srch->joinShippingUsers();
        $srch->joinShop();
        $srch->joinOrderShop(true);
        $srch->joinOrderProductSpecifics();
        $srch->joinTable('(' . $qryOtherCharges . ')', 'LEFT OUTER JOIN', 'op.op_id = opcc.opcharge_op_id', 'opcc');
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
        $srch->joinSellerProducts();

        $srch->addCondition('optsu_user_id', '=', $this->userId);
        $srch->joinPaymentMethod();

        $op_status_id = FatApp::getPostedData('status', null, $orderStatusId);
        if (in_array($op_status_id, unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS")))) {
            $srch->addStatusCondition($op_status_id, ($op_status_id == FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS")));
        } else {
            $srch->addStatusCondition(unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS")), ($op_status_id == FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS")));
        }

        return $srch;
    }

    public function orderSearchListing()
    {
        $frm = $this->getOrderSearchForm($this->siteLangId);
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        $page = (empty($post['page']) || $post['page'] <= 0) ? 1 : FatUtility::int($post['page']);
        $pagesize = FatApp::getConfig('conf_page_size', FatUtility::VAR_INT, 10);

        $srch = $this->getOrderSearchListingObj();
        $keyword = FatApp::getPostedData('keyword', null, '');
        if (!empty($keyword)) {
            $srch->joinOrderUser();
            $srch->addKeywordSearch($keyword);
        }

        $dateFrom = FatApp::getPostedData('date_from', null, '');
        if (!empty($dateFrom)) {
            $srch->addDateFromCondition($dateFrom);
        }

        $dateTo = FatApp::getPostedData('date_to', null, '');
        if (!empty($dateTo)) {
            $srch->addDateToCondition($dateTo);
        }

        $priceFrom = FatApp::getPostedData('price_from', null, '');
        if (!empty($priceFrom)) {
            $srch->addHaving('totOrders', '=', '1');
            $srch->addMinPriceCondition($priceFrom);
            $srch->addFld('totCombinedOrders as totOrders');
        }

        $priceTo = FatApp::getPostedData('price_to', null, '');
        if (!empty($priceTo)) {
            $srch->addHaving('totOrders', '=', '1');
            $srch->addMaxPriceCondition($priceTo);
            $srch->addFld('totCombinedOrders as totOrders');
        }

        $ordersType = FatApp::getPostedData('orders_type', FatUtility::VAR_INT, 0);
        if (0 < $ordersType) {
            if (self::ORDERS_ACCEPTED == $ordersType) {
                $srch->addCondition('op_status_id', '<', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
            }

            if (self::ORDERS_SHIPPED == $ordersType) {
                //$srch->addCondition('op_status_id', '>=', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
                $srch->addDirectCondition("(op_status_id >=  " . FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT, 0) . " and op_status_id != " . FatApp::getConfig("CONF_PICKUP_READY_ORDER_STATUS", FatUtility::VAR_INT, 0) . ")");
            }
        }

        $srch->addFld('order_id');
        $this->setRecordCount(clone $srch, $pagesize, $page, $post, true);
        $srch->doNotCalculateRecords();
        $srch->addOrder("op_id", "DESC");
        $srch->setPageNumber($page);
        $srch->setPageSize($pagesize);
        $srch->addMultipleFields(
            array(
                'order_number',
                'order_id',
                'order_user_id',
                'order_date_added',
                'order_net_amount',
                'op_invoice_number',
                'op_other_charges',
                'totCombinedOrders as totOrders',
                'op_selprod_id',
                'op_selprod_title',
                'op_product_name',
                'op_id',
                'op_unit_price',
                'op_qty',
                'op_selprod_options',
                'op_brand_name',
                'op_shop_name',
                'op_status_id',
                'op_product_type',
                'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name',
                'orderstatus_color_class',
                'order_pmethod_id',
                'order_status',
                'plugin_name',
                'IFNULL(orrequest_id, 0) as return_request',
                'IFNULL(ocrequest_id, 0) as cancel_request',
                'op_selprod_return_age',
                'op_selprod_cancellation_age',
                'order_payment_status',
                'order_deleted',
                'plugin_code',
                'opshipping_fulfillment_type',
                'op_rounding_off',
                'selprod_product_id',
                'orderstatus_id',
                'os_invoice_number',
                'shop_id'
            )
        );

        if (true === MOBILE_APP_API_CALL) {
            //$srch->addCondition('op_status_id', '>', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
            $srch->addDirectCondition("(op_status_id >  " . FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT, 0) . " and op_status_id != " . FatApp::getConfig("CONF_PICKUP_READY_ORDER_STATUS", FatUtility::VAR_INT, 0) . ")");
        }

        $orders = FatApp::getDb()->fetchAll($srch->getResultSet());

        $oObj = new Orders();
        foreach ($orders as &$order) {
            $charges = $oObj->getOrderProductChargesArr($order['op_id'], MOBILE_APP_API_CALL);
            $order['charges'] = $charges;
            $order['orderstatus_color_code'] = applicationConstants::getClassColor((int) $order['orderstatus_color_class']);
            $order['product_image_url'] = UrlHelper::generateFullUrl('image', 'product', array($order['selprod_product_id'] ?? 0, ImageDimension::VIEW_THUMB, $order['op_selprod_id'], 0, $this->siteLangId), CONF_WEBROOT_FRONTEND);

            if (true === MOBILE_APP_API_CALL) {
                $address = $oObj->getOrderAddresses($order['order_id']);
                $order['billingAddress'] = $address[Orders::BILLING_ADDRESS_TYPE] ?? [];
                $order['shippingAddress'] = $address[Orders::SHIPPING_ADDRESS_TYPE] ?? [];

                $pickUpAddress = $oObj->getOrderAddresses($order['order_id'], $order['op_id']);
                $order['pickupAddress'] = $pickUpAddress[Orders::PICKUP_ADDRESS_TYPE] ?? [];
            }
            $order['orderProdAmount'] = CommonHelper::orderProductAmount($order);
        }
        $this->set('orders', $orders);
        $this->set('postedData', $post);
        $this->set('classArr', applicationConstants::getClassArr());

        if (true === MOBILE_APP_API_CALL) {
            $orderStatuses = Orders::getOrderProductStatusArr($this->siteLangId, unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS")), 0, 0, false);
            $this->set('orderStatuses', $orderStatuses);
            $this->_template->render();
        }
        $this->_template->render(false, false);
    }

    private function getOrderSearchForm($langId)
    {
        $currency_id = FatApp::getConfig('CONF_CURRENCY', FatUtility::VAR_INT, 1);
        $currencyData = Currency::getAttributesById($currency_id, array('currency_code', 'currency_symbol_left', 'currency_symbol_right'));
        $currencySymbol = ($currencyData['currency_symbol_left'] != '') ? $currencyData['currency_symbol_left'] : $currencyData['currency_symbol_right'];

        $frm = new Form('frmRecordSearch');
        $frm->addHiddenField('', 'page');
        $frm->addHiddenField('', 'total_record_count', '');
        $frm->addTextBox('', 'keyword');
        $frm->addSelectBox(Labels::getLabel('FRM_STATUS'), 'status', Orders::getOrderProductStatusArr($langId, unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS"))), '', array(), Labels::getLabel('FRM_Status', $langId));
        $frm->addDateField(Labels::getLabel('FRM_DATE_FROM'), 'date_from', '', array('placeholder' => Labels::getLabel('FRM_Date_From', $langId), 'readonly' => 'readonly'));
        $frm->addDateField(Labels::getLabel('FRM_DATE_TO'), 'date_to', '', array('placeholder' => Labels::getLabel('FRM_Date_To', $langId), 'readonly' => 'readonly'));
        $frm->addTextBox(Labels::getLabel('FRM_PRICE_FROM'), 'price_from', '', array('placeholder' => Labels::getLabel('FRM_Price_Min', $langId) . ' [' . $currencySymbol . ']'));
        $frm->addTextBox(Labels::getLabel('FRM_PRICE_TO'), 'price_to', '', array('placeholder' => Labels::getLabel('LBL_Price_Max', $langId) . ' [' . $currencySymbol . ']'));
        HtmlHelper::addSearchButton($frm);
        HtmlHelper::addClearButton($frm, 'btn btn-outline-gray btn-clear');
        return $frm;
    }
    public function viewOrder($orderId, $opId = 0, $print = false)
    {
        if (!$orderId) {
            $message = Labels::getLabel('MSG_Invalid_Access', $this->siteLangId);
            if (true === MOBILE_APP_API_CALL) {
                LibHelper::exitWithError($message, true);
            }
            Message::addErrorMessage($message);
            CommonHelper::redirectUserReferer();
        }
        $shopId = FatApp::getPostedData('shop_id', FatUtility::VAR_INT, 0);

        $opId = FatUtility::int($opId);
        if (0 < $opId) {
            $opOrderId = OrderProduct::getAttributesById($opId, 'op_order_id');
            if ($orderId != $opOrderId) {
                $message = Labels::getLabel('MSG_Invalid_Order', $this->siteLangId);
                if (true === MOBILE_APP_API_CALL) {
                    LibHelper::exitWithError($message, true);
                }
                Message::addErrorMessage($message);
                CommonHelper::redirectUserReferer();
            }
        }
        $primaryOrderDisplay = false;

        $orderObj = new Orders();
        $orderDetail = $orderObj->getOrderById($orderId, $this->siteLangId);
        if (!$orderDetail) {
            $message = Labels::getLabel('MSG_Invalid_Access', $this->siteLangId);
            if (true === MOBILE_APP_API_CALL) {
                LibHelper::exitWithError($message, true);
            }
            Message::addErrorMessage($message);
            CommonHelper::redirectUserReferer();
        }

        $orderDetail['charges'] = $orderObj->getOrderProductChargesByOrderId($orderDetail['order_id']);

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->joinOrderShop(false, true);
        $srch->joinOrderProductShipment();
        $srch->joinPaymentMethod();
        $srch->joinSellerProducts();
        $srch->joinOrderUser();
        $srch->joinShippingUsers();
        $srch->addOrderProductCharges();
        $srch->joinShippingCharges();
        $srch->joinAddress();
        $srch->joinOrderProductSpecifics();

        // $srch->addDirectCondition('if(optsu_user_id > 0, optsu_user_id =  ' . $this->userId . ',1)');
        $srch->addCondition('optsu_user_id', '=', $this->userId);

        $srch->addCondition('order_id', '=', $orderId);
        if (0 < $shopId) {
            $srch->addCondition('op_shop_id', '=', $shopId);
        }

        if (0 < $opId) {
            if (true === MOBILE_APP_API_CALL) {
                $srch->joinTable(SelProdReview::DB_TBL, 'LEFT OUTER JOIN', 'o.order_id = spr.spreview_order_id and op.op_selprod_id = spr.spreview_selprod_id', 'spr');
                $srch->joinTable(SelProdRating::DB_TBL, 'LEFT OUTER JOIN', 'sprating.sprating_spreview_id = spr.spreview_id', 'sprating');
                $srch->addFld(array('*', 'IFNULL(ROUND(AVG(sprating_rating),2),0) as prod_rating'));
            }
            $srch->addCondition('op_id', '=', $opId);
            $srch->addStatusCondition(unserialize(FatApp::getConfig("CONF_BUYER_ORDER_STATUS")));
            $primaryOrderDisplay = true;
        }

        if (true === MOBILE_APP_API_CALL) {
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
            $srch->addFld(array('*', 'IFNULL(orrequest_id, 0) as return_request', 'IFNULL(ocrequest_id, 0) as cancel_request', 'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name'));
        }
        $srch->addMultipleFields(['*', 'pm.plugin_code as opshipping_plugin_code', 'os_id']);
        $childOrderDetail = FatApp::getDb()->fetchAll($srch->getResultSet(), 'op_id');

        if (empty($childOrderDetail) || 1 > count($childOrderDetail)) {
            $message = Labels::getLabel('MSG_Invalid_Access', $this->siteLangId);
            if (true === MOBILE_APP_API_CALL) {
                LibHelper::exitWithError($message, true);
            }
            Message::addErrorMessage($message);
            CommonHelper::redirectUserReferer();
        }

        foreach ($childOrderDetail as $op_id => $val) {
            $childOrderDetail[$op_id]['charges'] = $orderDetail['charges'][$op_id];

            $opChargesLog = new OrderProductChargeLog($op_id);
            $childOrderDetail[$op_id]['taxOptions'] = $opChargesLog->getData($this->siteLangId);
        }

        $shippingApiObj = NULL;
        $shippedBySeller = false;
        if ($opId > 0) {
            $childOrderDetail = array_shift($childOrderDetail);
            $shippedBySeller = CommonHelper::canAvailShippingChargesBySeller($childOrderDetail['op_selprod_user_id'], $childOrderDetail['opshipping_by_seller_user_id']);
            if ($childOrderDetail['opshipping_fulfillment_type'] == Shipping::FULFILMENT_SHIP) {
                $shippingApiObj = (new Shipping($this->siteLangId))->getShippingApiObj(($shippedBySeller ? $childOrderDetail['opshipping_by_seller_user_id'] : 0)) ?? NULL;
            }
            $shopId = $childOrderDetail['op_shop_id'];
        } else {
            $shopId = current($childOrderDetail)['op_shop_id'];
        }

        $fields = array('shop_postalcode as postalCode', 'shop_address_line_1 as line1', 'shop_address_line_2 as line2', 'shop_city as city', 'state_name as state', 'state_code as stateCode', 'country_code as countryCode', 'country_name as country', 'shop_phone as phone', 'shop_name', 'shop_id');
        $shopAddress = (array) Shop::getShopAddress($shopId, false, $this->siteLangId, $fields);
        $orderDetail['shopAddress'] = $shopAddress;

        $address = $orderObj->getOrderAddresses($orderDetail['order_id']);
        $orderDetail['billingAddress'] = $address[Orders::BILLING_ADDRESS_TYPE] ?? [];
        $orderDetail['shippingAddress'] = (!empty($address[Orders::SHIPPING_ADDRESS_TYPE])) ? $address[Orders::SHIPPING_ADDRESS_TYPE] : array();

        $pickUpAddress = $orderObj->getOrderAddresses($orderDetail['order_id'], $opId);
        $orderDetail['pickupAddress'] = (!empty($pickUpAddress[Orders::PICKUP_ADDRESS_TYPE])) ? $pickUpAddress[Orders::PICKUP_ADDRESS_TYPE] : array();

        if ($opId > 0) {
            $orderDetail['comments'] = $orderObj->getOrderComments($this->siteLangId, array("op_id" => $childOrderDetail['op_id']));
        } else {
            $orderDetail['comments'] = $orderObj->getOrderComments($this->siteLangId, array("order_id" => $orderDetail['order_id']));
        }

        $opSrchObj = Orders::searchOrderProducts(['order_id' => $orderDetail['order_id']]);
        $opSrchObj->addFld('count(1) as opCount');
        $opSrchObj->doNotCalculateRecords();
        $childOrderProductsCountData = FatApp::getDb()->fetch($opSrchObj->getResultSet());
        if (1 > $opId || 1 == $childOrderProductsCountData['opCount']) {
            $payments = $orderObj->getOrderPayments(array("order_id" => $orderDetail['order_id']));
            if (true === MOBILE_APP_API_CALL) {
                $payments = array_values($payments);
            }
            $orderDetail['payments'] = $payments;
        }

        $digitalDownloads = array();
        if ($opId > 0 && $childOrderDetail['op_product_type'] == Product::PRODUCT_TYPE_DIGITAL) {
            $digitalDownloads = Orders::getOrderProductDigitalDownloads($childOrderDetail['op_id']);
        }

        $digitalDownloadLinks = array();
        if ($opId > 0 && $childOrderDetail['op_product_type'] == Product::PRODUCT_TYPE_DIGITAL) {
            $digitalDownloadLinks = Orders::getOrderProductDigitalDownloadLinks($childOrderDetail['op_id']);
        }
        $productType = !empty($childOrderDetail['selprod_product_id']) ? Product::getAttributesById($childOrderDetail['selprod_product_id'], 'product_type') : 0;

        $orderProductStatusArr = [];
        if (true === $primaryOrderDisplay) {
            if ($childOrderDetail['plugin_code'] == 'CashOnDelivery') {
                $opTimeLineStatus = $orderObj->getAdminAllowedUpdateOrderStatuses(true, $childOrderDetail['op_product_type']);
            } else if ($childOrderDetail['plugin_code'] == 'PayAtStore') {
                $opTimeLineStatus = $orderObj->getAdminAllowedUpdateOrderStatuses(false, $childOrderDetail['op_product_type'], true);
            } else {
                $opTimeLineStatus = $orderObj->getAdminAllowedUpdateOrderStatuses(false, $childOrderDetail['op_product_type']);
            }

            if ($childOrderDetail["opshipping_fulfillment_type"] == Shipping::FULFILMENT_PICKUP) {
                $opTimeLineStatus = array_diff($opTimeLineStatus, (array) FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT, 0));
            } else if ($childOrderDetail["opshipping_fulfillment_type"] != Shipping::FULFILMENT_INSTANT_DELIVERY) {
                $opTimeLineStatus = array_diff($opTimeLineStatus, (array) FatApp::getConfig("CONF_PICKUP_READY_ORDER_STATUS", FatUtility::VAR_INT, 0));
            }

            if ($childOrderDetail['op_product_type'] == Product::PRODUCT_TYPE_PHYSICAL) {
                $opTimeLineStatus = array_diff($opTimeLineStatus, [FatApp::getConfig("CONF_DEFAULT_APPROVED_ORDER_STATUS")]);
            }

            if (FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS") == $childOrderDetail['orderstatus_id'] || FatApp::getConfig("CONF_RETURN_REQUEST_ORDER_STATUS") == $childOrderDetail['orderstatus_id']) {
                $opTimeLineStatus[] = $childOrderDetail['orderstatus_id'];
                $opTimeLineStatus = array_diff($opTimeLineStatus, [FatApp::getConfig("CONF_DEFAULT_COMPLETED_ORDER_STATUS")]);
            }
            if (FatApp::getConfig("CONF_RETURN_REQUEST_APPROVED_ORDER_STATUS") == $childOrderDetail['orderstatus_id']) {
                $opTimeLineStatus[] = $childOrderDetail['orderstatus_id'];
                $opTimeLineStatus = array_diff($opTimeLineStatus, [FatApp::getConfig("CONF_DEFAULT_COMPLETED_ORDER_STATUS")]);
            }
            $orderProductStatusArr = Orders::getOrderProductStatusArr($this->siteLangId, $opTimeLineStatus);
        }

        $orderTimeLine = [];
        $currentStatus = Orders::ORDER_PAYMENT_PENDING == $orderDetail['order_payment_status'] ? Orders::ORDER_PAYMENT_PENDING : FatApp::getConfig("CONF_DEFAULT_PAID_ORDER_STATUS");
        $highlightEnabled = [];
        $cancellationComment = "";
        if (true === $primaryOrderDisplay && !empty($orderDetail['comments'])) {
            $currentStatus = current($orderDetail['comments'])['oshistory_orderstatus_id'];
            if (FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS") == $childOrderDetail['orderstatus_id']) {
                $cancellationComment = current($orderDetail['comments'])['oshistory_comments'];
            }
            foreach ($orderDetail['comments'] as $comment) {
                $highlightEnabled[] = $comment['oshistory_orderstatus_id'];
                $orderTimeLine[$comment['oshistory_orderstatus_id']][] = $comment;
            }
        }

        if (Orders::ORDER_PAYMENT_PENDING == $orderDetail['order_payment_status'] && empty($orderTimeLine)) {
            $currentStatus = Orders::ORDER_PAYMENT_PENDING;
            $highlightEnabled[] = Orders::ORDER_PAYMENT_PENDING;
            $orderProductStatusArr = [Orders::ORDER_PAYMENT_PENDING => Labels::getLabel('LBL_PAYMENT_PENDING', $this->siteLangId)] + $orderProductStatusArr;
        }

        $cancelledDate = "";
        if (true == $primaryOrderDisplay && FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS") == $childOrderDetail['orderstatus_id'] && !empty($orderTimeLine)) {
            $cancelledDate = current($orderTimeLine[$childOrderDetail['orderstatus_id']])['oshistory_date_added'];
        }

        $orderStatusArr = Orders::getOrderPaymentStatusArr($this->siteLangId);

        if (true == $primaryOrderDisplay) {
            $data = array(
                'op_id' => $op_id,
                'op_status_id' => $childOrderDetail['op_status_id'],
                'tracking_number' => $childOrderDetail['opship_tracking_number']
            );
            $frm = $this->getOrderCommentsForm($childOrderDetail, [FatApp::getConfig("CONF_DEFAULT_DEIVERED_ORDER_STATUS")]);
            $frm->fill($data);
            $this->set('frm', $frm);
            /** dsiplay form should be current status of order is - shipped  and statu show be changed is delivered only */
            // $this->set('displayForm', (in_array($childOrderDetail['op_status_id'], $processingStatuses)));
        }

        $arr = (true == $primaryOrderDisplay) ? [$childOrderDetail] : $childOrderDetail;
        $this->set('arr', $arr);
        $orderColorClasses = OrderStatus::getOrderStatusColorClassArray();

        $this->set('shippedBySeller', $shippedBySeller);
        $this->set('isShippingUserAssigned', isset($childOrderDetail['optsu_op_id']) ? (0 < FatUtility::int($childOrderDetail['optsu_op_id'])) : 0);
        $this->set('highlightEnabled', $highlightEnabled);
        $this->set('currentStatus', $currentStatus);
        $this->set('cancellationComment', $cancellationComment);
        $this->set('orderProductStatusArr', $orderProductStatusArr);
        $this->set('orderTimeLine', $orderTimeLine);
        $this->set('orderStatusArr', $orderStatusArr);
        $this->set('cancelledDate', $cancelledDate);
        $this->set('orderDetail', $orderDetail);
        $this->set('childOrderDetail', $childOrderDetail);
        $this->set('primaryOrder', $primaryOrderDisplay);
        $this->set('digitalDownloads', $digitalDownloads);
        $this->set('digitalDownloadLinks', $digitalDownloadLinks);
        $this->set('productType', $productType);
        $this->set('languages', Language::getAllNames());
        $this->set('yesNoArr', applicationConstants::getYesNoArr($this->siteLangId));
        $this->set('shippingApiObj', $shippingApiObj);
        $this->set('orderColorClasses', $orderColorClasses);
        $this->set('canAttachMoreFiles', false);
        $urlParts = array($orderId, $opId);
        $this->set('urlParts', $urlParts);
        $this->set('userParentId', $this->userParentId);
        $print = ($print !== false);
        $this->set('print', $print);
        $this->set('opId', $opId);
        $this->set('canEdit', true);
        $this->set('orderId', $orderId);
        $this->set('orderId', $orderId);
        $this->_template->render();
    }

    private function getOrderCommentsForm($orderData = array(), $processingOrderStatus = [])
    {
        $frm = new Form('frmOrderComments');
        $frm->addTextArea(Labels::getLabel('FRM_YOUR_COMMENTS', $this->siteLangId), 'comments');
        $orderStatusArr = Orders::getOrderProductStatusArr($this->siteLangId, $processingOrderStatus, $orderData['op_status_id']);

        $fld = $frm->addSelectBox(Labels::getLabel('FRM_STATUS', $this->siteLangId), 'op_status_id', $orderStatusArr, '', [], Labels::getLabel('FRM_SELECT', $this->siteLangId));
        $fld->requirements()->setRequired();

        if (true == SmsArchive::canSendSms(SmsTemplate::DELIVERY_OTP)) {
            $attr = ['maxlength' => 1, 'size' => 1, 'placeholder' => '*', 'class' => 'field-otp otpVal-js'];
            $otpFld = $frm->addTextBox(Labels::getLabel('LBL_ENTER_OTP'), 'delivery_confirm_otp[0]', '', $attr);
            $otpFld->htmlAfterField = '<span class="form-text text-muted">-</span>';
            $otpFld->fieldWrapper = ['<div class="otp-col">', '</div>'];
            $otpFld->setWrapperAttribute('class', 'form-otp otpFieldSectionJs');
            for ($i = 1; $i < User::OTP_LENGTH; $i++) {
                $newFld = $frm->addTextBox('', 'delivery_confirm_otp[' . $i . ']', '', $attr);
                if ($i < (User::OTP_LENGTH - 1)) {
                    $newFld->htmlAfterField = '<span class="form-text text-muted">-</span>';
                }
                $otpFld->attachField($newFld);
            }
            $label = Labels::getLabel('LBL_ENTER_OTP_RECEIVED_ON_BUYER_PHONE._{GET-OTP}');
            $label = CommonHelper::replaceStringData($label, ['{GET-OTP}' => '<a class="link-underline getOtpFldJs" href="javascript:void(0);" onclick="getOtp(' . $orderData['os_id'] . ')">' . Labels::getLabel('LBL_GET_OTP?') . '</a>']);
            $fld = $frm->addHTML('', 'otp_info', '<div class="form-text text-muted">' . $label . '</div>');
            $fld->setWrapperAttribute('class', 'otpFieldSectionJs');
        }

        $frm->addSelectBox(Labels::getLabel('FRM_NOTIFY_CUSTOMER', $this->siteLangId), 'customer_notified', applicationConstants::getYesNoArr($this->siteLangId), applicationConstants::YES, array(), Labels::getLabel('FRM_SELECT', $this->siteLangId))->requirements()->setRequired();

        if (array_key_exists('opship_tracking_number', $orderData) && (empty($orderData['opship_tracking_number']) || $orderData['opshipping_plugin_code'] == 'ShipStationShipping') && $orderData['orderstatus_id'] != FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS")) {

            $shippedBySeller = applicationConstants::NO;
            if (CommonHelper::canAvailShippingChargesBySeller($orderData['op_selprod_user_id'], $orderData['opshipping_by_seller_user_id'])) {
                $shippedBySeller = applicationConstants::YES;
            }
            $shippingApiObj = (new Shipping($this->siteLangId))->getShippingApiObj(($shippedBySeller ? $orderData['opshipping_by_seller_user_id'] : 0)) ?? NULL;
            if (!$shippingApiObj) {
                $manualFld = $frm->addCheckBox(Labels::getLabel('FRM_SELF_SHIPPING', $this->siteLangId), 'manual_shipping', 1, array(), false, 0);
            } else {
                $manualFld = $frm->addSelectBox(Labels::getLabel('FRM_SHIPPED_VIA', $this->siteLangId), 'manual_shipping', [0 => Labels::getLabel("FRM_SHIPPING_PLUGIN", $this->siteLangId), 1 => Labels::getLabel("FRM_SELF_SHIPPING", $this->siteLangId)], 0, array(), false);
            }

            $manualShipUnReqObj = new FormFieldRequirement('manual_shipping', Labels::getLabel('FRM_SELF_SHIPPING', $this->siteLangId));
            $manualShipUnReqObj->setRequired(false);
            $manualShipReqObj = new FormFieldRequirement('manual_shipping', Labels::getLabel('FRM_SELF_SHIPPING', $this->siteLangId));
            $manualShipReqObj->setRequired(true);

            $fld->requirements()->addOnChangerequirementUpdate(FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT), 'eq', 'manual_shipping', $manualShipReqObj);
            $fld->requirements()->addOnChangerequirementUpdate(FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT), 'ne', 'manual_shipping', $manualShipUnReqObj);

            $frm->addTextBox(Labels::getLabel('FRM_TRACKING_NUMBER', $this->siteLangId), 'tracking_number');

            $trackingUnReqObj = new FormFieldRequirement('tracking_number', Labels::getLabel('FRM_TRACKING_NUMBER', $this->siteLangId));
            $trackingUnReqObj->setRequired(false);
            $trackingReqObj = new FormFieldRequirement('tracking_number', Labels::getLabel('FRM_TRACKING_NUMBER', $this->siteLangId));
            $trackingReqObj->setRequired(true);

            $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::YES, 'eq', 'tracking_number', $trackingReqObj);
            $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::NO, 'eq', 'tracking_number', $trackingUnReqObj);

            $trackUrlFld = $frm->addTextBox(Labels::getLabel('FRM_TRACKING_URL', $this->siteLangId), 'opship_tracking_url');
            $trackUrlFld->requirements()->setRegularExpressionToValidate(ValidateElement::URL_REGEX);
            $trackUrlFld->requirements()->setCustomErrorMessage(Labels::getLabel('FRM_TRACKING_URL_MUST_BE_AN_ABSOLUTE_URL', $this->siteLangId));
            $trackUrlFld->htmlAfterField = '<span class="note">' . Labels::getLabel('FRM_ENTER_THE_URL_TO_TRACK_THE_SHIPMENT.', $this->siteLangId) . '</span>';

            $trackingUrlUnReqObj = new FormFieldRequirement('opship_tracking_url', Labels::getLabel('FRM_TRACKING_URL', $this->siteLangId));
            $trackingUrlUnReqObj->setRequired(false);
            $trackingurlReqObj = new FormFieldRequirement('opship_tracking_url', Labels::getLabel('FRM_TRACKING_URL', $this->siteLangId));
            $trackingurlReqObj->setRequired(true);

            $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::YES, 'eq', 'opship_tracking_url', $trackingurlReqObj);
            $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::NO, 'eq', 'opship_tracking_url', $trackingUrlUnReqObj);

            $shipmentTracking = new ShipmentTracking();
            if (false !== $shipmentTracking->init($this->siteLangId) && false !== $shipmentTracking->getTrackingCouriers()) {
                $trackCarriers = $shipmentTracking->getResponse();

                $frm->addSelectBox(Labels::getLabel('FRM_TRACKING_COURIER', $this->siteLangId), 'oshistory_courier', $trackCarriers, '', array(), Labels::getLabel('FRM_SELECT', $this->siteLangId));

                $trackCarrierFldUnReqObj = new FormFieldRequirement('oshistory_courier', Labels::getLabel('FRM_TRACKING_COURIER', $this->siteLangId));
                $trackCarrierFldUnReqObj->setRequired(false);

                $trackCarrierFldReqObj = new FormFieldRequirement('oshistory_courier', Labels::getLabel('FRM_TRACKING_COURIER', $this->siteLangId));
                $trackCarrierFldReqObj->setRequired(true);

                $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::YES, 'eq', 'oshistory_courier', $trackCarrierFldReqObj);
                $manualFld->requirements()->addOnChangerequirementUpdate(applicationConstants::NO, 'eq', 'oshistory_courier', $trackCarrierFldUnReqObj);
            }
        }

        $frm->addHiddenField('', 'shipped_by_plugin', 0, ['id' => 'shippedByPluginJs']);
        $frm->addHiddenField('', 'op_id', 0);
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('BTN_SAVE_CHANGES', $this->siteLangId));
        return $frm;
    }

    public function changeOrderStatus()
    {
        $post = FatApp::getPostedData();
        if (!isset($post['op_id'])) {
            FatUtility::dieJsonError(Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId));
        }

        $op_id = FatUtility::int($post['op_id']);
        if (1 > $op_id) {
            FatUtility::dieJsonError(Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId));
        }

        /* $oCancelRequestSrch = new OrderCancelRequestSearch();
        $oCancelRequestSrch->doNotCalculateRecords();
        $oCancelRequestSrch->doNotLimitRecords();
        $oCancelRequestSrch->addCondition('ocrequest_op_id', '=', $op_id);
        $oCancelRequestSrch->addCondition('ocrequest_status', '!=', OrderCancelRequest::CANCELLATION_REQUEST_STATUS_DECLINED);
        $oCancelRequestRs = $oCancelRequestSrch->getResultSet();
        if (FatApp::getDb()->fetch($oCancelRequestRs)) {
            FatUtility::dieJsonError(Labels::getLabel('ERR_CANCEL_REQUEST_IS_SUBMITTED_FOR_THIS_ORDER', $this->siteLangId));
        } */

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->joinOrderProductShipment();
        $srch->joinPaymentMethod();
        $srch->joinSellerProducts();
        $srch->joinOrderUser();
        $srch->joinShippingUsers();
        $srch->joinShippingCharges();
        $srch->joinTable(Plugin::DB_TBL, 'LEFT OUTER JOIN', 'ops.opshipping_plugin_id = ops_plugin.plugin_id', 'ops_plugin');
        $srch->joinOrderCancellationRequest();
        $srch->addStatusCondition(unserialize(FatApp::getConfig("CONF_VENDOR_ORDER_STATUS")));
        $srch->addCondition('optsu_user_id', '=', $this->userId);
        $srch->addCondition('op_id', '=', $op_id);
        $srch->addMultipleFields(['op.*', 'pm.*', 'opshipping_by_seller_user_id', 'ocrequest_status', 'opshipping_fulfillment_type', 'order_language_id', 'ops_plugin.plugin_code as opshipping_plugin_code', 'opship_tracking_number', 'orderstatus_id', 'opshipping_carrier_code', 'order_payment_status', 'order_id', 'order_user_id']);
        $orderDetail = FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($orderDetail)) {
            FatUtility::dieJsonError(Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId));
        }

        $dataArr = [];
        if ($orderDetail['opshipping_fulfillment_type'] == Shipping::FULFILMENT_INSTANT_DELIVERY) {
            /* Fetch all order items form same shop */
            $status = FatApp::getPostedData('op_status_id', FatUtility::VAR_INT, 0);
            $deliveryConfirmOtpArr = FatApp::getPostedData('delivery_confirm_otp');
            if ($status == FatApp::getConfig('CONF_DEFAULT_DEIVERED_ORDER_STATUS', FatUtility::VAR_INT, 0) && true == SmsArchive::canSendSms(SmsTemplate::DELIVERY_OTP)) {
                if (empty(array_filter($deliveryConfirmOtpArr))) {
                    FatUtility::dieJsonError(Labels::getLabel('ERR_PLEASE_PROVIDE_OTP', $this->siteLangId));
                }

                $user = new user($orderDetail['order_user_id']);
                $otpResult = $user->getOtpDetail();
                if (!$otpResult) {
                    FatUtility::dieJsonError(Labels::getLabel('ERR_INVALID_OTP!_REQUEST_FOR_NEW_ONE', $this->siteLangId));
                } else if ($otpResult['upv_otp'] != implode("", $deliveryConfirmOtpArr)) {
                    FatUtility::dieJsonError(Labels::getLabel('ERR_INVALID_OTP', $this->siteLangId));
                } else if (time() > strtotime($otpResult['upv_expired_on'])) {
                    FatUtility::dieJsonError(Labels::getLabel('ERR_OTP_EXPIRED!_REQUEST_FOR_NEW_ONE', $this->siteLangId));
                }
            }

            $srch = new OrderProductSearch($this->siteLangId, true, true);
            $srch->addCondition('op_order_id', '=', $orderDetail['op_order_id']);
            $srch->addCondition('op_selprod_user_id', '=', $orderDetail['op_selprod_user_id']);
            if ($status) {
                $srch->addCondition('op_status_id', 'NOT IN', [$status, FatApp::getConfig('CONF_DEFAULT_CANCEL_ORDER_STATUS', FatUtility::VAR_INT, 0)]);
            }

            $srch->doNotCalculateRecords();
            $srch->doNotLimitRecords();
            $srch->addMultipleFields(['op_id', 'op_invoice_number']);
            $rs = $srch->getResultSet();
            while ($row = FatApp::getDb()->fetch($rs)) {
                $dataArr[] = array('op_id' => $row['op_id'], 'op_invoice_number' => $row['op_invoice_number']);
            }
        } else {
            $dataArr[] = array('op_id' => $op_id);
        }

        foreach ($dataArr as $data) {
            $this->setOrderStatus($data['op_id']);
            if (!empty($this->error) && isset($data['op_invoice_number'])) {
                $this->error = $data['op_invoice_number'] . '-' . $this->error;
            }
        }

        if (!empty($this->error)) {
            FatUtility::dieJsonError($this->error);
        }

        if (true === MOBILE_APP_API_CALL) {
            FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
        }

        $this->set('op_id', $op_id);
        $this->set('msg', Labels::getLabel('MSG_Updated_Successfully', $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    private function setOrderStatus($opId)
    {
        $post = FatApp::getPostedData();

        if (1 > $opId) {
            $this->error = Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId);
            return;
        }

        $status = FatApp::getPostedData('op_status_id', FatUtility::VAR_INT, 0);
        $manualShipping = FatApp::getPostedData('manual_shipping', FatUtility::VAR_INT, 0);
        $trackingNumber = FatApp::getPostedData('tracking_number', FatUtility::VAR_STRING, '');
        $shippedByPlugin = FatApp::getPostedData('shipped_by_plugin', FatUtility::VAR_INT, 0);

        $db = FatApp::getDb();
        $db->startTransaction();

        $oldStatus = OrderProduct::getAttributesById($opId, 'op_status_id');
        if ($status == $oldStatus) {
            $msg = current(OrderStatus::getAttributesByLangId($this->siteLangId, $status, ['COALESCE(orderstatus_name, orderstatus_identifier) as orderstatus_name'], applicationConstants::JOIN_RIGHT));
            $this->error = sprintf(Labels::getLabel('MSG_ALREADY_%S', $this->siteLangId), $msg);
            return;
        }

        $oCancelRequestSrch = new OrderCancelRequestSearch();
        $oCancelRequestSrch->doNotCalculateRecords();
        $oCancelRequestSrch->doNotLimitRecords();
        $oCancelRequestSrch->addCondition('ocrequest_op_id', '=', $opId);
        $oCancelRequestSrch->addCondition('ocrequest_status', '!=', OrderCancelRequest::CANCELLATION_REQUEST_STATUS_DECLINED);
        $oCancelRequestRs = $oCancelRequestSrch->getResultSet();
        if (FatApp::getDb()->fetch($oCancelRequestRs)) {
            $this->error = Labels::getLabel('ERR_CANCEL_REQUEST_IS_SUBMITTED_FOR_THIS_ORDER', $this->siteLangId);
            return;
        }

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->joinOrderShop(false, true);
        $srch->joinOrderProductShipment();
        $srch->joinPaymentMethod();
        $srch->joinSellerProducts();
        $srch->joinOrderUser();
        $srch->joinShippingUsers();
        $srch->joinShippingCharges();
        $srch->joinTable(Plugin::DB_TBL, 'LEFT OUTER JOIN', 'ops.opshipping_plugin_id = ops_plugin.plugin_id', 'ops_plugin');
        $srch->joinOrderCancellationRequest();
        $srch->addStatusCondition(unserialize(FatApp::getConfig("CONF_VENDOR_ORDER_STATUS")));
        $srch->addCondition('optsu_user_id', '=', $this->userId);
        $srch->addCondition('op_id', '=', $opId);
        $srch->addMultipleFields(['op.*', 'pm.*', 'opshipping_by_seller_user_id', 'ocrequest_status', 'opshipping_fulfillment_type', 'order_language_id', 'ops_plugin.plugin_code as opshipping_plugin_code', 'opship_tracking_number', 'orderstatus_id', 'opshipping_carrier_code', 'order_payment_status', 'order_id', 'os_id']);

        $orderDetail = FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($orderDetail)) {
            $this->error = Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId);
            return;
        }

        $activatedTrackPlugin = (new Plugin())->getDefaultPluginData(Plugin::TYPE_SHIPMENT_TRACKING, ['plugin_id', 'plugin_code']);
        if ($orderDetail['opshipping_fulfillment_type'] != Shipping::FULFILMENT_INSTANT_DELIVERY && $status == FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS") && empty($trackingNumber) && 1 > $manualShipping && false === $activatedTrackPlugin) {
            $this->error = Labels::getLabel('ERR_PLEASE_SELECT_SELF_SHIPPING', $this->siteLangId);
            return;
        }

        if ($orderDetail["op_status_id"] != $post['op_status_id'] && $orderDetail['ocrequest_status'] != '' && $orderDetail['ocrequest_status'] == OrderCancelRequest::CANCELLATION_REQUEST_STATUS_PENDING) {
            $this->error = Labels::getLabel('ERR_BUYER_ORDER_CANCELLATION_REQUEST_IS_PENDING', $this->siteLangId);
            return;
        }

        $orderObj = new Orders();
        $processingStatuses = $orderObj->getDeliveryBoyAllowedOrderStatues();

        $frm = $this->getOrderCommentsForm($orderDetail, $processingStatuses);
        if (1 == $shippedByPlugin) {
            $fld = $frm->getField('op_status_id');
            $fld->requirements()->removeOnChangerequirementUpdate(FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS", FatUtility::VAR_INT), 'eq');
        }
        $post = $frm->getFormDataFromArray($post);

        if (false == $post) {
            $this->error = current($frm->getValidationErrors());
            return;
        }

        if (in_array($post["op_status_id"], $processingStatuses)) {
            $trackingCourierCode = '';
            $opship_tracking_url = FatApp::getPostedData('opship_tracking_url', FatUtility::VAR_STRING, '');

            $activatedTrackPluginId = (false !== $activatedTrackPlugin && 0 < $activatedTrackPlugin['plugin_id']) ? $activatedTrackPlugin['plugin_id'] : 0;
            $activatedTrackPluginCode = (false !== $activatedTrackPlugin && 0 < $activatedTrackPlugin['plugin_code']) ? $activatedTrackPlugin['plugin_code'] : 0;

            if ($post["op_status_id"] == FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS") && 0 < $activatedTrackPluginId && in_array($activatedTrackPluginCode, ['AfterShipShipment'])) {
                if (array_key_exists('manual_shipping', $post) && 0 < $post['manual_shipping']) {
                    $updateData = [
                        'opship_op_id' => $opId,
                        "opship_tracking_number" => $post['tracking_number']
                    ];
                    if (array_key_exists('opship_tracking_url', $post)) {
                        $updateData['opship_tracking_url'] = $opship_tracking_url;
                    }
                    if (array_key_exists('oshistory_courier', $post)) {
                        $trackingCourierCode = $post['oshistory_courier'];
                        $updateData['opship_tracking_courier_code'] = $trackingCourierCode;
                        $updateData['opship_tracking_plugin_id'] = $activatedTrackPluginId;
                    }
                    if (!FatApp::getDb()->insertFromArray(OrderProductShipment::DB_TBL, $updateData, false, array(), $updateData)) {
                        $this->error = FatApp::getDb()->getError();
                        return;
                    }
                } else {
                    $shippingHanldedBySeller = CommonHelper::canAvailShippingChargesBySeller($orderDetail['op_selprod_user_id'], $orderDetail['opshipping_by_seller_user_id']);
                    $shippingObj = new Shipping($this->siteLangId);
                    $shippingApiObj = $shippingObj->getShippingApiObj(($shippingHanldedBySeller ? $orderDetail['opshipping_by_seller_user_id'] : 0)) ?? NULL;

                    if (0 < $activatedTrackPluginId && !$shippingApiObj->canFetchTrackingDetail()) {
                        $trackingRelation = new TrackingCourierCodeRelation();
                        $trackData = $trackingRelation->getDataByShipCourierCode($orderDetail['opshipping_carrier_code']);
                        if (count($trackData)) {
                            $trackingCourierCode = !empty($trackData['tccr_tracking_courier_code']) ? $trackData['tccr_tracking_courier_code'] : '';
                            $updateData = [
                                'opship_op_id' => $opId,
                                "opship_tracking_courier_code" => $trackingCourierCode,
                                "opship_tracking_plugin_id" => $activatedTrackPluginId,
                            ];
                            if (!FatApp::getDb()->insertFromArray(OrderProductShipment::DB_TBL, $updateData, false, array(), $updateData)) {
                                $this->error = FatApp::getDb()->getError();
                            }
                        }
                    }
                }
            }

            $trackingNumber = FatApp::getPostedData("tracking_number", FatUtility::VAR_STRING, '');
            if (!$orderObj->addChildProductOrderHistory($opId, $orderDetail["order_language_id"], $post["op_status_id"], $post["comments"], $post["customer_notified"], $trackingNumber, 0, true, $trackingCourierCode, $opship_tracking_url)) {
                $this->error = $orderObj->getError();
                return;
            }
        } else {
            $this->error = Labels::getLabel('ERR_ERROR_INVALID_REQUEST', $this->siteLangId);
            return;
        }

        if (isset($orderDetail['plugin_code']) && in_array(strtolower($orderDetail['plugin_code']), ['cashondelivery', 'payatstore']) && (FatApp::getConfig("CONF_DEFAULT_DEIVERED_ORDER_STATUS") == $post["op_status_id"] || FatApp::getConfig("CONF_DEFAULT_COMPLETED_ORDER_STATUS") == $post["op_status_id"]) && Orders::ORDER_PAYMENT_PAID != $orderDetail['order_payment_status']) {

            $orderProducts = new OrderProductSearch($this->siteLangId, true, true);
            $orderProducts->joinPaymentMethod();
            $orderProducts->addMultipleFields(['op_status_id']);
            $orderProducts->addCondition('op_order_id', '=', $orderDetail['order_id']);
            $orderProducts->addCondition('op_status_id', '!=', FatApp::getConfig("CONF_DEFAULT_DEIVERED_ORDER_STATUS"));
            $orderProducts->addCondition('op_status_id', '!=', FatApp::getConfig("CONF_DEFAULT_COMPLETED_ORDER_STATUS"));
            $childOrders = FatApp::getDb()->fetchAll($orderProducts->getResultSet());
            if (empty($childOrders)) {
                $updateArray = array('order_payment_status' => Orders::ORDER_PAYMENT_PAID);
                $whr = array('smt' => 'order_id = ?', 'vals' => array($orderDetail['order_id']));
                if (!FatApp::getDb()->updateFromArray(Orders::DB_TBL, $updateArray, $whr)) {
                    $this->error = Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId);
                    return;
                }
            }

            if (!empty($orderDetail['order_discount_coupon_code'])) {
                $srch = DiscountCoupons::getSearchObject();
                $srch->addFld('coupon_id');
                $srch->addCondition('coupon_code', '=', $orderDetail['order_discount_coupon_code']);
                $couponData = FatApp::getDb()->fetch($srch->getResultSet());
                if (!empty($couponData)) {
                    if (!FatApp::getDb()->insertFromArray(CouponHistory::DB_TBL, array('couponhistory_coupon_id' => $couponData['coupon_id'], 'couponhistory_order_id' => $orderDetail['order_id'], 'couponhistory_user_id' => $orderDetail['order_user_id'], 'couponhistory_amount' => $orderDetail['order_discount_total'], 'couponhistory_added_on' => $orderDetail['order_date_added']))) {
                        $this->error = FatApp::getDb()->getError();
                        return;
                    }
                }
                FatApp::getDb()->deleteRecords(DiscountCoupons::DB_TBL_COUPON_HOLD_PENDING_ORDER, array('smt' => 'ochold_order_id = ?', 'vals' => array($orderDetail['order_id'])));
            }
        }
        $db->commitTransaction();
    }

    private function getCommentData(array $attr)
    {
        $opId = FatApp::getPostedData('op_id', FatUtility::VAR_INT, 0);

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->joinOrderProductShipment();
        $srch->joinOrderShop(false, true);
        $srch->joinOrderUser();
        $srch->joinPaymentMethod();
        $srch->joinShippingUsers();
        $srch->joinShippingCharges();
        $srch->joinAddress();
        $srch->addOrderProductCharges();
        $srch->joinTable(Plugin::DB_TBL, 'LEFT OUTER JOIN', 'ops.opshipping_plugin_id = ops_plugin.plugin_id', 'ops_plugin');
        $srch->addMultipleFields($attr);
        $srch->addCondition('op_id', '=', $opId);
        $srch->setPageSize(1);
        $srch->doNotCalculateRecords();
        return FatApp::getDb()->fetch($srch->getResultSet());
    }

    public function orderCommentsForm($orderId = 0)
    {
        $opRow = $this->getCommentData([
            'ops.*',
            'order_number',
            'order_id',
            'order_payment_status',
            'order_pmethod_id',
            'order_tax_charged',
            'order_date_added',
            'op_id',
            'op_qty',
            'op_unit_price',
            'op_selprod_user_id',
            'op_invoice_number',
            'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name',
            'ou.user_name as buyer_user_name',
            'ouc.credential_username as buyer_username',
            'pm.plugin_code',
            'IFNULL(pm_l.plugin_name, IFNULL(pm.plugin_identifier, "Wallet")) as plugin_name',
            'op_commission_charged',
            'op_qty',
            'op_commission_percentage',
            'ou.user_name as buyer_name',
            'ouc.credential_username as buyer_username',
            'ouc.credential_email as buyer_email',
            'ou.user_phone_dcode as buyer_phone_dcode',
            'ou.user_phone as buyer_phone',
            'op.op_shop_owner_name',
            'op.op_shop_owner_username',
            'op_l.op_shop_name',
            'op.op_shop_owner_email',
            'op.op_shop_owner_phone_dcode',
            'op.op_shop_owner_phone',
            'op_selprod_title',
            'op_product_name',
            'op_brand_name',
            'op_selprod_options',
            'op_selprod_sku',
            'op_product_model',
            'op_product_type',
            'op_shipping_duration_name',
            'op_shipping_durations',
            'op_status_id',
            'op_refund_qty',
            'op_refund_amount',
            'op_refund_commission',
            'op_other_charges',
            'optosu.optsu_user_id',
            'op_tax_collected_by_seller',
            'order_is_wallet_selected',
            'order_reward_point_used',
            'op_product_tax_options',
            'ops.*',
            'opship.*',
            'opr_response',
            'addr.*',
            'op_rounding_off',
            'orderstatus_id',
            'ops_plugin.plugin_code as opshipping_plugin_code',
            'op_product_length',
            'op_product_width',
            'op_product_height',
            'op_product_dimension_unit',
            'opshipping_by_seller_user_id',
            'os_id'
        ]);
        if ($opRow == false) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }
        /* $shippingHanldedBySeller = CommonHelper::canAvailShippingChargesBySeller($opRow['op_selprod_user_id'], $opRow['opshipping_by_seller_user_id']);
        if (false == $shippingHanldedBySeller) {
            LibHelper::exitWithError(Labels::getLabel('ERR_CANNOT_BE_SHIPPED_BY_SELLER', $this->siteLangId), true);
        } */
        if ($opRow['optsu_user_id'] != $this->userId || $opRow['op_status_id'] != FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0)) {
            LibHelper::exitWithError(Labels::getLabel('ERR_YOU_ARE_NOT_AUTHORIZED', $this->siteLangId), true);
        }

        $opId = FatApp::getPostedData('op_id', FatUtility::VAR_INT, 0);
        $data = [
            'op_id' => $opId,
            'order_id' => $orderId,
            'op_status_id' => $opRow['op_status_id'],
            'tracking_number' => $opRow['opship_tracking_number'],
        ];

        $orderObj = new Orders();
        $processingStatuses = $orderObj->getDeliveryBoyAllowedOrderStatues();
        $frm = $this->getOrderCommentsForm($opRow, $processingStatuses);
        $frm->fill($data);
        $this->set('frm', $frm);
        $this->set('op', $opRow);
        $this->set('displayLangTab', false);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function getSettingsForm(): Form
    {
        $frm = new Form('frmSettings');
        $htm = '<div class="caption-wraper"><label class="field_label">' . Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $this->siteLangId) . '</label></div><div class="field-set form-on-map-field"><gmp-place-autocomplete class="gmp-place-autocomplete" id="searchmyaddress" placeholder="' . Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $this->siteLangId) . '" data-field-caption="' . Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $this->siteLangId) . '" type="search" name="location_autocomplete" value=""></gmp-place-autocomplete>';
        $frm->addHTML(Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $this->siteLangId), 'location_autocomplete', $htm);
        $frm->addTextBox(Labels::getLabel('LBL_RADIUS_(KM)', $this->siteLangId), 'suc_delivery_radius');
        $frm->addHiddenField('', 'user_delivery_lat', '', ['id' => 'lat']);
        $frm->addHiddenField('', 'user_delivery_lng', '', ['id' => 'lng']);
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('BTN_UPDATE', $this->siteLangId));
        return $frm;
    }

    public function settings()
    {
        if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) {
            $zipCodes = [];
            $shopZipCodes = $this->getShopZipCode();
            if (!empty($shopZipCodes)) {
                $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
                $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
                $srch->addCondition('dz_record_id', '=', $this->userId);
                $srch->addOrder('dz_id', applicationConstants::SORT_ASC);
                $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
                $srch->doNotCalculateRecords();
                $srch->doNotLimitRecords();
                $zipCodes = FatApp::getDb()->fetchAll($srch->getResultSet());
            }
            $this->set('zipCodes', $zipCodes);
            $this->set('shopZipCodes', $this->getShopZipCode());

            $this->_template->addJs(['js/tagify.min.js', 'js/tagify.polyfills.min.js']);
            $this->_template->addCss(['css/tagify.min.css']);
        } else {
            $userLatLng = User::getAttributesById($this->userId, ['user_delivery_lat', 'user_delivery_lng']);
            $frm = $this->getSettingsForm();
            $frm->fill(['suc_delivery_radius' => CommonHelper::getDeliveryRadius()] + $userLatLng);
            $this->set('frm', $frm);
            $this->set('userLatLng', $userLatLng);
            if (true === MOBILE_APP_API_CALL) {
                $this->set('data', ['suc_delivery_radius' => CommonHelper::getDeliveryRadius()] + $userLatLng);
            }
        }
        $this->_template->render();
    }

    public function saveSettings()
    {
        $parentRadius = CommonHelper::getDeliveryRadius(parentRadiusOnly: true);
        $deliveryRadius = FatApp::getPostedData('suc_delivery_radius', FatUtility::VAR_INT, $parentRadius);
        if ($parentRadius < $deliveryRadius) {
            $msg = Labels::getLabel('LBL_RADIUS_MUST_BE_LESS_THAN_EQUAL_TO_{RADIUS}KMS', $this->siteLangId);
            $msg = CommonHelper::replaceStringData($msg, ['{RADIUS}' => $parentRadius]);
            LibHelper::exitWithError($msg, true);
        }
        $db = FatApp::getDb();

        if (!$db->insertFromArray(User::DB_TBL_SHIPPING_USR_CONF, ['suc_user_id' => $this->userId, 'suc_delivery_radius' => $deliveryRadius], false, [], ['suc_delivery_radius' => $deliveryRadius])) {
            LibHelper::exitWithError($db->getError(), true);
        }

        $whr = array('smt' => 'user_id = ?', 'vals' => [$this->userId]);
        $lat = FatApp::getPostedData('user_delivery_lat', FatUtility::VAR_FLOAT, 0);
        $lng = FatApp::getPostedData('user_delivery_lng', FatUtility::VAR_FLOAT, 0);
        if (!empty($lat) && !empty($lng)) {
            if (!$db->updateFromArray(User::DB_TBL, ['user_delivery_lat' => $lat, 'user_delivery_lng' => $lng], $whr)) {
                LibHelper::exitWithError($db->getError(), true);
            }
        }

        $data = [
            'suc_current_lat' => $lat,
            'suc_current_lng' => $lng
        ];
        $whr = array('smt' => 'suc_user_id = ?', 'vals' => [$this->userId]);
        if (!$db->updateFromArray(User::DB_TBL_SHIPPING_USR_CONF, $data, $whr)) {
            LibHelper::exitWithError($db->getError(), true);
        }

        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }
    public function acceptOrder()
    {
        $orderId = FatApp::getPostedData('order_id', FatUtility::VAR_INT, 0);
        $shopId = FatApp::getPostedData('shop_id', FatUtility::VAR_INT, 0);
        if (1 > $shopId || 1 > $orderId) {
            LibHelper::exitWithError(Labels::getLabel('MSG_INVALID_ACCESS', $this->siteLangId), true);
        }

        $userShippingConf = User::getShippingConf($this->userId);
        if (empty($userShippingConf) || false == $userShippingConf['suc_online']) {
            LibHelper::exitWithError(Labels::getLabel('MSG_YOUR_DELIVERY_STATUS_IS_OFFLINE', $this->siteLangId), true);
        }

        $srch = $this->getNewOrderListObj();
        $srch->addCondition('order_id', '=', $orderId);
        $srch->addCondition('shop_id', '=', $shopId);
        $srch->doNotCalculateRecords();
        $srch->addMultipleFields(['op_id', 'op_selprod_user_id', 'opshipping_by_seller_user_id', 'plugin_code']);
        $orderDetail = FatApp::getDb()->fetch($srch->getResultSet());
        if (false == $orderDetail) {
            LibHelper::exitWithError(Labels::getLabel('MSG_ORDER_ALREADY_ACCEPTED_BY_ANOTHER_DRIVER', $this->siteLangId), true);
        }

        /* Fetch all order items form same shop */
        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->addCondition('op_order_id', '=', $orderDetail['order_id']);
        $srch->addCondition('op_shop_id', '=', $orderDetail['shop_id']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addMultipleFields(['op_id']);
        if ($orderDetail['plugin_code'] == 'CashOnDelivery') {
            $srch->addOrderProductCharges();
            $srch->addFld('SUM((op_unit_price * op_qty ) + COALESCE(op_other_charges,0) - COALESCE(op_refund_amount,0)) as totalAmount');
        }
        $srch->addGroupBy('op_id');
        $rs = $srch->getResultSet();

        $totalOrderAmountOfShopOrder = 0;
        while ($row = FatApp::getDb()->fetch($rs)) {
            $totalOrderAmountOfShopOrder += $row['totalAmount'] ?? 0;
            $dataArr[] = array('optsu_op_id' => $row['op_id'], 'optsu_user_id' => $this->userId);
        }

        if ($orderDetail['plugin_code'] == 'CashOnDelivery') {
            if (false == User::canAcceptCODOrder($this->userId, $totalOrderAmountOfShopOrder)) {
                $requiredLimit = $totalOrderAmountOfShopOrder - FatApp::getConfig('CONF_DELIVERY_STAFF_MIN_COD_WALLET_LIMIT_AMT', FatUtility::VAR_INT, 0);
                $str = Labels::getLabel('ERR_PLEASE_MAINTAIN_MINIMUM_WALLET_BALANCE_OF_{WALLET-LIMIT}', $this->siteLangId);
                $str = CommonHelper::replaceStringData($str, ['{WALLET-LIMIT}' => CommonHelper::displayMoneyFormat($requiredLimit)]);
                LibHelper::exitWithError($str, true);
            }
        }

        $shippedBySeller = CommonHelper::canAvailShippingChargesBySeller($orderDetail['op_selprod_user_id'], $orderDetail['opshipping_by_seller_user_id']);
        $shipBySellerID = ($shippedBySeller ? $orderDetail['opshipping_by_seller_user_id'] : 0);
        foreach ($dataArr as $data) {
            $this->setShippingUser($data['optsu_op_id'], $data['optsu_user_id'], $shipBySellerID);
        }

        if (true === MOBILE_APP_API_CALL) {
            FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
        }

        $this->set('msg', $this->str_update_record);
        $this->_template->render(false, false, 'json-success.php');
    }

    private function setShippingUser($opId, $optsu_user_id, $shipBySellerID)
    {
        if (1 > $opId || 1 > $optsu_user_id) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->joinPaymentMethod();
        $srch->joinShippingUsers();
        $srch->joinOrderUser();
        $srch->addOrderProductCharges();
        $srch->joinShippingCharges();
        $srch->addCondition('op_id', '=', $opId);
        $srch->addMultipleFields(
            array(
                'order_id',
                'order_pmethod_id',
                'order_date_added',
                'op_id',
                'op_qty',
                'op_unit_price',
                'op_selprod_user_id',
                'opshipping_by_seller_user_id',
                'op_order_id',
                'op_shop_id',
                'op_invoice_number',
                'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name',
                'ou.user_name as buyer_user_name',
                'ouc.credential_username as buyer_username',
                'IFNULL(plugin_name, IFNULL(plugin_identifier, "Wallet")) as plugin_name',
                'op_commission_charged',
                'op_commission_percentage',
                'ou.user_name as buyer_name',
                'ouc.credential_username as buyer_username',
                'ouc.credential_email as buyer_email',
                'ou.user_phone_dcode as buyer_phone_dcode',
                'ou.user_phone as buyer_phone',
                'op.op_shop_owner_name',
                'op.op_shop_owner_username',
                'op_l.op_shop_name',
                'op.op_shop_owner_email',
                'op.op_shop_owner_phone_dcode',
                'op.op_shop_owner_phone',
                'op_selprod_title',
                'op_product_name',
                'op_brand_name',
                'op_selprod_options',
                'op_selprod_sku',
                'op_product_model',
                'op_shipping_duration_name',
                'op_shipping_durations',
                'op_status_id',
                'op_other_charges',
                'op_rounding_off',
                'optsu_user_id',
                'op_product_weight',
                'credential_email',
                'plugin_code',
                'opshipping_fulfillment_type'
            )
        );
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $rs = $srch->getResultSet();
        $orderDetail = FatApp::getDb()->fetch($rs);
        if (!$orderDetail) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }

        $data = array('optsu_op_id' => $opId, 'optsu_user_id' => $optsu_user_id);
        $db = FatApp::getDb();
        $db->startTransaction();
        if ($orderDetail['optsu_user_id'] == null) {
            $row = $db->insertFromArray(OrderProduct::DB_TBL_OP_TO_SHIPPING_USERS, $data);
        } else {
            $row = $db->updateFromArray(OrderProduct::DB_TBL_OP_TO_SHIPPING_USERS, $data, array('smt' => 'optsu_op_id = ?', 'vals' => array($opId)));
        }

        if (!$row) {
            $db->rollbackTransaction();
            LibHelper::exitWithError($db->getError(), true);
        }

        $orderObj = new Orders($orderDetail['order_id']);
        $addresses = $orderObj->getOrderAddresses($orderDetail['order_id']);
        $orderDetail['billingAddress'] = $addresses[Orders::BILLING_ADDRESS_TYPE];
        $orderDetail['shippingAddress'] = (!empty($addresses[Orders::SHIPPING_ADDRESS_TYPE])) ? $addresses[Orders::SHIPPING_ADDRESS_TYPE] : $addresses[Orders::BILLING_ADDRESS_TYPE];

        $shopSrch = new ShopSearch(1);
        $shopSrch->joinShopCountry();
        $shopSrch->joinShopState();
        $shopSrch->addCondition('shop_id', '=', $orderDetail['op_shop_id']);
        $shopSrch->addMultipleFields(array('ifnull(country_name,country_code) as country_name', 'ifnull(state_name,state_identifier) as state_name', 'shop_city', 'shop_address_line_1', 'shop_address_line_2'));
        $shopSrch->doNotCalculateRecords();
        $shopSrch->setPageSize(1);
        $rs = $shopSrch->getResultSet();
        $orderDetail['shopDetail'] = FatApp::getDb()->fetch($rs);

        $deliveryShopId = (0 < $shipBySellerID) ? $orderDetail['op_shop_id'] : 0;
        $shippingUserFeeArr = ShippingCompanyUsersFee::getValueArr($optsu_user_id, $deliveryShopId);
        if (!empty($shippingUserFeeArr)) {
            $updateArray = [
                'os_shipping_user_fee' => json_encode($shippingUserFeeArr),
                'os_delivery_user_id' => $optsu_user_id
            ];
            $whr = array('smt' => 'os_shop_id = ? AND os_order_id = ?', 'vals' => array($orderDetail['op_shop_id'], $orderDetail['order_id']));
            if (!$db->updateFromArray(OrderShop::DB_TBL, $updateArray, $whr)) {
                LibHelper::exitWithError(Labels::getLabel('ERR_Invalid_Access', $this->siteLangId), true);
            }
        }
        $db->commitTransaction();
    }

    public function updateOnlineStaus()
    {
        $db = FatApp::getDb();
        $data = ['suc_user_id' => $this->userId, 'suc_online' => FatApp::getPostedData('suc_online', FatUtility::VAR_INT, 0)];
        if (!$db->insertFromArray(User::DB_TBL_SHIPPING_USR_CONF, $data, false, [], $data)) {
            LibHelper::exitWithError($db->getError(), true);
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }

    public function updateCurrentLatLng()
    {
        $lat = FatApp::getPostedData('suc_current_lat', FatUtility::VAR_FLOAT, 0);
        $lng = FatApp::getPostedData('suc_current_lng', FatUtility::VAR_FLOAT, 0);
        if (empty($lat) || empty($lng)) {
            LibHelper::exitWithError(Labels::getLabel('LBL_LATITUDE_AND_LONGITUDE_VALUES_CANNOT_BE_BLANK.'), true);
        }
        $db = FatApp::getDb();
        $data = [
            'suc_current_lat' => $lat,
            'suc_current_lng' => $lng
        ];
        $whr = array('smt' => 'suc_user_id = ?', 'vals' => [$this->userId]);
        if (!$db->updateFromArray(User::DB_TBL_SHIPPING_USR_CONF, $data, $whr)) {
            LibHelper::exitWithError($db->getError(), true);
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }

    public function bindZipCode()
    {
        $zipCode = FatApp::getPostedData('zip_code', FatUtility::VAR_STRING, '');
        if (empty($zipCode)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_PLEASE_ENTER_VALID_ZIP_CODE", $this->siteLangId), true);
        }

        $res = $this->getShopZipCode($zipCode);
        if (empty($res)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_PLEASE_ENTER_VALID_ZIP_CODE", $this->siteLangId), true);
        }

        $linkData = array(
            'dz_zip_code' => $zipCode,
            'dz_record_type' => Address::DLV_ZIP_CODE_FOR_DELIVERY_USER,
            'dz_record_id' => $this->userId
        );
        $db = FatApp::getDb();
        if (!$db->insertFromArray(Address::DB_TBL_DELIVERY_ZIP_CODES, $linkData, false, [], $linkData)) {
            LibHelper::exitWithError($db->getError(), true);
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }

    public function removeZipCode()
    {
        $zipCode = FatApp::getPostedData('zip_code', FatUtility::VAR_STRING, '');
        if (empty($zipCode)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_PLEASE_ENTER_VALID_ZIP_CODE", $this->siteLangId), true);
        }
        $db = FatApp::getDb();
        if (
            !$db->deleteRecords(
                Address::DB_TBL_DELIVERY_ZIP_CODES,
                [
                    'smt' => 'dz_zip_code = ? AND dz_record_type = ? AND dz_record_id = ?',
                    'vals' => [$zipCode, Address::DLV_ZIP_CODE_FOR_DELIVERY_USER, $this->userId]
                ]
            )
        ) {
            LibHelper::exitWithError($db->getError(), true);
        }

        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }

    private function getServicableZipCodes(int $recordId, int $type = Address::DLV_ZIP_CODE_FOR_DELIVERY_USER)
    {
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
        $srch->addCondition('dz_record_type', '=', $type);
        $srch->addCondition('dz_record_id', '=', $recordId);
        $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        return FatApp::getDb()->fetchAllAssoc($srch->getResultSet());
    }
    private function getShopZipCode(string $zipCode = '')
    {
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
        $srch->doNotLimitRecords();
        $srch->doNotCalculateRecords();

        if ($this->userParentId != $this->userId) {
            $shopId = Shop::getAttributesByUserId($this->userParentId, 'shop_id');
            $srch->addCondition('dz_record_id', '=', $shopId);
            $srch->addCondition('shop_ship_by_me', '=', applicationConstants::YES);
        }

        $srch->joinTable(Shop::DB_TBL, 'LEFT JOIN', 'dz.dz_record_id = s.shop_id ', 's');
        if (!empty($zipCode)) {
            $srch->addCondition('dz_zip_code', '=', $zipCode);
        }
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
        $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
        $srch->addGroupBy('dz_zip_code');
        return FatApp::getDb()->fetchAll($srch->getResultSet());
    }

    private function getTodayEarnings()
    {
        $srch = Transactions::getUserTransactionsObj($this->userId);
        $srch->addCondition('cast( utxn.`utxn_date` as date)', '=', date('Y-m-d'), 'AND', true);
        $srch->addCondition('utxn.utxn_credit', '>', 'mysql_func_0', 'AND', true);
        $srch->addCondition('utxn.utxn_debit', '=', 'mysql_func_0', 'AND', true);
        $srch->addFld('SUM(utxn_credit) as todayEarning');
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $txns = FatApp::getDb()->fetch($srch->getResultSet());
        return $txns['todayEarning'] ?? 0;
    }

    public function updateTrackingCoordinates()
    {
        $osIdArr = FatApp::getPostedData('os_id', FatUtility::VAR_INT, 0);
        if (!is_array($osIdArr)) {
            LibHelper::exitWithError(Labels::getLabel('ERR_ORDER_SHOP_ID_SHOULD_BE_IN_ARRAY_FORMAT'), true);
        }
        $lat = FatApp::getPostedData('lat', FatUtility::VAR_FLOAT, 0);
        $lng = FatApp::getPostedData('lng', FatUtility::VAR_FLOAT, 0);
        if (empty($osIdArr) || empty($lat) || empty($lng)) {
            LibHelper::exitWithError(Labels::getLabel('ERR_INVALID_LAT,_LNG'), true);
        }

        foreach ($osIdArr as $osId) {
            if ($this->userId != OrderShop::getAttributesById($osId, 'os_delivery_user_id')) {
                LibHelper::exitWithError(Labels::getLabel('ERR_UNAUTHORIZED_ACCESS'), true);
            }

            $deliveryCoordinates = new DeliveryCoordinates();
            if (
                !$deliveryCoordinates->add([
                    'dcord_os_id' => $osId,
                    'dcord_lat' => $lat,
                    'dcord_lng' => $lng,
                ])
            ) {

                LibHelper::exitWithError($deliveryCoordinates->getError(), true);
            }
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_UPDATED'));
    }

    public function getOtp(int $osId)
    {
        $userId = (int) Orders::getAttributesById(OrderShop::getAttributesById($osId, 'os_order_id'), 'order_user_id');
        if (1 > $userId) {
            LibHelper::exitWithError(Labels::getLabel('ERR_ORDER_NOT_FOUND'), true);
        }
        $user = new user($userId);
        if ($result = $user->getOtpDetail()) {
            $seconds = time() - strtotime($result['upv_added_on']);
            if (User::OTP_INTERVAL > $seconds) {
                $msg = Labels::getLabel('LBL_PLEASE_WAIT_{SECONDS}_SECONDS_TO_RESEND', $this->siteLangId);
                $replace = [
                    '{SECONDS}' => (User::OTP_INTERVAL - $seconds),
                ];
                LibHelper::exitWithError(CommonHelper::replaceStringData($msg, $replace), true);
            }
        }

        if (!$user->resendOtp(SmsTemplate::DELIVERY_OTP)) {
            LibHelper::exitWithError($user->getError(), true);
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_OTP_SENT!'));
    }

    public function getOnlineStatus()
    {
        $db = FatApp::getDb();
        $shippingUserConf = User::getShippingConf($this->userId);
        $isOnline = $shippingUserConf['suc_online'] ?? 0;
        $msg = $isOnline ? Labels::getLabel('MSG_ONLINE', $this->siteLangId) : Labels::getLabel('MSG_OFFLINE', $this->siteLangId);
        $resp = LibHelper::formatResponse(applicationConstants::SUCCESS, $msg, [
            'online-status' => $isOnline
        ], LibHelper::RC_OK);
        LibHelper::dieJsonResponse($resp);
    }
}