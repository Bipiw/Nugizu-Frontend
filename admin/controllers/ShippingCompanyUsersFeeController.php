<?php

class ShippingCompanyUsersFeeController extends ListingBaseController
{
    protected string $modelClass = 'User';
    protected $pageKey = 'SHIPPING_COMPANY_USERS_FEE';

    public function __construct($action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewShippingCompanyUsers();
    }

    /**
     * checkEditPrivilege - This function is used to check, set previlege and can be also used in parent class to validate request.
     *
     * @param  bool $setVariable
     * @return void
     */
    protected function checkEditPrivilege(bool $setVariable = false): void
    {
        if (true === $setVariable) {
            $this->set("canEdit", $this->objPrivilege->canEditShippingCompanyUsers($this->admin_id, true));
        } else {
            $this->objPrivilege->canEditShippingCompanyUsers();
        }
    }

    public function index()
    {
        $fields = $this->getFormColumns();
        $frmSearch = $this->getSearchForm($fields);
        $pageData = PageLanguageData::getAttributesByKey($this->pageKey, $this->siteLangId);
        $pageTitle = $pageData['plang_title'] ?? LibHelper::getControllerName(true);
        $this->setModel();
        $this->set('pageData', $pageData);
        $this->set('pageTitle', $pageTitle);
        $actionItemsData = array_merge(HtmlHelper::getDefaultActionItems($fields, $this->modelObj), ['deleteButton' => true, 'formAction' => 'deleteSelected', 'performBulkAction' => true]);
        $this->set('actionItemsData', $actionItemsData);
        $this->set('canEdit', $this->objPrivilege->canEditShippingCompanyUsers($this->admin_id, true));
        $this->set("frmSearch", $frmSearch);
        $this->getListingData();
        $this->set('keywordPlaceholder', Labels::getLabel('FRM_SEARCH_BY_USERNAME', $this->siteLangId));
        $this->_template->addCss(array('css/select2.min.css'));
        $this->_template->addJs(array('js/select2.js', 'shipping-company-users/page-js/index.js'));
        $this->_template->render(true, true, '_partial/listing/index.php');
    }

    public function search()
    {
        $this->getListingData();
        $jsonData = [
            'listingHtml' => $this->_template->render(false, false, 'shipping-company-users-fee/search.php', true),
            'paginationHtml' => $this->_template->render(false, false, '_partial/listing/listing-foot.php', true)
        ];
        LibHelper::exitWithSuccess($jsonData, true);
    }

    private function getListingData()
    {
        $pageSize = applicationConstants::getPageSize(FatApp::getPostedData('pageSize', FatUtility::VAR_INT));
        $data = FatApp::getPostedData();
        $fields = $this->getFormColumns();
        $selectedFlds = FatApp::getPostedData('reportColumns', FatUtility::VAR_STRING, '');
        $selectedFlds = !empty($selectedFlds) ? json_decode($selectedFlds) + $this->getDefaultColumns() : $this->getDefaultColumns();

        $fields = FilterHelper::parseArrayByKeys($fields, $selectedFlds, true);
        $allowedKeysForSorting = $this->excludeKeysForSort(array_keys($fields));
        $sortBy = FatApp::getPostedData('sortBy', FatUtility::VAR_STRING, current($allowedKeysForSorting));
        if (!array_key_exists($sortBy, $fields)) {
            $sortBy = current($allowedKeysForSorting);
        }

        $sortOrder = applicationConstants::getSortOrder(FatApp::getPostedData('sortOrder', FatUtility::VAR_STRING));

        $searchForm = $this->getSearchForm($fields);

        $page = (empty($data['page']) || $data['page'] <= 0) ? 1 : $data['page'];
        $post = $searchForm->getFormDataFromArray($data);
        $shipUserFeeObj = new ShippingCompanyUsersFee();
        $attr = [
            'suserfee_id',
            'user_name',
            'suserfee_user_id',
            'credential_username',
            'credential_email',
            'suserfee_added_on',
            'suserfee_updated_on',
            'suserfee_min_amount',
            'suserfee_percentage',
        ];
        $srch = $shipUserFeeObj->getFeeList($attr, $post);
        $srch->addOrder($sortBy, $sortOrder);
        $srch->doNotCalculateRecords();
        $records = FatApp::getDb()->fetchAll($srch->getResultSet());
        $this->set("arrListing", $records);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('page', $page);
        $this->set('pageSize', $pageSize);
        $this->set('postedData', $post);
        $this->set('sortBy', $sortBy);
        $this->set('sortOrder', $sortOrder);
        $this->set('fields', $fields);
        $this->set('allowedKeysForSorting', $allowedKeysForSorting);
        $this->set('canEdit', $this->objPrivilege->canEditBrands($this->admin_id, true));
    }

    /**
     * setLangTemplateData - This function is use to automate load langform and save it. 
     *
     * @param  array $constructorArgs
     * @return void
     */
    protected function setLangTemplateData(array $constructorArgs = []): void
    {
        $this->objPrivilege->canEditShippingCompanyUsers();
        $this->setModel($constructorArgs);
        $this->formLangFields = [$this->modelObj::tblFld('name')];
        $this->set('formTitle', Labels::getLabel('LBL_SHIPPING_COMPANY_USER_SETUP', $this->siteLangId));
        $this->checkMediaExist = true;
    }

    public function form()
    {
        $this->objPrivilege->canEditShippingCompanyUsers();
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        $frm = $this->getShipUserFeeForm($recordId, User::USER_TYPE_SHIPPING_COMPANY);
        $adminId = 0;
        $data = $attachedFiles = [];
        if (0 < $recordId) {
            $feeObj = new ShippingCompanyUsersFee($recordId);
            $data = $feeObj->getFeeDataById();

            $fld = $frm->getField('suserfee_user_id');
            if ($data['suserfee_user_id'] > 0) {
                $userObj = new User($data['suserfee_user_id']);
                $user = $userObj->getUserInfo(['credential_username', 'user_name'], false, false, true);
                // CommonHelper::printArray($user);
                $fld->options = [$data['suserfee_user_id'] => (!empty($user['user_name']) ?  $user['user_name'] . ' (' . $user['credential_username'] . ')' : $user['credential_username'])];
                $adminId = $data['suserfee_user_id'];
            } else {
                $fld->options = [0 => Labels::getLabel('FRM_ADMIN', $this->siteLangId)];
            }
            if ($data === false) {
                LibHelper::exitWithError($this->str_invalid_request, true);
            }
            $frm->fill($data);
        } 

        $this->set('suserfee_user_id', $adminId);
        $this->set('includeTabs', false);
        $this->set('languages', []);
        $this->set('recordId', $recordId);
        $this->set('frm', $frm);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function setup()
    {
        $this->objPrivilege->canEditShippingCompanyUsers();
        $frm = $this->getShipUserFeeForm(0, User::USER_TYPE_SHIPPING_COMPANY);
        $db = FatApp::getDB();
        $post = FatApp::getPostedData();
        $shipUserFeeId = FatApp::getPostedData('suserfee_id', FatUtility::VAR_INT, 0);
        if (false === $post) {
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }
        unset($post['suserfee_id']);
        $data = $post;
        $data['suserfee_shop_id'] = 0;
        $usersParentUserId = User::getAttributesById($post['suserfee_user_id'], 'user_parent');
        if(0 < $usersParentUserId) {
            LibHelper::exitWithError(Labels::getLabel("LBL_NOT_AN_ADMIN's_USER", $this->siteLangId), true);
        }        
        $db->startTransaction();
        $shipUserFeeObj = new ShippingCompanyUsersFee($shipUserFeeId);
        /* check if fee already exists for the selected user */
        if($shipUserFeeObj->isFeeExistsByUserId($post['suserfee_user_id'], $data['suserfee_shop_id'])) {
            LibHelper::exitWithError(Labels::getLabel('LBL_Fee_Already_Exists_For_This_User', $this->siteLangId), true);
        }
        $shipUserFeeObj->assignValues($data);
        if (!$shipUserFeeObj->save()) {
            $db->rollbackTransaction();
            LibHelper::exitWithError($shipUserFeeObj->getError(), true);
        }
        $db->commitTransaction();
        $this->set('msg', Labels::getLabel("MSG_SETUP_SUCCESSFUL", $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    public function deleteRecord($recordId = 0)
    {
        $this->objPrivilege->canEditShippingCompanyUsers();
        $deleteSingle = 0;
        if(0 == $recordId) {
            $deleteSingle = 1;
            $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        }
        if ($recordId < 1) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }

        if (!$shipFeeData = ShippingCompanyUsersFee::getAttributesById($recordId, ['suserfee_user_id', 'suserfee_shop_id'])) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }

        if (0 == $shipFeeData['suserfee_user_id'] && 0 == $shipFeeData['suserfee_shop_id']) {
            LibHelper::exitWithError(Labels::getLabel('LBL_Invalid_Action._Cannot_Delete_Default_Data', $this->siteLangId), true);
        }

        $shipUserObj = User:: getSearchObject();
        $cnd = $shipUserObj->addCondition('user_is_shipping_company', '=', applicationConstants::YES);
        $cnd->attachCondition('user_parent', '=', applicationConstants::NO, 'AND');
        $cnd->attachCondition('user_id', '=', $shipFeeData['suserfee_user_id'], 'AND');
        $shipUserObj->addFld('user_id');
        $shipUserObj->doNotCalculateRecords();
        $shipUserObj->setPageSize(1);
        if (!FatApp::getDb()->fetch($shipUserObj->getResultSet())) {
            LibHelper::exitWithError(Labels::getLabel('LBL_Trying_To_Access_Unauthorized_Data', $this->siteLangId));
        }

        $obj =  new ShippingCompanyUsersFee($recordId);
        if (!$obj->deleteRecord(false)) {
            LibHelper::exitWithError($obj->getError(), true);
        }
        if($deleteSingle > 0) {
            $this->set('msg', $this->str_delete_record);
            $this->_template->render(false, false, 'json-success.php');
        }
    }

    protected function getShipUserFeeForm($suserfee_id = 0, $userType = 0)
    {
        $suserfee_id = FatUtility::int($suserfee_id);
        $userType = FatUtility::int($userType);

        $frm = new Form('frmShipUserFee', array('id' => 'ShipUserFee'));
        $frm->addHiddenField('', 'suserfee_id', $suserfee_id);

        $frm->addSelectBox(Labels::getLabel('FRM_SHIPPING_COMPANY_USERS', $this->siteLangId), 'suserfee_user_id', [], '', ['id' => 'suserfee_user_id'], Labels::getLabel('FRM_ADMIN', $this->siteLangId))->requirements()->setRequired(true);
        $frm->addRequiredField(Labels::getLabel('FRM_MIN_AMOUNT', $this->siteLangId), 'suserfee_min_amount')->requirements()->setFloatPositive();
        $fld = $frm->addFloatField(Labels::getLabel('FRM_SHIPPING_USER_FEE(%)', $this->siteLangId), 'suserfee_percentage', '');
        $fld->requirements()->setPositive();
        $fld->requirements()->setRange(0, 100);

        return $frm;
    }

    public function getSearchForm($fields = [])
    {
        $frm = new Form('frmRecordSearch');
        $frm->setFormTagAttribute('class', 'actionButtonsJs');
        $fld = $frm->addTextBox(Labels::getLabel('FRM_KEYWORD', $this->siteLangId), 'keyword', '', array('class' => 'search-input'));
        $fld->overrideFldType('search');
        if (!empty($fields)) {
            $this->addSortingElements($frm, 'brand_requested_on');
        }
        HtmlHelper::addSearchButton($frm);
        HtmlHelper::addClearButton($frm);
        return $frm;
    }

    public function deleteSelected()
    {
        $this->checkEditPrivilege();
        $recordIdsArr = FatUtility::int(FatApp::getPostedData('record_ids'));
        if (empty($recordIdsArr)) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }

        foreach ($recordIdsArr as $recordId) {
            if (1 > $recordId) {
                continue;
            }
            $this->deleteRecord($recordId);
        }
        $this->set('msg', Labels::getLabel('MSG_RECORDS_DELETED_SUCCESSFULLY', $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    private function getFormColumns(): array
    {
        $shopsTblHeadingCols = CacheHelper::get('shippingUserTblHeadingCols' . $this->siteLangId, CONF_DEF_CACHE_TIME, '.txt');
        if ($shopsTblHeadingCols) {
            return json_decode($shopsTblHeadingCols, true);
        }
        $arr = [
            'select_all' => Labels::getLabel('LBL_SELECT_ALL', $this->siteLangId),
            /* 'listSerial' => Labels::getLabel('LBL_SR._NO', $this->siteLangId), */
            'user_name' => Labels::getLabel('LBL_NAME', $this->siteLangId),
            'suserfee_min_amount' => Labels::getLabel('LBL_MIN_AMOUNT', $this->siteLangId),
            'suserfee_percentage' => Labels::getLabel('LBL_SHIPPING_FEE', $this->siteLangId),
            'suserfee_updated_on' => Labels::getLabel('LBL_UPDATED_ON', $this->siteLangId),
            /* 'credential_active' => Labels::getLabel('LBL_STATUS', $this->siteLangId), */
            'action' => Labels::getLabel('LBL_ACTION_BUTTONS', $this->siteLangId),
        ];
        CacheHelper::create('shippingUserTblHeadingCols' . $this->siteLangId, json_encode($arr), CacheHelper::TYPE_LABELS);
        return $arr;
    }

    protected function getDefaultColumns(): array
    {
        return [
            'select_all',
            /* 'listSerial', */
            'user_name',
            'suserfee_min_amount',
            'suserfee_percentage',
            'suserfee_updated_on',
            'action',
        ];
    }

    private function excludeKeysForSort($fields = []): array
    {
        return array_diff($fields, Common::excludeKeysForSort());
    }
}
