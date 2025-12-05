<?php defined('SYSTEM_INIT') or die('Invalid Usage');

if (in_array($productType, [Product::PRODUCT_TYPE_DIGITAL, Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) {
    $prodTypeLabel = $productType == Product::PRODUCT_TYPE_DIGITAL ? Labels::getLabel('LBL_DIGITAL_TAG', $siteLangId) : ($productType == Product::PRODUCT_TYPE_SERVICE ? Labels::getLabel('LBL_SERVICE_TAG', $siteLangId) : (($productType == Product::PRODUCT_TYPE_CLASSIFIED ? Labels::getLabel('LBL_CLASSIFIED_TAG', $siteLangId) : '')));
    $prodTypeToolTip = $productType == Product::PRODUCT_TYPE_DIGITAL ? Labels::getLabel('LBL_DIGITAL_PRODUCT_TOOLTIP', $siteLangId) : ($productType == Product::PRODUCT_TYPE_SERVICE ? Labels::getLabel('LBL_SERVICE_PRODUCT_TOOLTIP', $siteLangId) : (($productType == Product::PRODUCT_TYPE_CLASSIFIED ? Labels::getLabel('LBL_CLASSIFIED_TAG', $siteLangId) : ''))); ?>
    <div class="product-type" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $prodTypeToolTip ?>">
        <svg class="svg" width="12" height="12">
            <use
                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#product-<?php echo $productType ?>">
            </use>
        </svg> <span class="product-type-txt"><?php echo $prodTypeToolTip ?></span>
    </div>
<?php }
