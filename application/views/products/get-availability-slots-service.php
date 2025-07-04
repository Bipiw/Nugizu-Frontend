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
            container = $('#selected-slots-Js' + selprod_id);
        }

        const slotKey = slotId + '|' + date;
        const slotSelector = '.addSlotsJS[data-slot-id="' + slotId + '"][data-date="' + date + '"]';

        var existingChip = container.find(slotSelector);
        if (existingChip.length > 0 && controllerName === 'Checkout') {
            cart.removeSlot(selprod_id, slotKey, 'checkout');
        }

        if (existingChip.length === 0 && controllerName === 'Checkout') {
            const data = 'slotId=' + slotId + '&selectedDate=' + date + '&code=' + selprod_id;
            fcom.ajax(fcom.makeUrl('Checkout', 'setServiceSlot'), data, function (rsp) {
                loadFinancialSummary();
                resetCheckoutDiv();
            });
        }
        if (existingChip.length > 0) {
            const timeWrap = existingChip.closest('.time-wrap');
            const li = existingChip.closest('div.slots-item');
            existingChip.remove();
            if (timeWrap.find('time').length === 0) {
                li.remove();
            }
            return;
        }

        let ulSlots = container.find('div.slots');
        if (ulSlots.length === 0) {
            ulSlots = $('<div class="slots"></div>');
            container.prepend(ulSlots);
        }

        let dateItem = ulSlots.find('.slots-item[data-date="' + date + '"]');
        if (dateItem.length === 0) {
            dateItem = $(`
            <div class="slots-item slotsDateJs" data-date="${date}">
                <date class="date">
                    // <svg class="svg" width="12" height="12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 18">
                    //     <g clip-path="url(#clip0_1982_2031)">
                    //         <path fill-rule="evenodd" d="M16 4H2v12h14V4ZM2 2C.895431 2 0 2.89543 0 4v12c0 1.1046.89543 2 2 2h14c1.1046 0 2-.8954 2-2V4c0-1.10457-.8954-2-2-2H2Z" clip-rule="evenodd"></path>
                    //         <path fill-rule="evenodd" d="M5 0c.55228 0 1 .447715 1 1v1c0 .55228-.44772 1-1 1s-1-.44772-1-1V1C4 .447715 4.44772 0 5 0ZM13 0c.5523 0 1 .447715 1 1v1c0 .55228-.4477 1-1 1s-1-.44772-1-1V1c0-.552285.4477-1 1-1Z" clip-rule="evenodd"></path>
                    //         <path d="M4 7c0-.55228.44772-1 1-1h8c.5523 0 1 .44772 1 1s-.4477 1-1 1H5c-.55228 0-1-.44772-1-1Z"></path>
                    //     </g>
                    //     <defs>
                    //         <clipPath id="clip0_1982_2031">
                    //             <path d="M0 0h18v18H0z"></path>
                    //         </clipPath>
                    //     </defs>
                    // </svg>
                    ${date}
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
        var divId = '#selected-slots-Js'
        if (controllerName === 'Checkout') {
            divId = divId + code;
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

    $('.js-datepicker').datepicker({
        minDate: '<?php echo $activeDate; ?>',
        dateFormat: 'yy-mm-dd',
        beforeShowDay: availableDates,
        onSelect: function () {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $(this)
                .datepicker('getDate'));
            displayDateSlots();
        }
    });
</script>