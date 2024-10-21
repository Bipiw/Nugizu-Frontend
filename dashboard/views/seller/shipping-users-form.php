<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form markAsShipped-js');
$frm->setFormTagAttribute('onsubmit', 'updateShippingUser($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'getShippingUsersForm(' . $orderId . ', ' . $recordId . ')');

if (true === $isShippingUserAssigned && false == OrderProduct::canChangeDeliveryUser($opStatusId)) {
    $fld = $frm->getField('optsu_user_id');
    $fld->setFieldTagAttribute('disabled', 'disabled');
    $displayFooterButtons = false;
}

require_once(CONF_THEME_PATH . '_partial/listing/form.php');
