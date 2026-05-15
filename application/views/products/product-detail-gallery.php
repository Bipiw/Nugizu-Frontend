<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="product-detail-gallery">
    <?php
    $prodImagesCount = count($productImagesArr);
    /* Get Ribbon */
    $data['product'] = $product;
    $data['productImagesArr'] = $productImagesArr;
    $data['imageGallery'] = true; ?>
    <div class="product-gallery" id="detail">
        <?php $this->includeTemplate('_partial/product-type-ribbon.php', ['productType' => $product['product_type'], 'siteLangId' => $siteLangId], false); ?>
        <div class="badges-wrap">
            <?php
            if (!empty($selProdRibbons)) {
                foreach ($selProdRibbons as $ribbRow) {
                    $this->includeTemplate('_partial/ribbon-ui.php', ['ribbRow' => $ribbRow], false);
                }
            }
            $productCondArr = Product::getConditionArr($siteLangId);
            unset($productCondArr[Product::CONDITION_NEW]);
            if (array_key_exists($product['selprod_condition'], $productCondArr)) { ?>
                <div class="badge badge-info">
                    <?php echo $productCondArr[$product['selprod_condition']]; ?>
                </div>
                <?php
            } ?>
        </div>
        <div class="product-images demo-gallery">
            <div class="main-img-slider" dir="<?php echo CommonHelper::getLayoutDirection(); ?>">
                <?php if ($productImagesArr) {
                    foreach ($productImagesArr as $afile_id => $image) {
                        $vidUrl = null;
                        $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at'], true);
                        $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_ORIGINAL, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_LARGE, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_THUMB, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');

                        if (!empty($image['afile_url']) && AttachedFile::ATTACHMENT_TYPE_YOUTUBE_LINK == $image['afile_url_type']) {
                            $vidUrl = "//www.youtube.com/embed/" . $image['afile_url'];
                        }
                        ?>
                        <a class="gallery-thumb" data-fancybox="gallery" href="<?php echo $vidUrl ?? $mainImgUrl; ?>">
                            <?php if (!empty($vidUrl)) { ?>
                                <iframe id="product-video" width="100%" src="<?php echo $vidUrl ?>" allowfullscreen></iframe>
                            <?php } else { ?>
                                <img loading="lazy" class="img-fluid" title="<?php echo $image['afile_attribute_title']; ?>"
                                    alt="<?php echo $image['afile_attribute_alt']; ?>" src="<?php echo $mainImgUrl; ?>"
                                    data-xoriginal="<?php echo $originalImgUrl; ?>" <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                            <?php } ?>
                        </a>
                        <?php
                    }
                } else {
                    $uploadedTime = AttachedFile::setTimeParam(getoriginal: true);
                    $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array(0, 'WEBP' . ImageDimension::VIEW_LARGE, 0)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                    $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array(0, 'WEBP' . ImageDimension::VIEW_ORIGINAL, 0)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                    /* $mainWebpImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array(0, 'WEBP' . ImageDimension::VIEW_MEDIUM, 0)), CONF_IMG_CACHE_TIME, '.webp'); */
                    ?>
                    <a class="gallery-thumb" data-fancybox="gallery" href="<?php echo $mainImgUrl; ?>">
                        <img loading="lazy" class="img-fluid"
                            title="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                            alt="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                            src="<?php echo $mainImgUrl; ?>" data-xoriginal="<?php echo $originalImgUrl; ?>" <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_MEDIUM); ?>>
                    </a>
                <?php } ?>
            </div>
            <div class="thumb-nav" dir="<?php echo CommonHelper::getLayoutDirection(); ?>">
                <?php if ($productImagesArr) { ?>
                    <?php foreach ($productImagesArr as $afile_id => $image) {
                        $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at'], true);
                        $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_THUMB, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        /* $mainWebpImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], 'WEBP' . ImageDimension::VIEW_MEDIUM, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.webp');  */ ?>
                        <div class="thumb-nav-item">
                            <img width="110" height="110" title="<?php echo $image['afile_attribute_title']; ?>"
                                alt="<?php echo $image['afile_attribute_alt']; ?>" src="<?php echo $mainImgUrl; ?>" <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_THUMB); ?> />
                        </div>
                    <?php }
                } else {
                    $uploadedTime = AttachedFile::setTimeParam(getoriginal: true);
                    ?>
                    <div class="thumb-nav-item">
                        <img width="110" height="110"
                            title="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                            alt="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                            src="<?php echo UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array(0, 'WEBP' . ImageDimension::VIEW_THUMB, 0)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg'); ?>"
                            <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_THUMB); ?> />
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<style>
    /* Fix Slick RTL track movement when slidesToShow < totalSlides */
    html[dir="rtl"] .slick-slider .slick-track {
        transform: translate3d(0, 0, 0) !important;
    }
</style>