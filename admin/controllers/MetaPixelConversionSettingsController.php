<?php

class MetaPixelConversionSettingsController extends PluginSettingController
{
    public static function form(int $langId)
    {
        $frm = new Form('frmMetaPixel');

        $frm->addRequiredField(Labels::getLabel('FRM_META_PIXEL_ID', $langId), 'pixel_id');
        $frm->addRequiredField(Labels::getLabel('FRM_META_PIXEL_SECRET', $langId), 'pixel_secret');
        $frm->addRequiredField(Labels::getLabel('FRM_META_PIXEL_ADVERTISER_ID', $langId), 'pixel_advertiser_id');
        $frm->addRequiredField(Labels::getLabel('FRM_META_PIXEL_APP_ID', $langId), 'pixel_app_id');
        $frm->addRequiredField(Labels::getLabel('FRM_META_PIXEL_ACCESS_TOKEN', $langId), 'pixel_access_token');

        return $frm;

    }

    public static function getMaskedFieldArray(): array
    {
        return ['pixel_id', 'pixel_secret', 'pixel_advertiser_id', 'pixel_app_id', 'pixel_access_token'];
    }
}