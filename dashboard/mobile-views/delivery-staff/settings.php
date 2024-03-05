<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

if (Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) {
    $data['zipCodes'] = $zipCodes;
}