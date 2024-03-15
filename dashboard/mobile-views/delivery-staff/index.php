<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$data = [
    'newOrders' => $recordCount,
    'acceptedOrders' => $acceptedOrders,
    'shippedOrders' => $shippedOrders,
    'deliveredOrders' => $deliveredOrders,
    'userWalletBalance' => $userWalletBalance,
    'orders' => $orders,
    'page' => $page,
    'pageCount' => $pageCount,
    'recordCount' => $recordCount,
];


$statusArr = array(
    'status' => 1,
    'msg' => !empty($msg) ? $msg : Labels::getLabel('MSG_SUCCESS', $siteLangId)
);
