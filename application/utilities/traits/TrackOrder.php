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

        $pageData = PageLanguageData::getAttributesByKey('MANAGE_ORDER_TRACKING', $this->siteLangId);
        $pageTitle = $pageData['plang_title'] ?? LibHelper::getControllerName(true);
        $this->set('pageData', $pageData);
        $this->set('pageTitle', $pageTitle);

        $srch = new OrderProductSearch($this->siteLangId, true, true);
        $srch->addMultipleFields(['*']);
        $srch->joinOrderShop();
        $srch->joinDeliveryStaff();
        $srch->joinOrderAddress();
        $srch->joinShippingCharges(true);
        $srch->joinAddress($this->siteLangId);
        
        $srch->addFld('oso.os_user_id as delivery_staff_id');
        $srch->addFld('du.user_name as delivery_staff_name');
        $srch->addFld('du.user_phone as delivery_staff_phone');
        $srch->addFld('du.user_phone_dcode as delivery_staff_dcode');
        $srch->addCondition('oso.os_id', '=', $osId);
        $row = FatApp::getDb()->fetch($srch->getResultSet());
        CommonHelper::printArray($row, 1);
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
