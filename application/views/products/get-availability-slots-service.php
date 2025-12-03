<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="modal-header">
    <h5 class="modal-title"><?php echo Labels::getLabel('LBL_AVAILABLE_SLOTS', $siteLangId); ?></h5>
</div>
<div class="modal-body">
    <div class="loaderContainerJs">
        <div class="pickup-modal">
            <div class="pickup-modal-calendar calendar">
                <h6 class="h6"> <?php echo Labels::getLabel('LBL_Select_Date', $siteLangId); ?> </h6>
                <div class="js-datepicker calendar-pickup"></div>
            </div>
            <div class="pickup-modal-slots">
                <h6 class="h6"> <?php echo Labels::getLabel('LBL_Available_Time_Slots', $siteLangId); ?> </h6>
                <ul class="time-slot js-time-slots">
                    <?php require('get-slots-service.php'); ?>
                </ul>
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
    var activedata = "<?php echo $activeDate; ?>";
    var shopId = "<?php echo $shopId; ?>";
    var code = "<?php echo $code; ?>";
    var prodType = "<?php echo $prodType; ?>";
    var pleaseSelectDate = "<?php echo Labels::getLabel('LBL_PLEASE_SELECT_DATE', $siteLangId); ?>";
    var needToSeeDaysOfWeek = <?php echo json_encode($slotDays); ?>;
    var reservedDates = <?php echo json_encode($reservedDates); ?>;
    var dateType = <?php echo json_encode($dateType); ?>;
    var calendarSelectedDate = '';

    function addSlotChip(slotId, date, displayText, selprod_id = 0) {
        var container = $('#selected-slots-Js');
        if (selprod_id > 0 && (controllerName == 'Checkout' || controllerName == 'Cart')) {
            container = $('#selected-slots-Js-' + selprod_id);
        }

        const slotKey = slotId + '|' + date;
        const slotSelector = '.addSlotsJS[data-slot-id="' + slotId + '"][data-date="' + date + '"]';
        var existingChip = container.find(slotSelector);
        if (existingChip.length > 0 && controllerName === 'Checkout') {
            cart.removeSlot(selprod_id, slotKey, 'checkout');
        }
        if (existingChip.length > 0 && controllerName === 'Cart') {
            cart.removeSlot(selprod_id, slotKey, 'cart');
        }

        if (existingChip.length === 0 && (controllerName === 'Checkout' || controllerName === 'Cart')) {
            const data = 'slotId=' + slotId + '&selectedDate=' + date + '&code=' + selprod_id;
            fcom.ajax(fcom.makeUrl('Checkout', 'setServiceSlot'), data, function (rsp) {
                if (controllerName === 'Checkout') {
                    loadFinancialSummary();
                    resetCheckoutDiv();
                } else {
                    listCartProducts();
                    cart.loadCartSummary();
                }
            });
        }
        if (existingChip.length > 0) {
            const timeWrap = existingChip.closest('.time-wrap');
            const li = existingChip.closest('div.slots-item');
            existingChip.remove();
            if (timeWrap.find('time').length === 0) {
                li.remove();
            }
            if ($('#serviceSlotsJs div.slots-item').length === 0) {
                $('#serviceSlotsJs').remove();
            }
            return;
        }

        let ulSlots = container.find('div.slots');
        if (ulSlots.length === 0) {
            ulSlots = $('<div class="slots" id="serviceSlotsJs"></div>');
            container.append(ulSlots);
        }

        let dateItem = ulSlots.find('.slots-item[data-date="' + date + '"]');
        const d = new Date(date);
        const day = d.toLocaleDateString('en', {
            weekday: 'long'
        });
        const dates = d.getDate().toString().padStart(2, '0');
        const month = d.toLocaleDateString('en', {
            month: 'short'
        });
        const year = d.getFullYear();
        const formatted = `${day}, ${dates} ${month} ${year}`;

        if (dateItem.length === 0) {
            dateItem = $(`
            <div class="slots-item slotsDateJs" data-date="${date}">
                <date class="date">
                    ${formatted}
                </date>
                <div class="time-wrap"></div>
            </div>
        `);
            ulSlots.append(dateItem);
        }

        const timeTag = $(`
        <time class="time addSlotsJS addprodSlotsJS" data-slot-id="${slotId}" data-date="${date}" data-key="${selprod_id}">
            ${displayText}
            <button type="button" class="slots-remove btn-close btn-close-white"></button>
        </time>
    `);

        dateItem.find('.time-wrap').append(timeTag);
    }

    selectTimeSlot = function (ele, sCode) {
        var slotId = $(ele).attr('id');
        var date = $('.js-datepicker').val();
        var slot_time = $(ele).next().children('.time').html();
        if ('' == calendarSelectedDate) {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $('.js-datepicker')
                .datepicker('getDate'));
        }
        var displayText = date + ' | ' + slot_time;

        addSlotChip(slotId, date, slot_time, sCode);
    };

    getSlotIdsByDate = function (selectedDate, code) {
        var slotIds = [];
        var chipDate = '';
        var slotId = '';
        var divId = '#selected-slots-Js';
        if (controllerName === 'Checkout' || controllerName === 'Cart') {
            divId = divId + '-' + code;
        }
        $(divId + ' .addprodSlotsJS').each(function () {
            chipDate = String($(this).data('date'));
            slotId = $(this).data('slot-id');

            if (chipDate === String(selectedDate)) {
                slotIds.push(String(slotId));
            }
        });

        return slotIds;
    };

    availableDates = function (date) {
        const formattedDate = $.datepicker.formatDate("yy-mm-dd", date);
        var day = date.getDay().toString();
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        date.setHours(0, 0, 0, 0);
        if (date < today) {
            return [false];
        }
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

    displayDateSlots = function () {
        $('input[name="timeSlot"]').prop("checked", false);
        var selectedDate = $('.js-datepicker').val();

        if (selectedDate != '') {
            var data = 'shopId=' + shopId + '&selectedDate=' + selectedDate + '&code=' + code + '&prodType=' + prodType;
            var slotIds = getSlotIdsByDate(selectedDate, code);
            if (slotIds.length > 0) {
                data += '&slotId=' + slotIds.join(',');
            }
            fcom.ajax(fcom.makeUrl('Products', 'getSlots'), data, function (rsp) {
                $(".js-time-slots").html(rsp);
            });
        }
    }
    var initialDate = activedata;

    function getFirstAvailableDate() {
        var start = new Date();
        start.setDate(start.getDate());
        for (var i = 0; i < 365; i++) {
            var checkDate = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i + 1);
            if (availableDates(checkDate)[0]) {
                return $.datepicker.formatDate('yy-mm-dd', checkDate);
            }
        }
        return null;
    }

    if (!availableDates(new Date(initialDate))[0]) {
        initialDate = getFirstAvailableDate();
    }

    $('.js-datepicker').datepicker({
        minDate: initialDate,
        dateFormat: 'yy-mm-dd',
        beforeShowDay: availableDates,
        onSelect: function () {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $(this)
                .datepicker('getDate'));
            displayDateSlots();
        },
        onChangeMonthYear: function (year, month, inst) {
            var selectedDateStr = $('.js-datepicker').val();
            if (!selectedDateStr) return;
            var selectedDate = new Date(selectedDateStr);
            var selectedMonth = selectedDate.getMonth() + 1;
            var selectedYear = selectedDate.getFullYear();
            if (year === selectedYear && month === selectedMonth) {
                displayDateSlots();
            } else {
                $(".js-time-slots").html(
                    "<li class='time-slot-item'><label class='control-label'><span class='time'>" +
                    pleaseSelectDate + "</span></label></li>");
            }
        }
    });
    if (initialDate) {
        $('.js-datepicker').datepicker('setDate', initialDate);
        displayDateSlots();
    }
    <?php if (!empty($timeSlots)) { ?>
        displayDateSlots();
    <?php } ?>
</script>