<?php
class ShopSettingsController extends SellerBaseController
{
    private $shopId;
    private $slotData;

    public function __construct($action)
    {
        parent::__construct($action);
        if (!User::canAccessSupplierDashboard() || !User::isSellerVerified(UserAuthentication::getLoggedUserId())) {
            FatApp::redirectUser(CommonHelper::generateUrl('Account', 'supplierApprovalForm'));
        }

        $prodTypeArr = Product::getProductTypes($this->siteLangId);
        if (1 > FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0) && !array_key_exists(Product::PRODUCT_TYPE_SERVICE, $prodTypeArr)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_UNAUTHORIZED_ACCESS", $this->siteLangId), false, true);
            FatApp::redirectUser(CommonHelper::generateUrl('Seller', 'shop'));
        }

        $shopId = Shop::getAttributesByUserId($this->userParentId, 'shop_id', 0);
        if ($shopId < 1) {
            LibHelper::exitWithError(Labels::getLabel("ERR_ADD_YOUR_SHOP_DETAILS_FIRST", $this->siteLangId), false, true);
            FatApp::redirectUser(CommonHelper::generateUrl('Seller', 'shop'));
        }
        $this->userPrivilege->canViewShop();
        $this->shopId = $shopId;
    }

    private function setData(): void
    {
        $deliverySlotObj = new TimeSlot();
        $timeSlots = $deliverySlotObj->timeSlotsByShopId($this->shopId);
        $this->slotData = [];
        if (!empty($timeSlots)) {
            $this->slotData['tslot_availability'] = current($timeSlots)['tslot_availability'] ?? TimeSlot::DAY_INDIVIDUAL_DAYS;
            foreach ($timeSlots as $slot) {
                $this->slotData['tslot_day'][$slot['tslot_day']] = $slot['tslot_day'];
                $this->slotData['tslot_from_time'][$slot['tslot_day']][] = $slot['tslot_from_time'];
                $this->slotData['tslot_to_time'][$slot['tslot_day']][] = $slot['tslot_to_time'];
            }
        }
        $this->set('slotData', $this->slotData);
        $this->set('canEdit', $this->userPrivilege->canEditShop());
    }

    public function deliverySlots()
    {
        $this->setData();
        $this->_template->render(false, false);
    }

    public function searchDeliverySlots()
    {
        $this->setData();
        $this->_template->render(false, false);
    }

    public function deliverySlotsForm()
    {
        $this->setData();
        $frm = $this->getDeliverySlotsForm();
        $frm->fill($this->slotData);
        $this->set('frm', $frm);
        $this->_template->render(false, false);
    }

    public function setupDeliverySlots()
    {
        $this->userPrivilege->canEditShop();

        if (FatApp::getPostedData('tslot_type', FatUtility::VAR_INT, 0) == Address::TYPE_SHOP_DELIVERY) {
            LibHelper::exitWithError(Labels::getLabel('LBL_ACTION_NOT_ALLOWED', $this->siteLangId), true);
        }

        $frm = $this->getDeliverySlotsForm();
        $post = FatApp::getPostedData();
        $postedData = $frm->getFormDataFromArray($post);
        if (false == $postedData) {
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }

        $slotDays = $post['tslot_day'] ?? [];
        $slotFromTime = $post['tslot_from_time'];
        $slotToTime = $post['tslot_to_time'];
        $availability = FatApp::getPostedData('tslot_availability', FatUtility::VAR_INT, 1);
        if ($availability == TimeSlot::DAY_ALL_DAYS && !isset($slotFromTime[TimeSlot::DAY_SUNDAY])) {
            LibHelper::dieJsonError($this->str_invalid_request);
        }

        if (!FatApp::getDb()->deleteRecords(TimeSlot::DB_TBL, array('smt' => 'tslot_type = ? and tslot_record_id = ?', 'vals' => array(Address::TYPE_SHOP_DELIVERY, $this->shopId)))) {
            LibHelper::dieJsonError(FatApp::getDb()->getError());
        }

        if (!empty($slotDays) && $availability == TimeSlot::DAY_INDIVIDUAL_DAYS) {
            foreach ($slotDays as $day) {
                foreach ($slotFromTime[$day] as $key => $fromTime) {
                    if (!empty($fromTime) && !empty($slotToTime[$day][$key])) {
                        $slotData['tslot_type'] = Address::TYPE_SHOP_DELIVERY;
                        $slotData['tslot_availability'] = $availability;
                        $slotData['tslot_record_id'] = $this->shopId;
                        $slotData['tslot_day'] = $day;
                        $slotData['tslot_from_time'] = $fromTime;
                        $slotData['tslot_to_time'] = $post['tslot_to_time'][$day][$key];
                        $timeSlot = new TimeSlot();
                        $timeSlot->assignValues($slotData);
                        if (!$timeSlot->save()) {
                            LibHelper::dieJsonError($timeSlot->getError());
                        }
                    }
                }
            }
        }

        if (!empty($slotDays) && $availability == TimeSlot::DAY_ALL_DAYS) {
            $daysArr = TimeSlot::getDaysArr($this->siteLangId);
            foreach ($daysArr as $day => $label) {
                foreach ($slotFromTime[TimeSlot::DAY_SUNDAY] as $key => $fromTime) {
                    if (!empty($fromTime) && !empty($slotToTime[TimeSlot::DAY_SUNDAY][$key])) {
                        $slotData['tslot_type'] = Address::TYPE_SHOP_DELIVERY;
                        $slotData['tslot_availability'] = $availability;
                        $slotData['tslot_record_id'] = $this->shopId;
                        $slotData['tslot_day'] = $day;
                        $slotData['tslot_from_time'] = $fromTime;
                        $slotData['tslot_to_time'] = $post['tslot_to_time'][TimeSlot::DAY_SUNDAY][$key];
                        $timeSlot = new TimeSlot();
                        $timeSlot->assignValues($slotData);
                        if (!$timeSlot->save()) {
                            LibHelper::dieJsonError($timeSlot->getError());
                        }
                    }
                }
            }
        }
        $this->set('msg', Labels::getLabel('MSG_DELIVERY_SLOTS_DETAILS_UPDATED_SUCCESSFULLY', $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    private function getDeliverySlotsForm()
    {
        $frm = new Form('frmDeliverySlots');

        $slotTimingsTypeArr = TimeSlot::getSlotTypeArr($this->siteLangId);
        $frm->addRadioButtons(Labels::getLabel('FRM_SLOT_TIMINGS', $this->siteLangId), 'tslot_availability', $slotTimingsTypeArr, TimeSlot::DAY_INDIVIDUAL_DAYS);

        $daysArr = TimeSlot::getDaysArr($this->siteLangId);
        for ($i = 0; $i < count($daysArr); $i++) {
            $frm->addCheckBox($daysArr[$i], 'tslot_day[' . $i . ']', $i, array(), false);
            $frm->addTextBox(Labels::getLabel('Lbl_From', $this->siteLangId), 'tslot_from_time[' . $i . '][]', '', ['readonly' => 'readonly']);
            $frm->addTextBox(Labels::getLabel('Lbl_To', $this->siteLangId), 'tslot_to_time[' . $i . '][]', '', ['readonly' => 'readonly']);
        }

        return $frm;
    }

    public function deliveryZipCodes()
    {
        $shopId = Shop::getAttributesByUserId(UserAuthentication::getLoggedUserId(), 'shop_id');
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
        $srch->addCondition('dz_record_id', '=', $shopId);
        $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $zipCodes = FatApp::getDb()->fetchAll($srch->getResultSet());
        $this->set('zipCodes', $zipCodes);
        $this->_template->render(false, false);
    }

    public function bindZipCode()
    {
        $zipCode = FatApp::getPostedData('zip_code', FatUtility::VAR_STRING, '');
        if (empty($zipCode)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_PLEASE_ENTER_VALID_ZIP_CODE", $this->siteLangId), true);
        }

        $shopId = Shop::getAttributesByUserId(UserAuthentication::getLoggedUserId(), 'shop_id');
        $linkData = array(
            'dz_zip_code' => $zipCode,
            'dz_record_type' => Address::DLV_ZIP_CODE_FOR_SHOP,
            'dz_record_id' => $shopId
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
        $shopId = Shop::getAttributesByUserId(UserAuthentication::getLoggedUserId(), 'shop_id');
        $db = FatApp::getDb();
        if (!$db->deleteRecords(
            Address::DB_TBL_DELIVERY_ZIP_CODES,
            [
                'smt' => 'dz_zip_code = ? AND dz_record_type = ? AND dz_record_id = ?',
                'vals' => [$zipCode, Address::DLV_ZIP_CODE_FOR_SHOP, $shopId]
            ]
        )) {
            LibHelper::exitWithError($db->getError(), true);
        }

        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }
}
