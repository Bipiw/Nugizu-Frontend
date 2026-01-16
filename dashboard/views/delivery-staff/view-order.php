<?php defined('SYSTEM_INIT') or die('Invalid Usage . ');
$canCancelOrder = true;
$canReturnRefund = true;
$canReviewOrders = false;
$canSubmitFeedback = false;
$selProdTotalSpecialPrice = 0;
$canChangeStatus = false;
$validOpId = 0;
if (true == $primaryOrder) {
    $canChangeStatus = ($childOrderDetail['op_status_id'] == FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
    if ($childOrderDetail['op_product_type'] == Product::PRODUCT_TYPE_DIGITAL) {
        $canCancelOrder = (in_array($childOrderDetail["op_status_id"], (array) Orders::getBuyerAllowedOrderCancellationStatuses(true)));
        $canReturnRefund = (in_array($childOrderDetail["op_status_id"], (array) Orders::getBuyerAllowedOrderReturnStatuses(true)));
    } else {
        $canCancelOrder = (in_array($childOrderDetail["op_status_id"], (array) Orders::getBuyerAllowedOrderCancellationStatuses()));
        $canReturnRefund = (in_array($childOrderDetail["op_status_id"], (array) Orders::getBuyerAllowedOrderReturnStatuses()));
        $datediff = time() - strtotime($childOrderDetail['order_date_added']);
        $daysSpent = $datediff / (60 * 60 * 24);
        $returnAge = $childOrderDetail['op_selprod_return_age'];
        $canReturnRefund =  $canReturnRefund && $returnAge > $daysSpent;
        $canCancelOrder = $canCancelOrder && $childOrderDetail['op_selprod_cancellation_age'] > $daysSpent;
        $validOpId = $childOrderDetail["op_id"];
    }

    if (in_array($childOrderDetail["op_status_id"], SelProdReview::getBuyerAllowedOrderReviewStatuses())) {
        $canReviewOrders = true;
    }

    $canSubmitFeedback = Orders::canSubmitFeedback($childOrderDetail['order_user_id'], $childOrderDetail['order_id'], $childOrderDetail['op_selprod_id']);
    $selProdTotalSpecialPrice += $childOrderDetail['op_special_price'] * $childOrderDetail["op_qty"];

    $cartTotal = CommonHelper::orderProductAmount($childOrderDetail, 'CART_TOTAL');
    $disc = CommonHelper::orderProductAmount($childOrderDetail, 'DISCOUNT');
    $volumeDiscount = CommonHelper::orderProductAmount($childOrderDetail, 'VOLUME_DISCOUNT');
    $totalSaving = $selProdTotalSpecialPrice + abs($disc) + abs($volumeDiscount);
} else {
    $firstOrderInfo = current($childOrderDetail);
    $cartTotal = 0;
    foreach ($childOrderDetail as $childOrder) {
        $selProdTotalSpecialPrice += $childOrder['op_special_price'] * $childOrder["op_qty"];
        $cartTotal += $childOrder["op_unit_price"] * $childOrder["op_qty"];
        if ($childOrder['op_product_type'] == Product::PRODUCT_TYPE_PHYSICAL && 0 == $validOpId) {
            $validOpId = $childOrder['op_id'];
        }
    }
    $totalSaving = $selProdTotalSpecialPrice + $firstOrderInfo['order_discount_total'] + $firstOrderInfo['order_volume_discount_total'];

    $canChangeStatus = ($firstOrderInfo['op_status_id'] == FatApp::getConfig('CONF_DEFAULT_SHIPPING_ORDER_STATUS', FatUtility::VAR_INT, 0));
}

$opshippingDate = $timeSlotFrom = $timeSlotTo = "";
if (true == $primaryOrder) {
    $opshippingDate = isset($childOrderDetail['opshipping_date']) ? $childOrderDetail['opshipping_date'] . ' ' : '';
    $timeSlotFrom = isset($childOrderDetail['opshipping_time_slot_from']) ? date('H:i', strtotime($childOrderDetail['opshipping_time_slot_from'])) . ' - ' : '';
    $timeSlotTo = isset($childOrderDetail['opshipping_time_slot_to']) ? date('H:i', strtotime($childOrderDetail['opshipping_time_slot_to'])) : '';
}

if (!$print) {
    $this->includeTemplate('_partial/dashboardNavigation.php');
} ?>

<div class="content-wrapper content-space">
    <?php if (!$print) {
        $data = [
            'headingLabel' => Labels::getLabel('LBL_Order_Details', $siteLangId),
            'siteLangId' => $siteLangId,
            'headingBackButton' => [
                'href' => UrlHelper::generateUrl('DeliveryStaff', 'Orders'),
            ]
        ];
        if ($canChangeStatus) {
            $data['otherButtons'][] = [
                'attr' => [
                    'href' => 'javascript:void(0);',
                    'onclick' => 'getOrderCommentForm(' . $orderId . ',' . $validOpId . ')',
                    'title' => Labels::getLabel('LBL_UPDATE_STATUS_FOR_ALL_ORDERS', $siteLangId)
                ],
                'icon' => '<svg class="svg btn-icon-start" width="18" height="18">
                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#inventories">
                                </use>
                            </svg>',
                'label' => Labels::getLabel('LBL_UPDATE_STATUS', $siteLangId)
            ];
        }
        $this->includeTemplate('_partial/header/content-header.php', $data, false);
    } ?>
    <div class="content-body">
        <div class="row">
            <?php $this->includeTemplate('_partial/order/left-side-block.php', $this->variables + ['isSellerDashboardView' => false, 'deliveryStaff' => true], false);
            $data = $this->variables + [
                'canViewShippingCharges' => true,
                'canViewTaxCharges' => true,
                'isSellerDashboardView' => false,
                'canViewBillingAddress' => false,
                'deliveryStaff' => true,
                'userParentId' => $userParentId ?? 0
            ];
            $this->includeTemplate('_partial/order/right-side-block.php', $data, false); ?>
        </div>

    </div>
</div>

<script>
    var orderShippedStatus = <?php echo FatApp::getConfig("CONF_DEFAULT_SHIPPING_ORDER_STATUS"); ?>;
    $(document).ready(function() {
        setTimeout(function() {
            $('.printBtn-js').fadeIn();
        }, 500);
        $(document).on('click', '.printBtn-js', function() {
            $('.printFrame-js').show();
            setTimeout(function() {
                frames['frame'].print();
                $('.printFrame-js').hide();
            }, 500);
        });
    });
</script>