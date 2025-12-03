<?php defined('SYSTEM_INIT') or die('Invalid Usage');

if (in_array($productType, [Product::PRODUCT_TYPE_DIGITAL, Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) {
    $prodTypeLabel = $productType == Product::PRODUCT_TYPE_DIGITAL ? Labels::getLabel('LBL_DIGITAL_TAG', $siteLangId) : ($productType == Product::PRODUCT_TYPE_SERVICE ? Labels::getLabel('LBL_SERVICE_TAG', $siteLangId) : (($productType == Product::PRODUCT_TYPE_CLASSIFIED ? Labels::getLabel('LBL_CLASSIFIED_TAG', $siteLangId) : '')));
    $prodTypeToolTip = $productType == Product::PRODUCT_TYPE_DIGITAL ? Labels::getLabel('LBL_DIGITAL_PRODUCT_TOOLTIP', $siteLangId) : ($productType == Product::PRODUCT_TYPE_SERVICE ? Labels::getLabel('LBL_SERVICE_PRODUCT_TOOLTIP', $siteLangId) : (($productType == Product::PRODUCT_TYPE_CLASSIFIED ? Labels::getLabel('LBL_CLASSIFIED_TAG', $siteLangId) : ''))); ?>
    <div class="product-type mb-1" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $prodTypeToolTip ?>">
        <?php echo $prodTypeLabel ?>
    </div>
<?php }