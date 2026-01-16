<?php

class DeepSeek extends ArtificialIntelligenceBase
{
    public const KEY_NAME = __CLASS__;

    private const TYPE_TEXT_TAGGING = 1;
    private const TYPE_IMAGE_GENERATION = 2;
    private $endPoint = 'https://api.deepseek.com/';
    private $resp;
    private $apiKey;

    /**
     * __construct
     *
     * @return void
     */
    public function __construct(int $langId)
    {
        $this->langId = 0 < $langId ? $langId : CommonHelper::getLangId();
    }

    /**
     * init
     *
     * @return bool
     */
    public function init(): bool
    {
        if (false == $this->validateSettings($this->langId)) {
            return false;
        }

        $this->apiKey = $this->settings['api_key'];
        return true;
    }

    /**
     * getMetaData
     *
     * @param  string $textInput
     * @param  string $langCode
     * @return array
     */
    public function generateMetaData($textInput, $langCode = 'EN')
    {
        $textInput .= ' Meta Tags in ' . strtoupper($langCode) . ' language and result format in JSON like {"meta_title": "","meta_keywords": "", "meta_description": ""}';

        $requestParam = [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => 'Generate meta tags in ' . strtoupper($langCode) . ' language and result format in JSON like {"meta_title": "","meta_keywords": "", "meta_description": ""}'],
                ['role' => 'user', 'content' => $textInput]
            ],
            'stream' => false
        ];
        $this->doRequest(self::TYPE_TEXT_TAGGING, $requestParam);
        if (!empty($this->resp) && isset($this->resp['meta_title'])) {
            return [
                'status' => true,
                'data' => [
                    'meta_title' => $this->resp['meta_title'],
                    'meta_keywords' => $this->resp['meta_keywords'] ?? '',
                    'meta_description' => $this->resp['meta_description'] ?? ''
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
    }

    /**
     * generateDescription
     *
     * @param  string $textInput
     * @param  string $langCode
     * @return array
     */
    public function generateDescription($textInput, $langCode = 'EN')
    {
        $textInput .= ' description in ' . strtoupper($langCode) . ' language and result format in JSON like {"description": ""}';

        $requestParam = [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => 'Generate description in ' . strtoupper($langCode) . ' language and result format in JSON like {"description": ""}'],
                ['role' => 'user', 'content' => $textInput]
            ],
            'stream' => false
        ];
        $this->doRequest(self::TYPE_TEXT_TAGGING, $requestParam);
        if (!empty($this->resp) && isset($this->resp['description'])) {
            return [
                'status' => true,
                'data' => [
                    'description' => $this->resp['description']
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
    }

    /**
     * matchingWord
     *
     * @param  string $textInput
     * @param  string $langCode
     * @return array
     */
    public function matchingWord($textInput, $langCode = 'EN')
    {
       /* $textInput = "Correct this misspelled word including: '" . $textInput . "'";*/

        $requestParam = [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => 'Correct this misspelled word considering brand names and product names and result format in JSON like {"keyword": ""}'],
                ['role' => 'user', 'content' => $textInput]
            ],
            'stream' => false
        ];
        $this->doRequest(self::TYPE_TEXT_TAGGING, $requestParam);
        if (!empty($this->resp) && isset($this->resp['keyword'])) {
            return [
                'status' => true,
                'data' => [
                    'keyword' => $this->resp['keyword']
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
    }

    /**
     * doRequest
     *
     * @param  int $type
     * @param  array $requestParam
     * @return bool
     */
    public function doRequest($type, $requestParam = [])
    {
        if (Plugin::INACTIVE == $this->settings['plugin_active']) {
            $this->error = Labels::getLabel('ERR_PLUGIN_NOT_ACTIVE', $this->langId);
            return false;
        }

        if (empty($this->apiKey)) {
            $this->error = Labels::getLabel('ERR_API_KEY_REQUIRED_FOR_API_CALL', $this->langId);
            return false;
        }

        switch ($type) {
            case self::TYPE_TEXT_TAGGING:
                $this->endPoint .= 'chat/completions';
                break;
            case self::TYPE_IMAGE_GENERATION:
                $this->endPoint .= 'images/generations';
                break;
            default:
                break;
        }
        $this->resp = [];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->endPoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestParam));

        $response = curl_exec($ch);
        // Check for any cURL errors
        if (curl_errno($ch)) {
            $this->error = curl_error($ch);
            // Close the cURL session
            curl_close($ch);
            return false;
        } else {
            /* $response =  
            '{
                "id": "chatcmpl-12345",
                "object": "chat.completion",
                "created": 1698765432,
                "model": "deepseek-v3",
                "choices": [
                    {
                    "index": 0,
                    "message": {
                        "role": "assistant",
                        "content": "{\n  \"description\": \"Shop the AELOMART Mens T Shirt in Green (Amt250105-P_Green). Perfect for casual wear, this stylish and comfortable t-shirt is designed for men who value quality and fashion.\"\n}"
                    },
                    "finish_reason": "stop"
                    }
                ],
                "usage": {
                    "prompt_tokens": 50,
                    "completion_tokens": 60,
                    "total_tokens": 110
                }
            }'; */
            // Decode the JSON response and handle accordingly
            $data = json_decode($response, true);

            // Extract the content (which contains JSON inside a string)
            $content = $data['choices'][0]['message']['content'] ?? '';

            // Remove the ```json and ``` wrapper
            $content = preg_replace('/^```json|```$/', '', trim($content));

            $this->resp = json_decode($content, true);
        }

        // Close the cURL session
        curl_close($ch);
        return true;
    }
}
