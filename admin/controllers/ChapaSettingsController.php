<?php

class ChapaSettingsController extends PaymentMethodSettingsController
{
    public static function form($langId)
    {
        $frm = new Form('frmPaymentMethods');
        $frm->addRequiredField(Labels::getLabel('FRM_SECRET_KEY', $langId), 'privateKey');
        return $frm;
    }
}
