<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$data = [
    'newOrders' => $recordCount,
    'acceptedOrders' => $acceptedOrders,
    'shippedOrders' => $shippedOrders,
    'deliveredOrders' => $deliveredOrders,
    'userWalletBalance' => CommonHelper::displayMoneyFormat($userWalletBalance),
    'todayEarning' => CommonHelper::displayMoneyFormat($todayEarning),
    'orders' => $orders,
    'page' => $page,
    'pageCount' => $pageCount,
    'recordCount' => $recordCount,
];


$statusArr = array(
    'status' => 1,
    'msg' => !empty($msg) ? $msg : Labels::getLabel('MSG_SUCCESS', $siteLangId)
);
