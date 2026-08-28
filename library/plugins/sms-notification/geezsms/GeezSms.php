<?php

class GeezSms extends SmsNotificationBase
{
    public const KEY_NAME = __CLASS__;
    
    public $requiredKeys = [
        'auth_token'
    ];

    public function __construct($langId)
    {
        $this->langId = FatUtility::int($langId);
        if (1 > $this->langId) {
            $this->langId = CommonHelper::getLangId();
        }
    }
    
    public function send($to, $body)
    {    

        if (false == $this->validateSettings($this->langId)) {
            return [
                'status' => false,
                'msg' => $this->error
            ];
        }

        if (empty($to) || empty($body)) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_INVALID_REQUEST', $this->langId)
            ];
        }

        try {
			$curl = curl_init();

			curl_setopt_array($curl, [
				CURLOPT_URL => 'https://api.geezsms.com/api/v1/sms/send',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => [
					'token' => $this->settings['auth_token'],
					'phone' => $to,
					'msg' => $body,
					//'shortcode_id' => 'your shortcode id',
					'callback' => UrlHelper::generateFullUrl('SmsNotification', 'callback', [static::KEY_NAME]),
				],
			]);

			$response = curl_exec($curl);
			$response = json_decode($response);
			
			if (curl_errno($curl)) {
				echo 'Curl error: ' . curl_error($curl);
			} else {
				if(!empty($response)) {
					if(!empty($response->error) && $response->error == 1) {
						return [
							'status' => false,
							'msg' => $response->msg->phone[0],
							'data' => $response
						];
					}
				}
			}
			curl_close($curl);
        } catch ( RestException $e ) {
            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        }
        
        return [
            'status' => true,
            'msg' => Labels::getLabel("MSG_SUCCESS", $this->langId),
            'response_id' => $response->data->api_log_id,
            'data' => $response
        ];
    }

    public function callback()
    {
        $data = FatApp::getPostedData();
		$data = json_encode($data);
		$response = '';
		$name = 'res_log.txt';
		CommonHelper::writeFile($name, $data, $response);
		
        /*if (empty($data) || !array_key_exists('MessageSid', $data)) {
            $this->error = Labels::getLabel('ERR_INVALID_REQUEST', $this->langId);
            return false;
        }
        return SmsArchive::updateStatus($this->langId, $data['MessageSid'], $data['MessageStatus'], $data);*/
    }

    /**
     * validateKeys
     *
     * @param  array $keys
     * @return bool
     */
    public function validateKeys(array $keys): bool
    {
        return  true;
    }
}
