<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$daysArr = TimeSlot::getDaysArr($siteLangId);
$allDay = (isset($slotData['tslot_availability']) && TimeSlot::DAY_ALL_DAYS == $slotData['tslot_availability']);
?>
<?php
if (count($slotData) == 0) { ?>
    <div class="empty-state">
        <div class="media"><img src="/images/noslots.png"></div>
        <div class="align-center">
            <h5><?php echo Labels::getLabel('LBL_NO_SLOTS_SELECTED', $siteLangId) ?></h5>
            <p><?php echo Labels::getLabel('LBL_SHOP`s_AVALIBILITY_SLOTS_WILL_BE_USED', $siteLangId) ?></p>
        </div>

    </div>
<?php
} else { ?>
    <div class="js-scrollable table-wrap table-responsive">

        <input type="hidden" name="tslot_availability" id="tslot_availability"
            value="<?php echo $slotData['tslot_availability'] ?>">
        <table class="table">
            <thead>
                <tr>
                    <th width="30%">
                        <?php echo Labels::getLabel('LBL_DAYS', $siteLangId); ?>
                    </th>
                    <th>
                        <?php echo Labels::getLabel('LBL_TIMING', $siteLangId); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($slotData['tslot_day'] as $day) { ?>
                    <tr>
                        <td>
                            <?php
                            if ($allDay) {
                                echo Labels::getLabel('LBL_ALL', $siteLangId);
                            } else {
                                echo $daysArr[$day];
                            }
                            ?>
                        </td>
                        <td>
                            <span class="chips-slots">
                                <?php $slot = $slotData['tslot_from_time'][$day];
                                foreach ($slot as $i => $time) { ?>
                                    <span class="chips-slots-item" data-day="<?php echo $day ?>"
                                        data-from="<?php echo date('H:i', strtotime($time)); ?>"
                                        data-to="<?php echo date('H:i', strtotime($slotData['tslot_to_time'][$day][$i])); ?>">
                                        <?php echo date('H:i', strtotime($time)) . ' - ' . date('H:i', strtotime($slotData['tslot_to_time'][$day][$i])); ?>
                                    </span>
                                <?php } ?>
                            </span>
                        </td>
                    </tr>
                <?php if ($allDay) {
                        break;
                    }
                } ?>
            </tbody>
        </table>
    </div>
<?php } ?>