<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$productItems = [];
switch ($fulfillmentType) {
    case Shipping::FULFILMENT_PICKUP:
        require_once(CONF_THEME_PATH . 'checkout/fulfillment-pickup-summary.php');
        break;
    case Shipping::FULFILMENT_SHIP:
    case Shipping::FULFILMENT_INSTANT_DELIVERY:
        require_once(CONF_THEME_PATH . 'checkout/fulfillment-ship-summary.php');
        break;

    default:
        $msg = Labels::getLabel("ERR_INVALID_FULFILLMENT_TYPE", $siteLangId);
        FatUtility::dieJsonError($msg);
        break;
}

$productItems = array_values($productItems);
$data = [
    'fulfillmentType' => $fulfillmentType,
    'shipByAdminOnly' => FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0),
    'hasPhysicalProd' => $hasPhysicalProd,
    'addresses' => $addresses,
    'cartSummary' => $cartSummary,
    'productItems' => $productItems,
    'isShippingPluginActive' => Plugin::isActiveByType(Plugin::TYPE_SHIPPING_SERVICES) ? applicationConstants::YES : applicationConstants::NO,
];

require_once(CONF_THEME_PATH . 'cart/price-detail.php');

if (empty($productItems)) {
    $status = applicationConstants::OFF;
    $msg = Labels::getlabel('LBL_YOUR_CART_IS_EMPTY', $siteLangId);
}
