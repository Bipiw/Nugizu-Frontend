<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="modal-header">
    <h5 class="modal-title"><?php echo Labels::getLabel('LBL_AVAILABLE_SLOTS', $siteLangId); ?></h5>
</div>
<div class="modal-body form-edit">
    <div class="loaderContainerJs">
        <div class="pick-section">
            <div class="pickup-option">
                <div class="pickup-time">
                    <div class="calendar">
                        <div class="js-datepicker calendar-pickup"></div>
                    </div>
                    <ul class="time-slot js-time-slots">
                        <?php require('get-slots-service.php'); ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$displayDateformat = FatDate::convertDateFormatFromPhp(
    FatApp::getConfig('CONF_DATE_FORMAT', FatUtility::VAR_STRING, 'Y-m-d'),
    FatDate::FORMAT_JQUERY_UI
);
?>

<script>
    var shopId = "<?php echo $shopId; ?>";
    var code = "<?php echo $code; ?>";
    var prodType = "<?php echo $prodType; ?>";
    var needToSeeDaysOfWeek = <?php echo json_encode($slotDays); ?>;
    var reservedDates = <?php echo json_encode($reservedDates); ?>;
    var dateType = <?php echo json_encode($dateType); ?>;
    var calendarSelectedDate = '';

    function addSlotChip(slotId, date, displayText, selprod_id = 0) {
        var container = $('#selected-slots-Js');
        if (selprod_id > 0 && controllerName == 'Checkout') {
            var container = $('#selected-slots-Js' + selprod_id);
            var key = container.data('key');
        }

        var existingChip = container.find('.chip[data-slot-id="' + slotId + '"][data-date="' + date + '"]');
        if (existingChip.length > 0 && controllerName == 'Checkout') {
            var slotId = slotId + "|" + date;
            cart.removeSlot(key, slotId, 'checkout');
        }

        if(existingChip.length == 0 && controllerName == 'Checkout'){
            var data = 'slotId=' + slotId + '&selectedDate=' + date + '&code=' + selprod_id;
              fcom.ajax(fcom.makeUrl('Checkout', 'setServiceSlot'), data, function(rsp) {
              });
        }
        if (existingChip.length > 0) {
            existingChip.remove();
            return;
        }
        var chip = $('<li class="chip"></li>')
            .attr('data-slot-id', slotId)
            .attr('data-date', date)
            .text(displayText);
        if (selprod_id > 0) {
            var chip = $('<li class="chip"></li>')
                .attr('data-slot-id', slotId)
                .attr('data-date', date)
                .attr('data-key', key)
                .text(displayText);
        }
        var removeBtn = $('<span class="remove-chip btn-close" style="margin-left:8px; cursor:pointer;"></span>');
        removeBtn.on('click', function() {
            chip.remove();
        });
        chip.append(removeBtn);
        if (container.find('ul.chips').length === 0) {
            container.append('<ul class="chips"></ul>');
        }
        container.find('ul.chips').append(chip);
    }

    selectTimeSlot = function(ele, sCode) {
        var slotId = $(ele).attr('id');
        var date = $('.js-datepicker').val();
        var slot_time = $(ele).next().children('.time').html();
        if ('' == calendarSelectedDate) {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $('.js-datepicker').datepicker('getDate'));
        }
        var displayText = date + ' | ' + slot_time;
        
        addSlotChip(slotId, date, displayText, sCode);
        $.ykmodal.close();
    };

    getSlotIdsByDate = function(selectedDate) {
        var slotIds = [];

        $('#selected-slots-Js .chip').each(function() {
            var chipDate = $(this).attr('data-date');
            var slotId = $(this).attr('data-slot-id');

            if (chipDate === selectedDate) {
                slotIds.push(slotId);
            }
        });

        return slotIds;
    }

    availableDates = function(date) {
        const formattedDate = $.datepicker.formatDate("yy-mm-dd", date);
        var day = date.getDay().toString();
        if ((dateType == <?php echo TimeSlot::DATES_UNAVAILABLE ?>) && reservedDates.includes(formattedDate)) {
            return [false];
        }
        if (!needToSeeDaysOfWeek.includes(day)) {
            return [false];
        }
        if (dateType == <?php echo TimeSlot::DATES_AVAILABLE ?>) {
            return [reservedDates.includes(formattedDate)];
        }
        return [true];
    };

    displayDateSlots = function() {
        $('input[name="timeSlot"]').prop("checked", false);
        var selectedDate = $('.js-datepicker').val();

        if (selectedDate != '') {
            var data = 'shopId=' + shopId + '&selectedDate=' + selectedDate + '&code=' + code + '&prodType=' + prodType;
            var slotIds = getSlotIdsByDate(selectedDate);
            if (slotIds.length > 0) {
                data += '&slotId=' + slotIds.join(',');
            }
            fcom.ajax(fcom.makeUrl('Products', 'getSlots'), data, function(rsp) {
                $(".js-time-slots").html(rsp);
            });
        }
    }

    $('.js-datepicker').datepicker({
        minDate: '<?php echo $activeDate; ?>',
        dateFormat: 'yy-mm-dd',
        beforeShowDay: availableDates,
        onSelect: function() {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $(this)
                .datepicker('getDate'));
            displayDateSlots();
        }
    });
</script>