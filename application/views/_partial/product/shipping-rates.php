<ul>
    <?php
    if (!empty($product['product_warranty'])) { ?>
        <?php
        $warrantTypes = Product::getWarrantyUnits($siteLangId);
        $lbl = Labels::getLabel('LBL_{UNIT}_{UNIT-NAME}_WARRANTY', $siteLangId);
        $replace = [
            '{UNIT}' => $product['product_warranty'],
            '{UNIT-NAME}' => (isset($product['product_warranty_unit']) && array_key_exists($product['product_warranty_unit'], $warrantTypes)) ? $warrantTypes[$product['product_warranty_unit']] : ''
        ];
        ?>
        <li title="<?php echo CommonHelper::replaceStringData($lbl, $replace); ?>">
            <?php echo CommonHelper::replaceStringData($lbl, $replace); ?>
        </li>
    <?php } ?>

    <?php
    $returnAge = '' != $product['selprod_return_age'] ? $product['selprod_return_age'] : $product['shop_return_age'];
    if (!empty($product['shop_return_age']) && 0 < $returnAge) {
        $lbl = Labels::getLabel('LBL_{DAYS}_DAYS_RETURN_BACK_POLICY', $siteLangId);
    ?>
        <li title="<?php echo CommonHelper::replaceStringData($lbl, ['{DAYS}' => $returnAge]); ?>">
            <?php echo CommonHelper::replaceStringData($lbl, ['{DAYS}' => $returnAge]); ?>
        </li>
    <?php }
    $cancellationAge = '' != $product['selprod_cancellation_age'] ? $product['selprod_cancellation_age'] : $product['shop_cancellation_age'];
    if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && 0 <  $cancellationAge) {
        $lbl = Labels::getLabel('LBL_{DAYS}_DAYS_CANCELLATION_POLICY', $siteLangId);
    ?>
        <li title="<?php echo CommonHelper::replaceStringData($lbl, ['{DAYS}' => $cancellationAge]); ?>">
            <?php echo CommonHelper::replaceStringData($lbl, ['{DAYS}' => $cancellationAge]); ?>
        </li>
    <?php } ?>

    <?php if ($codEnabled && Product::PRODUCT_TYPE_PHYSICAL == $product['product_type']) { ?>
        <?php $lbl = Labels::getLabel('LBL_Cash_on_delivery_is_available', $siteLangId); ?>
        <li title="<?php echo $lbl; ?>">
            <?php echo $lbl; ?>
            <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="right" data-container="body" title="<?php echo Labels::getLabel('MSG_CASH_ON_DELIVERY_AVAILABLE._CHOOSE_FROM_PAYMENT_OPTIONS', $siteLangId); ?>">
            </i>
        </li>
    <?php } ?>

    <?php if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type']) {
        $fulfillmentProdArr = [
            Shipping::FULFILMENT_SHIP => [],
            Shipping::FULFILMENT_PICKUP => [],
            Shipping::FULFILMENT_INSTANT_DELIVERY => [],
        ];
        Shipping::setShipmentType($product, $fulfillmentProdArr, $fulfillmentType);
        if ((!empty($fulfillmentProdArr[Shipping::FULFILMENT_SHIP]) && !empty($fulfillmentProdArr[Shipping::FULFILMENT_SHIP])) || !empty($fulfillmentProdArr[Shipping::FULFILMENT_INSTANT_DELIVERY])) {
            $lbl = Labels::getLabel('LBL_SHIP_AND_PICKUP_ONLY', $siteLangId);
        } else if (!empty($fulfillmentProdArr[Shipping::FULFILMENT_SHIP])) {
            $lbl = Labels::getLabel('LBL_SHIPPED_ONLY', $siteLangId);
        } else if (!empty($fulfillmentProdArr[Shipping::FULFILMENT_PICKUP])) {
            $lbl = Labels::getLabel('LBL_PICKUP_ONLY', $siteLangId);
        }

    ?>
        <li title="<?php echo $lbl; ?>">
            <?php $icon = $fulfillmentType == Shipping::FULFILMENT_PICKUP ? 'item_pickup' : 'freeshipping'; ?>
            <?php echo $lbl; ?>
        </li>
    <?php } ?>
</ul>