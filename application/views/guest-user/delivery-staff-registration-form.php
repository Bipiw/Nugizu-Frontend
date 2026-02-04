<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$logoUrl = UrlHelper::generateUrl();
$imgDataType = '';
$logoWidth = '';
$fileData = AttachedFile::getAttachment(AttachedFile::FILETYPE_FRONT_LOGO, 0, 0, $siteLangId, false);
$uploadedTime = AttachedFile::setTimeParam($fileData['afile_updated_at']);
if (AttachedFile::FILE_ATTACHMENT_TYPE_SVG == $fileData['afile_attachment_type']) {
    $siteLogo = UrlHelper::getStaticImageUrl($fileData['afile_physical_path']) . $uploadedTime;
    $imgDataType = 'data-type="svg"';
    $logoWidth = 'width="120"';
} else {
    $aspectRatioArr = AttachedFile::getRatioTypeArray($siteLangId);
    $siteLogo = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'siteLogo', array($siteLangId), CONF_WEBROOT_FRONT_URL) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
}

$distanceShippingModule = FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0);
$loadMap = ($distanceShippingModule && Shipping::DLV_HANDLING_TYPE_RADIUS == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE'));
?>

<main id="main" class="main">
    <section class="section">
        <div class="container">
            <div class="delivery-staff-registration">
                <div class="delivery-staff-registration-head">
                    <a class="logo" href="<?php echo $logoUrl; ?>">
                        <img <?php if ($fileData['afile_aspect_ratio'] > 0) { ?>
                                data-ratio="<?php echo $aspectRatioArr[$fileData['afile_aspect_ratio']]; ?>" <?php } ?>
                            src="<?php echo $siteLogo; ?>"
                            alt="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                            title="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>">
                    </a>
                    <h2 class="h2">
                        <?php echo Labels::getLabel('LBL_REGISTER_AS_DELIVERY_STAFF', $siteLangId); ?>
                    </h2>
                </div>
                <div class="section-body">
                    <div class="map-wrap">
                        <?php if ($loadMap) { ?>
                            <div class="map-start deliveryLocationMapJs">
                                <h4 class="title">
                                    <?php echo Labels::getLabel('LBL_MARK_YOUR_DELIVERY_LOCATION', $siteLangId); ?>
                                </h4>
                                <div class="address-map map-locator">
                                    <div class="delivery-map" id="map" data-autocomplete="searchmyaddress"
                                        data-sync-form-to-map="0" data-sync-latlng-only="1"
                                        data-radius="<?php echo CommonHelper::getDeliveryRadius(CommonHelper::IN_METERS); ?>">
                                    </div>
                                    <div class="form-on-map">
                                        <div class="form-on-map-group">
                                            <div class="form-on-map-field">
                                                <gmp-place-autocomplete class="gmp-place-autocomplete" id="searchmyaddress"
                                                    type="text"
                                                    placeholder="<?php echo Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $siteLangId); ?>"></gmp-place-autocomplete>
                                                <button class="icn-detect" type="button"
                                                    onclick="loadGeoLocationDelivery(); return false;">
                                                    <svg class="svg" width="16" height="16">
                                                        <use
                                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#geo-location">
                                                        </use>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    function loadMap() {
                                        var lat = (!$('#lat').val()) ? 0 : $('#lat').val();
                                        var lng = (!$('#lng').val()) ? 0 : $('#lng').val();
                                        initMap(lat, lng);
                                    }
                                    $(window).on('load', function () {
                                        if ('' == $('#map').html()) {
                                            loadMap();
                                        }
                                    });
                                </script>
                            </div>
                        <?php } ?>
                        <div class="map-end registerationFormJs">
                            <?php if ($loadMap) { ?>
                                <h4 class="title">
                                    <?php echo Labels::getLabel('LBL_GENERAL_INFORMATION', $siteLangId); ?>
                                </h4>
                            <?php } ?>
                            <div class="map-end-body" id="sign-up">
                                <?php require_once(CONF_THEME_PATH . 'guest-user/delivery-staff-register-form-detail.php'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include(CONF_THEME_PATH . '_partial/footer-part/fonts.php');

$mapApiKey = FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, '');
if (!empty($mapApiKey)) { ?>
    <script async
        src="https://maps.googleapis.com/maps/api/js?key=<?php echo $mapApiKey; ?>&libraries=places,marker&callback=loadMap&v=weekly"
        defer>
        </script>
<?php }
