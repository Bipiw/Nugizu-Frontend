<?php defined('SYSTEM_INIT') or die('Invalid Usage . ');
$canCancelOrder = true;
$canReturnRefund = true;
$canReviewOrders = false;
$canSubmitFeedback = false;
$selProdTotalSpecialPrice = 0;

if (true == $primaryOrder) {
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
    }
    $totalSaving = $selProdTotalSpecialPrice + $firstOrderInfo['order_discount_total'] + $firstOrderInfo['order_volume_discount_total'];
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

        if (true == $primaryOrder && !$print) {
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
                'canViewBillingAddress' => false
            ];
            $this->includeTemplate('_partial/order/right-side-block.php', $data, false); ?>
        </div>

    </div>
</div>

<script>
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

    /* function increaseDownloadedCount(linkId, opId) {
        fcom.ajax(fcom.makeUrl('DeliveryStaff', 'downloadDigitalProductFromLink', [linkId, opId]), '', function(t) {
            var ans = $.parseJSON(t);
            if (ans.status == 0) {
                fcom.displayErrorMessage(ans.msg);
                return false;
            }
            location.reload();
            return true;
        });
    }

    trackOrder = function(trackingNumber, courier, orderNumber) {
        fcom.displayProcessing();
        fcom.ajax(fcom.makeUrl('Buyer', 'orderTrackingInfo', [trackingNumber, courier, orderNumber]), '', function(res) {
            $.ykmsg.close();
            $.ykmodal(res);
        });
    }; */
</script>