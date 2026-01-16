<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div id="shipping-summary" class="step">
    <ul class="review-block">
        <li class="review-block-item">
            <div class="review-block-head">
                <h5 class="h5"> <?php echo Labels::getLabel('LBL_Billing_to:', $siteLangId); ?>
                </h5>
                <div class="review-block-action">
                    <button class="link-underline" type="button"
                        onclick="showAddressList()"><?php echo Labels::getLabel('LBL_Edit', $siteLangId); ?></button>
                </div>

            </div>
            <div class="review-block-body">
                <address class="address">
                    <p><?php echo $addresses['addr_name'] . ', ' . $addresses['addr_address1']; ?>
                        <?php if (strlen((string) $addresses['addr_address2']) > 0) {
                            echo ", " . $addresses['addr_address2']; ?>
                        <?php } ?>
                    </p>
                    <p><?php echo $addresses['addr_city'] . ", " . $addresses['state_name'] . ", " . $addresses['country_name'] . ", " . $addresses['addr_zip']; ?>
                    </p>
                    <?php if (strlen((string) $addresses['addr_phone']) > 0) {
                        $addrPhone = ValidateElement::formatDialCode($addresses['addr_phone_dcode']) . $addresses['addr_phone'];
                        ?>
                        <ul class="phone-list">
                            <li class="phone-list-item phone-txt">
                                <svg class="svg" width="20" height="20">
                                    <use
                                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#mobile-alt">
                                    </use>
                                </svg>
                                <span class="default-ltr"><?php echo $addrPhone; ?></span>
                            </li>
                        </ul>
                    <?php } ?>
                </address>
            </div>
        </li>
    </ul>

    <div class="step-section">
        <div class="step-head">
            <h5 class="step-title">
                <?php
                $cartObj = new Cart();
                if ($cartObj->hasPhysicalProduct()) {
                    echo Labels::getLabel('LBL_PICKUP_SUMMARY', $siteLangId);
                } else {
                    echo Labels::getLabel('LBL_REVIEW_CHECKOUT', $siteLangId);
                }
                ?>
            </h5>
        </div>
        <div class="step-body">
            <?php
            ksort($shippingRates);
            foreach ($shippingRates as $pickUpBy => $levelItems) {
                /*  Physical Products */
                if (isset($levelItems['products']) && 0 < count($levelItems['products'])) { ?>
                    <ul class="list-cart list-cart-checkout list-shippings">
                        <?php $seletedSlotId = $seletedSlotDate = $seletedAddrId = '';
                        $productData = current($levelItems['products']);
                        $shopId = 0 < $pickUpBy ? $pickUpBy : 0;

                        if (!empty($levelItems['pickup_address'])) {
                            $address = $levelItems['pickup_address'];
                            $seletedSlotId = $address['time_slot_id'];
                            $seletedSlotDate = $address['time_slot_date'];
                            $seletedAddrId = $address['addr_id'];
                        } ?>

                        <li class="list-cart-item">
                            <div class="shippings-head">
                                <h6 class="shop-title">
                                    <?php echo 0 < $pickUpBy ? $productData['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, ''); ?>
                                </h6>
                                <div class="shipping-method js-slot-addr-<?php echo $pickUpBy; ?>"
                                    data-addr-id="<?php echo $seletedAddrId; ?>">
                                    <input type="hidden" name="slot_id[<?php echo $pickUpBy; ?>]" class="js-slot-id"
                                        data-level="<?php echo $pickUpBy; ?>" value="<?php echo $seletedSlotId; ?>">
                                    <input type="hidden" name="slot_date[<?php echo $pickUpBy; ?>]" class="js-slot-date"
                                        data-level="<?php echo $pickUpBy; ?>"
                                        value="<?php echo isset($seletedSlotDate) ? $seletedSlotDate : ''; ?>">
                                    <?php if (count($levelItems['pickup_options']) > 0) { ?>
                                        <button class="link-underline link-brand pickupAddressBtn-<?php echo $pickUpBy; ?>-js"
                                            onclick="displayPickupAddress(<?php echo $pickUpBy; ?>, <?php echo $shopId; ?>)">
                                            <?php
                                            if (!empty($levelItems['pickup_address'])) {
                                                echo Labels::getLabel('LBL_CHANGE_PICKUP', $siteLangId);
                                            } else {
                                                echo Labels::getLabel('LBL_SELECT_PICKUP', $siteLangId);
                                            }
                                            ?>
                                        </button>
                                    <?php } else {
                                        echo Labels::getLabel('MSG_NO_PICKUP_ADDRESS_CONFIGURED', $siteLangId);
                                    } ?>
                                </div>
                            </div>
                            <div class="address-selected js-slot-addr_<?php echo $pickUpBy; ?>">
                                <?php if (!empty($levelItems['pickup_address'])) { ?>
                                    <?php $fromTime = date('H:i', strtotime($address["time_slot_from"]));
                                    $toTime = date('H:i', strtotime($address["time_slot_to"]));
                                    ?>
                                    <address class="address shop-address">
                                        <p><?php echo $address['addr_name'] . ', ' . $address['addr_address1']; ?>
                                            <?php if (strlen((string) $address['addr_address2']) > 0) {
                                                echo ", " . $address['addr_address2']; ?>
                                            <?php } ?>
                                        </p>
                                        <p><?php echo $address['addr_city'] . ", " . $address['state_name']; ?></p>
                                        <p><?php echo $address['country_name'] . ", " . $address['addr_zip']; ?></p>

                                        <?php if (strlen((string) $address['addr_phone']) > 0) {
                                            $addrPhone = ValidateElement::formatDialCode($address['addr_phone_dcode']) . $address['addr_phone'];
                                            ?>
                                            <p> <svg class="svg" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                                    <path
                                                        d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z">
                                                    </path>
                                                </svg> <?php echo $addrPhone; ?>
                                            </p>
                                        <?php } ?>
                                    </address>
                                    <div class="shop-address-time">
                                        <svg class="svg" width="20" height="20">
                                            <use
                                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#calendar-day">
                                            </use>
                                        </svg>
                                        <?php echo FatDate::format($address["time_slot_date"]); ?>
                                    </div>
                                    <div class="shop-address-time">
                                        <svg class="svg" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="currentColor">
                                            <path fill="none" d="M0 0h24v24H0z"></path>
                                            <path
                                                d="M12 2C17.52 2 22 6.48 22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2ZM12 20C16.42 20 20 16.42 20 12C20 7.58 16.42 4 12 4C7.58 4 4 7.58 4 12C4 16.42 7.58 20 12 20ZM15.5355 7.05025L16.9497 8.46447L12 13.4142L10.5858 12L15.5355 7.05025Z">
                                            </path>
                                        </svg>
                                        <?php echo $fromTime . ' - ' . $toTime; ?>
                                    </div>
                                <?php } ?>
                            </div>
                        </li>
                        <!-- Header -->
                        <!-- Items Body-->
                        <?php foreach ($levelItems['products'] as $product) {
                            $uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
                            $productUrl = !$isAppUser ? UrlHelper::generateUrl('Products', 'View', array($product['selprod_id'])) : 'javascript:void(0)';
                            $shopUrl = !$isAppUser ? UrlHelper::generateUrl('Shops', 'View', array($product['shop_id'])) : 'javascript:void(0)';
                            $imageUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                            $imageWebpUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.webp'); ?>
                            <li class="list-cart-item">
                                <div class="block-cart">
                                    <div class="block-cart-img">
                                        <div class="product-profile">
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
                                    </div>
                                    <div class="block-cart-detail">
                                        <div class="block-cart-detail-top">
                                            <div class="product-profile">
                                                <div class="product-profile-data">
                                                    <a class="title" href="<?php echo $productUrl; ?>">
                                                        <?php echo ($product['selprod_title']) ? $product['selprod_title'] : $product['product_name']; ?>
                                                    </a>
                                                    <?php require(CONF_THEME_PATH . '_partial/collection/product-price.php'); ?>
                                                    <div class="options">
                                                        <?php if (isset($product['options']) && count($product['options'])) {
                                                            foreach ($product['options'] as $key => $option) {
                                                                if (0 < $key) {
                                                                    echo ' | ';
                                                                }
                                                                echo $option['option_name'] . ':'; ?> <span
                                                                    class="text-muted"><?php echo $option['optionvalue_name']; ?></span>
                                                            <?php }
                                                        } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-quantity">
                                                <div class="quantity quantity-sm">
                                                    <?php if (isset($_SESSION['offer_checkout']) && $_SESSION['offer_checkout']['selprod_id'] == $product['selprod_id']) { ?>
                                                        <div class="selected-qty">
                                                            <strong><?php echo Labels::getLabel('LBL_QTY_:') ?></strong>
                                                            <?php echo $product['quantity']; ?>
                                                            <?php echo $_SESSION['offer_checkout']['offer_quantity_unit']; ?>
                                                        </div>
                                                    <?php } else { ?>
                                                        <button type="button"
                                                            class="decrease decrease-js <?php echo ($product['quantity'] <= $product['selprod_min_order_qty']) ? 'disabled' : ''; ?>"
                                                            type="button">
                                                            <svg class="svg" width="16" height="16">
                                                                <use
                                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#minus">
                                                                </use>
                                                            </svg>
                                                        </button>
                                                        <input class="qty-input no-focus cartQtyTextBox productQty-js"
                                                            title="<?php echo Labels::getLabel('LBL_Quantity', $siteLangId) ?>"
                                                            data-page="checkout" type="text"
                                                            name="qty_<?php echo md5($product['key']); ?>"
                                                            data-key="<?php echo md5($product['key']); ?>"
                                                            data-value="<?php echo $product['quantity']; ?>" 
                                                            value="<?php echo $product['quantity']; ?>">
                                                        <button type="button"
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
                                    <button class="btn-dropdown dropdown-toggle-custom collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $product['selprod_id']; ?>"
                                        aria-expanded="false" aria-controls="collapse<?php echo $product['selprod_id']; ?>">
                                        <?php echo Labels::getLabel('LBL_COMMENTS', $siteLangId); ?>
                                        <i class="dropdown-toggle-custom-arrow"></i>
                                    </button>
                                    <div class="form collapse" id="collapse<?php echo $product['selprod_id']; ?>">
                                        <textarea maxlength="250" class="form-textarea form-control opCommentsJs"
                                            placeholder="<?php echo Labels::getLabel('LBL_WRITE_YOUR_COMMENTS', $siteLangId); ?>"
                                            name="op_comments[<?php echo $product['selprod_id']; ?>]" spellcheck="false">
                                                                                                                                                                                                                                                                                                                                                                                                                            </textarea>

                                    </div>
                                </div>

                            </li>
                        <?php } ?>
                        <!-- Items Body-->
                    </ul>
                <?php }
                /*  Physical Products */

                /*  Digital Products */
                if (isset($levelItems['digital_products']) && count($levelItems['digital_products']) > 0) {
                    $digiProductData = current($levelItems['digital_products']); ?>
                    <ul class="list-cart list-cart-checkout list-shippings shipping-pickup">
                        <!-- Header Shop Name-->
                        <li class="list-cart-item shippings-head">
                            <div class="shop-detail pickup-select">
                                <h6 class="shop-title">
                                    <?php echo (0 < $pickUpBy) ? $digiProductData['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, ''); ?>
                                </h6>
                            </div>
                        </li>
                        <!-- Header -->

                        <!-- Items Body-->
                        <?php foreach ($levelItems['digital_products'] as $pickUpBy => $product) {
                            $productUrl = !$isAppUser ? UrlHelper::generateUrl('Products', 'View', array($product['selprod_id'])) : 'javascript:void(0)';
                            $shopUrl = !$isAppUser ? UrlHelper::generateUrl('Shops', 'View', array($product['shop_id'])) : 'javascript:void(0)';
                            $imageUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)), CONF_IMG_CACHE_TIME, '.jpg');
                            ?>
                            <li class="list-cart-item">
                                <div class="block-cart">

                                    <div class="block-cart-img">
                                        <div class="product-profile">
                                            <div class="product-profile-thumbnail">
                                                <a href="<?php echo $productUrl; ?>">
                                                    <img class="img-fluid" data-ratio="3:4" src="<?php echo $imageUrl; ?>"
                                                        alt="<?php echo $product['product_name']; ?>"
                                                        title="<?php echo $product['product_name']; ?>">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="block-cart-detail">
                                        <div class="block-cart-detail-top">
                                            <div class="product-profile">
                                                <div class="product-profile-data">
                                                    <a class="title"
                                                        href="<?php echo $productUrl; ?>"><?php echo ($product['selprod_title']) ? $product['selprod_title'] : $product['product_name']; ?></a>
                                                    <div class="products-price">
                                                        <?php echo CommonHelper::displayMoneyFormat($product['theprice'] * $product['quantity'], true, false, true, false, false, true); ?>
                                                        <?php if ($product['selprod_price'] > $product['theprice']) { ?>
                                                            <span class="products-price-off">
                                                                <?php echo CommonHelper::showProductDiscountedText($product, $siteLangId); ?></span>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="options">
                                                        <?php if (isset($product['options']) && count($product['options'])) {
                                                            foreach ($product['options'] as $key => $option) {
                                                                if (0 < $key) {
                                                                    echo ' | ';
                                                                }
                                                                echo $option['option_name'] . ':'; ?> <span
                                                                    class="text-muted"><?php echo $option['optionvalue_name']; ?></span>
                                                            <?php }
                                                        } ?>
                                                    </div>
                                                </div>
                                            </div>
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
                                                            title="<?php echo Labels::getLabel('LBL_Quantity', $siteLangId) ?>"
                                                            data-page="checkout" type="text"
                                                            name="qty_<?php echo md5($product['key']); ?>"
                                                            data-key="<?php echo md5($product['key']); ?>"
                                                            data-value="<?php echo $product['quantity']; ?>"  
                                                            value="<?php echo $product['quantity']; ?>">
                                                        <button type="button"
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
                                    <button class="btn-dropdown dropdown-toggle-custom collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $product['selprod_id']; ?>"
                                        aria-expanded="false" aria-controls="collapse<?php echo $product['selprod_id']; ?>">
                                        <?php echo Labels::getLabel('LBL_COMMENTS', $siteLangId); ?>
                                        <i class="dropdown-toggle-custom-arrow"></i>
                                    </button>
                                    <div class="form collapse" id="collapse<?php echo $product['selprod_id']; ?>">
                                        <textarea maxlength="250" class="form-textarea form-control opCommentsJs"
                                            placeholder="<?php echo Labels::getLabel('LBL_WRITE_YOUR_COMMENTS', $siteLangId); ?>"
                                            name="op_comments[<?php echo $product['selprod_id']; ?>]" spellcheck="false">
                                                                                                                                                                                                                                                                                                                                                                                                                            </textarea>

                                    </div>
                                </div>
                            </li>
                        <?php } ?>
                        <!-- Items Body-->
                    </ul>
                <?php }
                /*  Digital Products */
            } ?>
        </div>

    </div>
</div>
</div>