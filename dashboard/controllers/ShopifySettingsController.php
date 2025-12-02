<?php

class ShopifySettingsController extends DataMigrationSettingsController
{
    public static function form($langId)
    {
        $frm = new Form('frmPaymentMethods');
        $frm->addHtml('info', 'info', '<p class="form-text text-muted">' . Labels::getLabel('FRM_SHOPIFY_SINGLE_VENDOR_PLUGIN_INFO', $langId) . '</br>' . strtr(Labels::getLabel('FRM_PLEASE_VISIT_{link}_TO_CREATE_APP', $langId), ['{link}' => 'https://{storename}.myshopify.com/admin/apps/private']) . '</p></br>');
        $frm->addRequiredField(Labels::getLabel('FRM_SHOP_URL', $langId), 'shop_url');
        $frm->addRequiredField(Labels::getLabel('FRM_PASSWORD', $langId), 'password');
        $fld = $frm->addFloatField(Labels::getLabel('LBL_CONVERSION_RATE', $langId), 'conversion_rate');
        $fld->requirements()->setRequired(true);
        $fld->requirements()->setRange('0.01', '1000');
        $fld->htmlAfterField = "<span class='form-text text-muted'> " . Labels::getLabel("FRM_PLEASE_ADD_THE_CONVERSION_RATE_OF_THE_CURRENCY_USE_1_IF_THE_CURRENCY_IS_SAME.", $langId) . "</span>";
        $frm->addHtml('info', 'info', '<span class="form-text text-muted">' . Labels::getLabel('MSG_NOTE:_NEED_PRODUCT_READ_AND_WRITE_ACCESS_TO_FETCH_PRODUCTS', $langId) . '</span><br>');
        return $frm;
    }
}
