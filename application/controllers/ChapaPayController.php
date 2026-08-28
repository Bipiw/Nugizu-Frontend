<?php
class ChapaPayController extends PaymentController
{
    public const KEY_NAME = "Chapa";
    private $error = false;
    private $paymentUrl = '';
    private $paymentAmount = 0;
    private $orderInfo = [];
	
	public const INIT_URL = "https://api.chapa.co/v1/transaction/initialize";
    public const VERIFY_URL = "https://api.chapa.co/v1/transaction/verify/";

    /**
     * __construct
     *
     * @param  string $action
     * @return void
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        $this->init();
    }

    /**
     * allowedCurrenciesArr
     *
     * @return array
     */
    protected function allowedCurrenciesArr(): array
    {
        return ["ETB", "USD"];
    }

    /**
     * init
     *
     * @return void
     */
    private function init(): void
    {
        if (false === $this->plugin->validateSettings($this->siteLangId)) {
            $this->setErrorAndRedirect($this->plugin->getError(), FatUtility::isAjaxCall());
        }
        $this->settings = $this->plugin->getSettings();
    }

    public function charge($orderId)
    {
        if ($orderId == '') {
            $msg = Labels::getLabel('ERR_INVALID_ACCESS', $this->siteLangId);
            $this->setErrorAndRedirect($msg, FatUtility::isAjaxCall());
        }

        $orderPaymentObj = new OrderPayment($orderId, $this->siteLangId);
        $paymentAmount = $orderPaymentObj->getOrderPaymentGatewayAmount();
        $orderInfo = $orderPaymentObj->getOrderPrimaryinfo();

        if (!empty($orderInfo) && $orderInfo["order_payment_status"] != Orders::ORDER_PAYMENT_PENDING) {
            $msg = Labels::getLabel('ERR_INVALID_ORDER_PAID_CANCELLED', $this->siteLangId);
            $this->setErrorAndRedirect($msg, FatUtility::isAjaxCall());
        }
		
		if($orderInfo["order_payment_url"] == '') {
			$initPaymentUrl = $this->initPaymentUrl($orderInfo, $paymentAmount);
			$checkoutUrl = $initPaymentUrl['data']['checkout_url'];
			FatApp::getDb()->updateFromArray(Orders::DB_TBL, array('order_payment_url' => $checkoutUrl), array('smt' => 'order_id = ?', 'vals' => array($orderInfo["id"])));
		} else {
			$checkoutUrl = $orderInfo["order_payment_url"];
		}

        $this->set('checkoutUrl', $checkoutUrl);
        $this->set('siteLangId', $this->siteLangId);
	
        if (FatUtility::isAjaxCall()) {
            $json['html'] = $this->_template->render(false, false, 'chapa-pay/charge-ajax.php', true, false);
            FatUtility::dieJsonSuccess($json);
        }

        $this->_template->render(true, false);
    }
	
	private function initPaymentUrl($order, $paymentAmount)
	{
		$params = [
			'first_name' => $order['customer_name'],
			'last_name' => $order['customer_name'],
			'tx_ref' => (string)$order['id'],
            'email' => $order['customer_email'],
            'amount' => $paymentAmount,
            'currency' => $order['order_currency_code'],
            'meta' => ['hide_receipt' => true],
            'callback_url' => CommonHelper::generateFullUrl('ChapaPay', 'callback', [$order['id']]),
			'return_url' => CommonHelper::generateFullUrl('Custom', 'paymentSuccess', [$order['order_number']]),
		];
		$headers = [
            "Authorization: Bearer " . $this->settings['privateKey'],
            "Cache-Control: no-cache", 'Content-type: application/json'
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, static::INIT_URL);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        $curlResult = curl_exec($ch);
		if (curl_errno($ch)) {
            $this->error = 'Error:' . curl_error($ch);
            return false;
        }
        curl_close($ch);
		//var_dump($curlResult);
        $result = json_decode($curlResult, 1);
		if ($result['status'] != "success") {
		    $this->error = 'Error: '.Labels::getLabel('ERR_INVALID_REQUEST', $this->siteLangId);
            return false;
        }
		return $result;
	}
	
	private function getPaymentForm(string $orderId, bool $processRequest = false): object
    {
        $actionUrl = UrlHelper::generateUrl('ChapaPay', 'charge', array($orderId));
		$frm = new Form('frmPaymentForm', array('id' => 'frmPaymentForm', 'action' => $actionUrl, 'class' => "form form--normal"));
		if (false === $processRequest) {
			$frm->addHiddenField('', 'orderId');
			$frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Pay_Now', $this->siteLangId));
		}

        return $frm;
    }
	
	public function callback($refId)
    {
		$rs = '';
        CommonHelper::writeFile('chapa-response.txt', json_encode($refId), $rs);//exit;
		//$refId = $post['trxref'] ?? '';
		//$refId = '193';
		
		$orderPaymentObj = new OrderPayment($refId, $this->siteLangId);
        if (!empty($refId)) {
			if (!$res = $this->validateResponse($refId)) {
				//SystemLog::transaction(json_encode($post), self::KEY_NAME . "-" . $refId);
				$msg = Labels::getLabel("ERR_Unable_to_validate_response", $this->siteLangId);
				$orderPaymentObj->addOrderPaymentComments($msg);
			}
			
			/* Verify Transaction Status */
			if ('success' != $res['status']) {
				SystemLog::transaction(json_encode($post), self::KEY_NAME . "-" . $refId);
				$msg = Labels::getLabel("ERR_PAYMENT_FAILED", $this->siteLangId);
				$orderPaymentObj->addOrderPaymentComments($msg);
			} else {
				$orderPaymentObj->addOrderPayment(self::KEY_NAME, $res['data']['reference'], $res['data']['amount'], Labels::getLabel("MSG_RECEIVED_PAYMENT", $this->siteLangId), json_encode($res));
			}

        }
		return true;
    }
	
	private function validateResponse(string $refId)
    {
        $headers = [
            "Authorization: Bearer " . $this->settings['privateKey'],
            "Content-Type: application/json", "cache-control: no-cache"
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, static::VERIFY_URL . rawurlencode($refId));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $curlResult = curl_exec($ch);
        if (curl_errno($ch)) {
            $this->error = 'Error:' . curl_error($ch);
            return false;
        }
        curl_close($ch);
        $result = json_decode($curlResult, 1);
        if ($result['status'] != true) {
            $this->error = $result['message'];
            return false;
        }
        return $result;
    }
}