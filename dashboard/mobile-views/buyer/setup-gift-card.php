<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

foreach ($paymentMethods as $key => $val) {   
    $fileData = AttachedFile::getAttachment(AttachedFile::FILETYPE_PLUGIN_LOGO, $val['plugin_id']);
    $uploadedTime = AttachedFile::setTimeParam($fileData['afile_updated_at']);
    $paymentMethods[$key]['image'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'plugin', array($val['plugin_id'], 'ICON'), CONF_WEBROOT_FRONT_URL) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
}

$data = array(
    'orderId' => $order_id,
    'orderType' => $orderType,
    'userWalletBalance' => $userWalletBalance,
    'displayUserWalletBalance' => $displayUserWalletBalance,
    'canUseWalletForPayment' => $canUseWalletForPayment,
    'orderNetAmount' => $orderNetAmount,
    'paymentMethods' => array_values($paymentMethods),
);
