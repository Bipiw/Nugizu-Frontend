<?php

class ShippingUsersFeeController extends SellerBaseController
{

    protected $pageKey = 'SHIPPING_USERS_FEE';

    public function __construct($action)
    {
        parent::__construct($action);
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
            $this->set("canEdit", $this->userPrivilege->canEditShippingCompanyUsers(UserAuthentication::getLoggedUserId(), true));
        } else {
            $this->userPrivilege->canEditShippingCompanyUsers();
        }
    }

    public function index()
    {
        $fields = $this->getFormColumns();
        $userId = UserAuthentication::getLoggedUserId();
        $frmSearch = $this->getSearchForm($fields);
        $pageTitle = LibHelper::getControllerName(true);
        $this->set('pageTitle', $pageTitle);
        $this->set("frmSearch", $frmSearch);
        $this->set('deleteButton', true);
        $this->set("canEdit", $this->userPrivilege->canEditShippingCompanyUsers($userId, true));
        $this->set('keywordPlaceholder', Labels::getLabel('FRM_SEARCH_BY_USERNAME', $this->siteLangId));
        $this->_template->addCss(array('css/select2.min.css'));
        $this->_template->addJs(array('js/select2.js', 'shipping-users-fee/page-js/index.js'));
        $this->_template->render(true, true);
    }

    public function search()
    {
        $pageSize = applicationConstants::getPageSize(FatApp::getPostedData('pageSize', FatUtility::VAR_INT));
        $data = FatApp::getPostedData();
        $userId = UserAuthentication::getLoggedUserId();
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
        $post['shop_id'] = Shop::getAttributesByUserId($userId, 'shop_id');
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
        $this->set("canEdit", $this->userPrivilege->canEditShippingCompanyUsers($userId, true));
        $this->_template->render(false, false);
    }

    public function form()
    {
        $this->userPrivilege->canEditShippingCompanyUsers();
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        $frm = $this->getShipUserFeeForm($recordId, User::USER_TYPE_SHIPPING_COMPANY);
        $isGlobal = 0;
        
        $data = [];
        if (0 < $recordId) {
            $feeObj = new ShippingCompanyUsersFee($recordId);
            $data = $feeObj->getFeeDataById();

            $fld = $frm->getField('suserfee_user_id');
            if ($data['suserfee_user_id'] > 0) {
                $userObj = new User($data['suserfee_user_id']);
                $user = $userObj->getUserInfo(['credential_username', 'user_name'], false, false, true);
                $fld->options = [$data['suserfee_user_id'] => (!empty($user['user_name']) ?  $user['user_name'] . ' (' . $user['credential_username'] . ')' : $user['credential_username'])];
            } else {
                $fld->options = [0 => Labels::getLabel('FRM_SELLER(GLOBAL)', $this->siteLangId)];
                $isGlobal = 1;
            }
            if ($data === false) {
                LibHelper::exitWithError($this->str_invalid_request, true);
            }
            $frm->fill($data);
        }
        $this->set('userParentId', UserAuthentication::getLoggedUserId());
        $this->set('isGlobal', $isGlobal);
        $this->set('includeTabs', false);
        $this->set('languages', []);
        $this->set('recordId', $recordId);
        $this->set('frm', $frm);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function setup()
    {
        $this->userPrivilege->canEditShippingCompanyUsers();
        $frm = $this->getShipUserFeeForm(0, User::USER_TYPE_SHIPPING_COMPANY);
        $db = FatApp::getDB();
        $post = FatApp::getPostedData();
        $shipUserFeeId = FatApp::getPostedData('suserfee_id', FatUtility::VAR_INT, 0);
        $userParentId = UserAuthentication::getLoggedUserId();

        if (false === $post) {
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }

        unset($post['suserfee_id']);
        $data = $post;
        $data['suserfee_shop_id'] = Shop::getAttributesByUserId($userParentId, 'shop_id');
        $usersParentUserId = User::getAttributesById($post['suserfee_user_id'], 'user_parent');
        if($userParentId != $usersParentUserId) {
            LibHelper::exitWithError(Labels::getLabel("LBL_SHIPPING_USER_NOT_ASSOCIATED_WITH_THIS_ACCOUNT", $this->siteLangId), true);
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

    protected function getShipUserFeeForm($suserfee_id = 0, $userType = 0)
    {
        $suserfee_id = FatUtility::int($suserfee_id);
        $userType = FatUtility::int($userType);

        $frm = new Form('frmShipUserFee', array('id' => 'frmShipUserFee'));
        $frm->addHiddenField('', 'suserfee_id', $suserfee_id);
        $frm->addSelectBox(Labels::getLabel('FRM_SHIPPING_COMPANY_USERS', $this->siteLangId), 'suserfee_user_id', [], '', ['id' => 'suserfee_user_id'], Labels::getLabel('FRM_SELLER', $this->siteLangId))->requirements()->setRequired(true);
        $frm->addRequiredField(Labels::getLabel('FRM_MIN_AMOUNT', $this->siteLangId), 'suserfee_min_amount')->requirements()->setFloatPositive();
        $fld = $frm->addFloatField(Labels::getLabel('FRM_SHIPPING_USER_FEE(%)', $this->siteLangId), 'suserfee_percentage', '');
        $fld->requirements()->setPositive();
        $fld->requirements()->setRange(0, 100);
        
        return $frm;
    }

    public function getSearchForm($fields = [])
    {
        $frm = new Form('frmRecordSearch');
        $fld = $frm->addTextBox(Labels::getLabel('FRM_KEYWORD', $this->siteLangId), 'keyword', '', array('class' => 'search-input'));
        $fld->overrideFldType('search');
        HtmlHelper::addSearchButton($frm);
        return $frm;
    }

    public function deleteRecord($recordId = 0)
    {
        $this->userPrivilege->canEditShippingCompanyUsers();
        $sellerUserId = UserAuthentication::getLoggedUserId();
        $shopId = Shop::getAttributesByUserId($sellerUserId, 'shop_id');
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
        $shipUsersParentId = User::getAttributesById($shipFeeData['suserfee_user_id'], 'user_parent');
        if (0 == $shipFeeData['suserfee_user_id'] && $shopId == $shipFeeData['suserfee_shop_id']) {
            LibHelper::exitWithError(Labels::getLabel('LBL_Invalid_Action._Cannot_Delete_Default_Data', $this->siteLangId), true);
        }
        if($sellerUserId != $shipUsersParentId) {
            LibHelper::exitWithError(Labels::getLabel("LBL_SHIPPING_USER_NOT_ASSOCIATED_WITH_THIS_ACCOUNT", $this->siteLangId), true);
        }

        $shipUserObj = User:: getSearchObject();
        $cnd = $shipUserObj->addCondition('user_is_shipping_company', '=', applicationConstants::YES);
        $cnd->attachCondition('user_parent', '=', $sellerUserId, 'AND');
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
