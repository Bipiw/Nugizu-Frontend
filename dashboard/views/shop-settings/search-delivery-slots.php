<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$daysArr = TimeSlot::getDaysArr($siteLangId);
$allDay = (isset($slotData['tslot_availability']) && TimeSlot::DAY_ALL_DAYS == $slotData['tslot_availability']);
?>

<div class="js-scrollable table-wrap table-responsive">
    <?php
    if (count($slotData) == 0) {
        $message = Labels::getLabel('LBL_NO_DELIVERY_SLOTS_FOUND', $siteLangId);
        $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
    } else { ?>
        <table class="table">
            <thead>
                <tr>
                    <th>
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
                            <span class="chips">
                                <?php $slot = $slotData['tslot_from_time'][$day];
                                foreach ($slot as $i => $time) { ?>
                                    <span class="chip">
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
    <?php } ?>
</div>