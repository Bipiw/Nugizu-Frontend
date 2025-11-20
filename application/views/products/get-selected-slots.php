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
                 <?php echo date('l, d M Y', strtotime($slot['date'])); ?>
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