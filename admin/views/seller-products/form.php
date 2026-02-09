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

$fld = $frm->getField('selprod_has_location');
if (null != $fld) {
    HtmlHelper::configureSwitchForCheckbox($fld);
    $fld->developerTags['noCaptionTag'] = true;
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
    $fld->htmlAfterField = '<div class="distance-map" id="serviceMapDivJS">
                        <div class="distance-map-body">
                        <div class="delivery-map" data-autocomplete="pac-input" id="map" style="height: 400px; width: 400px;"></div>
                            <div class="form-on-map">
                                <div class="form-on-map-group">
                                    <div class="form-on-map-field">
                                        <gmp-place-autocomplete class="gmp-place-autocomplete" id="pac-input" type="text" placeholder="' . Labels::getLabel('LBL_SEARCH_PRODUCT_LOCATION', $siteLangId) . '"></gmp-place-autocomplete>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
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
    $("document").ready(function () {
        <?php if ($shippedBySeller == 0) { ?>
            $(".selprod_cod_enabled_fld").hide();
        <?php } ?>
        $("#selprod_track_inventory").trigger('change');
        var includeEditor = false;
        <?php if (($product_type == Product::PRODUCT_TYPE_SERVICE || $product_type == Product::PRODUCT_TYPE_CLASSIFIED)  && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
            var lng = $('#selprod_lng').val() ?? 0;
            var lat = $('#selprod_lat').val() ?? 0;
            initMap(lat, lng);
        <?php } ?>
        $("input[name='selprod_has_location']").change(function () {
            if ($(this).is(":checked")) {
                $('#serviceMapDivJS').removeClass('hidden');
            } else {
                $('#serviceMapDivJS').addClass('hidden');
            }
        });
        $("input[name='selprod_has_location']").trigger("change");
    });
    $(document).on("click", "#copyBtn", function (e) {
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

    async function initMap(lat, lng) {
        // 1. Sanitize Coordinates
        lat = parseFloat(lat) || 40.72;
        lng = parseFloat(lng) || -73.96;
        const center = {
            lat: lat,
            lng: lng
        };

        const {
            Map
        } = await google.maps.importLibrary("maps");
        const {
            AdvancedMarkerElement
        } = await google.maps.importLibrary("marker");
        const {
            Place
        } = await google.maps.importLibrary("places");

        map = new Map(document.getElementById("map"), {
            center: center,
            zoom: 12,
            fullscreenControl: false,
            mapId: "DEMO_MAP_ID",
        });

        marker = new AdvancedMarkerElement({
            map: map,
            position: center,
            gmpDraggable: true,
            title: "Product Location"
        });

        marker.addListener("dragend", () => {
            const pos = marker.position;
            $('#selprod_lat').val(pos.lat);
            $('#selprod_lng').val(pos.lng);
        });

        const autocompleteElement = document.getElementById("pac-input");

        autocompleteElement.addEventListener("gmp-select", async ({
            placePrediction
        }) => {

            const selectedPlace = placePrediction.toPlace();

            await selectedPlace.fetchFields({
                fields: ["location", "displayName"]
            });

            if (!selectedPlace.location) {
                console.error("No location data available for this selection.");
                return;
            }

            const newPos = {
                lat: selectedPlace.location.lat(),
                lng: selectedPlace.location.lng()
            };

            marker.position = newPos;
            map.panTo(newPos);

            $('#selprod_lat').val(newPos.lat);
            $('#selprod_lng').val(newPos.lng);
        });
    }
</script>