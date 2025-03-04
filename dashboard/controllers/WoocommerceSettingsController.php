<?php

class WoocommerceSettingsController extends DataMigrationSettingsController
{
    public static function form($langId)
    {
        $frm = new Form('frmPaymentMethods');
        $frm->addHtml('info', 'info', '<p class="text-muted">'.Labels::getLabel('LBL_WOOCOMMERCE_PLUGIN_INFO', $langId).'</br><a href="https://packagist.org/packages/automattic/woocommerce">https://packagist.org/packages/automattic/woocommerce</a></p></br>');
        $frm->addRequiredField(Labels::getLabel('LBL_SHOP_URL', $langId), 'shop_url');
        $frm->addRequiredField(Labels::getLabel('LBL_CONSUMER_KEY', $langId), 'consumer_key');
        $frm->addRequiredField(Labels::getLabel('LBL_CONSUMER_SECRET', $langId), 'consumer_secret');
        $frm->addHtml('info', 'info', '<span class="form-txt text-muted">' . Labels::getLabel('MSG_NOTE:_NEED_USER,_PRODUCT', $langId) . '</span><br><br>');
        
        return $frm;
    }

}