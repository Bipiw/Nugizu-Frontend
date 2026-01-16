<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

if ($selprod_id > 0 || empty($productOptions)) {
    $frmSellerProduct->setFormTagAttribute('onsubmit', 'setUpSellerProduct(this); return(false);');
} else {
    $frmSellerProduct->setFormTagAttribute('onsubmit', 'setUpMultipleSellerProducts(this); return(false);');
}

$frmSellerProduct->setFormTagAttribute('class', 'form form--horizontal inventoryForm-js layout--' . Language::getLayoutDirection($siteLangId));
$frmSellerProduct->setFormTagAttribute('dir', Language::getLayoutDirection($siteLangId));

$autoUpdateFld = $frmSellerProduct->getField('auto_update_other_langs_data');
if (null != $autoUpdateFld) {
    $autoUpdateFld->developerTags['cbLabelAttributes'] = array('class' => 'checkbox');
    $autoUpdateFld->developerTags['cbHtmlAfterCheckbox'] = '';
}

$returnAgeFld = $frmSellerProduct->getField('selprod_return_age');
if (null != $returnAgeFld) {
    $returnAge = FatUtility::int($returnAgeFld->value);
    $returnAgeFld->htmlAfterField = '<span class="form-text text-muted">' . Labels::getLabel('FRM_IN_DAYS', $siteLangId) . ' </span>';
}
$cancellationAgeFld = $frmSellerProduct->getField('selprod_cancellation_age');
if (null != $cancellationAgeFld) {
    if ($product_type != Product::PRODUCT_TYPE_SERVICE) {
        $cancellationAgeFld->htmlAfterField = '<span class="form-text text-muted">' . Labels::getLabel('FRM_WARRANTY_IN_DAYS', $siteLangId) . ' </span>';
    }
}

$hidden = '';

if ($product_type != Product::PRODUCT_TYPE_CLASSIFIED && ('' === $returnAgeFld->value || '' === $cancellationAgeFld->value)) {
    $hidden = 'hidden';
}

$deliveryFld = $frmSellerProduct->getField('selprod_instant_delivery');
if ($deliveryFld) {
    $deliveryFld->setFieldTagAttribute('id', "selprod_instant_delivery");
    $deliveryFld->htmlAfterField = '<span class="form-text" id="selprod_instant_delivery_note">' . Labels::getLabel('FRM_ONLY_STANDARD_SHIPPING_WILL_WORK_WITH_RFQ_ONLY', $siteLangId) . '</span>';
}
$cartFld = $frmSellerProduct->getField('selprod_cart_type');
if ($cartFld) {
    $cartFld->setFieldTagAttribute('id', "selprod_cart_type");
}

$urlFld = $frmSellerProduct->getField('selprod_url_keyword');
if ($urlFld) {
    $urlFld->setFieldTagAttribute('id', "urlrewrite_custom");
    $urlFld->setFieldTagAttribute('onkeyup', "getUniqueSlugUrl(this,this.value,$selprod_id)");
    $urlFld->htmlAfterField = "<div class='form-text text-muted d-flex justify-content-between' ><span id='linkText'>" . UrlHelper::generateFullUrl('Products', 'View', array($selprod_id), CONF_WEBROOT_FRONTEND) . ' </span><a href="javascript:void(0)" id=copyBtn><svg class="svg" width="20" height="20">
    <use xlink:href="/images/retina/sprite.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#copy-to-all">
    </use></svg></a></div>';
}

/* if (false === Plugin::isActive('EasyEcom') && $product_type != Product::PRODUCT_TYPE_SERVICE) { */
$fld = $frmSellerProduct->getField('selprod_subtract_stock');
if (null !== $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
}

$fld = $frmSellerProduct->getField('selprod_track_inventory');
if (null !== $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
}
/* } */

$fld = $frmSellerProduct->getField('use_shop_policy');
if (null !== ($fld)) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->htmlAfterField = '<span class="form-text">' . Labels::getLabel("FRM_USE_POLICY_CONFIGURED_AT_SHOP_SETUP", $siteLangId) . '</span>';
}


$fld = $frmSellerProduct->getField('selprod_has_location');
if (null !== ($fld)) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->htmlAfterField = '<span class="form-text">' . Labels::getLabel("FRM_ADD_LOCATION_FOR_PRODUCT", $siteLangId) . '</span>';
}

$selProdHidePricefld = $frmSellerProduct->getField('selprod_hide_price');
if (null !== $selProdHidePricefld) {
    HtmlHelper::configureSwitchForCheckbox($selProdHidePricefld);
    $selProdHidePricefld->htmlAfterField = '<span class="form-text">' . Labels::getLabel("FRM_HIDE_PRICE_FROM_LISTING_AND_PRODUCT_DETAILS", $siteLangId) . '</span>';
    /* $fld->developerTags['cbLabelAttributes'] = array('class' => 'checkbox');
    $fld->developerTags['cbHtmlAfterCheckbox'] = ''; */
}
$submitBtnFld = $frmSellerProduct->getField('btn_submit');
$submitBtnFld->setFieldTagAttribute('class', 'btn btn-brand');
$submitBtnFld->developerTags['col'] = 12;

$cancelBtnFld = $frmSellerProduct->getField('btn_cancel');
$cancelBtnFld->setFieldTagAttribute('class', 'btn btn-outline-gray js-cancel-inventory');

$fld = $frmSellerProduct->getField('selprod_active');
if (null !== $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->htmlAfterField = '<span class="form-text">' . Labels::getLabel("FRM_MAKE_AVAILABLE_ON_LISTING_FOR_SALE", $siteLangId) . '</span>';
    /* $fld->developerTags['cbLabelAttributes'] = array('class' => 'checkbox');
    $fld->developerTags['cbHtmlAfterCheckbox'] = ''; */
}
?>
<div class="row">
    <div class="col-md-12">
        <div class="form__subcontent">
            <?php echo $frmSellerProduct->getFormTag(); ?>
            <div class="row">
                <div class="col-md-<?php echo ($urlFld) ? 6 : 12; ?>">
                    <div class="field-set">
                        <div class="caption-wraper"><label
                                class="field_label"><?php echo $frmSellerProduct->getField('selprod_title' . $siteLangId)->getCaption(); ?><span
                                    class="spn_must_field">*</span></label></div>
                        <div class="field-wraper">
                            <div class="field_cover">
                                <?php echo $frmSellerProduct->getFieldHtml('selprod_title' . $siteLangId); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($urlFld) { ?>
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_url_keyword')->getCaption(); ?><span
                                        class="spn_must_field">*</span></label></div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_url_keyword'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <?php if ($product_type != Product::PRODUCT_TYPE_SERVICE && $product_type != Product::PRODUCT_TYPE_CLASSIFIED) { ?>
                <?php if (false === Plugin::isActive('EasyEcom')) { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="setting-block">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_subtract_stock'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="setting-block">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_track_inventory'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="row">
                    <div class="selprod_threshold_stock_level_fld col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_threshold_stock_level')->getCaption(); ?>
                                    <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="right"
                                        title="<?php echo Labels::getLabel('LBL_Alert_stock_level_hint_info', $siteLangId); ?>"></i></label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_threshold_stock_level'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $frmSellerProduct->getField('selprod_min_order_qty')->getCaption(); ?>
                                    <span class="spn_must_field">*</span>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_min_order_qty'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
            if ($product_type == Product::PRODUCT_TYPE_DIGITAL) { ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $frmSellerProduct->getField('selprod_max_download_times')->getCaption(); ?>
                                    <span class="spn_must_field">*</span>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_max_download_times'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php echo $frmSellerProduct->getField('selprod_download_validity_in_days')->getCaption(); ?>
                                    <span class="spn_must_field">*</span>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_download_validity_in_days'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo $frmSellerProduct->getFieldHtml('selprod_condition'); ?>
            <?php } ?>
            <?php if ($product_type == Product::PRODUCT_TYPE_PHYSICAL) { ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_condition')->getCaption(); ?><span
                                        class="spn_must_field">*</span></label></div>
                            <div class="field-wraper">
                                <div class="field_cover"><?php echo $frmSellerProduct->getFieldHtml('selprod_condition'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if (null != $frmSellerProduct->getField('selprod_instant_delivery') && 1 != FatApp::getConfig('CONF_HIDE_PRICES', FatUtility::VAR_INT, 0)) { ?>
                        <div class="col-md-6">
                            <div class="field-set">
                                <div class="caption-wraper">
                                    <label class="field_label">
                                        <?php echo $frmSellerProduct->getField('selprod_instant_delivery')->getCaption(); ?><span
                                            class="spn_must_field">*</span>
                                    </label>
                                </div>
                                <div class="field-wraper">
                                    <div class="field_cover">
                                        <?php echo $frmSellerProduct->getFieldHtml('selprod_instant_delivery'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if (!in_array($product_type, [Product::PRODUCT_TYPE_DIGITAL, Product::PRODUCT_TYPE_CLASSIFIED])) {
                $col = 6;
                if ($hidden && $product_type == Product::PRODUCT_TYPE_SERVICE) {
                    $col = 12;
                }
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="setting-block">
                                <?php echo $frmSellerProduct->getFieldHtml('use_shop_policy'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-<?php echo $col; ?> use-shop-policy <?php echo $hidden; ?>">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_cancellation_age')->getCaption(); ?></label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_cancellation_age'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if ($product_type != Product::PRODUCT_TYPE_SERVICE) { ?>
                        <div class="col-md-<?php echo $col; ?> use-shop-policy <?php echo $hidden; ?>">
                            <div class="field-set">
                                <div class="caption-wraper"><label
                                        class="field_label"><?php echo $frmSellerProduct->getField('selprod_return_age')->getCaption(); ?></label>
                                </div>
                                <div class="field-wraper">
                                    <div class="field_cover">
                                        <?php echo $frmSellerProduct->getFieldHtml('selprod_return_age'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>

            <div class="row">
                <?php if (!in_array($product_type, [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) { ?>
                    <div class="selprod_cod_enabled_fld col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_cod_enabled')->getCaption(); ?></label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_cod_enabled'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                if ($product_type == Product::PRODUCT_TYPE_PHYSICAL && !empty($shipBySeller)) { ?>
                    <div class="selprod_fulfillment_type_fld col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_fulfillment_type')->getCaption(); ?></label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_fulfillment_type'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="field-set">
                        <div class="caption-wraper"><label
                                class="field_label"><?php echo $frmSellerProduct->getField('selprod_available_from')->getCaption(); ?><span
                                    class="spn_must_field">*</span></label></div>
                        <div class="field-wraper">
                            <div class="field_cover">
                                <?php echo $frmSellerProduct->getFieldHtml('selprod_available_from'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="setting-block">
                            <?php echo $frmSellerProduct->getFieldHtml('selprod_active'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (null != $frmSellerProduct->getField('selprod_cart_type')) { ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper"><label
                                    class="field_label"><?php echo $frmSellerProduct->getField('selprod_cart_type')->getCaption(); ?><span
                                        class="spn_must_field">*</span></label></div>
                            <div class="field-wraper">
                                <div class="field_cover"><?php echo $frmSellerProduct->getFieldHtml('selprod_cart_type'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if (null !== $selProdHidePricefld) { ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="setting-block">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_hide_price'); ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-text text-muted my-4">
                        <?php
                        $defaultCurrencyValue = '<span class="form-text text-muted" data-bs-toggle="tooltip" title="' . Labels::getLabel('LBL_SYSTEM_DEFAULT_CURRENCY.') . '">(' . CommonHelper::displayMoneyFormat($productMinSellingPrice, true, true) . ')</span>';
                        $errorMsg = Labels::getLabel('MSG_SELLING_PRICE_CANNOT_BE_LESS_THEN_MINIMUM_SELLING_PRICE_{MINIMUM-SELLING-PRICE}.');
                        echo CommonHelper::replaceStringData($errorMsg, ['{MINIMUM-SELLING-PRICE}' => CommonHelper::displayMoneyFormat($productMinSellingPrice) . $defaultCurrencyValue]);
                        ?>
                    </div>
                    <div class="js-scrollable table-wrap table-responsive">
                        <table id="optionsTable-js" class="table table-variants">
                            <thead>
                                <tr>
                                    <?php if (($selprod_id == 0 && !empty($availableOptions)) || !empty($optionValues)) { ?>
                                        <th style="min-width:100px;">
                                            <?php echo Labels::getLabel('LBL_Variant/Option', $siteLangId); ?>
                                        </th>
                                    <?php } ?>
                                    <th style="min-width:100px;">
                                        <?php echo Labels::getLabel('LBL_Cost_Price', $siteLangId); ?>
                                    </th>
                                    <?php $selPriceTitle = (FatApp::getConfig("CONF_PRODUCT_INCLUSIVE_TAX", FatUtility::VAR_INT, 0)) ? Labels::getLabel('LBL_This_price_is_including_the_tax_rates.', $siteLangId) : Labels::getLabel('LBL_This_price_is_excluding_the_tax_rates.', $siteLangId);
                                    $selPriceTitle .= ' ' . Labels::getLabel('LBL_Min_Selling_price', $siteLangId) . ' ' . CommonHelper::displayMoneyFormat($productMinSellingPrice, true, true);
                                    ?>
                                    <th style="min-width:100px;">
                                        <?php echo Labels::getLabel('LBL_Selling_Price', $siteLangId); ?>
                                        <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="right"
                                            title="<?php echo $selPriceTitle; ?>"></i>
                                    </th>
                                    <?php if (!in_array($product_type, [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) { ?>
                                        <th style="min-width:100px;">
                                            <?php echo Labels::getLabel('LBL_Quantity', $siteLangId); ?>
                                            <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="right"
                                                title="<?php echo CommonHelper::replaceStringData(Labels::getLabel('LBL_MAX_QUANTITY_CAN_BE_SET_UPTO_{MAX-RANGE}.'), ['{MAX-RANGE}' => SellerProduct::MAX_RANGE_OF_AVAILBLE_QTY]); ?>"></i>
                                        </th>

                                        <th style="min-width:100px;"><?php echo Labels::getLabel('LBL_SKU', $siteLangId); ?>
                                            <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="right"
                                                title="<?php echo Labels::getLabel('LBL_Stock_Keeping_Unit', $siteLangId) ?>"></i>
                                        </th>
                                    <?php } ?>
                                    <?php if (!empty($availableOptions) && $selprod_id == 0) { ?>
                                        <th style="min-width:100px;">
                                            <?php echo Labels::getLabel('LBL_ACTION', $siteLangId); ?>
                                        </th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($selprod_id == 0 && !empty($availableOptions)) {
                                    $i = $j = 0;
                                    foreach ($availableOptions as $optionKey => $optionValue) {
                                        if (SellerProduct::UPDATE_OPTIONS_COUNT < $i) {
                                            $j++;
                                            $i = 0;
                                        } ?>
                                        <tr>
                                            <td><?php echo str_replace("_", " | ", $optionValue); ?>
                                            </td>
                                            <td class="optionFld-js">
                                                <?php echo $frmSellerProduct->getFieldHtml('varients[' . $j . '][selprod_cost' . $optionKey . ']'); ?>
                                            </td>
                                            <td class="optionFld-js">
                                                <?php echo $frmSellerProduct->getFieldHtml('varients[' . $j . '][selprod_price' . $optionKey . ']'); ?>
                                            </td>
                                            <?php if ($product_type != Product::PRODUCT_TYPE_SERVICE) { ?>
                                                <td class="optionFld-js">
                                                    <?php echo $frmSellerProduct->getFieldHtml('varients[' . $j . '][selprod_stock' . $optionKey . ']'); ?>
                                                </td>

                                                <td class="optionFld-js fldSku">
                                                    <?php echo $frmSellerProduct->getFieldHtml('varients[' . $j . '][selprod_sku' . $optionKey . ']'); ?>
                                                </td>
                                            <?php } ?>
                                            <td>
                                                <button disabled="disabled" onclick="copyRowData(this)" type="button"
                                                    class="js-copy-btn btn btn-secondary btn-elevate btn-icon"
                                                    title="<?php echo Labels::getLabel('LBL_Copy_to_clipboard', $siteLangId) ?>">
                                                    <i class="fas fa-paste"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php
                                        $i++;
                                    } ?>
                                    <?php
                                } else { ?>
                                    <tr>
                                        <?php if (!empty($optionValues)) { ?>
                                            <td><?php echo implode(' | ', $optionValues); ?>
                                            </td>
                                        <?php } ?>
                                        <td><?php echo $frmSellerProduct->getFieldHtml('selprod_cost'); ?>
                                        </td>
                                        <td><?php echo $frmSellerProduct->getFieldHtml('selprod_price'); ?>
                                        </td>
                                        <?php if (!in_array($product_type, [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) { ?>
                                            <td><?php echo $frmSellerProduct->getFieldHtml('selprod_stock'); ?>
                                            </td>

                                            <td><?php echo $frmSellerProduct->getFieldHtml('selprod_sku'); ?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="field-set">
                        <div class="caption-wraper"><label class="field_label">
                                <?php echo $frmSellerProduct->getField('selprod_comments' . $siteLangId)->getCaption(); ?></label>
                        </div>
                        <div class="field-wraper">
                            <div class="field_cover">
                                <?php echo $frmSellerProduct->getFieldHtml('selprod_comments' . $siteLangId); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($product_type == Product::PRODUCT_TYPE_CLASSIFIED) { ?>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="field-set">
                            <div class="caption-wraper"><label class="field_label">
                                    <?php echo $frmSellerProduct->getField('selprod_features' . $siteLangId)->getCaption(); ?></label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('selprod_features' . $siteLangId); ?>
                                    <span
                                        class="form-text text-muted"><?php echo Labels::getLabel('MSG_ADD_|_SEPARTED_VALUES', $siteLangId); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            $languages = Language::getAllNames();
            unset($languages[$siteLangId]);
            $translatorSubscriptionKey = FatApp::getConfig('CONF_TRANSLATOR_SUBSCRIPTION_KEY', FatUtility::VAR_STRING, '');
            if (!empty($translatorSubscriptionKey) && count($languages) > 0) { ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="field-set mb-0">
                            <div class="caption-wraper"></div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frmSellerProduct->getFieldHtml('auto_update_other_langs_data'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php if (count($languages) > 0) { ?>
                <div class="row">
                    <div class="col-md-12">
                        <?php foreach ($languages as $langId => $langName) {
                            $layout = Language::getLayoutDirection($langId); ?>
                            <div class="accordion mt-4" id="specification-accordion">
                                <h6 class="dropdown-toggle" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne<?php echo $langId; ?>" aria-expanded="true"
                                    aria-controls="collapseOne<?php echo $langId; ?>"
                                    onclick="translateData(this, '<?php echo $siteLangId; ?>', '<?php echo $langId; ?>')">
                                    <?php echo Labels::getLabel('LBL_Inventory_Data_for', $siteLangId) ?>
                                    <?php echo $langName; ?>
                                </h6>
                                <div id="collapseOne<?php echo $langId; ?>" class="collapse collapse-js-<?php echo $langId; ?>"
                                    aria-labelledby="headingOne" data-bs-parent="#specification-accordion">
                                    <div class="p-4 mb-4 bg-gray rounded" dir="<?php echo $layout; ?>">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="field-set">
                                                    <div class="caption-wraper"><label
                                                            class="field_label"><?php echo $frmSellerProduct->getField('selprod_title' . $langId)->getCaption(); ?></label>
                                                    </div>
                                                    <div class="field-wraper">
                                                        <div class="field_cover">
                                                            <?php echo $frmSellerProduct->getFieldHtml('selprod_title' . $langId); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="field-set">
                                                    <div class="caption-wraper"><label
                                                            class="field_label"><?php echo $frmSellerProduct->getField('selprod_comments' . $langId)->getCaption(); ?></label>
                                                    </div>
                                                    <div class="field-wraper">
                                                        <div class="field_cover">
                                                            <?php echo $frmSellerProduct->getFieldHtml('selprod_comments' . $langId); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($product_type == Product::PRODUCT_TYPE_CLASSIFIED) { ?>
                                                <div class="col-md-12">
                                                    <div class="field-set">
                                                        <div class="caption-wraper"><label class="field_label">
                                                                <?php echo $frmSellerProduct->getField('selprod_features' . $langId)->getCaption(); ?></label>
                                                        </div>
                                                        <div class="field-wraper">
                                                            <div class="field_cover">
                                                                <?php echo $frmSellerProduct->getFieldHtml('selprod_features' . $langId); ?>
                                                                <span
                                                                    class="form-text text-muted"><?php echo Labels::getLabel('MSG_ADD_|_SEPARTED_VALUES', $siteLangId); ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
            <?php
            if ($product_type == Product::PRODUCT_TYPE_SERVICE) { ?>
                <div class="row justify-content-between">
                    <div class="col">
                        <div class="card h-100" id="available-slots">
                            <div class="card-head">
                                <div class="card-head-label">
                                    <h5 class="card-title">
                                        <?php echo Labels::getLabel('LBL_AVAILABLE_SLOTS', $siteLangId); ?> <i
                                            class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="right"
                                            title="<?php echo Labels::getLabel('MSG_SELLING_PRICE_CHARGED_BASED_ON_PER_SLOT', $siteLangId); ?>"></i>
                                    </h5>
                                </div>
                                <div class="card-head-toolbar">
                                    <button class="link-underline" id="addSlotBtn" type="button"
                                        title=" <?php echo (count($slotData) > 0) ? Labels::getLabel('BTN_UPDATE_SLOTS', $siteLangId) : Labels::getLabel('BTN_ADD_SLOTS', $siteLangId); ?>"
                                        onclick="serviceSlotsForm(<?php echo $selprod_id; ?>)"><?php echo ((count($slotData) > 0) ? Labels::getLabel('BTN_EDIT', $siteLangId) : Labels::getLabel('BTN_ADD', $siteLangId)); ?></button>
                                </div>
                            </div>
                            <div class="card-table" id="availableSlots">
                                <div id="shopSettingsBlock" class="table-wrap">
                                    <?php require_once 'search-service-slots.php'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="card h-100" id="unavailable-dates">
                            <div class="card-head">
                                <div class="card-head-label">
                                    <h5 class="card-title">
                                        <?php echo Labels::getLabel('LBL_BOOKABLE_DATES', $siteLangId); ?>
                                    </h5>
                                </div>
                            </div>
                            <div class="card-body" id="unAvailableDates">
                                <?php echo $frmSellerProduct->getFieldHtml('selprod_unavilable_date_type'); ?>
                                <div class="mt-3">
                                    <div class="flatpikr-custom-calendar flatpikr-custom-calendar-lg">
                                        <div class="js-datepicker calendar-pickup" id="datepickerJs"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
            if (in_array($product_type, [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED]) && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
                <div class="row  mt-4">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="setting-block">
                                <?php echo $frmSellerProduct->getFieldHtml('selprod_has_location'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" id="serviceMapDivJS">
                    <div class="col">
                        <div class="map-start">
                            <div class="address-map map-locator">
                                <div class="delivery-map" id="map" style="height: 620px;"></div>

                                <div class="form-on-map">
                                    <label class="field_label"
                                        for="pac-input"><?php echo Labels::getLabel('LBL_SERVICE_LOCATION', $siteLangId) ?></label>
                                    <div class="form-on-map-group">
                                        <div class="form-on-map-field">
                                            <input class="form-on-map-input pac-target-input" id="pac-input" type="text"
                                                placeholder="<?php echo Labels::getLabel('LBL_SEARCH_PRODUCT_LOCATION', $siteLangId); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                echo $frmSellerProduct->getFieldHtml('selprod_lng');
                echo $frmSellerProduct->getFieldHtml('selprod_lat');
            } ?>
            <div class="row">
                <div class="col-6">
                    <div class="field-set">
                        <div class="caption-wraper"><label class="field_label"></label></div>
                        <div class="field-wraper">
                            <div class="field_cover">
                                <?php echo $frmSellerProduct->getFieldHtml('btn_cancel'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 text-right">
                    <div class="field-set">
                        <div class="caption-wraper"><label class="field_label"></label></div>
                        <div class="field-wraper">
                            <div class="field_cover">
                                <?php echo $frmSellerProduct->getFieldHtml('btn_submit'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php echo $frmSellerProduct->getFieldHtml('selprod_product_id');
            echo $frmSellerProduct->getFieldHtml('selprod_urlrewrite_id');
            echo $frmSellerProduct->getFieldHtml('selprod_id');
            if ($product_type == Product::PRODUCT_TYPE_DIGITAL) {
                echo $frmSellerProduct->getFieldHtml('selprod_instant_delivery');
            }
            ?>
            </form>
            <?php echo $frmSellerProduct->getExternalJS(); ?>
        </div>
    </div>
</div>
<?php echo FatUtility::createHiddenFormFromData(array('product_id' => $product_id), array('name' => 'frmSearchSellerProducts')); ?>

<script type="text/javascript">
    var daysArr = <?php echo json_encode(TimeSlot::getDaysArr($siteLangId)); ?>;
    var ALL = "<?php echo Labels::getLabel('LBL_ALL', $siteLangId); ?>";
    $('[data-bs-toggle="tooltip"]').tooltip();
    var PERCENTAGE = <?php echo applicationConstants::PERCENTAGE; ?>;
    var FLAT = <?php echo applicationConstants::FLAT; ?>;
    var CONF_PRODUCT_SKU_MANDATORY =
        <?php echo FatApp::getConfig("CONF_PRODUCT_SKU_MANDATORY", FatUtility::VAR_INT, 1); ?>;
    var LBL_MANDATORY_OPTION_FIELDS =
        '<?php echo Labels::getLabel('LBL_Atleast_one_option_needs_to_be_added_before_creating_inventory_for_this_product', $siteLangId); ?>';
    var PRODUCT_TYPE_DIGITAL = <?php echo Product::PRODUCT_TYPE_DIGITAL; ?>;
    var PRODUCT_TYPE_SERVICE = <?php echo Product::PRODUCT_TYPE_SERVICE; ?>;
    var productType = <?php echo $product_type; ?>;
    $("document").ready(function () {
        var INVENTORY_TRACK = <?php echo Product::INVENTORY_TRACK; ?>;
        var INVENTORY_NOT_TRACK = <?php echo Product::INVENTORY_NOT_TRACK; ?>;
        var shippedBySeller = <?php echo $shippedBySeller; ?>;

        <?php if (in_array($product_type, [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED]) && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
            var lng = $('#selprod_lng').val() ?? 0;
            var lat = $('#selprod_lat').val() ?? 0;
            $.getScript(
                "https://maps.googleapis.com/maps/api/js?key=<?= FatApp::getConfig('CONF_GOOGLEMAP_API_KEY'); ?>&libraries=places",
                function () {
                    initMap(lat, lng); // Example Chandigarh coordinates
                });
        <?php } ?>
        if (productType == PRODUCT_TYPE_DIGITAL || shippedBySeller == 0) {
            $(".selprod_cod_enabled_fld").hide();
        }
        $("input[name='selprod_track_inventory']").change(function () {
            if ($(this).prop("checked") == false) {
                $("input[name='selprod_threshold_stock_level']").val(0);
                $("input[name='selprod_threshold_stock_level']").attr("disabled", "disabled");
            } else {
                $("input[name='selprod_threshold_stock_level']").removeAttr("disabled");
            }
        });

        $("input[name='selprod_track_inventory']").trigger('change');

        $("input[name='use_shop_policy']").change(function () {
            if ($(this).is(":checked")) {
                $('.use-shop-policy').addClass('hidden');
            } else {
                $('.use-shop-policy').removeClass('hidden');
            }
        });

        $("input[name='selprod_has_location']").change(function () {
            if ($(this).is(":checked")) {
                $('#serviceMapDivJS').removeClass('hidden');
            } else {
                $('#serviceMapDivJS').addClass('hidden');
            }
        });
        $("input[name='selprod_has_location']").trigger("change");

        $(document).on('keyup', ".optionFld-js input", function () {
            var currentObj = $(this);
            var showCopyBtn = true;
            if (currentObj.val().length > 0) {
                currentObj.parent().parent().find('input').each(function () {
                    if ($(this).parent().hasClass('fldSku') && CONF_PRODUCT_SKU_MANDATORY !=
                        1) {
                        return;
                    }
                    if ($(this).val().length == 0 || $(this).val() == 0) {
                        $(this).attr('class', 'error');
                        showCopyBtn = false;
                    }
                });
                currentObj.removeClass('error');
            } else {
                var allEmpty = true;
                currentObj.parent().parent().find('input').each(function () {
                    if ($(this).val().length > 0) {
                        allEmpty = false;
                    }
                });
                if (allEmpty) {
                    currentObj.parent().parent().find('input').each(function () {
                        $(this).removeClass('error');
                        showCopyBtn = false;
                    });
                } else {
                    currentObj.attr('class', 'error');
                    showCopyBtn = false;
                }
            }

            if (showCopyBtn == true) {
                currentObj.parent().parent().find('button').removeAttr("disabled");;
            } else {
                currentObj.parent().parent().find('button').attr("disabled", "disabled");;
            }

        });


        copyRowData = function (btn) {
            var copiedData = '';
            $(btn).parent().parent().find('input').each(function () {
                copiedData = copiedData + $(this).val() + '\t';
            });

            var copiedField = document.createElement('input');
            copiedField.value = copiedData;
            document.body.appendChild(copiedField)
            copiedField.select();
            document.execCommand("copy", false);
            copiedField.remove();

            $(btn).attr('title', langLbl.copied);
            $(btn).addClass('clicked');
        }

    });


    $(document).on('paste', '.optionFld-js input', function (e) {
        e.preventDefault();
        var pastedData = e.originalEvent.clipboardData.getData('text');
        var pastedDataArr = pastedData.split('\t');
        if (1 < pastedDataArr.length) {
            var count = 0;
            $(this).parent().parent().find('input').each(function () {
                $(this).val('')
                $(this).val(pastedDataArr[count])
                count = parseInt(count) + 1;
            });
            $(this).parent().parent().next().children().children().first().focus();
        } else {
            $(this).val(pastedDataArr)
        }
        $(this).parent().parent().find('button').removeAttr("disabled");
        $('.js-copy-btn').attr('title', langLbl.copyToClipboard);
        $('.js-copy-btn').removeClass('clicked');
    });

    let flatpickrInstance;
    let unavilableDates = {};

    <?php if ($product_type == Product::PRODUCT_TYPE_SERVICE) {
        $langCode = strtolower(CommonHelper::getLangCode())
            ?>
        $(document).ready(function () {
            const selectedType = $('input[name="selprod_unavilable_date_type"]:checked').val();
            unavilableDates[selectedType] =
                <?php echo json_encode(array_column($unavilableDates, 'rdate_date')); ?>;
            flatpickrInstance = flatpickr("#datepickerJs", {
                mode: "multiple",
                dateFormat: "Y-m-d ",
                minDate: "today",
                locale: "<?php echo $langCode ?>",
                inline: true,
                defaultDate: unavilableDates[selectedType],
                onChange: function (selectedDates, dateStr, instance) {
                    const type = $('input[name="selprod_unavilable_date_type"]:checked').val();
                    unavilableDates[type] = selectedDates.map(date =>
                        instance.formatDate(date, "Y-m-d")
                    );
                }
            });

            $('input[name="selprod_unavilable_date_type"]').on('change', function () {
                const prevType = $('input[name="selprod_unavilable_date_type"]:not(:checked)')
                    .val(); // optional
                const newType = $(this).val();
                if (flatpickrInstance) {
                    const currentDates = flatpickrInstance.selectedDates.map(date =>
                        flatpickrInstance.formatDate(date, "Y-m-d")
                    );
                    const currentType = $('input[name="selprod_unavilable_date_type"]:not(:checked)').val();
                    if (currentType) {
                        unavilableDates[currentType] = currentDates;
                    }
                    const newDates = unavilableDates[newType] || [];
                    flatpickrInstance.clear();
                    flatpickrInstance.setDate(newDates);
                }
            });
        });
    <?php } ?>
</script>