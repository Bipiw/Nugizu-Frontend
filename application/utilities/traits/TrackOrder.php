<?php
trait TrackOrder
{
    public function track(int $osId)
    {
        if (empty($osId)) {
            LibHelper::exitWithError($this->str_invalid_request, false, true);
            CommonHelper::redirectUserReferer();
        }

        $osData = OrderShop::getAttributesById($osId, ['os_order_id', 'os_shop_id']);
        if (empty($osData)) {
            LibHelper::exitWithError($this->str_invalid_request, false, true);
            CommonHelper::redirectUserReferer();
        }

        $pageTitle = Labels::getLabel('LBL_TRACK_ORDER');
        if (class_exists('PageLanguageData')) {
            $pageData = PageLanguageData::getAttributesByKey('MANAGE_ORDER_TRACKING', $this->siteLangId);
            $pageTitle = $pageData['plang_title'] ?? LibHelper::getControllerName(true);
            $this->set('pageData', $pageData);
        }
        $this->set('pageTitle', $pageTitle);

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->addMultipleFields(['oua_address1',
                                'oua_address2',
                                'oua_city',
                                'oua_state',
                                'oua_country',
                                'oua_zip',
                                'order_id',
                                'op_shop_name',
                                'oua_lat',
                                'oua_lng',
                                'os_id',
                                'shop_lat',
                                'shop_lng',
                                'shop_phone_dcode',
                                'shop_phone',
                                'COALESCE(country_name, country_code) as shop_country',
                                'COALESCE(state_name, state_identifier) as shop_state',
                                'shop_postalcode',
                                'shop_address_line_1',
                                'shop_address_line_2',
                                'shop_city',
                                'opshipping_by_seller_user_id',
                                'op_status_id',
                                'os_invoice_number',
                                'os_shop_id'
                            ]);
        $srch->joinOrderShop(false, true);
        $srch->joinShippingCharges();
        $srch->joinShop($this->siteLangId, true);
        $srch->joinShopCountry($this->siteLangId);
        $srch->joinShopState($this->siteLangId);
        $srch->joinDeliveryStaff();
        $srch->joinOrderAddress();
        
        $srch->addFld('oso.os_user_id as delivery_staff_id');
        $srch->addFld('du.user_name as delivery_staff_name');
        $srch->addFld('du.user_phone as delivery_staff_phone');
        $srch->addFld('du.user_phone_dcode as delivery_staff_dcode');
        $srch->addCondition('oso.os_id', '=', $osId);
        $srch->addCondition('op_status_id', '=', FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS'));
        $srch->addCondition('opshipping_fulfillment_type', '=', Shipping::FULFILMENT_INSTANT_DELIVERY);
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        if (!is_array($row) && empty($row)) {
            LibHelper::exitWithError(Labels::getLabel('ERR_INVALID_ORDER'));
            CommonHelper::redirectUserReferer();
        }

        $this->set('row', $row);
        $this->_template->render();
    }

    public function getCoordinates(int $osId)
    {
        if (empty($osId)) {
            LibHelper::exitWithError($this->str_invalid_request, false, true);
            CommonHelper::redirectUserReferer();
        }
        $srch = new DeliveryCoordinates();
        $row = $srch->getLatest($osId);
        FatUtility::dieJsonSuccess(['lat' => $row['dcord_lat'] ?? '', 'lng' => $row['dcord_lng'] ?? '']);
    }
}
