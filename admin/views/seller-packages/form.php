<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$fld = $frm->getField('spackage_commission_rate');
$fld->developerTags['colWidthValues'] = [null, '6 mainPkgFlds', null, null];

$fld = $frm->getField('spackage_products_allowed');
$fld->developerTags['colWidthValues'] = [null, '6 mainPkgFlds', null, null];

if (!FatApp::getConfig('CONF_WITHOUT_PROD_VARIANTS', FatUtility::VAR_INT, 0)) {
    $fld = $frm->getField('spackage_inventory_allowed');
    $fld->developerTags['colWidthValues'] = [null, '6 mainPkgFlds', null, null];
}

$fld = $frm->getField('spackage_images_per_product');
$fld->developerTags['colWidthValues'] = [null, '6 mainPkgFlds', null, null];

$fld = $frm->getField('spackage_type');
$fld->setFieldTagAttribute('id', 'sPkgType');
$fld->setFieldTagAttribute('onChange', 'showHideFldOnPkgTypeChange()');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];

$fld = $frm->getField('spackage_listing_priority');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];

$fld = $frm->getField('spackage_active');
HtmlHelper::configureSwitchForCheckbox($fld);
$fld->developerTags['noCaptionTag'] = true;

$fld = $frm->getField('spackage_override');
HtmlHelper::configureSwitchForCheckbox($fld);
$fld->developerTags['noCaptionTag'] = true;

$fld = $frm->getField('spackage_display_order');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0)) {
    $fld = $frm->getField('spackage_rfq_offers_allowed');
    $fld->developerTags['colWidthValues'] = [null, '6', null, null];
}

require_once(CONF_THEME_PATH . '_partial/listing/form.php');
?>
<script>
    var typeAddon = <?php echo SellerPackages::ADDON_TYPE; ?>;

    function showHideFldOnPkgTypeChange() {
        if ($('#sPkgType').find(":selected").val() == typeAddon) {
            $('.mainPkgFlds').hide();
        } else {
            $('.mainPkgFlds').show();
        }
    }
    $(document).ready(function() {
        showHideFldOnPkgTypeChange();
    });
</script>