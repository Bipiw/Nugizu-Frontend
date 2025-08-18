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
                        <h6 class="h6"> <?php echo Labels::getLabel('LBL_Select_Date', $siteLangId); ?> </h6>
                        <div class="js-datepicker calendar-pickup"></div>
                    </div>
                    <div class="div">
                        <h6 class="h6"> <?php echo Labels::getLabel('LBL_Available_Time_Slots', $siteLangId); ?> </h6>
                        <ul class="time-slot js-time-slots">
                            <?php require('get-slots.php'); ?>
                        </ul>
                    </div>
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

    selectTimeSlot = function (ele, sCode) {
        slotId = $(ele).attr('id');
        date = $('.js-datepicker').val();
        $(".js-slot-id" + sCode).val(slotId);
        $(".js-slot-date" + sCode).val(date);
        var slot_time = $(ele).next().children('.time').html();

        if ('' == calendarSelectedDate) {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $('.js-datepicker')
                .datepicker('getDate'));
        }
        var data = 'slotId=' + slotId + '&selectedDate=' + date + '&code=' + sCode;
        fcom.ajax(fcom.makeUrl('Checkout', 'setSlot'), data, function (rsp) {
            var html =
                '<svg class="svg" width="14" height="14"><use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#calendar-day"></use></svg>' +
                calendarSelectedDate + ' ' + slot_time;
            $(".deliveryAddressBtnJs" + sCode).text(langLbl.changeDeliverySlot);
            $(".shopSlotJs" + sCode).html(html);
            if (1 > $(".shopSlotJs" + sCode).siblings('.pipe').length) {
                $(".shopSlotJs" + sCode).before('<span class="pipe"></span>');
            }
        });
        $.ykmodal.close();
    }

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
            var slotId = $(".js-slot-id" + code).val();
            if ('' != slotId) {
                data = data + '&slotId=' + slotId;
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