<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="descriptions" id="accordionExample">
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
            if (!empty($productSpecifications) || !empty($attributes)) {
                $firstIsVisible = true; ?>
                <div class="descriptions-item accordianSectionJs">
                    <h2 class="descriptions-head" data-bs-toggle="collapse" data-bs-target="#specification"
                        aria-expanded="true"><?php echo Labels::getLabel('LBL_Specifications', $siteLangId); ?>
                        <svg class="svg plus toggleAccordianJs" width="16" height="16">
                            <use
                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#plus">
                            </use>
                        </svg>
                    </h2>
                    <div id="specification" class="collapse show" data-bs-parent="#accordionExample">
                        <?php /* Custom Fields */
                        if (!empty($attributes)) {
                            foreach ($attributes as $key => $attribute) {
                                if (empty($attribute['attributes']))
                                    continue;
                                $attrfound = false;
                                foreach ($attribute['attributes'] as $attr) {
                                    if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                        continue;
                                    }
                                    $attrfound = true;
                                }
                                if (!$attrfound)
                                    continue; ?>
                                <div class="specification-group">
                                    <?php if ($attribute['attr_group_name'] != '') { ?>
                                        <h5 class="mt-3"><?php echo $attribute['attr_group_name']; ?></h5>
                                    <?php } ?>
                                    <ul class="list-specification">
                                        <?php $previewList = $fullList = '';
                                        $j = 0;
                                        foreach ($attribute['attributes'] as $attr) {
                                            if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                                continue;
                                            }

                                            $fullList .= '<li class="list-specification-item">';
                                            $fullList .= '<span class="label">';
                                            $fullList .= ($attr['attr_name'] != '') ? $attr['attr_name'] : $attr['attr_identifier'];
                                            $fullList .= ':</span><span class="value">';
                                            if (!isset($productCustomFields[$key][$attr['attr_fld_name']]) || $productCustomFields[$key][$attr['attr_fld_name']] == '') {
                                                $fullList .= Labels::getLabel('LBL_N/A', $siteLangId);
                                            } else {
                                                if ($attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_SELECT_BOX || $attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_CHECKBOXES) {
                                                    $attrOpt = explode("\n", $attr['attr_options']);
                                                    $selectedOptions = $productCustomFields[$key][$attr['attr_fld_name']];
                                                    $selectedOptions = explode(',', $selectedOptions);
                                                    $i = 1;
                                                    if (!empty($selectedOptions)) {
                                                        foreach ($selectedOptions as $option) {
                                                            $fullList .= $attr['attr_prefix'] . $attrOpt[$option] . ' ' . $attr['attr_postfix'];
                                                            if ($i < count($selectedOptions)) {
                                                                $fullList .= ', ';
                                                            }
                                                            $i++;
                                                        }
                                                    } else {
                                                        $fullList .= Labels::getLabel('LBL_N/A', $siteLangId);
                                                    }
                                                } else if ($attr['attr_type'] == AttrGroupAttribute::ATTRTYPE_NUMBER) {
                                                    $fullList .= $attr['attr_prefix'];
                                                    $fullList .= intval($productCustomFields[$key][$attr['attr_fld_name']]);
                                                    $fullList .= $attr['attr_postfix'];
                                                } else {
                                                    $fullList .= $attr['attr_prefix'];
                                                    $fullList .= $productCustomFields[$key][$attr['attr_fld_name']];
                                                    $fullList .= $attr['attr_postfix'];
                                                }
                                            }
                                            $fullList .= '</span></li>';
                                            if ($j++ < 3)
                                                $previewList = $fullList;
                                        }
                                        echo $previewList; ?>
                                    </ul>
                                    <div id="fullList-<?php echo $key; ?>" style="display:none;">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo $attribute['attr_group_name']; ?></h5>
                                        </div>
                                        <div class="modal-body form-edit pd-0">
                                            <ul class="p-4"><?php echo $fullList; ?></ul>
                                        </div>
                                    </div>
                                    <?php if ($j > 3) { ?>
                                        <br /><a href="javascript:void(0);"
                                            onclick="$.ykmodal(document.getElementById('fullList-<?php echo $key; ?>').innerHTML );"
                                            class="btn-link text-decoration-underline"><?php echo Labels::getLabel('LBL_OTHER_Specifications', $siteLangId); ?></a>
                                    <?php } ?>
                                </div>
                                <?php }
                        }
                        /* Specifications */
                        if (!empty($productSpecifications)) {
                            $prodSpeciByGroup = array();
                            foreach ($productSpecifications as $productSpecification) {
                                $prodSpeciByGroup[$productSpecification['prodspec_group']][] = $productSpecification;
                            }
                            foreach ($prodSpeciByGroup as $key => $speciGroup) {
                                if (!empty(trim($key))) { ?>
                                    <div class="specification-group">
                                        <h6><?php echo ucfirst($key); ?></h6>
                                    <?php } ?>
                                    <ul class="list-specification">
                                        <?php foreach ($speciGroup as $specification) { ?>
                                            <li class="list-specification-item">
                                                <span class="label"><?php echo $specification['prodspec_name'] . ":"; ?></span>
                                                <span
                                                    class="value"><?php echo CommonHelper::renderHtml(htmlspecialchars($specification['prodspec_value']), true); ?>
                                                </span>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                    <?php
                                    if (!empty(trim($key))) { ?>
                                    </div>
                        <?php }
                                }
                            } ?>
                    </div>
                </div>
            <?php } ?>
            <?php
            if ('' != trim((string) $product['product_description'])) { ?>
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
                        data-bs-parent="#accordionExample">
                        <div class="descriptions-data">
                            <div class="cms">
                                <p><?php echo CommonHelper::renderHtml($product['product_description'], true); ?></p>
                            </div>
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
                        data-bs-parent="#accordionExample">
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
                        data-bs-parent="#accordionExample">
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
</div>
<script>
    $(function() {
        if (1 >= $('.accordianSectionJs').length) {
            $('.toggleAccordianJs').parent('[data-bs-toggle]').removeAttr('data-bs-toggle');
            $('.toggleAccordianJs').remove();
        }
    });
</script>