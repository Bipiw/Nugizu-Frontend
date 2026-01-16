<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$printData = false;
if (!isset($tbody)) {
    $printData = true;
    $tbody = new HtmlElement('tbody', ['class' => 'listingRecordJs']);
}
$daysArr = TimeSlot::getDaysArr($siteLangId);
$allDay = (isset($slotData['tslot_availability']) && TimeSlot::DAY_ALL_DAYS == $slotData['tslot_availability']);

if(!empty($arrListing)) {
    foreach ($arrListing['tslot_day'] as $sn => $row) {
        $tr = $tbody->appendElement('tr', ['class' => '']);
        foreach ($fields as $key => $val) {
            $tdAttr = ('action' == $key) ? ['class' => 'align-right'] : [];
            $td = $tr->appendElement('td', $tdAttr);
            switch ($key) {
                case 'tslot_day':
                    if ($allDay) {
                        $lbl = Labels::getLabel('LBL_ALL', $siteLangId);
                    } else {
                        $lbl =  $daysArr[$row];
                    }
                    $td->appendElement('plaintext', $tdAttr, $lbl);
                    break;
                case 'tslot_from_time':
                    $slot = $slotData['tslot_from_time'][$row];
                    $str = '<span class="chips">';
                    foreach ($slot as $i => $time) { 
                        $str .= '<span class="chip">' . date('H:i', strtotime($time)) . ' - ' . date('H:i', strtotime($slotData['tslot_to_time'][$row][$i])).'</span>';
                    } 
                    $str .= '</span>';
                    $td->appendElement('plaintext', array(), $str, true);
                    break;
                default:
                    $td->appendElement('plaintext', $tdAttr, $row[$key], true);
                    break;
            }
        }
        if ($allDay) {
            break;
        }
    }
}

include (CONF_THEME_PATH . '_partial/listing/no-record-found.php');

if ($printData) {
    echo $tbody->getHtml();
}