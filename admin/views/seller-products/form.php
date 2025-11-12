<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($frm);
$fld = $frm->getField('use_shop_policy');
if ($fld) {
    $fld->setFieldTagAttribute('class', "fieldsVisibilityJs");
}


if ($productOptions) {
    $colVal = 12;
    if ((count($productOptions) % 2) != 0) {
        end($productOptions);
        $colVal = 6;
    }

    foreach ($productOptions as $key => $option) {
        $option_name = ($option['option_name'] != '') ? $option['option_name'] : $option['option_identifier'];
        $fld = $frm->getField('selprodoption_optionvalue_id[' . $option['option_id'] . ']');
        $fld->developerTags['colWidthValues'] = [null, 6, null, null];
    }

    $fld = $frm->getField('selprod_user_shop_name');
    $fld->developerTags['colWidthValues'] = [null, $colVal, null, null];
}
$fld = $frm->getField('selprod_user_shop_name');
$fld->setFieldTagAttribute('disabled', "disabled");


$fld = $frm->getField('selprod_threshold_stock_level');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
    HtmlHelper::addFieldLabelInfo($frm, 'selprod_threshold_stock_level', Labels::getLabel('MSG_ALERT_STOCK_LEVEL_HINT_INFO', $siteLangId), ['id' => 'selprod_threshold_stock_level']);
}

$fld = $frm->getField('selprod_cost');
if ($fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_price');
if (null != $fld) {
    $selPriceTitle = (FatApp::getConfig("CONF_PRODUCT_INCLUSIVE_TAX", FatUtility::VAR_INT, 0)) ? Labels::getLabel('LBL_THIS_PRICE_IS_INCLUDING_THE_TAX_RATES.', $siteLangId) : Labels::getLabel('LBL_THIS_PRICE_IS_EXCLUDING_THE_TAX_RATES.', $siteLangId);
    $selPriceTitle .= ' ' . Labels::getLabel('LBL_MIN_SELLING_PRICE', $siteLangId) . ' ' . CommonHelper::displayMoneyFormat($productMinSellingPrice, true, true);

    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
    HtmlHelper::addFieldLabelInfo($frm, 'selprod_price', $selPriceTitle);
}


$fld = $frm->getField('selprod_stock');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_sku');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
    HtmlHelper::addFieldLabelInfo($frm, 'selprod_sku', Labels::getLabel('LBL_STOCK_KEEPING_UNIT', $siteLangId));
}

$fld = $frm->getField('selprod_available_from');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_active');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
}

$fld = $frm->getField('selprod_min_order_qty');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}
$fld = $frm->getField('selprod_fulfillment_type');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_return_age');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_cancellation_age');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_max_download_times');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_download_validity_in_days');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_condition');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}
$fld = $frm->getField('selprod_instant_delivery');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('use_shop_policy');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
}

$fld = $frm->getField('selprod_cod_enabled');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
    $fld->setWrapperAttribute('class', 'selprod_cod_enabled_fld');
}

$fld = $frm->getField('selprod_fulfillment_type');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_cart_type');
if (null != $fld) {
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

$fld = $frm->getField('selprod_hide_price');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
}

$fld = $frm->getField('selprod_subtract_stock');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
    $fld->developerTags['noCaptionTag'] = true;
}

$fld = $frm->getField('selprod_track_inventory');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
    $fld->addFieldtagAttribute('id', 'selprod_track_inventory');
}

$fld = $frm->getField('selprod_url_keyword');
if (null != $fld) {
    $fld->setFieldTagAttribute('id', "urlrewrite_custom");
    $fld->htmlAfterField = '<div class="form-text text-muted d-flex justify-content-between"><span id="linkText">' . HtmlHelper::seoFriendlyUrl(UrlHelper::generateFullUrl('Products', 'View', array($recordId), CONF_WEBROOT_FRONT_URL)) . '</span> <a href="javascript:void(0)" id="copyBtn"><svg class="svg" width="20" height="20">
    <use xlink:href="images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#copy-to-all">
    </use>
</svg></a></div>';
    $fld->setFieldTagAttribute('onkeyup', "getUniqueSlugUrl(this,this.value,$recordId)");
}

$formTitle = Labels::getLabel('LBL_SELLER_INVENTORY_SETUP', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form.php');
?>

<script type="text/javascript">
    $("document").ready(function() {
        <?php if ($shippedBySeller == 0) { ?>
            $(".selprod_cod_enabled_fld").hide();
        <?php } ?>
        $("#selprod_track_inventory").trigger('change');
        var includeEditor = false;
    });
    $(document).on("click", "#copyBtn", function(e) {
        var textToCopy = $("#linkText a").attr("href") || $("#linkText").text();

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(textToCopy);
            fcom.displaySuccessMessage("<?php echo Labels::getLabel('LBL_COPIED_TO_CLIPBOARD', $siteLangId); ?>");
        } else {
            var temp = $("<input>");
            $("body").append(temp);
            temp.val(textToCopy).select();
            document.execCommand("copy");
            fcom.displaySuccessMessage("<?php echo Labels::getLabel('LBL_COPIED_TO_CLIPBOARD', $siteLangId); ?>");
            temp.remove();
        }
    });
</script>