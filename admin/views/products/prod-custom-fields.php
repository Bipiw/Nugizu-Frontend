<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');

if ($prodCat < 1) {
    echo Labels::getLabel('LBL_No_category_attached_with_product', $siteDefaultLangId);
    echo '<input type="hidden" name="product_id" value="' . $productId . '">';
} else if (empty($prodCatAttr)) {
    echo Labels::getLabel('LBL_No_Custom_field_attached_with_product_category', $siteDefaultLangId);
    echo '<input type="hidden" name="product_id" value="' . $productId . '">';
} else {
    $frm->setFormTagAttribute('class', 'web_form form__horizontal');
    $frm->setFormTagAttribute('onsubmit', 'setupAttrData(this); return(false);');
    $frm->developerTags['colClassPrefix'] = 'col-md-';
    $frm->developerTags['fld_default_col'] = 12;
    foreach ($updatedProdCatAttr as $grp => $prodCatAttr1) {
        $grpName = ucwords(AttributeGroup::displayTitle($grp, $siteDefaultLangId)); ?>
            <fieldset class="form-fieldset">
                <legend class="form-legend"><?php echo (!empty($grpName)) ? $grpName : 'others'; ?></legend>

                <div class="row">
                    <?php
                    $textAttrArr = array();
                    foreach ($prodCatAttr1 as $attr) {
                        if (!isset($attr[$siteDefaultLangId])) {
                            $attr[$siteDefaultLangId] = current($attr);
                            $attr[$siteDefaultLangId]['attrlang_lang_id'] = $siteDefaultLangId;
                        }
                        if ($attr[$siteDefaultLangId]['attr_type'] == AttrGroupAttribute::ATTRTYPE_TEXT) {
                            $textAttrArr[] = $attr;
                            $attrFldName = 'text_attributes[' . $attr[$siteDefaultLangId]['attr_attrgrp_id'] . '][' . $siteDefaultLangId . '][' . $attr[$siteDefaultLangId]['attr_fld_name'] . ']';
                        } elseif ($attr[$siteDefaultLangId]['attr_type'] == AttrGroupAttribute::ATTRTYPE_SELECT_BOX) {
                            $attrFldName = 'num_attributes[' . $attr[$siteDefaultLangId]['attr_attrgrp_id'] . '][' . $attr[$siteDefaultLangId]['attr_fld_name'] . ']';
                            $fld = $frm->getField($attrFldName);
                            $fld->setWrapperAttribute('class', 'list-inline');
                        } elseif ($attr[$siteDefaultLangId]['attr_type'] == AttrGroupAttribute::ATTRTYPE_CHECKBOXES) {
                            $attrFldName = 'num_attributes[' . $attr[$siteDefaultLangId]['attr_attrgrp_id'] . '][' . $attr[$siteDefaultLangId]['attr_fld_name'] . ']';
                            $fld = $frm->getField($attrFldName);
                            $fld->developerTags['cbLabelAttributes'] = array('class' => 'checkbox');
                            $fld->developerTags['cbHtmlAfterCheckbox'] = '';
                        } else {
                            $attrFldName = 'num_attributes[' . $attr[$siteDefaultLangId]['attr_attrgrp_id'] . '][' . $attr[$siteDefaultLangId]['attr_fld_name'] . ']';
                        } ?>

                        <div class="col-md-6">
                            <div class="form-group">
                            <?php $fld = $frm->getField($attrFldName); ?>
                                <label class="label"><?php echo $frm->getField($attrFldName)->getCaption(); ?></label>
                            <?php echo $frm->getFieldHtml($attrFldName); ?>
                            </div>
                        </div>
                <?php } ?>
                </div> <?php echo $frm->getFieldHtml('product_id'); ?>
            </fieldset>
    <?php } ?>
<?php } ?>
<script>
    validateCheckbox = function (ths) {
        if ($('input[name="' + ths.name + '"]:checked').length > 0) {
            $('input[name="' + ths.name + '"]').attr('data-fatreq', '{"required":false}');
        } else {
            $('input[name="' + ths.name + '"]').attr('data-fatreq', '{"required":true}');
        }
    }
    $('.checkbox-required').each(function () {
        validateCheckbox(this);
    });
</script>