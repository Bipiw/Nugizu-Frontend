<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
?>
<?php
if (count($unavilableDates) == 0) { ?>
    <div class="noRecordDatesJs text-muted"><?php echo Labels::getLabel('LBL_NO_UNAVAILABLE_DATES_AVILABLE', $siteLangId) ?>
    </div>
    <?php
} else {
    foreach ($unavilableDates as $date) { ?>
        <span class="chip" data-date="<?php echo $date['rdate_date'] ?>">
            <?php echo $date['rdate_date'] ?>
            <span class="btn-close remove removeDateJs" data-date="<?php echo $date['rdate_date'] ?>"></span>
        </span>
    <?php } ?>
<?php } ?>