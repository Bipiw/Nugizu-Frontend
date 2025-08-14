<?php
class OrdersController extends SellerBaseController
{
    private array $order;
    public function __construct($action)
    {
        parent::__construct($action);
    }

    public function view($orderId)
    {
        $this->orderData($orderId);
        $str = Labels::getLabel('LBL_ORDER_#{ORDER-NUMBER}', $this->siteLangId);

        $pageTitle = CommonHelper::replaceStringData($str, ['{ORDER-NUMBER}' =>  $this->order['order_number']]);
        $this->set('pageTitle', $pageTitle);

        $orderStatusArr = Orders::getOrderPaymentStatusArr($this->siteLangId);
        $this->set('orderStatusArr', $orderStatusArr);
        $this->set('userParentId', $this->userParentId);
        $this->_template->addJs(array('js/jquery.datetimepicker.js'), false);
        $this->_template->addCss(array('css/jquery.datetimepicker.css'), false);
        $this->_template->render();
    }

    public function getItemStatusHistory($orderId)
    {
        $this->rowsData($orderId);

        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        $this->set('trackingUrl', OrderProductShipment::getAttributesById($recordId, 'opship_tracking_url'));

        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function getItem($orderId)
    {
        $this->orderData($orderId);
        $subcriptionPeriodArr = SellerPackagePlans::getSubscriptionPeriods($this->siteLangId);

        $this->set('subcriptionPeriodArr', $subcriptionPeriodArr);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function orderProductsCharges($orderId, int $chargeType = 0)
    {
        $opSrch = new OrderProductSearch($this->siteLangId, true, true, true);
        $opSrch->joinShippingCharges();
        $opSrch->joinSellerProducts();
        $opSrch->joinAddress();
        $opSrch->joinOrderProductShipment();
        $opSrch->addCountsOfOrderedProducts();
        $opSrch->addOrderProductCharges();
        $opSrch->joinOrderProductSpecifics();
        $opSrch->doNotCalculateRecords();
        $opSrch->doNotLimitRecords();
        $opSrch->addCondition('op.op_order_id', '=', $orderId);

        $opSrch->addMultipleFields(
            [
                'order_id', 'order_number', 'order_date_added', 'op_id', 'op_selprod_user_id', 'op_invoice_number', 'op_selprod_title', 'op_product_name',
                'op_qty', 'op_brand_name', 'op_selprod_options', 'op_selprod_sku', 'op_product_model',
                'op_shop_name', 'op_shop_owner_name', 'op_shop_owner_email', 'op_shop_owner_phone', 'op_unit_price',
                'totCombinedOrders as totOrders', 'op_shipping_duration_name', 'op_shipping_durations',  'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name', 'op_other_charges', 'op_product_tax_options', 'ops.*', 'opship.*', 'opr_response', 'addr.*', 'ts.state_code', 'tc.country_code', 'op_rounding_off',
                'op_shop_owner_phone_dcode', 'op_selprod_price', 'op_special_price', 'opshipping_by_seller_user_id', 'op_is_batch', 'op_selprod_id', 'selprod_product_id'
            ]
        );
        $opSrch->addOrder('op_selprod_user_id');
        $opsShippingDetail = FatApp::getDb()->fetchAll($opSrch->getResultSet());

        $oObj = new Orders();
        foreach ($opsShippingDetail as &$op) {
            $charges = $oObj->getOrderProductChargesArr($op['op_id']);
            $op['charges'] = $charges;
            if ($chargeType ==  OrderProduct::CHARGE_TYPE_TAX) {
                $opChargesLog = new OrderProductChargeLog($op['op_id']);
                $op['taxOptions'] = $opChargesLog->getData($this->siteLangId);
            }
        }


        $this->set('opsShippingDetail', $opsShippingDetail);
        switch ($chargeType) {
            case OrderProduct::CHARGE_TYPE_SHIPPING:
                $this->set('html', $this->_template->render(false, false, 'orders/order-products-shipping.php', true));
                break;
            case OrderProduct::CHARGE_TYPE_TAX:
                $this->set('html', $this->_template->render(false, false, 'orders/order-products-tax.php', true));
                break;
            case OrderProduct::CHARGE_TYPE_VOLUME_DISCOUNT:
                $this->set('html', $this->_template->render(false, false, 'orders/order-products-vol-discount.php', true));
                break;
            case OrderProduct::CHARGE_TYPE_REWARD_POINT_DISCOUNT:
                $this->set('html', $this->_template->render(false, false, 'orders/order-products-rewards.php', true));
                break;

            default:
                LibHelper::exitWithError(Labels::getLabel('ERR_INVALID_CHARGE_TYPE', $this->siteLangId), true);
                break;
        }
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function viewPaymemntGatewayResponse()
    {
        $orderId = FatApp::getPostedData('order_id', FatUtility::VAR_INT, 0);
        $oPayment = new OrderPayment($orderId);
        $response = $oPayment->getPaymentGatewayResponse();
        $this->set('response', $response);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    private function orderData(int $orderId)
    {
        $srch = new OrderSearch($this->siteLangId);
        $srch->joinOrderPaymentMethod();
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $srch->joinOrderBuyerUser();
        $srch->joinOrderShop();
        $srch->addMultipleFields(
            array(
                'order_number', 'order_id', 'order_user_id', 'order_date_added', 'order_payment_status', 'order_tax_charged', 'order_site_commission',
                'order_reward_point_value', 'order_volume_discount_total', 'buyer.user_name as buyer_user_name', 'buyer_cred.credential_email as buyer_email', 'buyer.user_phone_dcode as buyer_phone_dcode', 'buyer.user_phone as buyer_phone', 'order_net_amount', 'order_shippingapi_name', 'order_pmethod_id', 'ifnull(plugin_name,plugin_identifier)as plugin_name', 'order_discount_total', 'plugin_code', 'order_is_wallet_selected', 'order_reward_point_used', 'order_deleted', 'order_rounding_off'
            )
        );
        $srch->addCondition('order_id', '=', $orderId);
        $srch->addCondition('os_user_id', '=', $this->userParentId);
        $srch->addCondition('order_type', '=', Orders::ORDER_PRODUCT);
        $this->order = (array) FatApp::getDb()->fetch($srch->getResultSet());
        if (empty($this->order)) {
            LibHelper::exitWithError(Labels::getLabel('ERR_ORDER_DATA_NOT_FOUND', $this->siteLangId), false, true);
            CommonHelper::redirectUserReferer();
        }

        $opSrch = new OrderProductSearch($this->siteLangId, true, true, true);
        $opSrch->joinShippingCharges();
        $opSrch->joinAddress();
        $opSrch->joinPaymentMethod();
        $opSrch->joinOrderProductShipment();
        $opSrch->addCountsOfOrderedProducts();
        $opSrch->addOrderProductCharges();
        $opSrch->joinOrderProductSpecifics();
        $opSrch->joinShippingUsers();
        $opSrch->joinSellerProducts();
        $opSrch->doNotCalculateRecords();
        $opSrch->doNotLimitRecords();
        $opSrch->addCondition('op.op_order_id', '=', $this->order['order_id']);
        $opSrch->addCondition('op.op_selprod_user_id', '=', $this->userParentId);
        $opSrch->addCondition('op.op_status_id', '!=', FatApp::getConfig("CONF_DEFAULT_CANCEL_ORDER_STATUS"));

        $opId = FatApp::getPostedData('op_id', FatUtility::VAR_INT, 0);
        if (0 < $opId) {
            $opSrch->addCondition('op.op_id', '=', $opId);
        }

        $opSrch->addMultipleFields(
            array(
                'op_id', 'op_status_id', 'op_selprod_id', 'op_selprod_user_id', 'op_invoice_number', 'op_selprod_title', 'op_product_name',
                'op_qty', 'op_brand_name', 'op_selprod_options', 'op_selprod_sku', 'op_product_model',
                'op_shop_name', 'op_shop_owner_name', 'op_shop_owner_email', 'op_shop_owner_phone', 'op_unit_price',
                'totCombinedOrders as totOrders', 'op_shipping_duration_name', 'op_shipping_durations',  'IFNULL(orderstatus_name, orderstatus_identifier) as orderstatus_name', 'op_other_charges', 'op_product_tax_options', 'ops.*', 'opship.*', 'opr_response', 'addr.*', 'ts.state_code', 'tc.country_code', 'op_rounding_off',
                'op_shop_owner_phone_dcode', 'op_selprod_price', 'op_special_price', 'opshipping_by_seller_user_id', 'selprod_product_id', 'orderstatus_color_class', 'op_product_type', 'order_payment_status', 'plugin_code', 'opshipping_fulfillment_type', 'orderstatus_id', 'IFNULL(optosu.optsu_user_id, 0) as optsu_user_id', 'op_product_length',
                'op_product_width', 'op_product_height', 'op_product_dimension_unit', 'op_commission_charged', 'op_commission_percentage', 'op_refund_commission', 'op_tax_after_discount', 'op_comments','ops_booked_slots'
            )
        );
        $opSrch->addOrder('op_selprod_user_id');
        $this->order['products'] = FatApp::getDb()->fetchAll($opSrch->getResultSet(), 'op_id');
        $orderObj = new Orders($this->order['order_id']);

        $charges = $orderObj->getOrderProductChargesByOrderId($this->order['order_id']);
        $shippingObj = new Shipping($this->siteLangId);

        $shippingApiObj = NULL;
        $validOpId = 0;
        $isShippedBySeller = false;
        foreach ($this->order['products'] as $opId => $opVal) {
            if (Product::PRODUCT_TYPE_DIGITAL != $opVal['op_product_type'] && 0 == $validOpId) {
                $validOpId = $opId;
            }
            $this->order['products'][$opId]['charges'] = $charges[$opId];
            $opChargesLog = new OrderProductChargeLog($opId);
            $taxOptions = $opChargesLog->getData($this->siteLangId);
            $this->order['products'][$opId]['taxOptions'] = $taxOptions;
            $shippingHanldedBySeller = CommonHelper::canAvailShippingChargesBySeller($opVal['op_selprod_user_id'], $opVal['opshipping_by_seller_user_id']);
            if (false == $isShippedBySeller && $shippingHanldedBySeller) {
                $isShippedBySeller = true;
            }
            if (!empty($opVal["opship_orderid"])) {
                $shippingApiObj = $shippingObj->getShippingApiObj(($shippingHanldedBySeller ? $opVal['opshipping_by_seller_user_id'] : 0)) ?? NULL;
                if ($shippingApiObj && false === $shippingApiObj->loadOrder($opVal["opship_orderid"])) {
                    LibHelper::exitWithError($shippingApiObj->getError(), true);
                }
                $this->order['products'][$opId]['thirdPartyorderInfo'] = $shippingApiObj ? $shippingApiObj->getResponse() : [];
            }
        }
        $addresses = $orderObj->getOrderAddresses($this->order['order_id']);
        $this->order['billingAddress'] = $this->order['billingAddress'] = [];
        if (!empty($addresses)) {
            $this->order['billingAddress'] = $addresses[Orders::BILLING_ADDRESS_TYPE] ?? [];
            $this->order['shippingAddress'] = $addresses[Orders::SHIPPING_ADDRESS_TYPE] ?? [];
        }

        $pickUpAddress = $orderObj->getOrderAddresses($this->order['order_id'], $opId);
        if (!empty($addresses)) {
            $this->order['pickupAddress'] = (!empty($pickUpAddress[Orders::PICKUP_ADDRESS_TYPE])) ? $pickUpAddress[Orders::PICKUP_ADDRESS_TYPE] : array();
        }

        $this->order['comments'] = $orderObj->getOrderComments($this->siteLangId, array("order_id" => $this->order['order_id']));
        $this->order['payments'] = $orderObj->getOrderPayments(array("order_id" => $this->order['order_id']));

        $srch = new SearchBase(OrderProduct::DB_TBL_OP_TO_SHIPPING_USERS, 'optosu');
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $srch->addCondition('optosu.optsu_op_id', '=', $validOpId);
        $shippingUser = (array) FatApp::getDb()->fetch($srch->getResultSet());
        $this->set('shippingUser', $shippingUser);

        $this->set('validOpId', $validOpId);
        $this->set('unitTypeArray', ShippingPackage::getUnitTypes($this->siteLangId));
        $this->set('shippingApiObj', $shippingApiObj);
        $this->set('shippedOrderStatus', FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS"));
        $this->set('opSellerId', $this->userParentId);
        $this->set('order', $this->order);
        $this->set("allowedShippingUserStatuses", $orderObj->getAdminAllowedUpdateShippingUser());
        $this->set("isShippedBySeller", $isShippedBySeller);
    }

    private function rowsData(int $orderId)
    {
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        if (1 > $recordId || 1 > $orderId) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }

        $pagesize = FatApp::getConfig('CONF_ADMIN_PAGESIZE', FatUtility::VAR_INT, 10);
        $page = FatApp::getPostedData('page', FatUtility::VAR_INT, 1);
        $page = ($page <= 0) ? 1 : $page;

        $orderObj = new Orders($orderId);
        $srch = $orderObj->getOrderCommentsSrchObj($this->siteLangId, array("op_id" => $recordId));
        $srch->setPageNumber($page);
        $srch->setPageSize($pagesize);
        $records = FatApp::getDb()->fetchAll($srch->getResultSet());

        $this->set("arrListing", $records);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('page', $page);
        $this->set('pageSize', $pagesize);
        $this->set('recordId', $recordId);
        $this->set('postedData', FatApp::getPostedData());
    }

    public function getBreadcrumbNodes($action)
    {
        if (FatUtility::isAjaxCall()) {
            return;
        }

        $className = get_class($this);
        $arr = explode('-', FatUtility::camel2dashed($className));
        array_pop($arr);
        $className = ucwords(implode('_', $arr));

        if ($action == 'view') {
            $this->nodes[] = array('title' => Labels::getLabel('LBL_SALES'), 'href' => UrlHelper::generateUrl("Seller", "sales"));
            $this->nodes[] = array('title' => ucwords(Labels::getLabel('BCN_' . $action)));
        } else {
            $action = str_replace('-', '_', FatUtility::camel2dashed($action));
            $this->nodes[] = array('title' => ucwords(Labels::getLabel('BCN_' . $action)));
        }
        return $this->nodes;
    }
}
