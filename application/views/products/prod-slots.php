<div class="slots-block mb-3" id="selected-slots-Js">
    <div class="slots-block-head">
        <?php echo Labels::getLabel('LBL_MANAGE_TIME_SLOT', $siteLangId); ?>
         <button type="button" class="link link-underline link-brand shopSlotJs<?php echo $product['selprod_id']; ?>"
        onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo $product['product_type']; ?>,'<?php echo $product['selprod_id']; ?>')">
        <?php echo Labels::getLabel('LBL_ADD', $siteLangId); ?>
    </button>
    </div>

    <?php if (!empty($product['service_slots'])) { ?>
        <div class="slots">
            <?php
            $dateTimeVar = 0;
            $loopCount = 0;
            foreach ($product['service_slots'] as $slot) {
                $slotDateTime = strtotime($slot['date']);
                if ($dateTimeVar != $slotDateTime) {
                    if (0 < $loopCount) {
                        echo '</div></div>';
                    }
                    ?>
                    <div class="slots-item slotsDateJs" data-date="<?php echo $slot['date'] ?>">
                        <date class="date">
                            <svg class="svg" width="12" height="12" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 18">
                                <g clip-path="url(#clip0_1982_2031)">
                                    <path fill-rule="evenodd"
                                        d="M16 4H2v12h14V4ZM2 2C.895431 2 0 2.89543 0 4v12c0 1.1046.89543 2 2 2h14c1.1046 0 2-.8954 2-2V4c0-1.10457-.8954-2-2-2H2Z"
                                        clip-rule="evenodd" />
                                    <path fill-rule="evenodd"
                                        d="M5 0c.55228-2e-8 1 .447715 1 1v1c0 .55228-.44772 1-1 1s-1-.44772-1-1V1C4 .447715 4.44772 2e-8 5 0ZM13 0c.5523-2e-8 1 .447715 1 1v1c0 .55228-.4477 1-1 1s-1-.44772-1-1V1c0-.552285.4477-.99999998 1-1Z"
                                        clip-rule="evenodd" />
                                    <path
                                        d="M4 7c0-.55228.44772-1 1-1h8c.5523 0 1 .44772 1 1s-.4477 1-1 1H5c-.55228 0-1-.44772-1-1Z" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1982_2031">
                                        <path d="M0 0h18v18H0z" />
                                    </clipPath>
                                </defs>
                            </svg>
                            <?php echo $slot['date']; ?>
                        </date>
                        <div class="time-wrap">
                        <?php }
                $dateTimeVar = $slotDateTime; ?>

                        <time class="time addSlotsJS addprodSlotsJS" data-slot-id="<?php echo $slot['tslot_id'] ?>"
                            data-date="<?php echo $slot['date'] ?>" data-key="<?php echo $product['selprod_id'] ?>">
                            <span><?php echo date('H:i', strtotime($slot['tslot_from_time'])); ?></span> -
                            <span><?php echo date('H:i', strtotime($slot['tslot_to_time'])); ?></span>
                            <button type="button" class="slots-remove btn-close btn-close-white"></button>
                        </time>
                        <?php $loopCount++;
                        if ($loopCount == count($product['service_slots'])) {
                            echo '</div></div>';
                        }
            } ?>
                </div>
            <?php } ?>
        </div>

        <script>
            $(document).on('click', 'button.slots-remove', function () {
                const timeTag = $(this).closest('time');
                const timeWrap = timeTag.closest('.time-wrap');
                const li = timeTag.closest('div.slots-item');

                timeTag.remove();

                if (timeWrap.find('time').length === 0) {
                    li.remove();
                }
            });
        </script>