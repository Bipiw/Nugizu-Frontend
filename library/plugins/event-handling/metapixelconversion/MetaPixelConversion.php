<?php

/**
 * Meta Pixel Conversion (Server + App Event Integration)
 *
 * @author
 * Fatbit Technologies (Modified for production readiness)
 */
class MetaPixelConversion extends PluginBase
{
    public const KEY_NAME = __CLASS__;
    private string $accessToken = '';
    private string $pixelId = '';
    private string $appId = '';
    private string $advertiserId = '';
    private string $graphVersion = 'v20.0';
    public $requiredKeys = [
        'pixel_id',
        'pixel_secret',
        'pixel_advertiser_id',
        'pixel_app_id',
        'pixel_access_token'
    ];

    public function __construct(int $langId)
    {
        $this->langId = 0 < $langId ? $langId : CommonHelper::getLangId();
    }

    /**
     * Initialize Meta Pixel Configuration
     */
    public function init(): bool
    {
        if (false == $this->validateSettings($this->langId)) {
            return false;
        }
        $this->pixelId       = $this->settings['pixel_id'];
        $secret              = $this->settings['pixel_secret'];
        $this->advertiserId  = $this->settings['pixel_advertiser_id'];
        $this->appId        = $this->settings['pixel_app_id'];
        $this->accessToken   = $this->settings['pixel_access_token'];

        if (trim($this->pixelId) === '' || trim($secret) === '' || trim($this->accessToken) === '') {
            return false;
        }

        return true;
    }

    /**
     * Send event to Meta Pixel / Conversions API
     *
     * @param string $eventName
     * @param mixed $value
     * @param array $data
     * @return bool
     */
    public function sendEvent(string $eventName, mixed $value = null, $isApiCall = false, array $data = []): bool
    {
        if (!$this->init()) {
            return false;
        }
        $value = is_numeric($value) ? floatval($value) : 0.0;
        $eventId  = uniqid('meta_', true);
        $currency = Currency::getDefaultCurrencyCode();

        if ($isApiCall) {
            $payload = [
                'event' => 'CUSTOM_APP_EVENTS',
                'advertiser_id' => $this->advertiserId,
                'custom_events' => [
                    [
                        '_eventName'  => $eventName,
                        '_valueToSum' => $value,
                        'fb_currency' => $currency,
                        'event_id'    => $eventId,
                        'custom_data' => array_merge(['value' => $value], $data)
                    ]
                ],
                'application_tracking_enabled' => 1,
                'advertiser_tracking_enabled'  => 1,
                'access_token' => $this->accessToken
            ];
        } else {
            $userData = [
                'client_ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ];

            if (!empty($data['email'])) {
                $userData['em'] = hash('sha256', strtolower(trim($data['email'])));
            }
            if (!empty($data['phone'])) {
                $userData['ph'] = hash('sha256', preg_replace('/\D/', '', $data['phone']));
            }

            $payload = [
                'data' => [
                    [
                        'event_name'    => $eventName,
                        'event_time'    => time(),
                        'event_id'      => $eventId,
                        'action_source' => 'website',
                        'user_data'     => $userData,
                        'custom_data'   => array_merge([
                            'currency' => $currency,
                            'value'    => $value
                        ], $data)
                    ]
                ],
                'access_token' => $this->accessToken
            ];
        }

        return $this->executecurl($payload, $isApiCall);
    }

    /**
     * Execute CURL to Meta Graph API
     */
    private function executecurl(array $payload, bool $isApiCall): bool
    {
        $url = "https://graph.facebook.com/{$this->graphVersion}/" .
            ($isApiCall ? "{$this->appId}/activities" : "{$this->pixelId}/events");

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST            => true,
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_HTTPHEADER      => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYHOST  => 0,
            CURLOPT_SSL_VERIFYPEER  => 0,
            CURLOPT_POSTFIELDS      => json_encode($payload)
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            SystemLog::system("Meta Pixel CURL Error: {$curlError}", self::KEY_NAME);
            return false;
        }

        $decoded = json_decode($response, true);
        if (isset($decoded['events_received']) && $decoded['events_received'] > 0) {
            SystemLog::system(json_encode($decoded), self::KEY_NAME, SystemLog::TYPE_SUCCESS);
            return true;
        }

        if (isset($decoded['success']) && $decoded['success'] === true) {
            SystemLog::system(json_encode($decoded), self::KEY_NAME, SystemLog::TYPE_SUCCESS);
            return true;
        }

        if (isset($decoded['error'])) {
            SystemLog::system('Meta Pixel API Error: ' . json_encode($decoded['error']), self::KEY_NAME);
        } else {
            SystemLog::system('Meta Pixel Unexpected Response: ' . $response, self::KEY_NAME);
        }

        return false;
    }
}
