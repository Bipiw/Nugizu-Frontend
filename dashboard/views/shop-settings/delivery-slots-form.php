<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($frm);

$frm->setFormTagAttribute('onsubmit', 'setupDeliverySlots(this); return false;');
$frm->setFormTagAttribute('data-onclear', 'deliverySlotsForm();');
$frm->setFormTagAttribute('class', 'form modalFormJs timeSlotsFormJs');

$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 5;

$fld = $frm->getField('tslot_availability');
$fld->developerTags['col'] = 12;
$fld->setFieldTagAttribute('onChange', 'displaySlotTimings(this);');
$fld->setFieldTagAttribute('class', 'availabilityType-js');
HtmlHelper::configureSwitchForRadio($fld);

?>
<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_DELIVERY_SLOT'); ?>
    </h5>
</div>
<div class="modal-body form-edit">
    <div class="form-edit-body loaderContainerJs">
        <?php echo $frm->getFormTag(); ?>
        <div class="row">
            <?php echo HtmlHelper::getFieldHtml($frm, 'tslot_availability', 12); ?>
        </div>
        <div class="js-slot-individual">
            <table class="table table-slots">
                <thead>
                    <tr>
                        <th width="20%">
                            <?php echo Labels::getLabel('LBL_DAYS', $siteLangId); ?>
                        </th>
                        <th width="30%">
                            <?php echo Labels::getLabel('LBL_FROM', $siteLangId); ?>
                        </th>
                        <th width="30%">
                            <?php echo Labels::getLabel('LBL_TO', $siteLangId); ?>
                        </th>
                        <th width="20%" class="align-right">
                            <?php echo Labels::getLabel('LBL_ACTION_BUTTONS', $siteLangId); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $daysArr = TimeSlot::getDaysArr($siteLangId);
                    $row = 0;
                    for ($i = 0; $i < count($daysArr); $i++) {
                        $dayFld = $frm->getField('tslot_day[' . $i . ']');
                        $dayFld->developerTags['cbLabelAttributes'] = array('class' => 'checkbox checkbox-flex');
                        $dayFld->developerTags['cbHtmlAfterCheckbox'] = '<i class="input-helper"></i>';
                        $dayFld->setFieldTagAttribute('onchange', 'displayFields(' . $i . ', this)');
                        $dayFld->setFieldTagAttribute('class', 'slotDays-js');

                        if (!empty($slotData) && isset($slotData['tslot_day'][$i])) {
                            $dayFld->setFieldTagAttribute('checked', 'true');
                            foreach ($slotData['tslot_from_time'][$i] as $key => $time) {
                                $fromTime = date('H:i', strtotime($time));
                                $toTime = date('H:i', strtotime($slotData['tslot_to_time'][$i][$key]));

                                $fromFld = $frm->getField('tslot_from_time[' . $i . '][]');
                                $fromFld->setFieldTagAttribute('class', 'timepickerStartTimeJs startTimeJs-' . $i);
                                $fromFld->setFieldTagAttribute('data-row', $row);
                                $fromFld->addFieldTagAttribute('style', 'min-width:70px;');
                                $fromFld->value = $fromTime;

                                $toFld = $frm->getField('tslot_to_time[' . $i . '][]');
                                $toFld->setFieldTagAttribute('class', 'timepickerEndTimeJs endTimeJs-' . $i);
                                $toFld->addFieldTagAttribute('style', 'min-width:70px;');
                                $toFld->setFieldTagAttribute('data-row', $row);
                                $toFld->value = $toTime;

                                $class = ($key > 0) ? ' js-added-rows-' . $i : ''; ?>
                                <tr data-count="<?php echo $row; ?>" data-day="<?php echo $i; ?>"
                                    class="rows timeSlotJs jsDay-<?php echo $i; ?> row-<?php echo $row . $class; ?>">
                                    <td class="align-middle jsWeekDay">
                                        <?php if ($key == 0) { ?>
                                            <div class="align-middle weekDaysJs">
                                                <?php echo $frm->getFieldHtml('tslot_day[' . $i . ']'); ?>
                                                <span class="input-helper"></span>
                                            </div>
                                            <div class="allDaysJs d-none">
                                                <?php echo Labels::getLabel('LBL_ALL', $siteLangId); ?>
                                            </div>
                                        <?php }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $frm->getFieldHtml('tslot_from_time[' . $i . '][]'); ?>
                                    </td>
                                    <td>
                                        <?php echo $frm->getFieldHtml('tslot_to_time[' . $i . '][]'); ?>
                                    </td>
                                    <td class="align-right">
                                        <ul class="actions">
                                            <?php if ($key != 0) { ?>
                                                <li>
                                                    <button class="btn btn-outline-gray removeSlotJs removeBtnSlotJs<?php echo $i; ?> " type="button"
                                                        data-day="<?php echo $i; ?>">
                                                        <svg class="svg" width="16" height="16">
                                                            <use
                                                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#delete">
                                                            </use>
                                                        </svg>
                                                    </button>
                                                </li>
                                            <?php } ?>
                                            <li>
                                                <button class="btn btn-outline-gray addSlotJs<?php echo $i; ?>" type="button"
                                                    onclick="addRow('<?php echo $i; ?>')">
                                                    <svg class="svg" width="16" height="16">
                                                        <use
                                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#add">
                                                        </use>
                                                    </svg>
                                                </button>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            <?php $row++;
                            }
                        } else {
                            $fromFld = $frm->getField('tslot_from_time[' . $i . '][]');
                            $fromFld->setFieldTagAttribute('disabled', 'true');
                            $fromFld->setFieldTagAttribute('data-row', $row);
                            $fromFld->setFieldTagAttribute('class', 'timepickerStartTimeJs startTimeJs-' . $i);
                            $fromFld->addFieldTagAttribute('style', 'min-width:70px;');

                            $toFld = $frm->getField('tslot_to_time[' . $i . '][]');
                            $toFld->setFieldTagAttribute('disabled', 'true');
                            $toFld->setFieldTagAttribute('data-row', $row);
                            $toFld->setFieldTagAttribute('class', 'timepickerEndTimeJs endTimeJs-' . $i);
                            $toFld->addFieldTagAttribute('style', 'min-width:70px;'); ?>
                            <tr data-count="<?php echo $i; ?>" data-day="<?php echo $i; ?>"
                                class="rows timeSlotJs jsDay-<?php echo $i; ?> row-<?php echo $row; ?>">
                                <td class="align-middle jsWeekDay">
                                    <div class="weekDaysJs">
                                        <?php echo $frm->getFieldHtml('tslot_day[' . $i . ']'); ?>
                                        <span class="input-helper"></span>
                                    </div>
                                    <div class="allDaysJs d-none">
                                        <?php echo Labels::getLabel('LBL_ALL', $siteLangId); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php echo $frm->getFieldHtml('tslot_from_time[' . $i . '][]'); ?>
                                </td>
                                <td>
                                    <?php echo $frm->getFieldHtml('tslot_to_time[' . $i . '][]'); ?>
                                </td>
                                <td class="align-right">
                                    <ul class="actions">
                                        <li>
                                            <button class="btn btn-outline-gray addSlotJs<?php echo $i; ?>" type="button"
                                                onclick="addRow('<?php echo $i; ?>')" disabled>
                                                <svg class="svg" width="16" height="16">
                                                    <use
                                                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#add">
                                                    </use>
                                                </svg>
                                            </button>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                    <?php
                            $row++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php echo '</form>' . $frm->getExternalJS(); ?>
    </div>

    <?php require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php'); ?>
</div>

<script>
    /* Adding 1 to maintain 4 hour gap. */
    var DELIVERY_SLOT_TIME_DIFF = '<?php echo TimeSlot::TIME_DIFF + 1; ?>';
    var DAY_SUNDAY = <?php echo TimeSlot::DAY_SUNDAY; ?>;
    var ALL_DAY = <?php echo TimeSlot::DAY_ALL_DAYS; ?>;
    $(document).on('click', '.removeSlotJs', function() {
        var day = $(this).data('day');
        $(this).closest('.timeSlotJs').remove();
        var lastRow = $(".jsDay-" + day + ':last');

        lastRow.find('.addSlotJs' + day).removeAttr('disabled');
        lastRow.find('.addSlotJs' + day).removeClass('d-none');
        lastRow.find('.removeSlotJs').removeAttr('disabled');
        lastRow.find('.removeSlotJs').removeClass('d-none');
        lastRow.find('.timepickerStartTimeJs').removeAttr('disabled');
        lastRow.find('.timepickerEndTimeJs').removeAttr('disabled');
        var prevEndTime = $('.jsDay-' + day).find('.timepickerEndTimeJs').slice(-2, -1).val() || "00:00";
        lastRow.find('.timepickerStartTimeJs').datetimepicker('destroy').datetimepicker({
            datepicker: false,
            format: 'H:i',
            minTime: prevEndTime,
            maxTime: '23:00'
        });
    });

    $(document).on("keypress", ".timepickerStartTimeJs, .timepickerEndTimeJs", function(event) {
        event.preventDefault();
    });

    $(document).on('focus', ".timepickerEndTimeJs", function(event) {
        let startTime = $(this).closest(".timeSlotJs").find(".timepickerStartTimeJs").val();
        if ('' != startTime) {
            let today = new Date().toISOString().slice(0, 10) + 'T' + startTime;
            $(this).datetimepicker({
                'minTime': addHours(today, 1),
                'maxTime': addHours(today, DELIVERY_SLOT_TIME_DIFF),
            });
        }
    });

    $(document).on('change', ".timepickerStartTimeJs", function() {
        if ('' == $(this).val()) {
            return;
        }
        $(this).closest('.timeSlotJs').find('.timepickerEndTimeJs').removeAttr('disabled');
        addMintimeToEndTime(this);
    });

    $(document).on('change', ".timepickerEndTimeJs", function() {
        if ('' == $(this).val()) {
            return;
        }
        var closestRow = $(this).closest('.timeSlotJs');
        closestRow.find('.removeSlotJs').removeAttr('disabled');
        closestRow.find('.addSlotJs' + closestRow.data('day') + '[disabled]').removeAttr('disabled');
        addMintimeToStartTime(this);
    });

    function initiateTimePicker(day = '') {
        var timeElesSelector = $(".timepickerStartTimeJs, .timepickerEndTimeJs");
        var startEleSelector = $(".timepickerStartTimeJs");
        if ('' != day) {
            timeElesSelector = $(".jsDay-" + day + ":last .timepickerStartTimeJs, .jsDay-" + day +
                ":last .timepickerEndTimeJs");
            startEleSelector = $(".jsDay-" + day + ":last .timepickerStartTimeJs");
        }
        timeElesSelector.datetimepicker({
            datepicker: false,
            format: 'H:i'
        });

        startEleSelector.datetimepicker({
            'maxTime': '23:00',
        });
    }

    /* onchange of timepickerStartTimeJs, set the value of timepickerEndTimeJs*/
    function addMintimeToEndTime(ob) {
        let endElement = $(ob).closest(".timeSlotJs").find(".timepickerEndTimeJs");
        var minTime = $(ob).val();
        if ('' == minTime) {
            minTime = '00:00';
        }

        var splitedStartTime = minTime.split(':');
        var hour = splitedStartTime[0];
        var minute = splitedStartTime[1];

        let today = new Date().toISOString().slice(0, 10) + 'T' + minTime;
        var maxTime = '23:00';
        if (hour < 19 || (hour == 19 && minute < 30)) {
            maxTime = addHours(today, (DELIVERY_SLOT_TIME_DIFF - 1));
            if (maxTime.split(':')[0] >= 22) {
                maxTime = '23:00'; // cap at 23:00 if exceeded
            }
        }

        let endElementVal = endElement.val();
        if (endElementVal == '') {
            endElement.val(maxTime).trigger('change');
        } else {
            var splitedEndTime = endElementVal.split(':');
            if (hour >= splitedEndTime[0]) {
                endElement.val(maxTime).trigger('change');
            } else {
                var hourGap = (splitedEndTime[0] - hour);
                var minGap = (splitedEndTime[1] - minute);
                if (4 < hourGap) {
                    endElement.val(maxTime).trigger('change');
                }
            }
        }

        var day = $(ob).data('row');
        var addBtn = $(ob).closest(".timeSlotJs").find('.addSlotJs' + day);
        if (23 == (maxTime.split(':'))[0]) {
            addBtn.attr('disabled', 'disabled');
        } else {
            addBtn.removeAttr('disabled');
        }
    }

    /* onchange of timepickerEndTimeJs, set the value of timepickerStartTimeJs*/
    function addMintimeToStartTime(ob) {
        let startElement = $(ob).closest(".timeSlotJs").find(".timepickerStartTimeJs");
        var minTime = $(ob).val();
        if ('' == minTime) {
            minTime = '22:00';
        }

        let today = new Date().toISOString().slice(0, 10) + 'T' + minTime;
        var splitedEndTime = minTime.split(':');
        var hour = splitedEndTime[0];
        var minute = splitedEndTime[1];

        if (hour < 19) {
            if (hour < 4) {
                minTime = '00:00';
            } else {
                minTime = subtractHours(today, (DELIVERY_SLOT_TIME_DIFF));
            }
        } else if (hour == 19) {
            if (minute < 30) {
                minTime = subtractHours(today, (DELIVERY_SLOT_TIME_DIFF));
            }
        }

        let startElementVal = startElement.val();
        if (startElementVal == '') {
            startElement.val(minTime).trigger('change');
        } else {
            var splitedStartTime = startElementVal.split(':');
            if (splitedStartTime[0] >= hour) {
                startElement.val(minTime).trigger('change');
            } else {
                if (4 < (hour - splitedStartTime[0])) {
                    startElement.val(minTime).trigger('change');
                }
            }
        }
    }

    function addHours(datetime, hours) {
        var datetime = new Date(datetime);
        datetime.setTime(datetime.getTime() + hours * 60 * 60 * 1000);
        return datetime.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
    }

    function subtractHours(datetime, hours) {
        var datetime = new Date(datetime);
        datetime.setTime(datetime.getTime() - hours * 60 * 60 * 1000);
        return datetime.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function displayFields(day, ele) {
        if ($(ele).prop("checked") == true) {
            $(".startTimeJs-" + day + ":last").removeAttr('disabled');
            $(".endTimeJs-" + day + ":last").removeAttr('disabled');
            if ($(".endTimeJs-" + day + ":last").val() != "23:00") {
                $(".addSlotJs" + day + ":last").removeAttr('disabled');
            }
            $(".removeBtnSlotJs" + day + ":last").removeAttr('disabled');
            let startTime = $('.jsDay-' + day).find(".timepickerEndTimeJs").slice(-2, -1).val() || '00:00';
            $('.jsDay-' + day + ':last .startTimeJs-' + day).datetimepicker({
                'minTime': startTime,
            });
        } else {
            $(".startTimeJs-" + day).attr('disabled', 'disabled');
            $(".endTimeJs-" + day).attr('disabled', 'disabled');
            $(".addSlotJs" + day).attr('disabled', 'disabled');
            $(".removeBtnSlotJs" + day).attr('disabled', 'disabled');
        }
    }

    function addRow(day) {
        var fromTimeHtml = $(".startTimeJs-" + day).parent().html();
        var toTimeHtml = $(".endTimeJs-" + day).parent().html();
        var count = $(".js-slot-individual .rows").length;
        var toTime = $(".endTimeJs-" + day + ":last").val();

        var rowHtml = '<tr data-count=' + count + ' data-day=' + day + ' class="rows timeSlotJs jsDay-' + day + ' row-' +
            count + '"><td></td>';
        rowHtml += '<td>' + fromTimeHtml + '</td>';
        rowHtml += '<td>' + toTimeHtml + '</td>';
        rowHtml += '<td class="align-right"><ul class="actions">';
        rowHtml += '<li><button class="btn btn-outline-gray removeSlotJs removeBtnSlotJs' + day + '" type="button" data-day=' + day +
            '><svg class="svg" width="16" height="16"> <use xlink:href="' + siteConstants.webroot +
            'images/retina/sprite.svg#delete"></use></svg></button></li>';
        rowHtml += '<li><button class="btn btn-outline-gray addSlotJs' + day + '" type="button" disabled onclick="addRow(' +
            day + ')"><svg class="svg" width="18" height="18"><use xlink:href="' + siteConstants.webroot +
            'images/retina/sprite.svg#add"></use></svg></button></li>';
        rowHtml += '</td>';
        $(".jsDay-" + day).last().after(rowHtml);
        var lastRow = $(".jsDay-" + day + ':last');
        lastRow.find('.addSlotJs' + day).attr('disabled', 'disabled');
        lastRow.find('.endTimeJs-' + day).attr('disabled', 'disabled');
        lastRow.find('.timepickerStartTimeJs').removeAttr('disabled');

        var prevEle = $(".jsDay-" + day + ':last').prev();
        prevEle.find('.addSlotJs' + day).attr('disabled', 'disabled');
        prevEle.find('.addSlotJs' + day).addClass('d-none');
        prevEle.find('.removeSlotJs').attr('disabled', 'disabled');
        prevEle.find('.removeSlotJs').addClass('d-none');
        prevEle.find('.timepickerStartTimeJs').attr('disabled', 'disabled');
        prevEle.find('.timepickerEndTimeJs').attr('disabled', 'disabled');

        var startTime = $('.jsDay-' + day + ':last').prev(".timeSlotJs").find(".timepickerEndTimeJs").val();
        $('.jsDay-' + day + ':last .startTimeJs-' + day).datetimepicker({
            'minTime': startTime,
        }).val(startTime).trigger('change');


        var endTime = lastRow.find('.endTimeJs-' + day).val();
        var splitedStartTime = endTime.split(':');
        if (23 <= splitedStartTime[0]) {
            lastRow.find('.addSlotJs' + day).remove();
        }
        initiateTimePicker(day);
    }

    function displaySlotTimings(ele) {
        var sundaySelector = '.js-slot-individual .jsDay-' + DAY_SUNDAY;
        if (ALL_DAY == $(ele).val()) {
            $('.js-slot-individual .timeSlotJs').addClass('d-none');
            $(sundaySelector + ' .jsWeekDay .weekDaysJs').addClass('d-none');
            $(sundaySelector + ' .jsWeekDay .allDaysJs').removeClass('d-none');
            $(sundaySelector).removeClass('d-none');
            $(sundaySelector + ' .jsWeekDay input').prop("checked", true).trigger('change');
        } else {
            $('.js-slot-individual .timeSlotJs').removeClass('d-none');
            $(sundaySelector + ' .jsWeekDay .weekDaysJs').removeClass('d-none');
            $(sundaySelector + ' .jsWeekDay .allDaysJs').addClass('d-none');
        }
    }

    initiateTimePicker();
    $('.availabilityType-js:checked').trigger('change');

    $('.timeSlotJs').each(function() {
        var day = $(this).data('day');
        var allSlots = $('.jsDay-' + day);
        var allOthers = allSlots.not(':last');

        if (allSlots.length > 1) {
            allOthers.find('.timepickerStartTimeJs').attr('disabled', 'disabled');
            allOthers.find('.timepickerEndTimeJs').attr('disabled', 'disabled');
            allOthers.find('.removeSlotJs').attr('disabled', 'disabled');
            allOthers.find('.removeSlotJs').addClass('d-none');
            allOthers.find('.addSlotJs' + day).attr('disabled', 'disabled');
            allOthers.find('.addSlotJs' + day).addClass('d-none');
        }
        var lastRow = allSlots.last();
        var endTime = lastRow.find('.endTimeJs-' + day).val();
        if (allSlots.length > 1) {
            var prevEndTime = $('.jsDay-' + day).find('.timepickerEndTimeJs').slice(-2, -1).val();
            if (prevEndTime) {
                lastRow.find('.timepickerStartTimeJs').datetimepicker('destroy').datetimepicker({
                    datepicker: false,
                    format: 'H:i',
                    minTime: prevEndTime,
                    maxTime: '23:00'
                });
            }
        } else {
            lastRow.find('.timepickerStartTimeJs').datetimepicker('destroy').datetimepicker({
                datepicker: false,
                format: 'H:i',
                minTime: '00:00',
                maxTime: '23:00'
            });
        }
        if (endTime) {
            var splitedStartTime = endTime.split(':');
            if (parseInt(splitedStartTime[0], 10) >= 23) {
                lastRow.find('.addSlotJs' + day).remove();
            }
        }
    });
</script>