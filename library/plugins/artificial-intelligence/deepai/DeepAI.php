<?php
class DeepAI extends ArtificialIntelligenceBase
{
    public const KEY_NAME = __CLASS__;
    private $formFieldsArr = [];
    private $resp;
    private $apiKey;
    private const TYPE_TEXT_TAGGING = 1;
    private const TYPE_IMAGE_GENERATION = 2;
    private const TYPE_BG_REMOVER = 3;
    private $endPoint = 'https://api.deepai.org/api/';
    public $requiredKeys = [
        'api_key'
    ];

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
     * getFormFieldsArr
     *
     * @return array
     */
    public function getFormFieldsArr(): array
    {
        $lblArr = [];
        foreach ($this->formFieldsArr as $col) {
            $lbl = Labels::getLabel('LBL_' . strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $col)), $this->langId);
            $lblArr[$col] = $lbl;
        }
        return $lblArr;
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
        /*  $requestParam = [
            'model' => 'chat-model-name', // Specify the model name
            'messages' => [
                ['role' => 'user', 'content' => $textInput]
            ]
        ]; */
        $requestParam = ["text" => $textInput];
        $this->doRequest(self::TYPE_TEXT_TAGGING, $requestParam);
        if (!empty($this->resp) && isset($this->resp['data']['meta_title'])) {
            return [
                'status' => true,
                'data' => [
                    'meta_title' => $this->resp['data']['meta_title'],
                    'meta_keywords' => $this->resp['data']['meta_keywords'] ?? '',
                    'meta_description' => $this->resp['data']['meta_description'] ?? ''
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
    }

    /**
     * generateImage
     *
     * @param  string $textInput
     * @return array
     */
    public function generateImage($textInput, $w, $h, $sizeType = 'px'): array
    {
        $textInput = $textInput . ' in ' . $w . '*' . $h . $sizeType . ' size';

        $requestParam = ["text" => $textInput];
        $this->doRequest(self::TYPE_IMAGE_GENERATION, $requestParam);
        if (!empty($this->resp) && isset($this->resp['output_url'])) {
            return [
                'status' => true,
                'data' => [
                    'image_url' => $this->resp['share_url']
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
        // Output response
        /* {
            "id": "3f845e1d-61f5-4030-bbe7-bf3e0bc8d54e",
            "output_url": "https://api.deepai.org/job-view-file/3f845e1d-61f5-4030-bbe7-bf3e0bc8d54e/outputs/output.jpg",
            "share_url": "https://images.deepai.org/art-image/817eacad35544d14b72cd0f9c3750fec/catwalk-ankle-length-block-heel-women-boots.jpg",
            "backend_request_id": "23f4fa4a-b8d2-4e80-942c-a399be0e077f"
        } */
    }

    public function removeBg($imagePath, $absolutePath = true)
    {
        if (false == $absolutePath) {
            $imagePath = '@' . $imagePath;
            $requestParam = ["image" => $imagePath];
        } else {
            $requestParam = ["image" => $imagePath];
        }

        $this->doRequest(self::TYPE_BG_REMOVER, $requestParam);
        if (!empty($this->resp) && isset($this->resp['output_url'])) {
            return [
                'status' => true,
                'data' => [
                    'image_url' => $this->resp['output_url']
                ]
            ];
        }

        return [
            'status' => false,
            'msg' => $this->error
        ];
        // Output response
        /* {
            "id": "3f845e1d-61f5-4030-bbe7-bf3e0bc8d54e",
            "output_url": "https://api.deepai.org/job-view-file/affb150c-80d2-47ef-b997-ea30737d13b5/outputs/output.png",           
            "backend_request_id": "23f4fa4a-b8d2-4e80-942c-a399be0e077f"
        } */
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
                $this->endPoint .= 'text-generate';
                break;
            case self::TYPE_IMAGE_GENERATION:
                $this->endPoint .= 'text2img';
                break;
            case self::TYPE_BG_REMOVER:
                $this->endPoint .= 'background-remover';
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
            'Api-Key: ' . $this->apiKey,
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
            // Decode the JSON response and handle accordingly
            $this->resp = json_decode($response, true);
        }

        // Close the cURL session
        curl_close($ch);
        return true;
    }
}
