<?php
$markers = [];

?>
<div class="interactive-stores">
    <div class="interactive-stores-map">
        <div class="map-loader is-loading">
            <svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="50px" height="50px"
                viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve">
                <path fill="#fff"
                    d="M43.935,25.145c0-10.318-8.364-18.683-18.683-18.683c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615c8.072,0,14.615,6.543,14.615,14.615H43.935z">
                    <animateTransform attributeType="xml" attributeName="transform" type="rotate" from="0 25 25"
                        to="360 25 25" dur="0.6s" repeatCount="indefinite">
                    </animateTransform>
                </path>
            </svg>
        </div>
        <div class="canvas-map" id="shopMap--js">
        </div>
    </div>
</div>
<button type="button" class="btn-list" data-bs-dismiss="modal" aria-label="Close">
    <svg class="svg" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
        fill="currentColor">
        <path
            d="M8 4H21V6H8V4ZM3 3.5H6V6.5H3V3.5ZM3 10.5H6V13.5H3V10.5ZM3 17.5H6V20.5H3V17.5ZM8 11H21V13H8V11ZM8 18H21V20H8V18Z">
        </path>
    </svg>
    <span class="btn-txt"><?php echo Labels::getLabel('LBL_LIST_VIEW', $siteLangId); ?></span>

</button>
<ul class="interactive-stores-list stores" id="mapShops--js">
    <?php
    include(CONF_THEME_PATH . 'shops/search-list-map-view.php'); ?>
</ul>
<script>
    $(function() {
        initMutipleMapMarker(markers, 'shopMap--js', getCookie('_ykGeoLat'), getCookie('_ykGeoLng'), dragCallback);
    });
</script>