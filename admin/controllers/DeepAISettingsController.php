<?php

class DeepAISettingsController extends ArtificialIntelligenceSettingsController
{
    public static function getConfigurationKeys()
    {
        $htmlAfterField = '<div class="m-4">' . Labels::getLabel('LBL_AUTO_IMAGE_GENERATION', CommonHelper::getLangId()) . '</div>';

        return [
            'api_key' => [
                'type' => PluginSetting::TYPE_STRING,
                'required' => true,
                'label' => "Api Key",
            ],
            'info' => [
                'type' => PluginSetting::TYPE_HTML,
                'required' => true,
                'label' => Labels::getLabel('LBL_AUTO_IMAGE_GENERATION', CommonHelper::getLangId()),
                'htmlAfterField' => $htmlAfterField,
            ]
        ];
    }

    public static function getMaskedFieldArray(): array
    {
        return ['api_key'];
    }
}
