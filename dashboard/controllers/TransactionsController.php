<?php
class TransactionsController extends SellerBaseController
{
    public function __construct($action)
    {
        parent::__construct($action);
    }

    public function shippingTransactionSearch()
    {
        $this->getListingData();
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    public function getRows()
    {
        $this->getListingData();
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    private function getListingData()
    {
        $userId = FatApp::getPostedData('utxn_user_id', FatUtility::VAR_INT, 0);
        $page = FatApp::getPostedData('page', FatUtility::VAR_INT, 1);
        $pageSize = FatApp::getPostedData('pageSize', FatUtility::VAR_INT, 10);

        $srch = Transactions::getUserTransactionsObj($userId);

        $srch->joinTable(User::DB_TBL, 'LEFT JOIN', 'u.user_id = utxn.utxn_user_id', 'u');
        $srch->joinTable(User::DB_TBL_CRED, 'LEFT JOIN', 'uc.credential_user_id = u.user_id', 'uc');

        $srch->addMultipleFields(array('utxn.*', 'user_name', 'user_updated_on', 'user_id', 'credential_username', 'credential_email'));
        $srch->addOrder('utxn_date', 'DESC');

        $recordCountSrch = clone $srch;
        $srch->doNotCalculateRecords();
        $srch->setPageNumber($page);
        $srch->setPageSize($pageSize);
        $this->set("arrListing", FatApp::getDb()->fetchAll($srch->getResultSet()));

        $post = FatApp::getPostedData();
        $this->setRecordCount($recordCountSrch, $pageSize, $page, $post, true);

        $this->set('postedData', $post);
        $this->set("page", $page);
        $this->set("pageSize", $pageSize);
    }

    public function form()
    {
        $this->userPrivilege->canEditShippingCompanyUsers();
        $userId = FatApp::getPostedData('utxn_user_id', FatUtility::VAR_INT, 0);
        $frm = $this->getForm($userId);
        $this->set('frm', $frm);
        $this->set('includeTabs', false);
        $this->set('userId', $userId);
        $this->set('formTitle', Labels::getLabel('LBL_USER_TRANSACTIONS_SETUP', $this->siteLangId));
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }

    private function getForm($userId = 0)
    {
        $frm = new Form('frmUserTransaction');
        if ($userId == 0) {
            $fld = $frm->addSelectBox(Labels::getLabel('FRM_USER', $this->siteLangId), 'utxn_user_id', [29]);
            $fld->requirements()->setRequired(true);
        } else {
            $frm->addHiddenField('', 'utxn_user_id', $userId);
        }

        $typeArr = Transactions::getCreditDebitTypeArr($this->siteLangId);
        $frm->addSelectBox(Labels::getLabel('FRM_TYPE', $this->siteLangId), 'type', $typeArr, '', [], Labels::getLabel('FRM_Select', $this->siteLangId))->requirements()->setRequired(true);
        $frm->addRequiredField(Labels::getLabel('FRM_AMOUNT', $this->siteLangId). ' [' . commonHelper::getDefaultCurrencySymbol() . ']', 'amount')->requirements()->setFloatPositive();
        $frm->addTextArea(Labels::getLabel('FRM_DESCRIPTION', $this->siteLangId), 'description')->requirements()->setRequired();
        return $frm;
    }
    public function setup()
    {
        $this->userPrivilege->canEditShippingCompanyUsers();
        $frm = $this->getForm();
        $loggedUserId = UserAuthentication::getLoggedUserId();

        $post = $frm->getFormDataFromArray(FatApp::getPostedData());

        if (false === $post) {
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }

        $userId = FatApp::getPostedData('utxn_user_id', FatUtility::VAR_INT, 0);
        if (1 > $userId) {
            LibHelper::exitWithError($this->str_invalid_request_id, true);
        }

        $userObj = new User($userId);
        $user = $userObj->getUserInfo(array('user_parent'), false, false);
        FatApp::getDB()->startTransaction();
        /* [ */
        if (!$user || 0 < $user['user_parent']) {
            $tObj1 = new Transactions();
            $userParentUserId = $user['user_parent'];
            if($loggedUserId != $userParentUserId) {
                LibHelper::exitWithError($this->str_invalid_request, true);
            }
            $userParentWalletBal = User::getUserBalance($userParentUserId);
            $data = array(
                'utxn_user_id' => $userParentUserId,
                'utxn_date' => date('Y-m-d H:i:s'),
                'utxn_comments' => $post['description'].Labels::getLabel('LBL_Note:_Credit/Debit_To_Shipping_Company_User', $this->siteLangId),
                'utxn_status' => Transactions::STATUS_COMPLETED
            );

            if ($post['type'] == Transactions::CREDIT_TYPE) {
                if($userParentWalletBal < $post['amount']) {
                    LibHelper::exitWithError(Labels::getLabel('LBL_Your_Wallet_Balance_Is_Less_Than_Credit_Amount', $this->siteLangId), true);
                }
                $data['utxn_debit'] = $post['amount'];
            }
            
            if ($post['type'] == Transactions::DEBIT_TYPE) {
                $data['utxn_credit'] = $post['amount'];
            }
            if (!$tObj1->addTransaction($data)) {
                FatApp::getDB()->rollbackTransaction();
                LibHelper::exitWithError($tObj1->getError(), true);
            }
            unset($data['utxn_debit'], $data['utxn_credit']);
        }
        /* ] */
        $tObj2 = new Transactions();
        $data = array(
            'utxn_user_id' => $userId,
            'utxn_date' => date('Y-m-d H:i:s'),
            'utxn_comments' => $post['description'],
            'utxn_status' => Transactions::STATUS_COMPLETED
        );

        if ($post['type'] == Transactions::CREDIT_TYPE) {
            $data['utxn_credit'] = $post['amount'];
        }

        if ($post['type'] == Transactions::DEBIT_TYPE) {
            $data['utxn_debit'] = $post['amount'];
        }
        if (!$tObj2->addTransaction($data)) {
            FatApp::getDB()->rollbackTransaction();
            LibHelper::exitWithError($tObj2->getError(), true);
        }
        FatApp::getDB()->commitTransaction();
        /* send email to user[ */
        $emailNotificationObj = new EmailHandler();
        $emailNotificationObj->sendTxnNotification($tObj2->getMainTableRecordId(), $this->siteLangId);
        /* ] */

        $this->set('userId', $userId);
        $this->set('msg', $this->str_setup_successful);
        $this->_template->render(false, false, 'json-success.php');
    }
    
    public function getDescription()
    {
        $recordId = FatApp::getPostedData('recordId', FatUtility::VAR_INT, 0);
        $this->set('description', Transactions::getAttributesById($recordId, 'utxn_comments'));
        $this->set('html', $this->_template->render(false, false, NULL, true));
        $this->_template->render(false, false, 'json-success.php', true, false);
    }
}
