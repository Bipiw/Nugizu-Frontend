<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div id="main" class="main bg-gray-darkx">
    <section class="section p-0">
        <div class="container">
            <div id="js-cart-listing">
                <?php if ($total > 0) { ?>
                    <div class="cart-page">
                        <main class="cart-page-main">
                            <div class="cart-page-head">
                                <h2 class="h2"><?php echo Labels::getLabel('LBL_ORDER_DELIVERY'); ?></h2>
                                <?php
                                if ($hasPhysicalProduct) { ?>
                                    <ul class="shiporpickup"
                                        data-count="<?php echo (FatApp::getConfig('CONF_DISTANCE_SHIPPING_ENABLE', FatUtility::VAR_INT, 0)) ? 3 : 2; ?>"
                                        id="js-shiporpickup">
                                        <li class="shiporpickup-item" tabindex="0">
                                            <label
                                                class="shiporpickup-link control-label radio is-active shippingLblJs tabLabelJs tabLabelJs-<?php echo Shipping::FULFILMENT_SHIP; ?>"
                                                for="shipping"
                                                onclick="listCartProducts(<?php echo Shipping::FULFILMENT_SHIP; ?>)">
                                                <input class="control-input" type="radio" id="shipping" name="fulfillment_type"
                                                    value="<?php echo Shipping::FULFILMENT_SHIP; ?>"
                                                    <?php echo (($pickUpProductsCount == 0 && $instantProductsCount == 0) || $shipProductsCount > 0) ? "checked='checked'" : ''; ?>>
                                                <svg class="svg" width="18" height="18">
                                                    <use
                                                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#shipping">
                                                    </use>
                                                </svg><?php echo Labels::getLabel('LBL_STANDARD_DELIVERY', $siteLangId); ?>
                                            </label>
                                        </li>
                                        <?php if (!isset($_SESSION['offer_checkout']) && FatApp::getConfig('CONF_DISTANCE_SHIPPING_ENABLE', FatUtility::VAR_INT, 0)) { ?>
                                            <li class="shiporpickup-item" tabindex="0">
                                                <label
                                                    class="shiporpickup-link control-label radio instantShippingLblJs tabLabelJs tabLabelJs-<?php echo Shipping::FULFILMENT_INSTANT_DELIVERY; ?>"
                                                    for="instantShipping"
                                                    onclick="listCartProducts(<?php echo Shipping::FULFILMENT_INSTANT_DELIVERY; ?>)">
                                                    <input class="control-input btn-check" type="radio" id="instantShipping"
                                                        name="fulfillment_type"
                                                        value="<?php echo Shipping::FULFILMENT_INSTANT_DELIVERY; ?>"
                                                        <?php echo ($pickUpProductsCount == 0 && $shipProductsCount == 0 && $instantProductsCount > 0) ? "checked='checked'" : ''; ?>>
                                                    <svg class="svg" width="18" height="18">
                                                        <use
                                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#shipping">
                                                        </use>
                                                    </svg><?php echo Labels::getLabel('LBL_INSTANT_DELIVERY', $siteLangId); ?>
                                                </label>
                                            </li>
                                        <?php } ?>
                                        <li class="shiporpickup-item" tabindex="0">
                                            <label
                                                class="shiporpickup-link control-label radio pickupLblJs tabLabelJs tabLabelJs-<?php echo Shipping::FULFILMENT_PICKUP; ?>"
                                                for="pickup"
                                                onclick="listCartProducts(<?php echo Shipping::FULFILMENT_PICKUP; ?>)">
                                                <input class="control-input btn-check" type="radio" id="pickup" name="fulfillment_type"
                                                    value="<?php echo Shipping::FULFILMENT_PICKUP; ?>"
                                                    <?php echo ($shipProductsCount == 0 && $instantProductsCount == 0 && $pickUpProductsCount > 0) ? "checked='checked'" : ''; ?>>
                                                <svg class="svg" width="18" height="18">
                                                    <use
                                                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#store">
                                                    </use>
                                                </svg>
                                                <?php echo Labels::getLabel('LBL_PICKUP_IN_STORE', $siteLangId); ?>
                                            </label>
                                        </li>
                                    </ul>
                                <?php } else if ($hasDigitalProduct || $hasServiceProduct) { ?>
                                    <input class="d-none" type="radio" id="shipping" name="fulfillment_type"
                                        value="<?php echo $defaultFulFillmentType; ?>" checked="checked">
                                <?php } ?>
                            </div>
                            <div class="processing-wrap" id="cartList">
                                <?php include(CONF_THEME_PATH . 'cart/_partial/items-summary-skeleton.php'); ?>
                            </div>
                        </main>
                        <aside class="cart-page-aside">
                            <div class="sticky-summary" id="sticky-summary">
                                <div class="cart-total">
                                    <div class="cart-total-head">
                                        <h3 class="cart-total-title">
                                            <?php echo Labels::getLabel('LBL_Summary', $siteLangId); ?>
                                        </h3>
                                    </div>
                                    <div class="cart-total-body">
                                        <div id="js-cartFinancialSummary">
                                            <?php include(CONF_THEME_PATH . 'cart/_partial/summary-skeleton.php'); ?>
                                        </div>
                                    </div>
                                    <div class="cart-total-foot">
                                        <div class="cart-action">
                                            <button class="btn btn-brand btn-block" type="button"
                                                onclick="goToCheckout()"><?php echo Labels::getLabel('LBL_Checkout', $siteLangId); ?>
                                            </button>
                                            <a class="link-underline"
                                                href="<?php echo UrlHelper::generateUrl(); ?>"><?php echo Labels::getLabel('LBL_Continue_Shopping', $siteLangId); ?></a>
                                        </div>
                                        <div class="secure">
                                            <img class="svg" width="32" height="32"
                                                src="<?php echo CONF_WEBROOT_URL; ?>images/retina/shield-fill-check.svg"
                                                alt="">
                                            <p> <?php echo Labels::getLabel('LBL_Safe_and_Secure_Payments_Easy_returns_100%_Authentic_products', $siteLangId); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    var controllerName = '<?php echo LibHelper::getControllerName(); ?>';
</script>