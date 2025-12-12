<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="descriptions" id="accordionProductDetail">
            <?php
            $youtube_embed_code = '';
            if (!empty($product["product_youtube_video"])) {
                $youtube_embed_code = UrlHelper::parseYoutubeUrl($product["product_youtube_video"]);
            }
            ?>
            <?php if (Product::PRODUCT_TYPE_DIGITAL == $product['product_type'] && (0 < count($product['preview_attachments']) || 0 < count($product['preview_links']))) { ?>
                <?php $this->includeTemplate('_partial/product/dd-preview-list.php', array('siteLangId' => $siteLangId, 'product' => $product), false); ?>
            <?php }

            $firstIsVisible = false;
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
                    <div id="description" class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                        data-bs-parent="#accordionProductDetail">
                        <div class="descriptions-data">
                            <div class="cms">
                                <p><?php echo CommonHelper::renderHtml($product['product_description'], true); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $firstIsVisible = true;
            }
            /* Custom Fields */
            if (!empty($attributes) || !empty($productSpecifications)) {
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
                    <div id="specification" class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                        data-bs-parent="#accordionProductDetail">
                        <div class="descriptions-data">

                            <ul class="list-specification">
                                <?php }
                            $hasCustomFields = false;
                            if (!empty($attributes) && !empty($productCustomFields)) {

                                foreach ($attributes as $key => $attribute) {
                                    if (empty($attribute['attributes'])) {
                                        continue;
                                    }
                                ?>
                                    <?php
                                    $hasCustomFields = true;
                                    if (!empty($attribute['attr_group_name'])) { ?>
                                        <li class="list-specification-head">
                                            <?php echo $attribute['attr_group_name']; ?>
                                        </li>
                                    <?php
                                    } ?>
                                    <?php foreach ($attribute['attributes'] as $attr) {
                                        if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                            continue;
                                        }
                                    ?>
                                        <li class="list-specification-item">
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
                                                                $fullList = ($attr['attr_prefix'] != '') ? $attr['attr_prefix'] . ' ' . $attrOpt[$option] : $attrOpt[$option];
                                                                $fullList = ($attr['attr_postfix'] != '') ? $fullList . ' ' . $attr['attr_postfix'] : $fullList;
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
                                                        $fullList = ($attr['attr_prefix'] != '') ? $attr['attr_prefix'] . ' ' . $fullList : $fullList;
                                                        $fullList = ($attr['attr_postfix'] != '') ? $fullList . ' ' . $attr['attr_postfix'] : $fullList;
                                                    } else {
                                                        $fullList .= $productCustomFields[$key][$attr['attr_fld_name']];
                                                        $fullList = ($attr['attr_prefix'] != '') ? $attr['attr_prefix'] . ' ' . $fullList : $fullList;
                                                        $fullList = ($attr['attr_postfix'] != '') ? $fullList . ' ' . $attr['attr_postfix'] : $fullList;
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
                                        <li class="list-specification-head">
                                            <?php echo $printGroup; ?>
                                        </li>
                                    <?php

                                        $groupName = $specification['prodspec_group'];
                                    }
                                    ?>

                                    <li class="list-specification-item">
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
            <?php if ($youtube_embed_code) { ?>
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
                        <div id="video" class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                            data-bs-parent="#accordionProductDetail">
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
            <?php if ($shop['shop_payment_policy'] != '' || !empty($shop["shop_delivery_policy"] != "") || !empty($shop["shop_delivery_policy"] != "")) { ?>
                <div class="descriptions-item accordianSectionJs">
                    <h2 class="descriptions-head  <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                        data-bs-toggle="collapse" data-bs-target="#policies" aria-expanded="true">
                        <?php echo Labels::getLabel('LBL_Shop_Policies', $siteLangId); ?>
                        <svg class="svg plus toggleAccordianJs" width="16" height="16">
                            <use
                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                            </use>
                        </svg>
                    </h2>
                    <div id="policies" class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                        data-bs-parent="#accordionProductDetail">
                        <div class="descriptions-data">
                            <div class="cms">
                                <?php if ($shop['shop_payment_policy'] != '') { ?>
                                    <h6><?php echo Labels::getLabel('LBL_Payment_Policy', $siteLangId) ?></h6>
                                    <p><?php echo !empty($shop['shop_payment_policy']) ? nl2br($shop['shop_payment_policy']) : ''; ?>
                                    </p>
                                    <br>
                                <?php } ?>
                                <?php if ($shop['shop_delivery_policy'] != '') { ?>
                                    <h6><?php echo Labels::getLabel('LBL_Delivery_Policy', $siteLangId) ?></h6>
                                    <p><?php echo (!empty($shop['shop_delivery_policy'])) ? nl2br($shop['shop_delivery_policy']) : ''; ?>
                                    </p>
                                    <br>
                                <?php } ?>
                                <?php if ($shop['shop_refund_policy'] != '') { ?>
                                    <h6><?php echo Labels::getLabel('LBL_Refund_Policy', $siteLangId) ?></h6>
                                    <p><?php echo (!empty($shop['shop_refund_policy'])) ? nl2br($shop['shop_refund_policy']) : ''; ?>
                                    </p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $firstIsVisible = true;
            } ?>
            <?php if (!empty($product['selprodComments'])) { ?>
                <div class="descriptions-item accordianSectionJs">
                    <h2 class="descriptions-head <?php echo ($firstIsVisible ? 'collapsed' : ''); ?>"
                        data-bs-toggle="collapse" data-bs-target="#extra_comments" aria-expanded="true">
                        <?php echo Labels::getLabel('LBL_Extra_comments', $siteLangId); ?>
                        <svg class="svg plus toggleAccordianJs" width="16" height="16">
                            <use
                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                            </use>
                        </svg>
                    </h2>
                    <div id="extra_comments" class="collapse <?php echo (false === $firstIsVisible ? 'show' : ''); ?>"
                        data-bs-parent="#accordionProductDetail">
                        <div class="descriptions-data">
                            <div class="cms">
                                <p>
                                    <?php echo CommonHelper::displayNotApplicable($siteLangId, nl2br($product['selprodComments'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="col-lg-12">
        <?php
        if ($product['product_type'] == Product::PRODUCT_TYPE_SERVICE && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
            <div class="service-map p-1">
                <div class="service-map-body">
                    <div class="service-map-item" id="map" style="height: 600px;"></div>
                </div>
            </div>
            <script>
                var lat = <?php echo $product['selprod_has_location'] ? $product['selprod_lat'] : $shop['shop_lat']; ?>;
                var lng = <?php echo $product['selprod_has_location'] ? $product['selprod_lng'] : $shop['shop_lng']; ?>;
                $.getScript("https://maps.googleapis.com/maps/api/js?key=<?= FatApp::getConfig('CONF_GOOGLEMAP_API_KEY'); ?>&libraries=places", function() {
                    initProductMap(lat, lng);
                });
            </script>
        <?php } ?>
    </div>
</div>
<script>
    $(function() {
        if (1 >= $('.accordianSectionJs').length) {
            $('.toggleAccordianJs').parent('[data-bs-toggle]').removeAttr('data-bs-toggle');
            $('.toggleAccordianJs').remove();
        }
    });
</script>