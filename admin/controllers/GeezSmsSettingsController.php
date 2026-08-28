<?php

class GeezSmsSettingsController extends SmsNotificationSettingsController
{
    public static function getConfigurationKeys()
    {
        return [
            'auth_token' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Auth Token",
            ],
        ];
    }
}
