<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)) { ?>
    <div class="g-map" id="map" style="height:500px"></div>
    <script>
        var lat = (!$('#lat').val()) ? 0 : $('#lat').val();
        var lng = (!$('#lng').val()) ? 0 : $('#lng').val();
        initMap(lat, lng);
    </script>
<?php } ?>