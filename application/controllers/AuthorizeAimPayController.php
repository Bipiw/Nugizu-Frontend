<?php

require CONF_INSTALLATION_PATH . 'library/payment-plugins/AuthorizeNet/autoload.php';

use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

// define("AUTHORIZENET_LOG_FILE", "phplog");

class AuthorizeAimPayController extends PaymentController
{
    public const SANDBOX_URL = "https://test.authorize.net/payment/payment";
    public const PRODUCTION_URL = "https://accept.authorize.net/payment/payment";

    public const VERSION = "2.0.0";
    public const KEY_NAME = 'AuthorizeAim';

    public function __construct($action)
    {
        parent::__construct($action);
        $this->init();
    }

    protected function allowedCurrenciesArr()
    {
        return [
            'AUD',
            'BRL',
            'CAD',
            'CHF',
            'CNY',
            'DKK',
            'EUR',
            'GBP',
            'HKD',
            'INR',
            'JPY',
            'MXN',
            'NOK',
            'NZD',
            'PLN',
            'SEK',
            'SGD',
            'USD'
        ];
    }

    private function init(): void
    {
        if (false === $this->plugin->validateSettings($this->siteLangId)) {
            $this->setErrorAndRedirect($this->plugin->getError());
        }

        $this->settings = $this->plugin->getSettings();
    }

    public function charge($orderId)
    {
        if (empty($orderId)) {
            FatUtility::exitWithErrorCode(404);
        }

        $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
        $amount = $orderPaymentObj->getOrderPaymentGatewayAmount();
        $orderInfo = $orderPaymentObj->getOrderPrimaryinfo();
        $paymentAmount = $orderPaymentObj->getOrderPaymentGatewayAmount();

        if ($amount <= 0 || !$orderInfo['id']) {
            FatUtility::exitWithErrorCode(404);
        }

        try {
            $token = $this->generateHostedToken($orderId, $amount, $orderInfo);
            $this->set('token', $token);
            $this->set('langId', $this->siteLangId);
            $this->set('orderInfo', $orderInfo);
            $this->set('exculdeMainHeaderDiv', true);
            $this->set('paymentAmount', $paymentAmount);

            if (FatUtility::isAjaxCall()) {
                $json['html'] = $this->_template->render(false, false, 'authorize-aim-pay/charge-ajax.php', true, false);
                FatUtility::dieJsonSuccess($json);
            }
            $this->_template->render(true, false);
        } catch (Exception $e) {
            $this->setErrorAndRedirect($e->getMessage());
        }
    }

    private function generateHostedToken($orderId, $amount, $orderInfo)
    {
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->settings['login_id']);
        $merchantAuthentication->setTransactionKey($this->settings['transaction_key']);

        $transactionRequest = new AnetAPI\TransactionRequestType();
        $transactionRequest->setTransactionType("authCaptureTransaction");
        $transactionRequest->setAmount(number_format($amount, 2, '.', ''));

        // 1. Add Customer Details
        $customerData = new AnetAPI\CustomerDataType();
        $customerData->setEmail($orderInfo['customer_email']);
        $transactionRequest->setCustomer($customerData);

        // 2. Add Billing Address (Recommended for Fraud Prevention)
        $billTo = new AnetAPI\CustomerAddressType();
        $billTo->setFirstName($orderInfo['customer_name']);
        $billTo->setAddress($orderInfo['customer_billing_address_1']);
        $billTo->setCity($orderInfo['customer_billing_city']);
        $billTo->setZip($orderInfo['customer_billing_postcode']);
        $billTo->setState($orderInfo['customer_billing_state']);
        $billTo->setCountry($orderInfo['customer_billing_country']);
        $transactionRequest->setBillTo($billTo);


        $order = new AnetAPI\OrderType();
        $order->setInvoiceNumber(invoiceNumber: $orderInfo['order_number']);
        $order->setDescription("Order #" . $orderInfo['order_number']);
        $transactionRequest->setOrder($order);

        $setting1 = new AnetAPI\SettingType();
        $setting1->setSettingName("hostedPaymentReturnOptions");
        $setting1->setSettingValue(json_encode([
            "showReceipt" => false,
            "url" => UrlHelper::generateFullUrl('AuthorizeAimPay', 'response', [$orderId]),
            "urlText" => Labels::getLabel('LBL_BACK_TO_SITE', $this->siteLangId),
            "cancelUrl" => CommonHelper::getPaymentCancelPageUrl(),
            "cancelUrlText" => Labels::getLabel('LBL_RETURN_TO_CART', $this->siteLangId),
        ]));

        $setting2 = new AnetAPI\SettingType();
        $setting2->setSettingName("hostedPaymentReturnOptions");

        $request = new AnetAPI\GetHostedPaymentPageRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setTransactionRequest($transactionRequest);
        $request->setHostedPaymentSettings([$setting1]);

        $env = FatApp::getConfig('CONF_TRANSACTION_MODE', FatUtility::VAR_BOOLEAN, false)
            ? \net\authorize\api\constants\ANetEnvironment::PRODUCTION
            : \net\authorize\api\constants\ANetEnvironment::SANDBOX;

        $controller = new AnetController\GetHostedPaymentPageController($request);
        $response = $controller->executeWithApiResponse($env);

        if ($response != null && $response->getMessages()->getResultCode() == "Ok") {
            return $response->getToken();
        } else {
            throw new Exception("Authorize.Net Token Error: " . $response->getMessages()->getMessage()[0]->getText());
        }
    }

    public function response($orderId)
    {
        sleep(3);
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->settings['login_id']);
        $merchantAuthentication->setTransactionKey($this->settings['transaction_key']);

        $request = new AnetAPI\GetUnsettledTransactionListRequest();
        $request->setMerchantAuthentication($merchantAuthentication);

        $controller = new AnetController\GetUnsettledTransactionListController($request);
        $env = FatApp::getConfig('CONF_TRANSACTION_MODE', FatUtility::VAR_BOOLEAN, false)
            ? \net\authorize\api\constants\ANetEnvironment::PRODUCTION
            : \net\authorize\api\constants\ANetEnvironment::SANDBOX;

        $response = $controller->executeWithApiResponse($env);

        if ($response != null && $response->getMessages()->getResultCode() == "Ok") {
            foreach ($response->getTransactions() as $transaction) {

                $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
                $orderDetail = $orderPaymentObj->getOrderPrimaryinfo();
                if (!$orderDetail) {
                    FatApp::redirectUser(CommonHelper::getPaymentFailurePageUrl());
                    exit;
                }
                if ($orderDetail['order_payment_status'] == Orders::ORDER_PAYMENT_PAID) {
                    FatApp::redirectUser(UrlHelper::generateUrl('custom', 'paymentSuccess', [$orderPaymentObj->getOrderNo()]));
                    exit;
                }
                if ($transaction->getInvoiceNumber() == $orderPaymentObj->getOrderNo()) {
                    $status = $transaction->getTransactionStatus();
                    if ($status == 'capturedPendingSettlement' || $status == 'settledSuccessfully') {
                        $orderPaymentObj->addOrderPayment(
                            $this->settings['plugin_code'],
                            $transaction->getTransId(),
                            $transaction->getSettleAmount(),
                            "Verified via API",
                            json_encode($response)
                        );
                        FatApp::redirectUser(UrlHelper::generateUrl('custom', 'paymentSuccess', [$orderPaymentObj->getOrderNo()]));
                        exit;
                    }
                }
            }
        }

        FatApp::redirectUser(CommonHelper::getPaymentFailurePageUrl());
    }

    public function webhook()
    {
        $payload = file_get_contents('php://input');
        $headers = getallheaders();
        $signatureKey = $this->settings['signature_key'];
        $anetSignature = $headers['X-Anet-Signature'] ?? '';
        SystemLog::plugin('webhook_call', 'call recieved', 'authorizeaim', SystemLog::TYPE_INFO);
        $data = json_decode($payload, true);

        $expectedSignature = 'sha512=' . strtoupper(hash_hmac('sha512', $payload, $signatureKey));
        if (strtoupper($anetSignature) !== strtoupper($expectedSignature)) {
            SystemLog::plugin('signatureCheck', 'faled', 'authorizeaim', SystemLog::TYPE_ERROR);
            http_response_code(401);
            exit();
        }

        $eventType = $data['eventType'];

        $transactionId = $data['payload']['id'];

        if ($eventType == 'net.authorize.payment.authcapture.created') {

            $transactionDetails = $this->getTransactionDetails($transactionId);

            if ($transactionDetails) {
                $orderNo = $transactionDetails->getInvoiceNumber();
                $amount = $transactionDetails->getAuthAmount();

                $orderDetail = Orders::getOrderByOrderNo($orderNo);
                if (!$orderDetail) {
                    exit();
                }
                if ($orderDetail['order_payment_status'] == Orders::ORDER_PAYMENT_PAID) {
                    exit();
                }
                $orderId = $orderDetail['order_id'];
                $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);

                $orderPaymentObj->addOrderPayment(
                    $this->settings['plugin_code'],
                    $transactionId,
                    $amount,
                    "Verified via Webhook",
                    $payload
                );
            }
        }

        http_response_code(200);
    }

    private function getTransactionDetails($transactionId)
    {
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($this->settings['login_id']);
        $merchantAuthentication->setTransactionKey($this->settings['transaction_key']);

        $request = new AnetAPI\GetTransactionDetailsRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setTransId($transactionId);

        $controller = new AnetController\GetTransactionDetailsController($request);

        $env = FatApp::getConfig('CONF_TRANSACTION_MODE', FatUtility::VAR_BOOLEAN, false)
            ? \net\authorize\api\constants\ANetEnvironment::PRODUCTION
            : \net\authorize\api\constants\ANetEnvironment::SANDBOX;

        $response = $controller->executeWithApiResponse($env);

        if ($response != null && $response->getMessages()->getResultCode() == "Ok") {
            return $response->getTransaction();
        } else {
            $errorMessages = $response->getMessages()->getMessage();
             SystemLog::plugin('webhook_data_transaction', $errorMessages[0]->getText(), 'authorizeaim', SystemLog::TYPE_ERROR);
            return null;
        }
    }
}
