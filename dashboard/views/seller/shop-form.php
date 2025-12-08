<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
HtmlHelper::formatFormFields($shopFrm, 4);
$shopFrm->setFormTagAttribute('onsubmit', 'setupShop(this); return(false);');
$shopFrm->setFormTagAttribute('class', 'form form--horizontal');

$countryFld = $shopFrm->getField('shop_country_code');
$countryFld->setFieldTagAttribute('id', 'shop_country_code');
$countryFld->setFieldTagAttribute('onChange', 'getStatesByCountryCode(this.value,' . $stateId . ',\'#shop_state\', \'state_code\')');
$countryFld->setFieldTagAttribute('class', 'addrCountryJs');
$stateFld = $shopFrm->getField('shop_state');
$stateFld->setFieldTagAttribute('id', 'shop_state');
$stateFld->setFieldTagAttribute('class', 'addrStateCodeJs');
$urlFld = $shopFrm->getField('urlrewrite_custom');
$urlFld->setFieldTagAttribute('id', "urlrewrite_custom");
$urlFld->setFieldTagAttribute('onkeyup', "getUniqueSlugUrl(this,this.value,$shop_id)");
$urlFld->htmlAfterField = "<p class='note' id='shopurl'>" . UrlHelper::generateFullUrl('Shops', 'View', array($shop_id), '/') . '</p>';
$IDFld = $shopFrm->getField('shop_id');
$IDFld->setFieldTagAttribute('id', "shop_id");
$identiFierFld = $shopFrm->getField('shop_identifier');
$identiFierFld->setFieldTagAttribute('onkeyup', "Slugify(this.value,'urlrewrite_custom','shop_id','shopurl')");
$variables = array('language' => $language, 'siteLangId' => $siteLangId, 'shop_id' => $shop_id, 'action' => $action);
$postalCode = $shopFrm->getField('shop_postalcode');
$postalCode->setFieldTagAttribute('id', "postal_code");
$postalCode->setFieldTagAttribute('class', 'addrPostCodeJs');

$latFld = $shopFrm->getField('shop_lat');
$latFld->setFieldTagAttribute('id', "lat");
$lngFld = $shopFrm->getField('shop_lng');
$lngFld->setFieldTagAttribute('id', "lng");

$fld = $shopFrm->getField('shop_pickup_interval');
$fld->htmlAfterField = '<span class="form-text text-muted">' . Labels::getLabel('LBL_SHOP_PICKUP_INTERVAL_INFO', $siteLangId) . ' </span>';

$btnSubmit = $shopFrm->getField('btn_submit');
$btnSubmit->setFieldTagAttribute('class', "btn btn-brand btn-wide");

$fld = $shopFrm->getField('shop_invoice_codes');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];
$fld->addFieldTagAttribute('maxlength', Shop::GOVT_INFO_LEN);

$fld = $shopFrm->getField('shop_ship_by_me');
if ($fld != null) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->setFieldTagAttribute('class', 'shipByShopJs');
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '4', null, null];
}
$fld = $shopFrm->getField('shop_order_broadcasting');
if ($fld != null) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->setWrapperAttribute('class', 'orderBroadCastingJs');
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '4', null, null];
}

$fld = $shopFrm->getField('shop_use_manual_shipping_rates');
if ($fld != null) {
    $fld->setWrapperAttribute('class', 'manualShippingRatesJs');
}

$fld = $shopFrm->getField('shop_fulfillment_type');
if ($fld != null) {
    $fld->setFieldTagAttribute('class', 'fulfillmentTypeJs');
}

$fld = $shopFrm->getField('shop_delivery_radius');
if ($fld != null) {
    $fld->setWrapperAttribute('class', 'deliveryRadiusJs');
}
$fld = $shopFrm->getField('shop_instant_delivery');
if ($fld != null) {
    $fld->setWrapperAttribute('class', 'instantDeliveryJs');
}
?>
<div class="card-body ">
    <?php echo $shopFrm->getFormHtml(); ?>
    <?php if (FatApp::getConfig('CONF_ENABLE_GEO_LOCATION', FatUtility::VAR_INT, 0) || FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)) { ?>
        <div class="g-map" id="map" style="height:500px;display:none;"></div>
        <script>
            var lat = (!$('#lat').val()) ? 40.72 : $('#lat').val();
            var lng = (!$('#lng').val()) ? -73.96 : $('#lng').val();

            // have added defauly values for the map as 0,0 is not supported.
            initMap(lat, lng);
            setTimeout(() => {
                if ('' == $('#map').html()) {
                    $('#map').remove();
                } else {
                    $('#map').fadeIn();
                }
            }, 1500);
        </script>
    <?php } ?>
</div>