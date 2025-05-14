<?php

class StripeConnectController extends PaymentMethodBaseController
{
    public const KEY_NAME = 'StripeConnect';
    private $stripeConnect;

    /**
     * __construct
     *
     * @param  mixed $action
     * @return void
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        $this->init();
    }

    /**
     * init
     *
     * @return void
     */
    public function init()
    {
        $error = '';
        $this->stripeConnect = LibHelper::callPlugin(self::KEY_NAME, [$this->siteLangId], $error, $this->siteLangId);
        if (false === $this->stripeConnect) {
            FatUtility::dieJsonError($error);
        }

        if (1 > $this->userParentId) {
            $msg = Labels::getLabel('MSG_INVALID_USER', $this->siteLangId);
            FatUtility::dieJsonError($msg);
        }

        if (false === User::isSeller()) {
            $msg = Labels::getLabel('MSG_LOGGED_USED_MUST_BE_SELLER_TYPE', $this->siteLangId);
            FatUtility::dieJsonError($msg);
        }

        if (false === $this->stripeConnect->init($this->userParentId, true)) {
            $this->setError();
        }

        if (!empty($this->stripeConnect->getError())) {
            $this->setError();
        }
    }

    /**
     * setError
     *
     * @param  mixed $msg
     * @return void
     */
    private function setError(string $msg = "")
    {
        $msg = !empty($msg) ? $msg : $this->stripeConnect->getError();
        LibHelper::exitWithError($msg, true);
    }

    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        $accountId = $this->stripeConnect->getAccountId();
        if (!empty($accountId)) {
            if (true === $this->stripeConnect->isUserAccountRejected()) {
                $this->setError();
            }
        }
        $stripeUserData = [];
        if (!empty($accountId)) {
            if (false === $this->stripeConnect->loadRemoteUserInfo()) {
                $this->setError();
            }
            $stripeUserData = $this->stripeConnect->getResponse()->toArray();
        }

        /* This will return url only for ExpressAccount connected to admin account. */
        $this->stripeConnect->createLoginLink();

        /* Check if user account has errors. */
        $this->stripeConnect->checkUserAccountIsIncomplete();

        $accountEnv = $this->stripeConnect->getAccountEnv($this->userParentId, $accountId);
        $this->set('accountEnv', $accountEnv);
        $this->set('isSubUser', (0 < (int) $this->userInfo['user_parent']));
        $this->set('userAccountErrors', $this->stripeConnect->getError());
        $this->set('loginUrl', $this->stripeConnect->getLoginUrl());
        $this->set('accountId', $accountId);
        $this->set('userAccountIsValid', $this->stripeConnect->userAccountIsValid());
        $this->set('keyName', self::KEY_NAME);
        $this->set('pluginName', $this->getPluginData()['plugin_name']);
        $this->set('stripeAccountType', $this->stripeConnect->getAccountType());
        $this->set('stripeUserData', $stripeUserData);
        $json['status'] = 1;
        $json['html'] = $this->_template->render(false, false, 'stripe-connect/index.php', true, false);
        FatUtility::dieJsonSuccess($json);
    }

    /**
     * register
     *
     * @return void
     */
    public function register()
    {
        if (false === $this->stripeConnect->register()) {
            $this->setError();
        }
        $msg = Labels::getLabel('MSG_SETUP_SUCCESSFULLY', $this->siteLangId);
        FatUtility::dieJsonSuccess($msg);
    }

    /**
     * completeAccount()
     *
     * @return void
     */
    public function completeAccount()
    {
        if (false === $this->stripeConnect->requestAccountLinks()) {
            $this->setError();
        }
        $resp = $this->stripeConnect->getResponse()->toArray();
        $json = [
            'msg' => Labels::getLabel('MSG_REDIRECTING...', $this->siteLangId),
            'link' => $resp['url']
        ];
        FatUtility::dieJsonSuccess($json);
    }

    /**
     * deleteAccount
     *
     * @return void
     */
    public function deleteAccount()
    {
        if (false === $this->stripeConnect->deleteAccount()) {
            $this->setError();
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('MSG_DELETED_SUCCESSFULLY', $this->siteLangId));
    }

    /**
     * getMerchantCategory
     *
     * @return void
     */
    public function getMerchantCategory()
    {
        $data = $this->stripeConnect->getMerchantCategory();
        CommonHelper::jsonEncodeUnicode($data, true);
    }

    /**
     * unlinkAccount
     *
     * @return void
     */
    public function unlinkAccount()
    {
        if (false === $this->stripeConnect->unlinkAccount()) {
            $this->setError();
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('MSG_UNLINKED_SUCCESSFULLY', $this->siteLangId));
    }
}
