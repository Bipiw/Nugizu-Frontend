<?php

class ShippingCompanyUsersController extends ListingBaseController
{
    protected string $modelClass = 'User';
    protected $pageKey = 'SHIPPING_COMPANY_USERS';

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

    public function index(int $recordId = 0)
    {
        $fields = $this->getFormColumns();
        $frmSearch = $this->getSearchForm($fields);
        $pageData = PageLanguageData::getAttributesByKey($this->pageKey, $this->siteLangId);
        $pageTitle = $pageData['plang_title'] ?? LibHelper::getControllerName(true);
        $this->setModel();
        $this->set('pageData', $pageData);
        $this->set('pageTitle', $pageTitle);
        $actionItemsData = array_merge(HtmlHelper::getDefaultActionItems($fields, $this->modelObj), ['statusButtons' => true, 'performBulkAction' => true]);
        $this->set('actionItemsData', $actionItemsData);
        $this->set('canEdit', $this->objPrivilege->canEditShippingCompanyUsers($this->admin_id, true));
        if (0 < $recordId) {
            $frmSearch->fill(['keyword' => User::getAttributesById($recordId, 'user_name')]);
        }
        $this->set("frmSearch", $frmSearch);
        $this->getListingData($recordId);
        $this->set('keywordPlaceholder', Labels::getLabel('FRM_SEARCH_BY_USERNAME', $this->siteLangId));
        $this->_template->addCss(array('css/select2.min.css', 'css/tagify.min.css'));
        $this->_template->addJs(array('js/select2.js', 'shipping-company-users/page-js/index.js', 'js/tagify.min.js', 'js/tagify.polyfills.min.js'));
        $this->_template->render(true, true, '_partial/listing/index.php');
    }

    public function search()
    {
        $this->getListingData();
        $jsonData = [
            'listingHtml' => $this->_template->render(false, false, 'shipping-company-users/search.php', true),
            'paginationHtml' => $this->_template->render(false, false, '_partial/listing/listing-foot.php', true)
        ];
        LibHelper::exitWithSuccess($jsonData, true);
    }

    private function getListingData(int $recordId = 0)
    {
        $pageSize = applicationConstants::getPageSize(FatApp::getPostedData('pageSize', FatUtility::VAR_INT));
        $data = FatApp::getPostedData();
        $fields = $this->getFormColumns();
        $selectedFlds = FatApp::getPostedData('reportColumns', FatUtility::VAR_STRING, '');
        $selectedFlds = !empty($selectedFlds) ? json_decode($selectedFlds) + $this->getDefaultColumns() : $this->getDefaultColumns();

        $fields = FilterHelper::parseArrayByKeys($fields, $selectedFlds, true);
        $allowedKeysForSorting = $this->excludeKeysForSort(array_keys($fields));
        $sortBy = FatApp::getPostedData('sortBy', FatUtility::VAR_STRING, 'user_id');
        if (!array_key_exists($sortBy, $fields)) {
            $sortBy = 'user_id';
        }
        $sortOrder = applicationConstants::getSortOrder(FatApp::getPostedData('sortOrder', FatUtility::VAR_STRING, applicationConstants::SORT_DESC), applicationConstants::SORT_DESC);

        $searchForm = $this->getSearchForm($fields);

        $page = (empty($data['page']) || $data['page'] <= 0) ? 1 : $data['page'];
        $post = $searchForm->getFormDataFromArray($data);

        $userObj = new User();
        $srch = $userObj->getUserSearchObj();
        $srch->addCondition('u.user_is_shipping_company', '=', applicationConstants::YES);
        $srch->addCondition('u.user_parent', '=', 0); //For admin the id is 0.
        $srch->joinTable(User::DB_TBL_SHIPPING_USR_CONF, 'LEFT JOIN', 'suc_user_id = user_id', 'suc');
        $srch->addFld('suc_online');
        $keyword = FatApp::getPostedData('keyword', null, '');
        if (!empty($keyword)) {
            $srch->addCondition('u.user_name', 'LIKE', '%' . $post['keyword'] . '%')
                ->attachCondition('uc.credential_username', 'LIKE', '%' . $post['keyword'] . '%');
        }

        if (0 < $recordId) {
            $srch->addCondition('u.user_id', '=', $recordId);
        }
        $this->setRecordCount(clone $srch, $pageSize, $page, $post);
        $srch->addOrder($sortBy, $sortOrder);
        $srch->setPageSize($pageSize);
        $srch->setPageNumber($page);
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
        $frm = $this->getUserForm($recordId, User::USER_TYPE_DELIVERY_STAFF);
        $fldCredentialUserName = $frm->getField('credential_username');
        $fldCredentialUserName->requirements()->setRequired(true);
        $fldCredentialUserName->setUnique('tbl_user_credentials', 'credential_username', 'credential_user_id', 'user_id', 'user_id');

        $fldCredentialEmail = $frm->getField('credential_email');
        $fldCredentialEmail->requirements()->setRequired(true);
        $fldCredentialEmail->setUnique('tbl_user_credentials', 'credential_email', 'credential_user_id', 'user_id', 'user_id');

        $fldUserType = $frm->getField('user_type');
        $fldUserType->value = User::USER_TYPE_DELIVERY_STAFF;
        $data = $attachedFiles = [];
        if (0 < $recordId) {
            $userObj = new User($recordId);
            // $sellerId = $userObj->getAttributesById($recordId, 'user_parent');
            $srch = $userObj->getUserSearchObj();
            $srch->addMultipleFields(array('u.*'));
            $srch->doNotCalculateRecords();
            $srch->setPageSize(1);
            $rs = $srch->getResultSet();
            $data = FatApp::getDb()->fetch($rs, 'user_id');
            if ($data === false) {
                LibHelper::exitWithError($this->str_invalid_request, true);
            }
            /* $fldSeller = $frm->getField('user_parent');
            
            if (0 < $sellerId) {
                $userShopName = User::getUserShopName($sellerId, $this->siteLangId);
                $fldSeller->options = [$sellerId => $userShopName['user_name'] . ' (' . $userShopName['shop_name'] . ')'];
            } else {
                $fldSeller->options = [0 => Labels::getLabel('FRM_ADMIN', $this->siteLangId)];
            } */

            if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) {
                $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES);
                $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_DELIVERY_USER);
                $srch->addCondition('dz_record_id', '=', $recordId);
                $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
                $srch->doNotCalculateRecords();
                $srch->doNotLimitRecords();
                $zipCodes = FatApp::getDb()->fetchAll($srch->getResultSet());
                $data['user_dlv_zip_codes'] = json_encode($zipCodes);
            }

            $attachedFiles = $userObj->getShippingUserReqDocuments($this->siteLangId);
            $stateId = $data['user_state_id'];
            $frm->fill($data);
        }
        $this->set('includeTabs', false);
        $this->set('attachedFiles', $attachedFiles);
        $this->set('languages', []);
        $this->set('stateId', $stateId ?? 0);
        $this->set('recordId', $recordId);
        $this->set('frm', $frm);
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function setup()
    {
        $this->objPrivilege->canEditShippingCompanyUsers();
        $frm = $this->getUserForm(0, User::USER_TYPE_DELIVERY_STAFF);

        $post = FatApp::getPostedData();

        $post = $frm->getFormDataFromArray($post, ['user_state_id']);
        if (false === $post) {
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }

        if (false === CommonHelper::validateDob($post['user_dob'], User::MIN_AGE_FOR_DELIVERY_STAFF_REGISTRATION, $errorMsgKey)) {
            $msg = Labels::getLabel($errorMsgKey, $this->siteLangId);
            LibHelper::exitWithError($msg, true);
        }

        $post['files'] = [];
        if (
            isset($_FILES['user_documents_upload'])
            && ((isset($_FILES['user_documents_upload']['name']) && count(array_filter($_FILES['user_documents_upload']['name'])) > 0))
        ) {
            $totalFileSize = array_sum($_FILES['user_documents_upload']['size']);
            $maxUploadLimit = CommonHelper::getMaxfileUploadSize();
            if ($totalFileSize > $maxUploadLimit) {
                $msg = CommonHelper::replaceStringData(
                    Labels::getLabel('ERR_File_size_exceed_than_limit_{sizelimit}', $this->siteLangId),
                    [
                        '{sizelimit}' => Common::formatSizeUnits($maxUploadLimit)
                    ]
                );
                FatUtility::dieJsonError($msg);
            }

            $post['files'] = $_FILES;
        }

        $post['user_is_shipping_company'] = 1;
        $post['user_is_supplier'] = 0;
        $post['user_is_buyer'] = 0;
        $post['user_is_advertiser'] = 0;
        $post['user_is_affiliate'] = 0;
        $post['user_preferred_dashboard'] = User::USER_DELIVERY_STAFF_DASHBOARD;
        $post['user_registered_initially_for'] = User::USER_TYPE_DELIVERY_STAFF;
        // $post['user_parent'] = FatApp::getPostedData('user_parent', FatUtility::VAR_INT, 0);
        $post['user_state_id'] = FatApp::getPostedData('user_state_id', FatUtility::VAR_INT, 0);
        $user_id = FatApp::getPostedData('user_id', FatUtility::VAR_INT, 0);

        $userZipCodes = ''; /* Add zip codes if new user.*/
        if (1 > $user_id) {
            $userZipCodes = FatApp::getPostedData('user_dlv_zip_codes', FatUtility::VAR_STRING, '');
        }

        $userObj = new User($user_id);
        $userObj->assignValues($post);
        FatApp::getDB()->startTransaction();
        if (!$userObj->save()) {
            FatApp::getDB()->rollbackTransaction();
            LibHelper::exitWithError($userObj->getError(), true);
        }

        $user_id = $userObj->getMainTableRecordId();
        if ($post['user_id'] <= 0) {
            $post['user_password'] = CommonHelper::getRandomPassword(10);
            if (!$userObj->setLoginCredentials($post['credential_username'], $post['credential_email'], $post['user_password'], 1, 1)) {
                FatApp::getDB()->rollbackTransaction();
                LibHelper::exitWithError(Labels::getLabel("ERR_LOGIN_CREDENTIALS_COULD_NOT_BE_SET", $this->siteLangId), true);
            }
        }

        if (count($post['files']) > 0) {
            if ($userObj->uploadDocuments($user_id, $post['files']) === false) {
                FatApp::getDB()->rollbackTransaction();
                LibHelper::exitWithError($userObj->getError(), true);
            }
        }

        if (!empty($userZipCodes) && 0 < $user_id) {
            $userZipCodes = json_decode($userZipCodes, true);
            foreach ($userZipCodes as $zipCode) {
                $linkData = array(
                    'dz_zip_code' => $zipCode['value'],
                    'dz_record_type' => Address::DLV_ZIP_CODE_FOR_DELIVERY_USER,
                    'dz_record_id' => $user_id
                );
                $db = FatApp::getDb();
                if (!$db->insertFromArray(Address::DB_TBL_DELIVERY_ZIP_CODES, $linkData, false, [], $linkData)) {
                    LibHelper::exitWithError($db->getError(), true);
                }
            }
        }

        FatApp::getDB()->commitTransaction();
        $this->set('msg', Labels::getLabel("MSG_SETUP_SUCCESSFUL", $this->siteLangId));
        $this->set('userId', $user_id);
        $this->_template->render(false, false, 'json-success.php');
    }

    public function downloadAttachment($afileId)
    {
        $this->objPrivilege->canEditShippingCompanyUsers();

        $afileId = FatUtility::int($afileId);

        if (1 > $afileId) {
            LibHelper::exitWithError(Labels::getLabel('LBL_INVALID_REQUEST', $this->siteLangId), true);
        }

        $file = AttachedFile::getAttributesById($afileId);

        if (false == $file) {
            LibHelper::exitWithError(Labels::getLabel('LBL_INVALID_REQUEST', $this->siteLangId), true);
        }

        $image_name = isset($file['afile_physical_path']) ? $file['afile_physical_path'] : '';
        AttachedFile::downloadAttachment($image_name, $file['afile_name']);
    }

    public function removeAttachment($afileId)
    {
        $this->objPrivilege->canEditShippingCompanyUsers();

        $afileId = FatUtility::int($afileId);

        if (1 > $afileId) {
            LibHelper::exitWithError(Labels::getLabel('LBL_INVALID_REQUEST', $this->siteLangId), true);
        }

        $file = AttachedFile::getAttributesById($afileId, ['afile_id', 'afile_physical_path']);

        if (!$file) {
            LibHelper::exitWithError(Labels::getLabel('LBL_INVALID_REQUEST', $this->siteLangId), true);
        }

        $db = FatApp::getDb();
        $where = [
            'smt' => 'afile_id = ?',
            'vals' => [$afileId]
        ];
        if (!$db->deleteRecords(AttachedFile::DB_TBL, $where)) {
            $this->error = $db->getError();
            return false;
        }

        $path = CONF_UPLOADS_PATH;
        if (file_exists($path . $file['afile_physical_path'])) {
            unlink($path . $file['afile_physical_path']);
        }

        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_File_Removed_Successfully', $this->siteLangId));
    }

    public function updateStatus()
    {
        $this->checkEditPrivilege();
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        if (0 == $recordId) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }
        $status = FatApp::getPostedData('status', FatUtility::VAR_INT, 0);
        if (!in_array($status, [applicationConstants::ACTIVE, applicationConstants::INACTIVE])) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }

        $this->updateUserStatus($recordId, $status);
        $this->set('msg', Labels::getLabel('MSG_STATUS_UPDATED', $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    public function toggleBulkStatuses()
    {
        $this->checkEditPrivilege();
        $status = FatApp::getPostedData('status', FatUtility::VAR_INT, -1);
        $recordsArr = FatUtility::int(FatApp::getPostedData('record_ids'));
        if (empty($recordsArr) || -1 == $status) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }

        foreach ($recordsArr as $userId) {
            if (1 > $userId) {
                continue;
            }
            $this->updateUserStatus($userId, $status);
        }
        Product::updateMinPrices();
        $this->set('msg', Labels::getLabel('MSG_STATUS_UPDATED', $this->siteLangId));
        $this->_template->render(false, false, 'json-success.php');
    }

    private function updateUserStatus($userId, $status)
    {
        $status = FatUtility::int($status);
        $userId = FatUtility::int($userId);
        if (1 > $userId || -1 == $status) {
            LibHelper::exitWithError($this->str_invalid_request, true);
        }
        $userObj = new User($userId);
        if (!$userObj->activateAccount($status)) {
            LibHelper::exitWithError($userObj->getError(), true);
        }
    }

    protected function getUserForm($user_id = 0, $userType = 0)
    {
        $user_id = FatUtility::int($user_id);
        $userType = FatUtility::int($userType);

        $frm = new Form('frmUser', array('id' => 'frmUser'));
        $frm->addHiddenField('', 'user_id', $user_id);
        $frm->addHiddenField('', 'user_type');
        $fld1 = $frm->addTextBox(Labels::getLabel('FRM_USERNAME', $this->siteLangId), 'credential_username', '');
        $fld1->setUnique('tbl_user_credentials', 'credential_username', 'credential_user_id', 'user_id', 'user_id');
        $frm->addRequiredField(Labels::getLabel('FRM_CUSTOMER_NAME', $this->siteLangId), 'user_name');


        // $frm->addSelectBox(Labels::getLabel('FRM_SELLER', $this->siteLangId), 'user_parent', [], '', ['id' => 'user_parent'], Labels::getLabel('FRM_ADMIN', $this->siteLangId));
        $frm->addHiddenField('', 'user_phone_dcode');

        $phnFld = $frm->addTextBox(Labels::getLabel('FRM_PHONE', $this->siteLangId), 'user_phone', '', array('class' => 'phoneJs ltr-right', 'placeholder' => ValidateElement::PHONE_NO_FORMAT, 'maxlength' => ValidateElement::PHONE_NO_LENGTH));
        $phnFld->requirements()->setRegularExpressionToValidate(ValidateElement::PHONE_REGEX);
        $phnFld->requirements()->setCustomErrorMessage(Labels::getLabel('FRM_PLEASE_ENTER_VALID_PHONE_NUMBER.', $this->siteLangId));
        $frm->addDateField(Labels::getLabel('FRM_DATE_OF_BIRTH', $this->siteLangId), 'user_dob', '', array('placeholder' => Labels::getLabel('FRM_DATE_OF_BIRTH', $this->siteLangId), 'readonly' => 'readonly', 'class' => 'field--calender'));

        $fld2 = $frm->addEmailField(Labels::getLabel('FRM_EMAIL', $this->siteLangId), 'credential_email', '');
        $fld2->setUnique('tbl_user_credentials', 'credential_email', 'credential_user_id', 'user_id', 'user_id');

        $frm->addRequiredField(Labels::getLabel('FRM_ADDRESS_LINE1', $this->siteLangId), 'user_address1', '', ['class' => 'addrLine1Js']);

        $countryObj = new Countries();
        $countriesArr = $countryObj->getCountriesAssocArr($this->siteLangId);
        $fld = $frm->addSelectBox(Labels::getLabel('FRM_COUNTRY', $this->siteLangId), 'user_country_id', $countriesArr, FatApp::getConfig('CONF_COUNTRY', FatUtility::VAR_INT, 223), array('class' => 'addrCountryJs'), Labels::getLabel('FRM_SELECT', $this->siteLangId));
        $fld->requirement->setRequired(true);

        $frm->addSelectBox(Labels::getLabel('FRM_STATE', $this->siteLangId), 'user_state_id', array(), '', ['class' => 'addrStateJs'], Labels::getLabel('FRM_SELECT', $this->siteLangId))->requirement->setRequired(true);
        $frm->addTextBox(Labels::getLabel('FRM_CITY', $this->siteLangId), 'user_city', '', ['class' => 'addrCityJs']);
        $frm->addRequiredField(Labels::getLabel('FRM_POSTALCODE', $this->siteLangId), 'user_zip', '', ['class' => 'addrPostCodeJs']);

        switch ($userType) {
            case User::USER_TYPE_DELIVERY_STAFF:
                $frm->addTextBox(Labels::getLabel('FRM_TRACKING_SITE_URL', $this->siteLangId), 'user_order_tracking_url');
                break;
        }

        $fld = $frm->addFileUpload(Labels::getLabel('FRM_UPLOAD_FILE', $this->siteLangId), 'user_documents_upload[]');
        $fld->requirements()->setRequired(false);

        if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0) && Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) {
            $frm->addTextBox(Labels::getLabel('LBL_DELIVERY_ZIP_CODES', $this->siteLangId), 'user_dlv_zip_codes');
        }

        $frm->addHiddenField('', 'user_delivery_lat', '', ['id' => 'lat']);
        $frm->addHiddenField('', 'user_delivery_lng', '', ['id' => 'lng']);
        return $frm;
    }

    public function getSearchForm($fields = [])
    {
        $frm = new Form('frmRecordSearch');
        $frm->setFormTagAttribute('class', 'actionButtonsJs');
        $fld = $frm->addTextBox(Labels::getLabel('FRM_KEYWORD', $this->siteLangId), 'keyword', '', array('class' => 'search-input'));
        $fld->overrideFldType('search');
        if (!empty($fields)) {
            $this->addSortingElements($frm, 'user_id', applicationConstants::SORT_DESC);
        }
        HtmlHelper::addSearchButton($frm);
        HtmlHelper::addClearButton($frm);
        return $frm;
    }

    public function bindZipCode()
    {
        $zipCode = FatApp::getPostedData('zip_code', FatUtility::VAR_STRING, '');
        $userId = FatApp::getPostedData('shipping_user_id', FatUtility::VAR_INT, 0);
        if (empty($zipCode) || empty($userId)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_INVALID_ZIP_CODE_OR_DELIVERY_USER", $this->siteLangId), true);
        }

        $linkData = array(
            'dz_zip_code' => $zipCode,
            'dz_record_type' => Address::DLV_ZIP_CODE_FOR_DELIVERY_USER,
            'dz_record_id' => $userId
        );
        $db = FatApp::getDb();
        if (!$db->insertFromArray(Address::DB_TBL_DELIVERY_ZIP_CODES, $linkData, false, [], $linkData)) {
            LibHelper::exitWithError($db->getError(), true);
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
    }

    public function autoCompleteZip()
    {
        $keyword = FatApp::getPostedData('keyword', FatUtility::VAR_STRING, '');
        $srch = new SearchBase(Address::DB_TBL_DELIVERY_ZIP_CODES, 'dz');
        $srch->doNotLimitRecords();
        $srch->doNotCalculateRecords();
        if (!empty($keyword)) {
            $srch->addCondition('dz_zip_code', 'LIKE', '%' . $keyword . '%');
        }
        $srch->addCondition('dz_record_type', '=', Address::DLV_ZIP_CODE_FOR_SHOP);
        $srch->addMultipleFields(['dz_id as id', 'dz_zip_code as value']);
        $srch->addGroupBy('dz_zip_code');
        $records = FatApp::getDb()->fetchAll($srch->getResultSet());
        die(FatUtility::convertToJson($records));
    }

    public function removeZipCode()
    {
        $zipCode = FatApp::getPostedData('zip_code', FatUtility::VAR_STRING, '');
        $userId = FatApp::getPostedData('shipping_user_id', FatUtility::VAR_INT, 0);
        if (empty($zipCode) || empty($userId)) {
            LibHelper::exitWithError(Labels::getLabel("ERR_INVALID_ZIP_CODE_OR_DELIVERY_USER", $this->siteLangId), true);
        }
        $db = FatApp::getDb();
        if (!$db->deleteRecords(
            Address::DB_TBL_DELIVERY_ZIP_CODES,
            [
                'smt' => 'dz_zip_code = ? AND dz_record_type = ? AND dz_record_id = ?',
                'vals' => [$zipCode, Address::DLV_ZIP_CODE_FOR_DELIVERY_USER, $userId]
            ]
        )) {
            LibHelper::exitWithError($db->getError(), true);
        }

        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_SUCCESS', $this->siteLangId));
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
            'credential_username' => Labels::getLabel('LBL_USERNAME', $this->siteLangId),
            // 'user_name' => Labels::getLabel('LBL_NAME', $this->siteLangId),
            'credential_active' => Labels::getLabel('LBL_ACCOUNT_STATUS', $this->siteLangId),
            'suc_online' => Labels::getLabel('LBL_CURRENTLY_ONLINE', $this->siteLangId),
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
            'credential_username',
            // 'user_name',
            'credential_active',
            'suc_online',
            'action',
        ];
    }

    private function excludeKeysForSort($fields = []): array
    {
        return array_diff($fields, Common::excludeKeysForSort());
    }
}
