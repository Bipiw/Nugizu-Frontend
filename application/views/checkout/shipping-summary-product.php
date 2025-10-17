<?php
$uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
$productUrl = !$isAppUser ? UrlHelper::generateUrl('Products', 'View', array($product['selprod_id'])) : 'javascript:void(0)';
$shopUrl = !$isAppUser ? UrlHelper::generateUrl('Shops', 'View', array($product['shop_id'])) : 'javascript:void(0)';
$imageUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
$imageWebpUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.webp');

$shippingOptions = $items['shipping_options'][$product['selprod_id']] ?? [];
$hasDistanceBasedShipping = 0 < count(array_filter($shippingOptions, function ($arr) {
    return (isset($arr['shiprate_condition_type']) && ShippingRate::CONDITION_TYPE_DISTANCE == $arr['shiprate_condition_type']);
}));
$rates = isset($shippedByItemArr[$shipLevel]['rates']) ? $shippedByItemArr[$shipLevel]['rates'] : [];
$priceListCount = !empty($rates) && isset($rates[$product['selprod_id']]) ? count($rates[$product['selprod_id']]) : 0;
$slotId = '';
$selectedDate = '';
$dnone = $code = '';
if ($priceListCount > 0) {
    $code = current($rates[$product['selprod_id']])['code'];
    $dnone = (1 == $priceListCount) ? 'd-none' : '';
}

$code = !empty($code) ? $code : $product['selprod_id'];
$isValidForCheckout = $product['is_valid_for_checkout'] ?? false;

/* $haveslots = false;
if (0 < FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0) && $hasDistanceBasedShipping) {
    $shipByAdminOnly = FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0);
    $shopIdForDelSlots = 0 < $shipByAdminOnly ? 0 : (0 < $productInfo['shop_ship_by_me'] ? $productInfo['shop_id'] : 0);
    $timeSlotObj = new TimeSlot();
    if (0 < count($timeSlotObj->timeSlotsByShopId($shopIdForDelSlots))) {
        $haveslots = true;
    }
} */
?>
<ul class="list-cart list-cart-checkout list-shippings shipping-product">
    <li class="list-cart-item shippings-head">
        <div class="shippings-head">
            <h6 class="shop-title">
                <?php echo $product['shop_name']; ?>
                <?php if ((0 < FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0) && $hasDistanceBasedShipping) /* && $haveslots */ && $product['product_type'] != Product::PRODUCT_TYPE_SERVICE) {
                    $shipByAdminOnly = FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0);
                    $shopIdForDelSlots = 0 < $shipByAdminOnly ? 0 : (0 < $product['shop_ship_by_me'] ? $product['shop_id'] : 0); ?>
                    <date class="delivery-slot-time shopSlotJs<?php echo $code; ?>"
                        onclick="displaySlots(<?php echo $shopIdForDelSlots; ?>,<?php echo $product['product_type']; ?>,'<?php echo $code; ?>')"
                        data-bs-toggle='tooltip'
                        title="<?php echo Labels::getLabel('LBL_CLICK_TO_CHANGE_DELIVERY_DATE_AND_TIME', $siteLangId); ?>">
                        <?php $preferredDeliverySlots[$code] = CommonHelper::getSlotData($preferredDeliverySlots, $code);
                        if (!empty($preferredDeliverySlots[$code])) {
                            $slotId = $preferredDeliverySlots[$code]['time_slot_id'];
                            $selectedDate = $preferredDeliverySlots[$code]['time_slot_date']; ?>
                            <svg class="svg" width="14" height="14">
                                <use
                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#calendar-day">
                                </use>
                            </svg>
                            <?php echo TimeSlots::displayScheduledDateTime($preferredDeliverySlots[$code]['time_slot_date'], $preferredDeliverySlots[$code]['time_slot_from_time'], $preferredDeliverySlots[$code]['time_slot_to_time']); /* FatDate::format($preferredDeliverySlots[$code]['time_slot_date']) . " " . date('H:i', strtotime($preferredDeliverySlots[$code]['time_slot_from_time'])) . "-" . date('H:i', strtotime($preferredDeliverySlots[$code]['time_slot_to_time'])); */
                        } else {
                            echo Labels::getLabel('LBL_SCHEDULE_TIME_SLOT', $siteLangId);
                        } ?>
                    </date>
                    <input type="hidden" name="slot_id[<?php echo $code; ?>]"
                        class="selectedSlotsJs js-slot-id<?php echo $code; ?>" value="<?php echo $slotId; ?>">
                    <input type="hidden" name="slot_date[<?php echo $code; ?>]"
                        class="selectedSlotsDateJs js-slot-date<?php echo $code; ?>" value="<?php echo $selectedDate; ?>">
                <?php }
                if ($product['product_type'] == Product::PRODUCT_TYPE_SERVICE) {
                    $shipByAdminOnly = FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0);
                    $shopIdForDelSlots = 0 < $shipByAdminOnly ? 0 : (0 < $product['shop_ship_by_me'] ? $product['shop_id'] : 0); ?>
                <?php }
                ?>
            </h6>
            <div class="shipping-method">
                <?php
                if ($priceListCount > 0) {
                    if (1 == $priceListCount) {
                        $shippingChrgs = current($rates[$product['selprod_id']]);
                        echo '<select class=" custom-select"><option>' . $shippingChrgs['title'] . ' ( ' . CommonHelper::displayMoneyFormat($shippingChrgs['cost']) . ' ) </option></select>';
                    }
                    echo '<select class=" custom-select ' . $dnone . '" name="shipping_services[' . $code . ']">';
                    foreach ($rates[$product['selprod_id']] as $key => $shippingcharge) {
                        $selected = '';
                        if (!empty($orderShippingData)) {
                            foreach ($orderShippingData as $shipdata) {
                                if ($shipdata['opshipping_code'] == $code && ($key == $shipdata['opshipping_carrier_code'] . "|" . $shipdata['opshipping_label'] || $key == $shipdata['opshipping_rate_id'])) {
                                    $selected = 'selected=selected';
                                    break;
                                }
                            }
                        }
                        echo '<option ' . $selected . ' value="' . $key . '">' . $shippingcharge['title'] . ' ( ' . CommonHelper::displayMoneyFormat($shippingcharge['cost']) . ' ) </option>';
                    }
                    echo '</select>';
                }
                ?>
            </div>
        </div>
    </li>
    <li class="list-cart-item">
        <?php if ((1 > $priceListCount /* || !$haveslots */) && $product['product_type'] == Product::PRODUCT_TYPE_PHYSICAL) { ?>
            <div class="alert alert-warning">
                <div class="alert-icon">
                    <svg class="svg btn-icon-start" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-exclamation-triangle" viewBox="0 0 16 16">
                        <path
                            d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.15.15 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.2.2 0 0 1-.054.06.1.1 0 0 1-.066.017H1.146a.1.1 0 0 1-.066-.017.2.2 0 0 1-.054-.06.18.18 0 0 1 .002-.183L7.884 2.073a.15.15 0 0 1 .054-.057m1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767z" />
                        <path
                            d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                    </svg>
                </div>
                <div class="alert-text">
                    <?php echo Labels::getLabel('MSG_Product_is_not_available_for_shipping', $siteLangId); ?>
                </div>
            </div>
        <?php } ?>
        <div class="block-cart">
            <div class="block-cart-img">
                <div class="products-img">
                    <a href="<?php echo $productUrl; ?>">
                        <?php
                        $pictureAttr = [
                            'webpImageUrl' => [ImageDimension::VIEW_DESKTOP => $imageWebpUrl],
                            'jpgImageUrl' => [ImageDimension::VIEW_DESKTOP => $imageUrl],
                            'imageUrl' => $imageUrl,
                            'ratio' => '3:4',
                            'alt' => $product['product_name'],
                            'siteLangId' => $siteLangId,
                        ];
                        $this->includeTemplate('_partial/picture-tag.php', $pictureAttr);
                        ?>
                    </a>
                </div>
            </div>
            <div class="block-cart-detail">
                <div class="block-cart-detail-top">
                    <div class="product-profile">
                        <div class="product-profile-data">
                            <a class="title"
                                href="<?php echo $productUrl; ?>"><?php echo ($product['selprod_title']) ? $product['selprod_title'] : $product['product_name']; ?></a>
                            <?php if (false == $isValidForCheckout) { ?>
                                <span
                                    class="badge badge-danger mb-2"><?php echo Labels::getLabel('LBL_NOT_DELIVERABLE_FOR_THIS_ADDRESS.', $siteLangId); ?></span>
                            <?php } ?>
                            <?php if (false === SellerProduct::isPriceHidden($product['selprod_hide_price'], $product['shop_rfq_enabled'])) { ?>
                                <div class="products-price">
                                    <span class="products-price-new">
                                        <?php echo trim(CommonHelper::displayMoneyFormat($product['theprice'])); ?>
                                    </span>
                                    <?php
                                    if ($product['special_price_found'] && $product['selprod_price'] > $product['theprice']) { ?>
                                        <del class="products-price-old">
                                            <?php echo trim(CommonHelper::displayMoneyFormat($product['selprod_price'])); ?>
                                        </del>
                                        <div class="products-price-off">
                                            <?php echo trim(CommonHelper::showProductDiscountedText($product, $siteLangId)); ?>
                                        </div>
                                    <?php }
                                    if ($product['product_type'] == Product::PRODUCT_TYPE_SERVICE) { ?>
                                        <span class="text-muted txt-sm">
                                            <?php echo Labels::getLabel("LBL__/_PER_SLOT", $siteLangId) ?> </span>
                                    <?php }
                                    if (FatApp::getConfig("CONF_PRODUCT_INCLUSIVE_TAX", FatUtility::VAR_INT, 0)) { ?>
                                        <div class="products-price-off">
                                            (<?php echo Labels::getLabel('LBL_WITHOUT_TAXES', $siteLangId); ?>)
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php }
                            if ($product['product_type'] == Product::PRODUCT_TYPE_SERVICE) { ?>
                                <button type="button" class="link link-underline link-brand"
                                    onclick="getProductSlots(<?php echo $product['selprod_id'] ?>,'checkout')">
                                    <?php echo Labels::getLabel('LBL_BOOKED_SLOTS') . ' (' . count($product['service_slots']) . ')'; ?>
                                    <svg class="svg" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path fill="none" d="M0 0h24v24H0z"></path>
                                        <path
                                            d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z">
                                        </path>
                                    </svg>
                                </button>
                                <?php
                                $productdata = [
                                    'product' => $product,
                                    'controller' => 'checkout',
                                    'code' => $product['selprod_id'],
                                    'shopIdForDelSlots' => 0 < $shipByAdminOnly ? 0 : (0 < $product['shop_ship_by_me'] ? $product['shop_id'] : 0)
                                ];
                                $this->includeTemplate('_partial/service-product-slots-popup.php', $productdata);
                            } ?>

                            <div class="options">
                                <?php if (isset($product['options']) && count($product['options'])) {
                                    foreach ($product['options'] as $key => $option) {
                                        if (0 < $key) {
                                            echo ' | ';
                                        }
                                        echo $option['option_name'] . ':'; ?>
                                        <span class="text-muted">
                                            <?php echo $option['optionvalue_name']; ?>
                                        </span>
                                    <?php }
                                } ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($product['product_type'] != Product::PRODUCT_TYPE_SERVICE) { ?>
                        <div class="product-quantity">
                            <div class="quantity quantity-sm">
                                <?php if (isset($_SESSION['offer_checkout']) && $_SESSION['offer_checkout']['selprod_id'] == $product['selprod_id']) { ?>
                                    <div class="selected-qty">
                                        <strong><?php echo Labels::getLabel('LBL_QTY_:') ?></strong>
                                        <?php echo $product['quantity']; ?>
                                        <?php echo $_SESSION['offer_checkout']['offer_quantity_unit']; ?>
                                    </div>
                                <?php } else { ?>
                                    <button
                                        class="decrease decrease-js <?php echo ($product['quantity'] <= $product['selprod_min_order_qty']) ? 'disabled' : ''; ?>"
                                        type="button">
                                        <svg class="svg" width="16" height="16">
                                            <use
                                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#minus">
                                            </use>
                                        </svg>
                                    </button>
                                    <input class="qty-input no-focus cartQtyTextBox productQty-js"
                                        title="<?php echo Labels::getLabel('LBL_Quantity', $siteLangId) ?>" data-page="checkout"
                                        type="text" name="qty_<?php echo md5($product['key']); ?>"
                                        data-key="<?php echo md5($product['key']); ?>"
                                        value="<?php echo $product['quantity']; ?>">
                                    <button
                                        class="increase increase-js <?php echo ($product['selprod_stock'] <= $product['quantity']) ? 'disabled' : ''; ?>">
                                        <svg class="svg" width="16" height="16">
                                            <use
                                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                            </use>
                                        </svg>
                                    </button>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="product-quantity">
                            <div class="quantity quantity-sm">
                                <div class="selected-qty">
                                    <strong><?php echo Labels::getLabel('LBL_SLOTS:') ?></strong>
                                    <?php echo $product['quantity']; ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="block-cart-detail-bottom">
                    <ul class="cart-action">
                        <li class="cart-action-item">
                            <button class="btn btn-link" type="button"
                                onclick="cart.remove('<?php echo md5($product['key']); ?>','checkout')">
                                <?php echo Labels::getLabel('LBL_Remove', $siteLangId); ?>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="shipping-comments">
            <button class="btn-dropdown dropdown-toggle-custom  collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse<?php echo $product['selprod_id']; ?>" aria-expanded="false"
                aria-controls="collapse<?php echo $product['selprod_id']; ?>">
                <?php echo Labels::getLabel('LBL_COMMENTS', $siteLangId); ?> <i
                    class="dropdown-toggle-custom-arrow"></i>
            </button>
            <div class="collapse form" id="collapse<?php echo $product['selprod_id']; ?>">
                <textarea maxlength="250" class="form-textarea form-control opCommentsJs"
                    placeholder="<?php echo Labels::getLabel('LBL_WRITE_YOUR_COMMENTS', $siteLangId); ?>"
                    name="op_comments[<?php echo $product['selprod_id']; ?>]" spellcheck="false"></textarea>
            </div>
        </div>

    </li>
</ul>