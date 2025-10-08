<?php $this->includeTemplate('_partial/dashboardNavigation.php');

if (isset($frm) && null != $frm) {
    $frm->setFormTagAttribute('class', 'form');
    $frm->developerTags['colClassPrefix'] = 'col-md-';
    $frm->developerTags['fld_default_col'] = 4;
    $frm->setFormTagAttribute('onsubmit', 'saveSettings($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');

    $fldSubmit = $frm->getField('btn_submit');
    $frm->developerTags['fld_default_col'] = 2;
    $fldSubmit->setFieldTagAttribute('class', 'btn btn-brand btn-wide');

    $fld = $frm->getField('location_autocomplete');
    $fld->overrideFldType('search');
    $fld->developerTags['col'] = 7;
    $fld->setFieldTagAttribute('class', 'form-input form-on-map-input');
    $fld->setFieldTagAttribute('id', 'searchmyaddress');
    $fld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $siteLangId));
    $fld->htmlAfterField = '<button class="icn-detect" type="button" onclick="loadGeoLocationDelivery(); return false;">
                            <svg class="svg" width="16" height="16">
                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#geo-location">
                            </use></svg></button>';
    $fld->fieldWrapper = ['<div class="form-on-map-field">', '</div>'];
    $fld = $frm->getField('suc_delivery_radius');
    $fld->setFieldTagAttribute('class', 'radiusJs');
    $fld->developerTags['col'] = 3;
}
?>

<div class="content-wrapper content-space">
    <?php
    $data = [
        'headingLabel' => Labels::getLabel('LBL_UPDATE_YOUR_DELIVERY_LOCATION', $siteLangId),
        'siteLangId' => $siteLangId,
    ];
    $this->includeTemplate('_partial/header/content-header.php', $data); ?>

    <div class="content-body">
        <div class="card">
            <div class="card-body p-0">
                <?php if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) { ?>
                    <div class="card-head border-0 py-4">
                        <div class="card-head-label">
                            <h5 class="card-title"><?php echo Labels::getLabel('LBL_DELIVERY_ZIP_CODES', $siteLangId); ?>
                            </h5>
                            <p class="form-text text-muted">
                                <?php echo Labels::getLabel('LBL_PLEASE_ENTER_ZIP_CODES', $siteLangId); ?>
                            </p>
                        </div>
                    </div>
                    <div class="card-body">
                        <input type="text" class="tagifyJs"
                            placeholder="<?php echo Labels::getLabel('LBL_SEARCH_ZIP_CODE', $siteLangId); ?>"
                            value='<?php echo json_encode($zipCodes); ?>' <?php echo empty($shopZipCodes) ? 'readonly' : ''; ?>>
                        <?php if (empty($shopZipCodes)) { ?>
                            <span
                                class="form-text text-muted"><?php echo Labels::getLabel('LBL_DELIVERY_ZIP_CODES_ARE_NOT_AVAILABLE'); ?></span>
                        <?php } ?>
                    </div>

                    <script>
                        bindTagify = function () {
                            var input = document.querySelectorAll('.tagifyJs');
                            var list = '<?php echo json_encode($shopZipCodes); ?>';
                            input.forEach(function (element) {
                                tagify = new Tagify(element, {
                                    enforceWhitelist: true,
                                    whitelist: JSON.parse(list),
                                    dropdown: {
                                        position: 'input',
                                        enabled: 0 // show suggestions dropdown after 1 typed character
                                    }
                                }).on('dropdown:select', bindZipCode).on('remove', removeZipCode);
                            });
                        };
                        /* Bind Tagify */
                        bindZipCode = function (e) {
                            fcom.ajax(fcom.makeUrl('DeliveryStaff', "bindZipCode"), 'zip_code=' + e.detail.data.value,
                                function (t) { }, {
                                fOutMode: 'json'
                            });
                        }

                        removeZipCode = function (e) {
                            fcom.ajax(fcom.makeUrl('DeliveryStaff', 'removeZipCode'), 'zip_code=' + e.detail.data.value,
                                function (t) { }, {
                                fOutMode: 'json'
                            });
                        }

                        bindTagify();
                    </script>
                <?php } else { ?>
                    <div class="map-wrap">
                        <div class="address-map map-locator">
                            <div class="delivery-map" id="map" data-autocomplete="searchmyaddress" data-sync-form-to-map="0"
                                data-sync-latlng-only="1"
                                data-radius="<?php echo CommonHelper::getDeliveryRadius(CommonHelper::IN_METERS); ?>">
                            </div>
                            <div class="form-on-map">
                                <?php echo $frm->getFormHtml(); ?>
                                <p class="form-text text-muted">
                                    <?php $lbl = Labels::getLabel('LBL_DEFAULT_RADIUS_{RADIUS}KM`S_WILL_BE_CONSIDERED_IF_BLANK.', $siteLangId);
                                    echo CommonHelper::replaceStringData($lbl, ['{RADIUS}' => CommonHelper::getDeliveryRadius(parentRadiusOnly: true)]); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <script>
                        $(window).on('load', function () {
                            initMap("<?php echo $userLatLng['user_delivery_lat'] ?? 'null'; ?>",
                                "<?php echo $userLatLng['user_delivery_lng'] ?? 'null'; ?>");
                        });
                    </script>
                <?php } ?>
            </div>
        </div>
    </div>
</div>