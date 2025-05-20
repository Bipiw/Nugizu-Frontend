<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
?>
<?php
if (count($unavilableDates) == 0) { ?>
    <div class="no-records-dates text-muted"><?php echo Labels::getLabel('LBL_NO_UNAVAILABLE_DATES_AVILABLE', $siteLangId) ?></div>
    <?php
} else {
    foreach ($unavilableDates as $date) { ?>
        <span class="chip" data-date="<?php echo $date['udate_date'] ?>">
            <?php echo $date['udate_date'] ?>
            <span class="remove-date" data-date="<?php echo $date['udate_date'] ?>">&times;</span>
        </span>
    <?php } ?>
<?php } ?>