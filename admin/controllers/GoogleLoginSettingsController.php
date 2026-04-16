<?php

class GoogleLoginSettingsController extends SocialLoginSettingsController
{
    public static function getConfigurationKeys()
    {
        return [
            'developer_key' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "API Key",
                'masking' => true,
            ],
            'client_id' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Client ID",
                'masking' => true,
            ],
            'client_secret' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Client Secret",
                'masking' => true,
            ],
        ];
    }
}
