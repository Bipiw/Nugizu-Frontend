<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div class="js-scrollable table-wrap table-responsive">
    <?php
    if (count($slotData) == 0) {
        $message = Labels::getLabel('LBL_NO_DELIVERY_SLOTS_FOUND', $siteLangId);
        $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
    } else { ?>
        <table class="table table-justified">
            <thead>
                <tr>
                    <th width="20%"><?php echo Labels::getLabel('LBL_DAYS', $siteLangId); ?></th>
                    <th width="40%"><?php echo Labels::getLabel('LBL_FROM', $siteLangId); ?></th>
                    <th width="40%"><?php echo Labels::getLabel('LBL_TO', $siteLangId); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $daysArr = TimeSlot::getDaysArr($siteLangId);
                $dayName = '';
                foreach ($slotData['tslot_day'] as $day) {
                    $slot = $slotData['tslot_from_time'][$day];
                    foreach ($slot as $i => $time) { ?>
                        <tr>
                            <td>
                                <?php
                                if (TimeSlot::DAY_ALL_DAYS == $slotData['tslot_availability']) {
                                    echo 0 == $i ? Labels::getLabel('LBL_ALL', $siteLangId) : '';
                                } else {
                                    echo ($dayName == $daysArr[$day]) ? '' : $daysArr[$day];
                                }
                                ?>
                            </td>
                            <td>
                                <?php echo date('H:i', strtotime($time)); ?>
                            </td>
                            <td>
                                <?php echo date('H:i', strtotime($slotData['tslot_to_time'][$day][$i])); ?>
                            </td>
                        </tr>
                <?php if ($dayName != $daysArr[$day]) {
                            $dayName = $daysArr[$day];
                        }
                    }

                    if (TimeSlot::DAY_ALL_DAYS == $slotData['tslot_availability']) {
                        break;
                    }
                } ?>
            </tbody>
        </table>
    <?php } ?>
</div>