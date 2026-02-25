<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$autoCompleteField = $autoCompleteField ?? false;
if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)) { ?>
    <div class="distance-map">
        <h4 class="title">
            <?php echo Labels::getLabel('LBL_MARK_DELIVERY_LOCATION', $siteLangId); ?>
        </h4>
        <div class="distance-map-body">
            <div class="delivery-map" id="map" data-autocomplete="searchmyaddress" data-sync-form-to-map="0"
                data-sync-latlng-only="1"
                data-radius="<?php echo CommonHelper::getDeliveryRadius(CommonHelper::IN_METERS); ?>">
            </div>
            <?php if ($autoCompleteField) { ?>
                <div class="form-on-map">
                    <div class="form-on-map-group">
                        <div class="form-on-map-field">
                            <gmp-place-autocomplete class="gmp-place-autocomplete" id="searchmyaddress"
                                placeholder="<?php echo Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $siteLangId); ?>">
                            </gmp-place-autocomplete>
                            <button class="icn-detect" type="button" onclick="loadGeoLocation(); return false;">
                                <svg class="svg" width="16" height="16">
                                    <use
                                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#geo-location">
                                    </use>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <script>
        var lat = (!$('#lat').val()) ? 0 : $('#lat').val();
        var lng = (!$('#lng').val()) ? 0 : $('#lng').val();
    </script>
<?php } ?>