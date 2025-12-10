<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$frm->setFormTagAttribute('onsubmit', 'setupBookableDates($("#frm_fat_id_frmUnavailableDates")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'bookableDatesForm(' . $selprod_id . ');');
$frm->setFormTagAttribute('class', 'form modalFormJs');

$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 5;

?>
<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_BOOKABLE_DATES', $siteLangId); ?>
    </h5>
</div>
<div class="modal-body form-edit">
    <div class="form-edit-head">
        <nav class="nav nav-tabs navTabsJs">
            <a class="nav-link" href="javascript:void(0);" onclick="serviceSlotsForm(<?php echo $selprod_id; ?>);" title="<?php echo Labels::getLabel('LBL_SERVICE_SLOT', $siteLangId); ?>">
                <?php echo Labels::getLabel('LBL_SERVICE_SLOT', $siteLangId); ?>
            </a>
            <a class="nav-link active" href="javascript:void(0);" onclick="bookableDatesForm(<?php echo $selprod_id; ?>);" title="<?php echo Labels::getLabel('LBL_UNAVILABLE_DATES', $siteLangId); ?>">
                <?php echo Labels::getLabel('LBL_BOOKABLE_DATES', $siteLangId); ?>
            </a>
        </nav>
    </div>
    <div class="form-edit-body loaderContainerJs">
        <?php echo $frm->getFormTag(); ?>
        <?php echo $frm->getFieldHtml('selprod_id'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="caption-wraper"><label class="label" for="selprod_unavilable_date_type"><?php echo $frm->getField('selprod_unavilable_date_type')->getCaption(); ?></label></div>
                    <div class="field-wraper">
                        <div class="field_cover"><?php echo $frm->getFieldHtml('selprod_unavilable_date_type'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="flatpikr-custom-calendar">
                        <div class="js-datepicker calendar-pickup" id="datepickerJs"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php echo '</form>' . $frm->getExternalJS(); ?>
    </div>

    <?php require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php'); ?>
</div>
<script>
    <?php $langCode = strtolower(CommonHelper::getLangCode()); ?>
    var flatpickrInstance;
    var unavilableDates = {};
    $(document).ready(function() {
        const selectedType = $('input[name="selprod_unavilable_date_type"]:checked').val();
        unavilableDates = {};
        unavilableDates[selectedType] = <?php echo json_encode(array_column($unavilableDates, 'rdate_date')); ?>;
        flatpickrInstance = flatpickr("#datepickerJs", {
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: "today",
            locale: "<?php echo $langCode ?>",
            inline: true,
            defaultDate: unavilableDates[selectedType],
            onChange: function(selectedDates, dateStr, instance) {
                const type = $('input[name="selprod_unavilable_date_type"]:checked').val();
                unavilableDates[type] = selectedDates.map(date =>
                    instance.formatDate(date, "Y-m-d")
                );
            }
        });

        $('input[name="selprod_unavilable_date_type"]').on('change', function() {
            const prevType = $('input[name="selprod_unavilable_date_type"]:not(:checked)').val(); // optional
            const newType = $(this).val();
            if (flatpickrInstance) {
                const currentDates = flatpickrInstance.selectedDates.map(date =>
                    flatpickrInstance.formatDate(date, "Y-m-d")
                );
                const currentType = $('input[name="selprod_unavilable_date_type"]:not(:checked)').val();
                if (currentType) {
                    unavilableDates[currentType] = currentDates;
                }
                const newDates = unavilableDates[newType] || [];
                flatpickrInstance.clear();
                flatpickrInstance.setDate(newDates);
            }
        });
    });
</script>