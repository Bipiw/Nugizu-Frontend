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
            <div class="col-md-6">
                <div class="field-set">
                    <div class="caption-wraper"><label class="field_label" for="selprod_unavilable_date_type"><?php echo $frm->getField('selprod_unavilable_date_type')->getCaption(); ?></label></div>
                    <div class="field-wraper">
                        <div class="field_cover"><?php echo $frm->getFieldHtml('selprod_unavilable_date_type'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-set">
                    <?php
                    $date = $frm->getField('selprod_unavilable_dates');
                    $date->addFieldTagAttribute('id', "selprod_unavilable_dates");
                    ?>
                    <div class="caption-wraper">
                        <label class="field_label">
                        </label>
                    </div>
                    <div class="field-wraper">
                        <div class="field_cover">
                            <button type="button" class="btn btn-brand btn-block"
                                id="trigger_datepicker"><?php echo $frm->getField('selprod_unavilable_dates')->getCaption(); ?></button>
                            <?php echo $frm->getFieldHtml('selprod_unavilable_dates'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <span id="bookable_dates_list" class="chips">
                    <?php require_once 'bookable-dates.php'; ?>
                </span>
            </div>
        </div>
        <?php echo '</form>' . $frm->getExternalJS(); ?>
    </div>

    <?php require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php'); ?>
</div>
<script>
    $(document).ready(function() {
        const selectedDates = new Set();
        $('#selprod_unavilable_dates').on('change', function() {
            const selectedDate = $(this).val();
            if (selectedDate && !selectedDates.has(selectedDate)) {
                selectedDates.add(selectedDate);

                const tag = $(`
          <span class="chip" data-date="${selectedDate}">
            ${selectedDate}
            <button type="button" class="remove btn-close removeDateJs" data-date="${selectedDate}"></button>
          </span>
        `);
                $('#bookable_dates_list').append(tag);
            }
            $(this).val('');
            $(".noRecordDatesJs").addClass('d-none');
        });

        $('#bookable_dates_list').on('click', '.removeDateJs', function() {
            const dateToRemove = $(this).data('date');
            selectedDates.delete(dateToRemove);
            $(this).parent().remove();
        });
        const $dateInput = $("#selprod_unavilable_dates");
        $("#trigger_datepicker").on("click", function() {
            $dateInput.datepicker("show");
        });
    });
</script>