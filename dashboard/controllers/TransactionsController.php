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
}
