<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$inactive = (0 == $shop_id) ? 'fat-inactive' : '';
$formLangId = isset($formLangId) ? $formLangId : 0;
$splitPaymentMethodsPlugins = Plugin::getDataByType(Plugin::TYPE_SPLIT_PAYMENT_METHOD, $siteLangId);
?>
<nav class="nav nav-tabs" id="shopMainBlockTabsJs" data-shop_id="<?php echo $shop_id; ?>">
    <a class="nav-link active" href="javascript:void(0)" onclick="shopForm()">
        <?php echo Labels::getLabel('LBL_General', $siteLangId); ?>
    </a>

    <a id="langFormJs" class="nav-link <?php echo $formLangId ?>" href="javascript:void(0);" onclick="shopLangForm(<?php echo $shop_id; ?>,<?php echo FatApp::getConfig('conf_default_site_lang', FatUtility::VAR_INT, 1); ?>);">
        <?php echo Labels::getLabel('LBL_Language_Data', $siteLangId); ?>
    </a>

    <a class="nav-link" href="javascript:void(0)" onclick="shopMediaForm()">
        <?php echo Labels::getLabel('LBL_Media', $siteLangId); ?>
    </a>

    <?php
    $prodTypeArr = Product::getProductTypes($siteLangId);
    if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0) || array_key_exists(Product::PRODUCT_TYPE_SERVICE, $prodTypeArr)) { ?>
        <a class="nav-link" href="javascript:void(0);" onclick="deliverySlots()">
            <?php echo Labels::getLabel('LBL_AVAILABLE_SLOTS', $siteLangId); ?>
        </a>
    <?php } ?>

    <a class="nav-link" href="javascript:void(0);" onclick="getReturnAddress()">
        <?php echo Labels::getLabel('LBL_Return_Address', $siteLangId); ?>
    </a>

    <a class="nav-link" href="javascript:void(0);" onclick="pickupAddress()">
        <?php echo Labels::getLabel('LBL_Pickup_Address', $siteLangId); ?>
    </a>

    <a class="nav-link" href="javascript:void(0)" onclick="shopCollections()">
        <?php echo Labels::getLabel('LBL_COLLECTIONS', $siteLangId); ?>
    </a>

    <a class="nav-link" href="javascript:void(0)" onclick="socialPlatforms()">
        <?php echo Labels::getLabel('LBL_SOCIAL_PLATFORMS', $siteLangId); ?>
    </a>

    <?php if (FatApp::getConfig('CONF_DISTANCE_SHIPPING_ENABLE', FatUtility::VAR_INT, 0) && Shipping::DLV_HANDLING_TYPE_ZIP == FatApp::getConfig('CONF_DELIVERY_HANDLING_TYPE')) { ?>
        <a class="nav-link" href="javascript:void(0)" onclick="deliveryZipCodes()">
            <?php echo Labels::getLabel('LBL_DELIVERY_ZIP_CODES', $siteLangId); ?>
        </a>
    <?php } ?>

    <?php foreach ($splitPaymentMethodsPlugins as $plugin) { ?>
        <a class="nav-link pluginPlatform-js <?php echo $plugin['plugin_code']; ?>" href="javascript:void(0)" onclick="pluginPlatform(this)" data-platformurl="<?php echo UrlHelper::generateUrl($plugin['plugin_code']) ?>">
            <?php echo $plugin['plugin_name']; ?>
        </a>
        <script>
            var keyName = "<?php echo $plugin['plugin_code'] ?>";
        </script>
    <?php } ?>
</nav>