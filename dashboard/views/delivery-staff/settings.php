<?php $this->includeTemplate('_partial/dashboardNavigation.php');

$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 4;
$frm->setFormTagAttribute('onsubmit', 'saveSettings($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');

$fldSubmit = $frm->getField('btn_submit');
$frm->developerTags['fld_default_col'] = 3;
$fldSubmit->setFieldTagAttribute('class', 'btn btn-brand btn-wide');

$fld = $frm->getField('location_autocomplete');
$fld->developerTags['col'] = 6;
$fld->setFieldTagAttribute('class', 'form-on-map-input');
$fld->setFieldTagAttribute('id', 'searchmyaddress');
$fld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_SEARCH_DELIVERY_LOCATION', $siteLangId));
$fld->htmlAfterField = '<button class="icn-detect" type="button" onclick="loadGeoLocation(); return false;">
                            <svg class="svg" width="16" height="16">
                                <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#geo-location">
                                </use>
                            </svg>
                        </button>';

$fld = $frm->getField('suc_delivery_radius');
$fld->setFieldTagAttribute('class', 'radiusJs');
$fld->developerTags['col'] = 3;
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
            <div class="card-body">
                <p class="badge badge-success mb-4">
                    <?php $lbl = Labels::getLabel('LBL_DEFAULT_RADIUS_{RADIUS}KM`S_WILL_BE_CONSIDERED_IF_BLANK.', $siteLangId);
                    echo  CommonHelper::replaceStringData($lbl, ['{RADIUS}' => CommonHelper::getDeliveryRadius(adminRadiusOnly: true)]); ?>
                </p>
                <div class="address-map">
                    <div class="delivery-map" id="map" data-autocomplete="searchmyaddress" data-sync-form-to-map="0" data-sync-latlng-only="1" data-radius="<?php echo CommonHelper::getDeliveryRadius(CommonHelper::IN_METERS); ?>">
                    </div>
                    <div class="form-on-map">
                        <div class="form-on-map-group">
                            <div class="form-on-map-field">
                                <?php echo $frm->getFormHtml(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    /* $(document).ready(function() {
                        setTimeout(() => {
                        }, 1000);
                    }); */
                    $(window).on('load', function() {
                        initMap("<?php echo $userLatLng['user_lat']; ?>", "<?php echo $userLatLng['user_lng']; ?>");
                    });
                </script>
            </div>
        </div>
    </div>
</div>