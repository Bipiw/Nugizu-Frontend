<?php

class DeliverySlotsController extends ListingBaseController
{
    private $slotData;
    protected string $modelClass = 'TimeSlot';
    protected $pageKey = 'MANAGE_DELIVERY_SLOTS';

    public function __construct($action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewDeliverySlots();
    }

    public function index()
    {
        $fields = $this->getFormColumns();
        $pageData = PageLanguageData::getAttributesByKey($this->pageKey, $this->siteLangId);
        $pageTitle = $pageData['plang_title'] ?? LibHelper::getControllerName(true);
        $this->setModel();
        $this->set('doNotLimitRecords', true);
        $this->set('pageData', $pageData);
        $this->set('pageTitle', $pageTitle);
        $this->set('frmSearch', $this->getSearchForm($fields));
        $this->set('includeTabs', false);
        $this->getListingData();
        $lbl = empty($this->slotData) ? Labels::getLabel('LBL_ADD_NEW', $this->siteLangId) : Labels::getLabel('LBL_EDIT', $this->siteLangId);
        $actionItemsData = array_merge(HtmlHelper::getDefaultActionItems($fields, $this->modelObj));
        $actionItemsData['newRecordBtnAttrs'] = [
            'attr' => [
                'href' => 'javascript:void(0)',
                'title' => $lbl,
                'onclick' => 'addNew()'
            ],
            'label' => $lbl,
        ];
        $this->set('actionItemsData', $actionItemsData);
        $this->set('canEdit', $this->objPrivilege->canEditDeliverySlots($this->admin_id, true));
        $this->_template->addJs(['delivery-slots/page-js/index.js', 'js/jquery.datetimepicker.js']);
        $this->_template->addCss(['css/jquery.datetimepicker.css']);
        $this->_template->render(true, true, '_partial/listing/index.php');
    }

    public function search()
    {
        $this->getListingData();
        $jsonData = [
            'listingHtml' => $this->_template->render(false, false, 'delivery-slots/search.php', true),
            'paginationHtml' => $this->_template->render(false, false, '_partial/listing/listing-foot.php', true)
        ];
        LibHelper::exitWithSuccess($jsonData, true);
    }

    private function getListingData()
    {
        $pageSize = applicationConstants::getPageSize(pageSize: FatApp::getPostedData('pageSize', FatUtility::VAR_INT));
        $data = FatApp::getPostedData();
        $fields = $this->getFormColumns();

        $sortOrder = applicationConstants::getSortOrder(FatApp::getPostedData('sortOrder', FatUtility::VAR_STRING));
        $searchForm = $this->getSearchForm($fields);
        $post = $searchForm->getFormDataFromArray($data);

        $deliverySlotObj = new TimeSlot();
        $timeSlots = $deliverySlotObj->timeSlotsByShopId(0, null, false, true);
        $this->slotData = [];
        if (!empty($timeSlots)) {
            $this->slotData['tslot_availability'] = current($timeSlots)['tslot_availability'] ?? TimeSlot::DAY_INDIVIDUAL_DAYS;
            foreach ($timeSlots as $slot) {
                $this->slotData['tslot_day'][$slot['tslot_day']] = $slot['tslot_day'];
                $this->slotData['tslot_from_time'][$slot['tslot_day']][] = $slot['tslot_from_time'];
                $this->slotData['tslot_to_time'][$slot['tslot_day']][] = $slot['tslot_to_time'];
            }
        }

        $this->set("arrListing", $this->slotData);
        $this->set('slotData', $this->slotData);
        $this->set('postedData', $post);
        $this->set('sortBy', []);
        $this->set('sortOrder', $sortOrder);
        $this->set('fields', $fields);
        $this->set('allowedKeysForSorting', []);
        $this->set('canEdit', $this->objPrivilege->canEditDeliverySlots($this->admin_id, true));
    }

    public function form()
    {
        $this->getListingData();
        $frm = $this->getForm();
        $frm->fill($this->slotData);
        $this->set('frm', $frm);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function setup()
    {
        $this->objPrivilege->canEditDeliverySlots();
        if (FatApp::getPostedData('tslot_type', FatUtility::VAR_INT, 0) == Address::TYPE_SHOP_DELIVERY) {
            LibHelper::exitWithError(Labels::getLabel('LBL_ACTION_NOT_ALLOWED', $this->siteLangId), true);
        }

        $frm = $this->getForm();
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

        if (!FatApp::getDb()->deleteRecords(TimeSlot::DB_TBL, array('smt' => 'tslot_type = ? and tslot_record_id = ?', 'vals' => array(Address::TYPE_SHOP_DELIVERY, 0)))) {
            LibHelper::dieJsonError(FatApp::getDb()->getError());
        }

        if (!empty($slotDays) && $availability == TimeSlot::DAY_INDIVIDUAL_DAYS) {
            foreach ($slotDays as $day) {
                foreach ($slotFromTime[$day] as $key => $fromTime) {
                    if (!empty($fromTime) && !empty($slotToTime[$day][$key])) {
                        $slotData['tslot_type'] = Address::TYPE_SHOP_DELIVERY;
                        $slotData['tslot_availability'] = $availability;
                        $slotData['tslot_record_id'] = 0;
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
                        $slotData['tslot_record_id'] = 0;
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

        $this->set('msg', $this->str_update_record);
        $this->_template->render(false, false, 'json-success.php');
    }

    private function getForm()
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

    public function getSearchForm($fields = [])
    {
        $frm = new Form('frmRecordSearch');
        if (!empty($fields)) {
            $this->addSortingElements($frm, 'tslot_day');
        }
        return $frm;
    }

    private function getFormColumns(): array
    {
        $deliverySlotsTblHeadingCols = CacheHelper::get('deliverySlotsTblHeadingCols' . $this->siteLangId, CONF_DEF_CACHE_TIME, '.txt');
        if ($deliverySlotsTblHeadingCols) {
            return json_decode($deliverySlotsTblHeadingCols, true);
        }

        $arr = [    
            'tslot_day' => Labels::getLabel('LBL_DAYS', $this->siteLangId),
            'tslot_from_time' => Labels::getLabel('LBL_TIMING', $this->siteLangId),
        ];
        CacheHelper::create('deliverySlotsTblHeadingCols' . $this->siteLangId, json_encode($arr), CacheHelper::TYPE_LABELS);
        return $arr;
    }
}
