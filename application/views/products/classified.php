<main id="main" class="main detail-page-classified">
    <section class="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="breadcrumb my-4">
                        <?php $this->includeTemplate('_partial/custom/header-breadcrumb.php'); ?>
                    </div>
                    <div class="gallery-classified">
                        <div class="product-sharing-with">
                            <?php if (FatApp::getConfig('CONF_ADD_FAVORITES_TO_WISHLIST', FatUtility::VAR_INT, 1) == applicationConstants::NO) {
                                $jsFunc = 0 < $product['ufp_id'] ? 'removeFromFavorite(' . $product['selprod_id'] . ')' : 'markAsFavorite(' . $product['selprod_id'] . ')';
                                $isActive = ($product['ufp_id']) ? 'active' : '';
                                $title = ($product['ufp_id']) ? Labels::getLabel('LBL_REMOVE_FROM_FAVOURITE', $siteLangId) : Labels::getLabel('LBL_ADD_TO_FAVOURITE', $siteLangId);
                            } else {
                                $jsFunc = 'viewWishList(' . $product['selprod_id'] . ', this, event)';
                                $isActive = ($product['is_in_any_wishlist']) ? 'active' : '';
                                $title = ($product['is_in_any_wishlist']) ? Labels::getLabel('LBL_REMOVE_FROM_WISHLIST', $siteLangId) : Labels::getLabel('LBL_ADD_TO_WISHLIST', $siteLangId);
                            }
                            ?>
                            <button class="btn btn-favourite <?php echo $isActive ?>" type="button"
                                data-id="<?php echo $product['selprod_id']; ?>" onclick="<?php echo $jsFunc; ?>"
                                title="<?php echo $title; ?>" aria-label="Add to Favorite">
                                <svg class="svg" width="20" height="20" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path
                                        d="M12.001 4.52853C14.35 2.42 17.98 2.49 20.2426 4.75736C22.5053 7.02472 22.583 10.637 20.4786 12.993L11.9999 21.485L3.52138 12.993C1.41705 10.637 1.49571 7.01901 3.75736 4.75736C6.02157 2.49315 9.64519 2.41687 12.001 4.52853ZM18.827 6.1701C17.3279 4.66794 14.9076 4.60701 13.337 6.01687L12.0019 7.21524L10.6661 6.01781C9.09098 4.60597 6.67506 4.66808 5.17157 6.17157C3.68183 7.66131 3.60704 10.0473 4.97993 11.6232L11.9999 18.6543L19.0201 11.6232C20.3935 10.0467 20.319 7.66525 18.827 6.1701Z">
                                    </path>
                                </svg> <?php echo $title; ?>
                            </button>
                            <button class="btn btn-share" type="button" data-bs-toggle="modal"
                                data-bs-target="#socialSharing" aria-label="share">
                                <svg xmlns="http://www.w3.org/2000/svg" class="svg" width="20" height="20"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M13.1202 17.0228L8.92129 14.7324C8.19135 15.5125 7.15261 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.15255 8 8.19125 8.48746 8.92118 9.26746L13.1202 6.97713C13.0417 6.66441 13 6.33707 13 6C13 3.79086 14.7909 2 17 2C19.2091 2 21 3.79086 21 6C21 8.20914 19.2091 10 17 10C15.8474 10 14.8087 9.51251 14.0787 8.73246L9.87977 11.0228C9.9583 11.3355 10 11.6629 10 12C10 12.3371 9.95831 12.6644 9.87981 12.9771L14.0788 15.2675C14.8087 14.4875 15.8474 14 17 14C19.2091 14 21 15.7909 21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 17.6629 13.0417 17.3355 13.1202 17.0228ZM6 14C7.10457 14 8 13.1046 8 12C8 10.8954 7.10457 10 6 10C4.89543 10 4 10.8954 4 12C4 13.1046 4.89543 14 6 14ZM17 8C18.1046 8 19 7.10457 19 6C19 4.89543 18.1046 4 17 4C15.8954 4 15 4.89543 15 6C15 7.10457 15.8954 8 17 8ZM17 20C18.1046 20 19 19.1046 19 18C19 16.8954 18.1046 16 17 16C15.8954 16 15 16.8954 15 18C15 19.1046 15.8954 20 17 20Z"
                                        fill="currentColor"></path>
                                </svg>
                            </button>
                        </div>
                        <?php
                        $imageCount = count($productImagesArr);
                        if ($imageCount) { ?>
                            <div class="photo-gallery">
                                <?php $image = current($productImagesArr);
                                array_shift($productImagesArr);
                                $vidUrl = null;
                                $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at'], true);
                                $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_ORIGINAL, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_LARGE, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');

                                if (!empty($image['afile_url']) && AttachedFile::ATTACHMENT_TYPE_YOUTUBE_LINK == $image['afile_url_type']) {
                                    $vidUrl = "//www.youtube.com/embed/" . $image['afile_url'];
                                }
                                ?>
                                <div class="photo-gallery-main">
                                    <div class="photo-gallery-block">
                                        <a class="photo-gallery-link" data-fancybox="gallery"
                                            href="<?php echo $vidUrl ?? $mainImgUrl; ?>">
                                            <?php if (!empty($vidUrl)) { ?>
                                                <iframe id="product-video" width="100%" src="<?php echo $vidUrl ?>"
                                                    allowfullscreen></iframe>
                                            <?php } else { ?>
                                                <img loading="lazy" class="photo-gallery-img"
                                                    title="<?php echo $image['afile_attribute_title']; ?>"
                                                    alt="<?php echo $image['afile_attribute_alt']; ?>"
                                                    src="<?php echo $mainImgUrl; ?>"
                                                    data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                    <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                            <?php } ?>
                                        </a>
                                    </div>
                                </div>
                                <?php if (1 <= $imageCount) { ?>
                                    <div class="photo-gallery-sub">
                                        <?php
                                        $imgCount = 0;
                                        foreach ($productImagesArr as $afile_id => $image) {
                                            if ($imgCount > 3) {
                                                break;
                                            }
                                            unset($productImagesArr[$afile_id]);
                                            $vidUrl = null;
                                            $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at'], true);
                                            $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_ORIGINAL, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                            $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_LARGE, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                            $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');

                                            if (!empty($image['afile_url']) && AttachedFile::ATTACHMENT_TYPE_YOUTUBE_LINK == $image['afile_url_type']) {
                                                $vidUrl = "//www.youtube.com/embed/" . $image['afile_url'];
                                            }
                                        ?>
                                            <div class="photo-gallery-block">
                                                <a class="photo-gallery-link" data-fancybox="gallery"
                                                    href="<?php echo $vidUrl ?? $mainImgUrl; ?>">
                                                    <?php if (!empty($vidUrl)) { ?>
                                                        <iframe id="product-video" width="100%" src="<?php echo $vidUrl ?>"
                                                            allowfullscreen></iframe>
                                                    <?php } else { ?>
                                                        <img loading="lazy" class="photo-gallery-img"
                                                            title="<?php echo $image['afile_attribute_title']; ?>"
                                                            alt="<?php echo $image['afile_attribute_alt']; ?>"
                                                            src="<?php echo $mainImgUrl; ?>"
                                                            data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                            <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                                    <?php } ?>
                                                </a>
                                            </div>
                                        <?php
                                            $imgCount++;
                                        }
                                        if ($imgCount < 4) {
                                            $uploadedTime = AttachedFile::setTimeParam(getoriginal: true);
                                            $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_LARGE, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                            $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_ORIGINAL, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                            $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_THUMB, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg'); ?>
                                            <?php for ($i = $imgCount; $i < 4; $i++) { ?>
                                                <div class="photo-gallery-block">
                                                    <a class="photo-gallery-link" data-fancybox="gallery"
                                                        href="<?php echo $mainImgUrl; ?>">
                                                        <img loading="lazy" class="photo-gallery-img"
                                                            title="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                            alt="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                            src="<?php echo $mainImgUrl; ?>"
                                                            data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                            <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                                    </a>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                    <?php if (!empty($productImagesArr)) { ?>
                                        <ul style="margin:0;list-style:none;display:none;">
                                            <?php foreach ($productImagesArr as $afile_id => $image) {
                                                $vidUrl = null;
                                                $uploadedTime = AttachedFile::setTimeParam($image['afile_updated_at'], true);
                                                $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_ORIGINAL, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                                $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_LARGE, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                                $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, 0, $image['afile_id'])) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                                if (!empty($image['afile_url']) && AttachedFile::ATTACHMENT_TYPE_YOUTUBE_LINK == $image['afile_url_type']) {
                                                    $vidUrl = "//www.youtube.com/embed/" . $image['afile_url'];
                                                }
                                            ?>
                                                <li>
                                                    <div>
                                                        <a data-fancybox="gallery" href="<?php echo $vidUrl ?? $mainImgUrl; ?>">
                                                            <?php if (!empty($vidUrl)) { ?>
                                                                <iframe id="product-video" width="100%" src="<?php echo $vidUrl ?>"
                                                                    allowfullscreen></iframe>
                                                            <?php } else { ?>
                                                                <img loading="lazy" title="<?php echo $image['afile_attribute_title']; ?>"
                                                                    alt="<?php echo $image['afile_attribute_alt']; ?>"
                                                                    src="<?php echo $mainImgUrl; ?>"
                                                                    data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                                    <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                                            <?php } ?>
                                                        </a>
                                                    </div>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                <?php } ?>
                                <button class="btn-show-all btnShowAllJs" type="button">
                                    <svg class="svg" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 16 16" aria-hidden="true" role="presentation" focusable="false">
                                        <path fill-rule="evenodd"
                                            d="M3 11.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm-10-5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm-10-5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm5 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z">
                                        </path>
                                    </svg>
                                    <?php echo Labels::getLabel('LBL_SHOW_ALL_PHOTOS', $siteLangId); ?>
                                </button>
                            </div>
                        <?php } else { ?>
                            <div class="photo-gallery">
                                <?php
                                $uploadedTime = AttachedFile::setTimeParam(getoriginal: true);
                                $mainImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_LARGE, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                $originalImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_ORIGINAL, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                $thumbImgUrl = UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('Image', 'product', [0, ImageDimension::VIEW_THUMB, 0]) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                                ?>
                                <div class="photo-gallery-main">
                                    <div class="photo-gallery-block">
                                        <a class="photo-gallery-link" data-fancybox="gallery"
                                            href="<?php echo $mainImgUrl; ?>">
                                            <img loading="lazy" class="photo-gallery-img"
                                                title="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                alt="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                src="<?php echo $mainImgUrl; ?>"
                                                data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                        </a>
                                    </div>
                                </div>

                                <div class="photo-gallery-sub">
                                    <?php for ($i = 0; $i < 4; $i++) { ?>
                                        <div class="photo-gallery-block">
                                            <a class="photo-gallery-link" data-fancybox="gallery"
                                                href="<?php echo $mainImgUrl; ?>">
                                                <img loading="lazy" class="photo-gallery-img"
                                                    title="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                    alt="<?php echo Labels::getLabel('LBL_DUMMY_IMAGE', $siteLangId); ?>"
                                                    src="<?php echo $mainImgUrl; ?>"
                                                    data-xoriginal="<?php echo $originalImgUrl; ?>"
                                                    <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_PRODUCTS, ImageDimension::VIEW_ORIGINAL); ?>>
                                            </a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="classified-content">
                        <div class="classified-content-start">
                            <div class="classified-detail" id="accordionClassified">
                                <?php
                                $firstIsVisible = false;
                                /* Custom Fields */
                                if (isset($product['selprodFeatures']) && !empty($product['selprodFeatures'])) {
                                    $featuresArr = explode('|', $product['selprodFeatures']);
                                ?>
                                    <div class="descriptions-item accordianSectionJs">
                                        <h2 class="descriptions-head  <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                                            data-bs-toggle="collapse" data-bs-target="#features" aria-expanded="true">
                                            <?php echo Labels::getLabel('LBL_FEATURES_&_AMENITIES', $siteLangId); ?>
                                            <svg class="svg plus toggleAccordianJs" width="16" height="16">
                                                <use
                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                                </use>
                                            </svg>
                                        </h2>
                                        <div id="features"
                                            class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                                            data-bs-parent="#accordionClassified">
                                            <div class="descriptions-data">
                                                <ul class="list-amenities">
                                                    <?php foreach ($featuresArr as $val) { ?>
                                                        <li class="list-amenities-item">
                                                            <div class="list-amenities-tick">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="9"
                                                                    viewBox="0 0 12 9" fill="none">
                                                                    <path
                                                                        d="M10.6633 0.000289842C10.4901 0.0054506 10.3257 0.0778367 10.205 0.202113L3.34299 7.06409L1.14768 4.86878C1.08625 4.8048 1.01267 4.75372 0.931251 4.71853C0.849832 4.68334 0.76221 4.66474 0.673516 4.66384C0.584823 4.66294 0.49684 4.67974 0.414722 4.71327C0.332604 4.7468 0.258001 4.79637 0.195282 4.85909C0.132563 4.92181 0.0829883 4.99641 0.0494622 5.07853C0.0159361 5.16065 -0.000867871 5.24863 3.45076e-05 5.33732C0.000936886 5.42602 0.0195273 5.51364 0.0547172 5.59506C0.0899072 5.67648 0.140989 5.75006 0.204971 5.81149L2.87164 8.47816C2.99667 8.60313 3.16621 8.67334 3.34299 8.67334C3.51977 8.67334 3.68932 8.60313 3.81435 8.47816L11.1477 1.14482C11.244 1.05118 11.3098 0.930619 11.3365 0.798939C11.3631 0.667259 11.3493 0.530603 11.297 0.406879C11.2446 0.283156 11.1561 0.178136 11.043 0.105583C10.9299 0.0330305 10.7976 -0.0036704 10.6633 0.000289842Z"
                                                                        fill="#FDFDFE"></path>
                                                                </svg>
                                                            </div>
                                                            <?php echo $val; ?>
                                                        </li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php }
                                if (!empty($attributes) || !empty($productSpecifications)) {
                                    $hasCustomFields = false;
                                ?>
                                    <div class="descriptions-item accordianSectionJs">
                                        <h2 class="descriptions-head  <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                                            data-bs-toggle="collapse" data-bs-target="#specification" aria-expanded="true">
                                            <?php echo Labels::getLabel('LBL_SPECIFICATIONS', $siteLangId); ?>
                                            <svg class="svg plus toggleAccordianJs" width="16" height="16">
                                                <use
                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                                </use>
                                            </svg>
                                        </h2>
                                        <div id="specification"
                                            class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                                            data-bs-parent="#accordionClassified">
                                            <div class="descriptions-data">
                                                <ul class="list-classified">
                                                    <?php }

                                                if (!empty($attributes) && !empty($productCustomFields)) {
                                                    $hasCustomFields = true;
                                                    foreach ($attributes as $key => $attribute) {
                                                        if (empty($attribute['attributes'])) {
                                                            continue;
                                                        }
                                                        $isFirst = true;
                                                        foreach ($attribute['attributes'] as $attr) {
                                                            if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                                                continue;
                                                            }
                                                            if (!empty($attribute['attr_group_name']) && $isFirst) { ?>
                                                                <li class="list-classified-head">
                                                                    <?php echo $attribute['attr_group_name']; ?>
                                                                </li>
                                                            <?php
                                                            }
                                                            $isFirst = false; ?>
                                                            <li class="list-classified-item">
                                                                <span
                                                                    class="label"><?php echo ($attr['attr_name'] != '') ? $attr['attr_name'] : $attr['attr_identifier']; ?>:</span>
                                                                <span class="value">
                                                                    <?php
                                                                    if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                                                        echo Labels::getLabel('LBL_N/A', $siteLangId);
                                                                    } else {
                                                                        $fullList = '';
                                                                        if ($attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_SELECT_BOX || $attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_CHECKBOXES) {
                                                                            $attrOpt = explode("\n", $attr['attr_options']);
                                                                            $selectedOptions = $productCustomFields[$key][$attr['attr_fld_name']];
                                                                            $selectedOptions = explode(',', $selectedOptions);
                                                                            $i = 1;
                                                                            if (!empty($selectedOptions)) {
                                                                                foreach ($selectedOptions as $option) {
                                                                                    $fullList .= $attrOpt[$option] . ' ' . $attr['attr_postfix'];
                                                                                    if ($i < count($selectedOptions)) {
                                                                                        $fullList .= ', ';
                                                                                    }
                                                                                    $i++;
                                                                                }
                                                                            } else {
                                                                                $fullList .= Labels::getLabel('LBL_N/A', $siteLangId);
                                                                            }
                                                                        } else if ($attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_NUMBER) {
                                                                            $fullList .= intval($productCustomFields[$key][$attr['attr_fld_name']]);
                                                                            $fullList .= $attr['attr_postfix'];
                                                                        } else {
                                                                            $fullList .= $productCustomFields[$key][$attr['attr_fld_name']];
                                                                            $fullList .= $attr['attr_postfix'];
                                                                        }
                                                                        echo $fullList;
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </li>
                                                        <?php } ?>
                                                        <?php
                                                    }
                                                }
                                                /* Specifications */
                                                if (!empty($productSpecifications)) {
                                                    $normalGroups = [];
                                                    $othersGroup = [];

                                                    foreach ($productSpecifications as $spec) {
                                                        if (trim($spec['prodspec_group']) == '') {
                                                            $othersGroup[] = $spec;
                                                        } else {
                                                            $normalGroups[] = $spec;
                                                        }
                                                    }
                                                    $sortedSpecs = array_merge($normalGroups, $othersGroup);

                                                    $groupName = ' ';
                                                    $rCount = 0;

                                                    foreach ($sortedSpecs as $specification) {
                                                        if ($groupName != $specification['prodspec_group']) {
                                                            $printGroup = !empty($specification['prodspec_group'])
                                                                ? $specification['prodspec_group']
                                                                : ($hasCustomFields || 0 < count($normalGroups) ? Labels::getLabel('LBL_OTHERS', $siteLangId) : '');
                                                        ?>
                                                            <li class="list-classified-head">
                                                                <?php echo $printGroup; ?>
                                                            </li>
                                                        <?php

                                                            $groupName = $specification['prodspec_group'];
                                                        }
                                                        ?>

                                                        <li class="list-classified-item">
                                                            <span class="label">
                                                                <?php echo $specification['prodspec_name'] . ":"; ?>
                                                            </span>
                                                            <span class="value">
                                                                <?php echo CommonHelper::renderHtml(htmlspecialchars($specification['prodspec_value']), true); ?>
                                                            </span>
                                                        </li>

                                                    <?php
                                                        $rCount++;
                                                    }
                                                }
                                                if (!empty($attributes) || !empty($productSpecifications)) { ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php $firstIsVisible = true;
                                                } ?>

                                <?php
                                if (HtmlHelper::hasHtmlContent($product['product_description'])) { ?>
                                    <div class="descriptions-item accordianSectionJs">
                                        <h2 class="descriptions-head  <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                                            data-bs-toggle="collapse" data-bs-target="#description" aria-expanded="true">
                                            <?php echo Labels::getLabel('LBL_Description', $siteLangId); ?>
                                            <svg class="svg plus toggleAccordianJs" width="16" height="16">
                                                <use
                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                                </use>
                                            </svg>
                                        </h2>
                                        <div id="description"
                                            class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                                            data-bs-parent="#accordionClassified">
                                            <div class="descriptions-data">
                                                <div class="cms">
                                                    <p><?php echo CommonHelper::renderHtml($product['product_description'], true); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php $firstIsVisible = true;
                                }
                                if (!empty($product['selprodComments'])) { ?>
                                    <div class="descriptions-item accordianSectionJs">
                                        <h2 class="descriptions-head collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#extra_comments" aria-expanded="true">
                                            <?php echo Labels::getLabel('LBL_Extra_comments', $siteLangId); ?>
                                            <svg class="svg plus toggleAccordianJs" width="16" height="16">
                                                <use
                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                                </use>
                                            </svg>
                                        </h2>
                                        <div id="extra_comments" class="collapse" data-bs-parent="#accordionClassified">
                                            <div class="descriptions-data">
                                                <div class="cms">
                                                    <p>
                                                        <?php echo CommonHelper::displayNotApplicable($siteLangId, nl2br($product['selprodComments'])); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php }
                                $youtube_embed_code = '';
                                if (!empty($product["product_youtube_video"])) {
                                    $youtube_embed_code = UrlHelper::parseYoutubeUrl($product["product_youtube_video"]);
                                }
                                if ($youtube_embed_code) { ?>
                                    <div class="descriptions-item accordianSectionJs">
                                        <h2 class="descriptions-head  <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                                            data-bs-toggle="collapse" data-bs-target="#video" aria-expanded="true">
                                            <?php echo Labels::getLabel('LBL_Video', $siteLangId); ?>
                                            <svg class="svg plus toggleAccordianJs" width="16" height="16">
                                                <use
                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                                                </use>
                                            </svg>
                                        </h2>
                                        <?php if ($youtube_embed_code != "") { ?>
                                            <div id="video"
                                                class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                                                data-bs-parent="#accordionExample">
                                                <div class="descriptions-data">
                                                    <div class="mb-4 video-wrapper">
                                                        <iframe width="100%" height="315"
                                                            src="//www.youtube.com/embed/<?php echo $youtube_embed_code ?>"
                                                            allowfullscreen></iframe>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php $firstIsVisible = true;
                                        } ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="classified-detail">
                                <div class="classified-detail-item">
                                    <h2 class="classified-detail-head">
                                        <?php echo Labels::getLabel('LBL_PRODUCT_LOCATION', $siteLangId) ?>
                                    </h2>
                                    <div class="">
                                        <div class="classified-detail-data">
                                            <?php
                                            if (!empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
                                                <div class="classified-detail-map" id="map" style="height: 600px;"></div>
                                                <script>
                                                    var lat = <?php echo $product['selprod_has_location'] ? $product['selprod_lat'] : $shop['shop_lat']; ?>;
                                                    var lng = <?php echo $product['selprod_has_location'] ? $product['selprod_lng'] : $shop['shop_lng']; ?>;
                                                    $(document).ready(function() {
                                                        setTimeout(function() {
                                                            initMap(lat, lng);
                                                        }, 400);
                                                    });
                                                </script>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="classified-content-end">
                            <div class="product-sidebar">
                                <div class="product-sidebar-head">
                                    <div class="product-heading">
                                        <?php if (!empty($product['brand_name'])) { ?>
                                            <a class="brand-title"
                                                href="<?php echo UrlHelper::generateUrl('Brands', 'view', [$product['brand_id']]); ?>">
                                                <?php echo $product['brand_name']; ?>
                                            </a>
                                        <?php } ?>
                                        <h1 class="product-title">
                                            <?php echo !empty($product['selprod_title']) ? $product['selprod_title'] : $product['product_identifier']; ?>
                                        </h1>
                                        <?php
                                        $productCondArr = Product::getConditionArr($siteLangId);
                                        unset($productCondArr[Product::CONDITION_NEW]);
                                        if (array_key_exists($product['selprod_condition'], $productCondArr)) { ?>
                                            <div class="badge badge-info">
                                                <?php echo $productCondArr[$product['selprod_condition']]; ?>
                                            </div>
                                        <?php
                                        }
                                        $selProdBadge = Badge::getSelprodBadges($siteLangId, [$product['selprod_id']]);
                                        $shopBadge = Badge::getShopBadges($siteLangId, [$product['shop_id']]);
                                        $badgesArr = $selProdBadge + $shopBadge;
                                        $this->includeTemplate('_partial/badge-ui.php', ['badgesArr' => $badgesArr, 'siteLangId' => $siteLangId], false); ?>
                                        <ul class="entry-meta">
                                            <li class="entry-meta-item">
                                                <svg class="svg" width="20" height="20"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                                    <path
                                                        d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z">
                                                    </path>
                                                </svg><?php echo Labels::getLabel('LBL_LAST_UPDATED', $siteLangId); ?> :
                                                <?php echo HtmlHelper::getRelativeTime($product['selprod_updated_on'], $siteLangId); ?>
                                            </li>
                                        </ul>
                                        <?php if (false === SellerProduct::isPriceHidden($product['selprod_hide_price'], $product['shop_rfq_enabled']) && $product['theprice'] > 0) { ?>
                                            <div class="price-from"
                                                aria-label="Current Price: <?php echo trim(CommonHelper::displayMoneyFormat($product['theprice'], true, false, true, false, false, true)); ?>">
                                                <?php echo trim(CommonHelper::displayMoneyFormat($product['theprice'], true, false, true, false, false, true)); ?>
                                                <?php if ($product['special_price_found'] && $product['selprod_price'] > $product['theprice']) { ?>
                                                    <del class="price-from-old"
                                                        aria-label="Original Price: <?php echo trim(CommonHelper::displayMoneyFormat($product['selprod_price'], true, false, true, false, false, true)); ?>"><?php echo trim(CommonHelper::displayMoneyFormat($product['selprod_price'], true, false, true, false, false, true)); ?></del>
                                                    <span class="price-from-off">
                                                        <?php echo trim(CommonHelper::showProductDiscountedText($product, $siteLangId)); ?>
                                                    </span>
                                                <?php } ?>
                                                <?php /* ?><span class="text-muted txt-sm">per night</span><?php  */ ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="product-sidebar-body">
                                    <?php echo $frmBuyProduct->getFormTag(); ?>
                                    <div class="buy-action">
                                        <?php if ($product['product_type'] == Product::PRODUCT_TYPE_CLASSIFIED) { ?>
                                            <button class="btn btn-add-to-cart" name="inquiry" type="button"
                                                onclick="contactSeller('<?php echo $product['shop_id']; ?>','<?php echo $product['selprod_id']; ?>');">
                                                <?php echo Labels::getLabel('BTN_INQUIRY_NOW', $siteLangId); ?>
                                            </button>
                                        <?php } ?>
                                    </div>
                                    <?php echo $frmBuyProduct->getFieldHtml('selprod_id'); ?>
                                    <?php echo '</form>' . $frmBuyProduct->getExternalJs(); ?>
                                </div>
                                <div class="divider"></div>
                                <div class="product-sidebar-foot">
                                    <div class="mt-3">
                                        <h6 class="h6 mb-0">
                                            <?php echo Labels::getLabel('LBL_CONTACT_LISTING_OWNER', $siteLangId); ?>
                                        </h6>
                                        <div class="seller-profile py-3">
                                            <div class="seller-profile-img">
                                                <a
                                                    href="<?php echo UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id'])); ?>"><img
                                                        src="<?php echo UrlHelper::generateFileUrl('image', 'shopLogo', array($product['shop_id'], $siteLangId, ImageDimension::VIEW_MINI)); ?>"
                                                        alt="<?php echo $product['shop_name']; ?>"
                                                        <?php echo HtmlHelper::getImgDimParm(ImageDimension::TYPE_SHOP_LOGO, sizeType: ImageDimension::VIEW_MINI); ?>></a>

                                            </div>
                                            <div class="seller-profile-data">
                                                <a class="link link-underline"
                                                    href="<?php echo UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id'])); ?>">
                                                    <h6 class="title"><?php echo $product['shop_name']; ?></h6>
                                                </a>

                                                <div class="phone-number">
                                                    <?php if ($product['product_show_contact']) { ?>
                                                        <a class="revealed-phone-number"
                                                            href="tel:<?php echo ValidateElement::formatDialCode($product['shop_phone_dcode']) . $product['shop_phone']; ?>"><svg
                                                                class="svg" width="16" height="16"
                                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                                fill="currentColor">
                                                                <path fill="none" d="M0 0h24v24H0z"></path>
                                                                <path
                                                                    d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z">
                                                                </path>
                                                            </svg>
                                                            <?php echo ValidateElement::formatDialCode($product['shop_phone_dcode']) . ' ' . $product['shop_phone']; ?></a>
                                                    <?php } ?>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <?php
                                                    $shopTotalReviews = SelProdReview::getSellerTotalReviews($product['selprod_user_id'], true);
                                                    if ($shopTotalReviews > 0 && FatApp::getConfig("CONF_ALLOW_REVIEWS", FatUtility::VAR_INT, 0)) {
                                                        $shop_rating = SelProdRating::getSellerRating($product['selprod_user_id'], true);
                                                    ?>
                                                        <div class="product-ratings">
                                                            <svg class="svg svg-star" width="14" height="14">
                                                                <use
                                                                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#star-yellow">
                                                                </use>
                                                            </svg>
                                                            <?php
                                                            $shop_rating = 0;
                                                            if (FatApp::getConfig("CONF_ALLOW_REVIEWS", FatUtility::VAR_INT, 0)) {
                                                                $shop_rating = SelProdRating::getSellerRating($product['selprod_user_id'], true);
                                                            ?>
                                                                <span class="rate">
                                                                    <?php echo round($shop_rating, 1); ?>
                                                                </span>
                                                            <?php
                                                            }
                                                            ?>
                                                            <a href="<?php echo UrlHelper::generateUrl('reviews', 'shop', array($product['shop_id'])); ?>"
                                                                class="totals-review">
                                                                <?php echo $shopTotalReviews; ?>
                                                                <?php echo Labels::getLabel('LBL_REVIEWS', $siteLangId); ?>
                                                            </a>
                                                        </div>
                                                    <?php } ?>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <div class="relatedProductsSectionJs"></div>
    <div class="recommendedProductsSectionJs"></div>
    <?php /* if (FatApp::getConfig("CONF_ALLOW_REVIEWS", FatUtility::VAR_INT, 0) && (!empty($reviews) || $canSubmitFeedback)) {
        echo $frmReviewSearch->getFormHtml();
        $product_id = $product['product_id'];
        include(CONF_THEME_PATH . '_partial/product-reviews.php');
    } */ ?>
    <!-- Banners -->
    <?php include('banners.php'); ?>
    <!-- Banners -->
    <div class="recentlyViewedProductsSectionJs"></div>
</main>
<script>
    $('[data-fancybox="gallery"]').fancybox({
        buttons: [
            "slideShow",
            "thumbs",
            "zoom",
            "fullScreen",
            "share",
            "close"
        ],
        loop: false,
        protect: true
    });
    $(document).ready(function() {
        $('.btnShowAllJs').on('click', function() {
            $('[data-fancybox="gallery"]').first().trigger('click');
        });
    });
</script>

<div class="modal fade" id="socialSharing" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title"> </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="share-wrap">
                    <h6>Share This Via</h6>
                    <ul class="social-sharing">
                        <li class="social-facebook">
                            <a class="social-link st-custom-button" data-network="facebook"
                                data-url="<?php echo UrlHelper::generateFullUrl('Products', 'view', array($product['selprod_id'])); ?>"
                                aria-label="<?php echo UrlHelper::generateFullUrl('Products', 'view', array($product['selprod_id'])); ?>">
                                <svg class="svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="20"
                                    width="20">
                                    <path
                                        d="m15.997 3.985h2.191v-3.816c-.378-.052-1.678-.169-3.192-.169-3.159 0-5.323 1.987-5.323 5.639v3.361h-3.486v4.266h3.486v10.734h4.274v-10.733h3.345l.531-4.266h-3.877v-2.939c.001-1.233.333-2.077 2.051-2.077z"
                                        fill="#fff"></path>
                                </svg>
                            </a>
                        </li>
                        <li class="social-twitter">
                            <a href="javascript:void(0)" class="social-link st-custom-button" data-network="twitter"
                                aria-label="twitter">
                                <svg class="svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" height="20"
                                    width="20">
                                    <g>
                                        <g>
                                            <path
                                                d="M512,97.248c-19.04,8.352-39.328,13.888-60.48,16.576c21.76-12.992,38.368-33.408,46.176-58.016    c-20.288,12.096-42.688,20.64-66.56,25.408C411.872,60.704,384.416,48,354.464,48c-58.112,0-104.896,47.168-104.896,104.992    c0,8.32,0.704,16.32,2.432,23.936c-87.264-4.256-164.48-46.08-216.352-109.792c-9.056,15.712-14.368,33.696-14.368,53.056    c0,36.352,18.72,68.576,46.624,87.232c-16.864-0.32-33.408-5.216-47.424-12.928c0,0.32,0,0.736,0,1.152    c0,51.008,36.384,93.376,84.096,103.136c-8.544,2.336-17.856,3.456-27.52,3.456c-6.72,0-13.504-0.384-19.872-1.792    c13.6,41.568,52.192,72.128,98.08,73.12c-35.712,27.936-81.056,44.768-130.144,44.768c-8.608,0-16.864-0.384-25.12-1.44    C46.496,446.88,101.6,464,161.024,464c193.152,0,298.752-160,298.752-298.688c0-4.64-0.16-9.12-0.384-13.568    C480.224,136.96,497.728,118.496,512,97.248z"
                                                fill="#fff"></path>
                                        </g>
                                    </g>
                                </svg>
                            </a>
                        </li>
                        <li class="social-pintrest">
                            <a href="javascript:void(0)" class="social-link st-custom-button" data-network="pinterest"
                                aria-label="pinterest">
                                <svg class="svg" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M8 0a8 8 0 0 0-2.915 15.452c-.07-.633-.134-1.606.027-2.297.146-.625.938-3.977.938-3.977s-.239-.479-.239-1.187c0-1.113.645-1.943 1.448-1.943.682 0 1.012.512 1.012 1.127 0 .686-.437 1.712-.663 2.663-.188.796.4 1.446 1.185 1.446 1.422 0 2.515-1.5 2.515-3.664 0-1.915-1.377-3.254-3.342-3.254-2.276 0-3.612 1.707-3.612 3.471 0 .688.265 1.425.595 1.826a.24.24 0 0 1 .056.23c-.061.252-.196.796-.222.907-.035.146-.116.177-.268.107-1-.465-1.624-1.926-1.624-3.1 0-2.523 1.834-4.84 5.286-4.84 2.775 0 4.932 1.977 4.932 4.62 0 2.757-1.739 4.976-4.151 4.976-.811 0-1.573-.421-1.834-.919l-.498 1.902c-.181.695-.669 1.566-.995 2.097A8 8 0 1 0 8 0" />
                                </svg>
                            </a>
                        </li>
                        <li class="social-email">
                            <a href="javascript:void(0)" class="social-link st-custom-button" data-network="email"
                                aria-label="email">
                                <svg class="svg" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                    <div class="gap"></div>
                    <h6><?php echo Labels::getLabel('MSG_OR_COPY_LINK', $siteLangId); ?></h6>
                    <div class="clipboard">
                        <span
                            class="copy-input clipboardTextJs"><?php echo UrlHelper::generateFullUrl('products', 'view', array($product['selprod_id']), CONF_WEBROOT_FRONT_URL) ?>
                        </span>
                        <button aria-label="lorem" class="copy-btn clipboardTextJs" type="button"
                            onclick="copyText(this, false)"
                            data-url="<?php echo UrlHelper::generateFullUrl('products', 'view', array($product['selprod_id']), CONF_WEBROOT_FRONT_URL) ?>"
                            data-bs-toggle="tooltip" data-placement="top"
                            title="<?php echo Labels::getLabel('MSG_COPY_TO_CLIPBOARD', $siteLangId); ?>"
                            data-bs-original-title="<?php echo Labels::getLabel('MSG_COPY_TO_CLIPBOARD', $siteLangId); ?>">
                            <svg class="svg" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->