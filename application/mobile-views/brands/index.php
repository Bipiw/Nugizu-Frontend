<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$data = array(
    'layoutDirection'=>CommonHelper::getLayoutDirection(),
    'allBrands'=>$allBrands,
    'pageCount'=>$pageCount,
    'recordCount'=>$recordCount,
    'pageSize'=>$pageSize,
    'page'=>$page,
);

if (empty($allBrands)) {
    $status = applicationConstants::OFF;
}
