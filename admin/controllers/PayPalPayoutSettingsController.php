<?php

class PayPalPayoutSettingsController extends PayoutSettingsController
{
    public static function getConfigurationKeys()
    {
        return [
            'client_id' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Client ID",
                'masking' => true
            ],
            'client_secret' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Client Secret",
                'masking' => true
            ]
        ];
    }
}
