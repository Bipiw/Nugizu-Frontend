<?php

use DeepSeek\DeepSeekClient;

class DeepSeek extends ArtificialIntelligenceBase
{
    public const KEY_NAME = __CLASS__;
    public const BASE_URI = 'https://api.deepseek.com/v3';
    public const CHAT = '/chat/completions';
    private $resp;
    private $apiKey;
    public const USER = 'user';
    public const SYSTEM = 'system';
    public function __construct($langId)
    {
        $this->langId = FatUtility::int($langId);
        if (1 > $this->langId) {
            $this->langId = CommonHelper::getLangId();
        }
        $this->init();
    }

    public function init(): bool
    {
        if (false == $this->validateSettings($this->langId)) {
            return false;
        }

        $this->apiKey = $this->settings['api_key'];
        return true;
    }

    public function queryUrl(): string
    {
        return self::BASE_URI . self::CHAT;
    }

    public function getMetaData($body)
    {
        if (empty($body) || empty($body['product_name'])) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('ERR_INVALID_REQUEST', $this->langId)
            ];
        }

        $query = static::getLangSpecificQueryForMeta($this->langId);
        if (empty($query)) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('ERR_LANGUAGE_SPECIFIC_QUERY_NOT_FOUND', $this->langId)
            ];
        }

        $query = CommonHelper::replaceStringData($query, ['{product_name}' => $body['product_name']]);
        if (!$this->doRequestWithCurl($query)) {
            return [
                'status' => false,
                'msg' => $this->error
            ];
        }  // $this->doRequestFromSdk($query);  also use from sdk
        if (!empty($this->resp) && isset($this->resp['choices']['message']['content'])) {
            $metaData = json_decode($this->resp['choices']['message']['content']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [
                    'status' => false,
                    'msg' => Labels::getLabel('ERR_FAILED_TO_DECODE_JSON', $this->langId)
                ];
            }
            return [
                'meta_keywords' => $metaData['keywords'],
                'meta_description' => $metaData['description'],
            ];
        }
        return [];
    }

    public function doRequestFromSdk($query)
    {
        if (false == $this->validateSettings($this->langId)) {
            return false;
        }

        if (empty($this->apiKey)) {
            $this->error = Labels::getLabel('ERR_API_KEY_REQUIRED_FOR_API_CALL', $this->langId);
            return false;
        }

        try {
            $response = DeepSeekClient::build($this->apiKey)
                ->query($query)
                ->run();
            $response = json_decode($response, true);
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }
        $this->resp = $response;
        /* response
            {
                "id": "chatcmpl-12345",
                "object": "chat.completion",
                "created": 1698765432,
                "model": "deepseek-v3",
                "choices": [
                    {
                    "index": 0,
                    "message": {
                        "role": "assistant",
                        "content": "{\n  \"keywords\": \"AELOMART Mens T Shirt, Green T Shirt for Men, Amt250105-P_Green, Mens Casual T Shirt, Stylish Mens T Shirt, Comfortable Mens T Shirt, AELOMART Green T Shirt\",\n  \"description\": \"Shop the AELOMART Mens T Shirt in Green (Amt250105-P_Green). Perfect for casual wear, this stylish and comfortable t-shirt is designed for men who value quality and fashion.\"\n}"
                    },
                    "finish_reason": "stop"
                    }
                ],
                "usage": {
                    "prompt_tokens": 50,
                    "completion_tokens": 60,
                    "total_tokens": 110
                }
            }
        */

        return true;
    }

    public function doRequestWithCurl($query, $model = 'deepseek-chat', $temp = 1, $tokens = 0, $topP = 1, $freqPenalty = 0.4, $presencePenalty = 0.2)
    {

        if (false == $this->validateSettings($this->langId)) {
            return false;
        }

        if (empty($this->apiKey)) {
            $this->error = Labels::getLabel('ERR_API_KEY_REQUIRED_FOR_API_CALL', $this->langId);
            return false;
        }

        $messages = [
            'role' => self::USER,
            'content' => $query
        ];

        $postData = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => $temp,
            'top_p' => $topP,
            'frequency_penalty' => $freqPenalty,
            'presence_penalty' => $presencePenalty,
            'response_format' => [
                'type' => 'json_object'
            ],
            'stop' => null,
            'stream' => false,
            'stream_options' => null,
            'tools' => null,
            'tool_choice' => 'none',
            'logprobs' => false,
            'top_logprobs' => null
        ];

        // Add max_tokens only if it's explicitly set
        if (!empty($tokens)) {
            $postData['max_tokens'] = $tokens;
        }
        $this->resp = [];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->queryUrl());
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            "Authorization: Bearer {$this->apiKey}",
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            $this->error = Labels::getLabel('ERR_CURL_ERROR', $this->langId) . $error_msg;
            return false;
        }
        curl_close($ch);

        $decodedResponse = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error = Labels::getLabel('ERR_FAILED_TO_DECODE_JSON', $this->langId);
            return false;
        }

        if (isset($decodedResponse['error'])) {
            $this->error = Labels::getLabel('ERR_DEEPSEEK_API_ERROR:_', $this->langId) . $decodedResponse['error']['message'];
            return false;
        }
        $this->resp = $decodedResponse;
        /* Return the assistant's response content
            {
                "id": "chatcmpl-12345",
                "object": "chat.completion",
                "created": 1698765432,
                "model": "deepseek-v3",
                "choices": [
                    {
                    "index": 0,
                    "message": {
                        "role": "assistant",
                        "content": "{\n  \"keywords\": \"AELOMART Mens T Shirt, Green T Shirt for Men, Amt250105-P_Green, Mens Casual T Shirt, Stylish Mens T Shirt, Comfortable Mens T Shirt, AELOMART Green T Shirt\",\n  \"description\": \"Shop the AELOMART Mens T Shirt in Green (Amt250105-P_Green). Perfect for casual wear, this stylish and comfortable t-shirt is designed for men who value quality and fashion.\"\n}"
                    },
                    "finish_reason": "stop"
                    }
                ],
                "usage": {
                    "prompt_tokens": 50,
                    "completion_tokens": 60,
                    "total_tokens": 110
                }
            }
        */
        return true;
    }

    /**
     * getLangSpecificQueryForMeta
     *  For now the text is static
     * @param  mixed $langId
     */
    public static function getLangSpecificQueryForMeta($langId)
    {
        $langData = Language::getAttributesById(
            $langId,
            ['language_country_code', 'language_code', 'language_layout_direction']
        );
        if (empty($langData)) {
            return false;
        }

        $queryArr = [
            "en" => `product name= {product_name}
            please share meta tags(keywords, description) for above product in json format like below and without any apostrophe.
            {
                "meta_keywords": "",
                "meta_description": ""
            }`,
            "ar" => `اسم المنتج{product_name}
            يرجى مشاركة العلامات الوصفية (الكلمات الرئيسية والوصف) للمنتج أعلاه بتنسيق json كما هو موضح أدناه وبدون أي فاصلة عليا.
            {
                "meta_keywords": "",
                "meta_description": ""
            }`
        ];
        return array_key_exists(strtolower($langData['language_code']), $queryArr) ? $queryArr[strtolower($langData['language_code'])] : '';
    }
}
