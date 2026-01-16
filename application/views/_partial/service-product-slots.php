<?php defined('SYSTEM_INIT') or die('Invalid Usage');
$slotsId = isset($controller) ? 'selected-slots-Js' . $product['selprod_id'] : 'selected-slots-Js';
$cartClass = isset($controller) ? 'addprodSlotsJS' : '';
?>

<div id="<?php echo $slotsId ?>">

    <?php if (!empty($product['service_slots'])) { ?>
        <ul class="slots">
            <?php
            $dateTimeVar = 0;
            $loopCount = 0;
            foreach ($product['service_slots'] as $slot) {
                $slotDateTime = strtotime($slot['date']);
                if ($dateTimeVar != $slotDateTime) {
                    if (0 < $loopCount) {
                        echo '</div></li>';
                    }
            ?>
                    <li class="slots-item slotsDateJs" data-date="<?php echo $slot['date'] ?>">
                        <date class="date">
                            <?php echo $slot['date']; ?>
                        </date>
                        <div class="time-wrap">
                        <?php }
                    $dateTimeVar = $slotDateTime; ?>

                        <time class="time addSlotsJS <?php echo $cartClass ?>" data-slot-id="<?php echo $slot['tslot_id'] ?>"
                            data-date="<?php echo $slot['date'] ?>" data-key="<?php echo $product['selprod_id'] ?>">
                            <span><?php echo date('H:i', strtotime($slot['tslot_from_time'])); ?></span> -
                            <span><?php echo date('H:i', strtotime($slot['tslot_to_time'])); ?></span>
                            <button type="button" class="slots-remove btn-close btn-close-white"
                                onclick="cart.removeSlot('<?php echo $product['selprod_id'] ?>','<?php echo $slot['tslot_id'] . '|' . $slot['date'] ?>','checkout')"></button>
                        </time>
                    <?php $loopCount++;
                    if ($loopCount == count($product['service_slots'])) {
                        echo '</div></li>';
                    }
                } ?>
        </ul> <button class="link link-underline link-brand">View More <svg class="svg" width="16" height="16"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path fill="none" d="M0 0h24v24H0z"></path>
                <path
                    d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z">
                </path>
            </svg></button>
    <?php } ?>
</div>

<script>
    $(document).on('click', 'button.slots-remove', function() {
        const timeTag = $(this).closest('time');
        const timeWrap = timeTag.closest('.time-wrap');
        const li = timeTag.closest('li.slots-item');

        timeTag.remove();

        if (timeWrap.find('time').length === 0) {
            li.remove();
        }
        if ($('#serviceSlotsJs div.slotsDateJs').length === 0) {
            $('#serviceSlotsJs').remove();
        }
    });
</script>