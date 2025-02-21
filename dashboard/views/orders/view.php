<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$this->includeTemplate('_partial/dashboardNavigation.php');

$str = Labels::getLabel('LBL_VIEW_SALE_ORDERS_#{ORDER-NUMBER}', $siteLangId);
$data = [
    'headingLabel' => CommonHelper::replaceStringData($str, ['{ORDER-NUMBER}' => $order['order_number']]),
    'siteLangId' => $siteLangId,
    'headingBackButton' => [
        'href' => UrlHelper::generateUrl('Seller', 'sales'),
        'onclick' => '',
    ]
];

$staffUserId = $shippingUser['optsu_user_id'] ?? 0;
if (User::isSeller() && $isShippedBySeller) {
    $data['otherButtons'][] = [
        'attr' => [
            'href' => 'javascript:void(0);',
            'onclick' => 'getShippingUsersForm(' . $order['order_id'] . ',' . $validOpId . ')',
            'title' => (0 < $staffUserId ? Labels::getLabel('LBL_VIEW_ASSIGNED_DELIVERY_STAFF', $siteLangId) : Labels::getLabel('LBL_ASSIGN_DELIVERY_STAFF_FOR_ALL_ORDERS', $siteLangId))
        ],
        'icon' => '<svg class="svg btn-icon-start" width="18" height="18">
                        <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#shipping">
                        </use>
                    </svg>',
        'label' => (0 < $staffUserId ? Labels::getLabel('LBL_VIEW_STAFF', $siteLangId) : Labels::getLabel('LBL_ASSIGN_STAFF', $siteLangId))
    ];
}
$data['otherButtons'][] = [
    'attr' => [
        'href' => 'javascript:void(0);',
        'onclick' => 'getOrderCommentForm(' . $order['order_id'] . ',' . $validOpId . ',1)',
        'title' => Labels::getLabel('LBL_UPDATE_STATUS_FOR_ALL_ORDERS', $siteLangId)
    ],
    'icon' => '<svg class="svg btn-icon-start" width="18" height="18">
                        <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#inventories">
                        </use>
                    </svg>',
    'label' => Labels::getLabel('LBL_UPDATE_STATUS', $siteLangId)
];
?>
<div class="content-wrapper content-space">
    <?php $this->includeTemplate('_partial/header/content-header.php', $data, false); ?>
    <div class="content-body">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <?php require_once(CONF_THEME_PATH . 'orders/item-summary.php'); ?>
                </div>
            </div>
            <div class="col-md-4">
                <?php require_once(CONF_THEME_PATH . 'orders/order-summary.php'); ?>
                <?php if (!empty($order['buyer_user_name']) || !empty($order['buyer_email'])) { ?>
                    <div class="order-block">
                        <h4><?php echo Labels::getLabel('LBL_CONTACT_INFORMATION', $siteLangId); ?></h4>
                        <div class="order-block-data">
                            <div class="address-info">
                                <ul class="list-stats">
                                    <?php if (!empty($order['buyer_user_name'])) { ?>
                                        <li class="list-stats-item">
                                            <span class="lable"><?php echo Labels::getLabel('LBL_Customer_Name', $siteLangId); ?>:</span>
                                            <span class="value"><?php echo $order['buyer_user_name']; ?></span>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($order['buyer_email'])) { ?>
                                        <li class="list-stats-item">
                                            <span class="lable"><?php echo Labels::getLabel('LBL_EMAIL', $siteLangId); ?>:</span>
                                            <span class="value"><?php echo $order['buyer_email']; ?></span>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($order['buyer_phone'])) { ?>
                                        <li class="list-stats-item">
                                            <span class="lable"><?php echo Labels::getLabel('LBL_Phone', $siteLangId); ?>:</span>
                                            <span class="value"><?php echo ValidateElement::formatDialCode($order['buyer_phone_dcode']) . $order['buyer_phone']; ?></span>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <?php
                $address = $order['shippingAddress'];
                if (!empty($address)) { ?>
                    <div class="order-block">
                        <h4 class="dropdown-toggle-custom collapsed" data-bs-toggle="collapse" data-bs-target="#order-block1" aria-expanded="false" aria-controls="order-block1">
                            <?php echo Labels::getLabel('LBL_SHIPPING_ADDRESS', $siteLangId); ?>: <i class="dropdown-toggle-custom-arrow"></i>
                        </h4>
                        <div class="collapse" id="order-block1">
                            <div class="address-info">
                                <?php include(CONF_THEME_PATH . 'orders/address.php'); ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <div class="order-block">
                    <h4 class="dropdown-toggle-custom collapsed" data-bs-toggle="collapse" data-bs-target="#order-block2" aria-expanded="false" aria-controls="order-block2">
                        <?php echo Labels::getLabel('LBL_BILLING_ADDRESS', $siteLangId); ?>: <i class="dropdown-toggle-custom-arrow"></i>
                    </h4>
                    <div class="collapse" id="order-block2">
                        <div class="address-info">
                            <?php
                            $address = $order['billingAddress'];
                            include(CONF_THEME_PATH . 'orders/address.php');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$products = current($order['products']);
$opshipping_fulfillment_type = (isset($products['opshipping_fulfillment_type']) && $products['opshipping_fulfillment_type'] == Shipping::FULFILMENT_INSTANT_DELIVERY) ? 1 : 0;
?>
<script>
    var canShipByPlugin = <?php echo (!empty($shippingApiObj) ? 1 : 0); ?>;
    var orderShippedStatus = <?php echo $shippedOrderStatus; ?>;
    var instantDeliveryOrder = <?php echo $opshipping_fulfillment_type; ?>;
</script>