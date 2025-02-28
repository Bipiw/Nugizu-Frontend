<?php
class DeepAI extends ArtificialIntelligenceBase
{
    public const KEY_NAME = __CLASS__;
    private $formFieldsArr = [];
    private $env = Plugin::ENV_SANDBOX;
    private $resp;
    private $apiKey;
    private const TYPE_TEXT_TAGGING = 1;

    private const TYPE_IMAGE_GENERATION = 2;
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
        $this->requiredKeys();
    }

    /**
     * requiredKeys
     *
     * @return void
     */
    public function requiredKeys()
    {
        $this->env = FatUtility::int($this->getKey('env'));
        if (0 < $this->env) {
            $this->requiredKeys = [
                'live_api_key'
            ];
        }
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

        $this->apiKey = Plugin::ENV_PRODUCTION == $this->settings['env'] ? $this->settings['live_api_key'] : $this->settings['api_key'];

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

    public function getMetaData($textInput)
    {
        $requestParam = ["text" => $textInput];
        $this->doRequest(self::TYPE_TEXT_TAGGING, $requestParam);
        if (!empty($this->resp) && isset($this->resp['output'])) {
            return [
                'meta_title' => $this->resp['output']['meta_title'],
                'meta_keywords' => $this->resp['output']['meta_keywords'],
                'meta_description' => $this->resp['output']['meta_description'],
            ];
        }
        return [];
    }

    /**
     * getImage
     *
     * @param  string $textInput
     * @return array
     */
    public function getImage($textInput): array
    {
        $requestParam = ["text" => $textInput];
        /* return ['image_url' => 'https://images.deepai.org/art-image/817eacad35544d14b72cd0f9c3750fec/catwalk-ankle-length-block-heel-women-boots.jpg']; */
        $this->doRequest(self::TYPE_IMAGE_GENERATION, $requestParam);
        if (!empty($this->resp) && isset($this->resp['output_url'])) {
            return [
                'image_url' => $this->resp['share_url']
            ];
        }
        return [];
        // Output response
        /* {
            "id": "3f845e1d-61f5-4030-bbe7-bf3e0bc8d54e",
            "output_url": "https://api.deepai.org/job-view-file/3f845e1d-61f5-4030-bbe7-bf3e0bc8d54e/outputs/output.jpg",
            "share_url": "https://images.deepai.org/art-image/817eacad35544d14b72cd0f9c3750fec/catwalk-ankle-length-block-heel-women-boots.jpg",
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
                $this->endPoint .= 'text-generator'; /* Not available*/
                break;
            case self::TYPE_IMAGE_GENERATION:
                $this->endPoint .= 'text2img';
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
            "api-key: $this->apiKey"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $requestParam);

        $response = curl_exec($ch);
        curl_close($ch);
        $results = json_decode($response, true);
        if (!empty($results) && isset($results['status'])) {
            $this->error = $results['status'];
            return false;
        }

        $this->resp = $results;
        return true;
    }

    public function testCode()
    {
        $langId = CommonHelper::getLangId();
        $pluginObj = new Plugin();
        $pluginId = $pluginObj->getDefaultPluginData(Plugin::TYPE_AI, 'plugin_id');

        $pluginKey = Plugin::getAttributesById($pluginId, 'plugin_code');

        /* $error = '';
        if (false === LibHelper::includePlugin($pluginKey, Plugin::getDirectory(Plugin::TYPE_AI), $error, $langId)) {
            echo $error;
            exit;
        } */

        $aiAPI = LibHelper::callPlugin($pluginKey, [$langId], $error, $langId);
        if (false === $aiAPI) {
            echo $error . ' API call failed';
            exit;
        }

        if (false === $aiAPI->init()) {
            echo $error . ' API initilization failed';
            exit;
        }

        $res = $aiAPI->getMetaData('Artificial Intelligence in Healthcare');
        if (empty($res)) {
            echo $aiAPI->getError();
            exit;
        }

        CommonHelper::printArray($res);
    }
}
