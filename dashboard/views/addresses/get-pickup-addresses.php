<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
if (!empty($addresses)) { ?>
    <div class="modal-header">
        <h5 class="modal-title"><?php echo Labels::getLabel('LBL_Pick_Up', $siteLangId); ?></h5>
    </div>
    <div class="modal-body">
        <div class="loaderContainerJs">
            <div class="pickup-modal">
                <div class="pickup-modal-address">
                    <h6 class="h6"> <?php echo Labels::getLabel('LBL_Select_Address', $siteLangId); ?> </h6>
                    <div class="pickup-modal-address-list">
                        <?php foreach ($addresses as $key => $address) {
                            $addr = $address['addr_name'] . ', ' . $address['addr_address1'];
                            $addr .= !empty($address['addr_address2']) ? ', ' . $address['addr_address2'] : '';
                            $addr .= !empty($address['addr_city']) ? ', ' . $address['addr_city'] : '';
                            $addr .= !empty($address['state_name']) ? ', ' . $address['state_name'] : '';
                            $addr .= !empty($address['country_name']) ? ', ' . $address['country_name'] : '';
                            $addr .= !empty($address['addr_zip']) ? ', ' . $address['addr_zip'] : '';
                            ?>
                            <div
                                class="pickup-modal-address-list-item addrListJs <?php echo (($key == 0 && $addrId == 0) || $addrId == $address['addr_id']) ? 'is-active' : ''; ?>">
                                <label class="pickup-modal-address-radio" for="<?php echo 'p-' . $address['addr_id'] ?>">
                                    <input class="btn-check" name="pickup_address" <?php echo (($key == 0 && $addrId == 0) || $addrId == $address['addr_id']) ? 'checked=checked' : ''; ?> onclick="displayCalendar();"
                                        type="radio" value="<?php echo $address['addr_id']; ?>"
                                        id="<?php echo 'p-' . $address['addr_id'] ?>">

                                    <address class="address lb-txt js-addr">
                                        <p><?php echo $addr ?></p>
                                        <?php if (strlen((string) $address['addr_phone']) > 0) {
                                            $addrPhone = ValidateElement::formatDialCode($address['addr_phone_dcode']) . $address['addr_phone'];
                                            ?>
                                            <p> <svg class="svg" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                                    <path
                                                        d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z">
                                                    </path>
                                                </svg>
                                                <?php echo $addrPhone; ?></p>
                                        <?php } ?>
                                    </address>
                                </label>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="pickup-modal-calendar calendar">
                    <h6 class="h6"> <?php echo Labels::getLabel('LBL_Select_Date', $siteLangId); ?> </h6>
                    <div class="js-datepicker calendar-pickup"></div>
                </div>
                <div class="pickup-modal-slots">
                    <h6 class="h6"> <?php echo Labels::getLabel('LBL_Available_Time_Slots', $siteLangId); ?> </h6>
                    <ul class="time-slot js-time-slots">
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="modal-header">
        <h5 class="modal-title step-title"><?php echo Labels::getLabel('LBL_No_Pick_Up_address_added', $siteLangId); ?></h5>
    </div>
<?php }
$displayDateformat = FatDate::convertDateFormatFromPhp(
    FatApp::getConfig('CONF_DATE_FORMAT', FatUtility::VAR_STRING, 'Y-m-d'),
    FatDate::FORMAT_JQUERY_UI
);
?>

<script>
    var needToSeeDaysOfWeek = new Array();
    var calendarSelectedDate = '';
    $(document).ready(function () {
        $('.js-datepicker').datepicker({
            isRTL: false,
            minDate: new Date(),
            dateFormat: 'yy-mm-dd',
            beforeShowDay: availableDates,
            onSelect: function () {
                calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $(
                    this).datepicker('getDate'));
                displayDateSlots(false);
            }
        });

        displayCalendar();
    });

    displayCalendar = function () {
        var checkedAddrId = $('input[name="pickup_address"]:checked').val();
        fcom.ajax(fcom.makeUrl('Addresses', 'slotDaysByAddr', [checkedAddrId], siteConstants.webroot_dashboard), '',
            function (rslt) {
                var rsp = JSON.parse(rslt);
                if (rsp.status == 1) {
                    needToSeeDaysOfWeek.splice(0, needToSeeDaysOfWeek.length);
                    $.each(rsp.slotDays, function (index, value) {
                        needToSeeDaysOfWeek.push(value);
                    });
                    $('.js-datepicker').datepicker('refresh');

                    var pickUpAddrId = <?php echo $addrId; ?>;
                    if (checkedAddrId == pickUpAddrId) {
                        $('.js-datepicker').datepicker("setDate", new Date("<?php echo $slotDate; ?>"));
                        displayDateSlots(true);
                    } else {
                        if (rsp.activeDate == '') {
                            $(".js-time-slots").html('');
                            $('.js-datepicker').datepicker("setDate", null);
                        } else {
                            $('.js-datepicker').datepicker('option', 'minDate', rsp.activeDate);
                            $('.js-datepicker').datepicker("setDate", new Date(rsp.activeDate));
                            displayDateSlots(false);
                        }
                    }
                }
            });
    }

    displayDateSlots = function (displaySlotSelected) {
        $('input[name="timeSlot"]').prop("checked", displaySlotSelected);
        var selectedDate = $('.js-datepicker').val();
        var addressId = $('input[name="pickup_address"]:checked').val();
        var pickUpBy = <?php echo $pickUpBy; ?>;
        if (addressId != 'undefined' && selectedDate != '') {
            var data = 'addressId=' + addressId + '&selectedDate=' + selectedDate + '&pickUpBy=' + pickUpBy;
            if (displaySlotSelected == true) {
                data = data + '&selectedSlot=<?php echo $slotId; ?>';
            }
            fcom.ajax(fcom.makeUrl('Addresses', 'getTimeSlotsByAddressAndDate', [], siteConstants.webroot_dashboard),
                data,
                function (rsp) {
                    $(".js-time-slots").html(rsp);
                });
        }
    }

    availableDates = function (date) {
        var day = date.getDay();
        for (var i = 0; i < needToSeeDaysOfWeek.length; i++) {
            if (day == needToSeeDaysOfWeek[i]) {
                return [true];
            }
        }
        return [false];
    }

    selectTimeSlot = function (ele, pickUpBy) {
        var slot_id = $(ele).attr('id');
        var slot_date = $('.js-datepicker').val();
        var addr_id = $("input[name='pickup_address']:checked").val();
        $("input[name='slot_id[" + pickUpBy + "]']").val(slot_id);
        $("input[name='slot_date[" + pickUpBy + "]']").val(slot_date);
        $(".js-slot-addr-" + pickUpBy).attr('data-addr-id', addr_id);

        if ('' == calendarSelectedDate) {
            calendarSelectedDate = $.datepicker.formatDate('<?php echo $displayDateformat; ?>', $('.js-datepicker')
                .datepicker('getDate'));
        }

        var slot_time = $(ele).next().children('.time').html();
        var addrHtml = $("input[name='pickup_address']:checked").next('.js-addr').html();
        var html = '<address class="address shop-address">' + addrHtml +
            '</address><div class="shop-address-time"><svg class="svg" width="20" height="20"><use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#calendar-day"></use></svg>' +
            calendarSelectedDate +
            '</div><div class="shop-address-time"><svg class="svg" width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill="none" d="M0 0h24v24H0z"></path><path d="M12 2C17.52 2 22 6.48 22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2ZM12 20C16.42 20 20 16.42 20 12C20 7.58 16.42 4 12 4C7.58 4 4 7.58 4 12C4 16.42 7.58 20 12 20ZM15.5355 7.05025L16.9497 8.46447L12 13.4142L10.5858 12L15.5355 7.05025Z"> </path></svg> ' +
            slot_time + ' </div> ';
        $(".pickupAddressBtn-" + pickUpBy + "-js").text(langLbl.changePickup);
        $(".js-slot-addr_" + pickUpBy).html(html);
        $.ykmodal.close();
    }
</script>