<?php
use DeepSeek\DeepSeekClient;

class Deepseek extends PluginBase
{
    public const BASE_URI = 'https://api.deepseek.com/v3';
    public const CHAT = '/chat/completions';

    public const USER = 'user';
    public const SYSTEM = 'system';
    public function __construct($langId)
    {
        $this->langId = FatUtility::int($langId);
        if (1 > $this->langId) {
            $this->langId = CommonHelper::getLangId();
        }
    }

    public function queryUrl(): string
    {
        return self::BASE_URI . self::CHAT;
    }

    public function sendReQForMetaTags($body)
    {    
        if (false == $this->validateSettings($this->langId)) {
            return [
                'status' => false,
                'msg' => $this->error
            ];
        }

        if (empty($body) || empty($body['product_name'])) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_INVALID_REQUEST', $this->langId)
            ];
        }

        $query = static::getLangSpecificQueryForMeta($this->langId);
        if(empty($query)) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_LANGUAGE_SPECIFIC_QUERY_NOT_FOUND', $this->langId)
            ];
        }
        $query = CommonHelper::replaceStringData($query, ['{product_name}' => $body['product_name']]);

        try {
            $response = DeepSeekClient::build($this->settings['api_key'])
                        ->query($query)
                        ->run();
            $response = json_decode($response, true);
        }  catch (Exception $e) {
            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        }
        
        return [
            'status' => true,
            'msg' => Labels::getLabel("MSG_SUCCESS", $this->langId),
            'response_id' => $response->id,
            'data' => $response
        ];
    }

    public function sendApiReQForMetaTags($body)
    {    
        if (false == $this->validateSettings($this->langId)) {
            return [
                'status' => false,
                'msg' => $this->error
            ];
        }

        if (empty($body) || empty($body['product_name'])) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_INVALID_REQUEST', $this->langId)
            ];
        }

        $query = static::getLangSpecificQueryForMeta($this->langId);
        if(empty($query)) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_LANGUAGE_SPECIFIC_QUERY_NOT_FOUND', $this->langId)
            ];
        }
        $query = CommonHelper::replaceStringData($query, ['{product_name}' => $body['product_name']]);

        try {
            $response = DeepSeekClient::build($this->settings['api_key'])
                        ->query($query)
                        ->run();
            $response = json_decode($response, true);
        }  catch (Exception $e) {
            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        }
        
        return [
            'status' => true,
            'msg' => Labels::getLabel("MSG_SUCCESS", $this->langId),
            'response_id' => $response->id,
            'data' => $response
        ];
    }

    public function queryDeepSeekConversation($messages, $model = 'deepseek-chat', $temp = 1, $tokens = 0, $topP = 1, $freqPenalty = 0.4, $presencePenalty = 0.2) {

        if (false == $this->validateSettings($this->langId)) {
            return [
                'status' => false,
                'msg' => $this->error
            ];
        }

        if (empty($body) || empty($body['product_name'])) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_INVALID_REQUEST', $this->langId)
            ];
        }

        $query = static::getLangSpecificQueryForMeta($this->langId);
        if(empty($query)) {
            return [
                'status' => false,
                'msg' => Labels::getLabel('LBL_LANGUAGE_SPECIFIC_QUERY_NOT_FOUND', $this->langId)
            ];
        }
        $query = CommonHelper::replaceStringData($query, ['{product_name}' => $body['product_name']]);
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
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->queryUrl());
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            "Authorization: Bearer {$this->settings['api_key']}",
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return [
                'status' => false,
                'msg' => "cURL Error: $error_msg"
            ];
        }
        curl_close($ch);
    
        $decodedResponse = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'status' => false,
                'msg' => "Failed to decode JSON"
            ];
        }
    
        if (isset($decodedResponse['error'])) {
            return [
                'status' => false,
                'msg' => "DeepSeek API Error: " . $decodedResponse['error']['message']
            ];
        }
    
        // Return the assistant's response content
        return [
            'status' => true,
            'msg' => Labels::getLabel("MSG_SUCCESS", $this->langId),
            'response_id' => $decodedResponse->id,
            'data' => $decodedResponse
        ];
    }

    public Static function getLangSpecificQueryForMeta($langId)
    {
        $langData = Language::getAttributesById(
            $langId,
            ['language_country_code', 'language_code', 'language_layout_direction']
        );
        if(empty($langData)) {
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