<?php
class DeepAI extends ArtificialIntelligenceBase
{
    public const KEY_NAME = __CLASS__;
    private $formFieldsArr = [];
    private $env = Plugin::ENV_SANDBOX;
    private $resp;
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
        if (Plugin::INACTIVE == $this->settings['plugin_active']) {
            return [];
        }

        if (empty($this->apiKey)) {
            $this->error = Labels::getLabel('ERR_API_KEY_REQUIRED_FOR_API_CALL', $this->langId);
            return [];
        }

        // API endpoint for Text Tagging
        $url = "https://api.deepai.org/api/text-generator";

        // API Request Data
        $post_data = [
            "text" => $textInput
        ];

        // Initialize cURL session
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "api-key: $this->apiKey"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

        // Execute cURL request
        $response = curl_exec($ch);
        curl_close($ch);

        // Decode the JSON response
        $result = json_decode($response, true);

        // Extract and display meta data
        $this->resp = [];
        if (isset($result['output'])) {
            $this->resp = json_decode($result['output'], true);
            return $this->resp;
        } else {
            $err = json_decode($response, true);
            $this->error = $err['status'] ?? 'API Error';
        }
        return [];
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
            echo $error . ' here';
            exit;
        }

        if (false === $aiAPI->init()) {
            echo $error . ' aaa';
            exit;
        }

        $res = $aiAPI->getMetaData('Artificial Intelligence in Healthcare');
        echo $aiAPI->getError();
        CommonHelper::printArray($aiAPI);
    }
}
