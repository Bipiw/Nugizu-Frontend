<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($langFrm);

$langFrm->setFormTagAttribute('onsubmit', 'setupAttrLang($("#' . $langFrm->getFormTagAttribute('id') . '")[0]); return(false);');
$langFrm->setFormTagAttribute('class', 'form modalFormJs');

$fld = $langFrm->getField('attr_options[' . $langId . ']');
if ($fld) {
    $fld->setWrapperAttribute('class', 'attr-options-js');
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];

}

$fld = $langFrm->getField('lang_id');
$fld->setFieldTagAttribute('onChange', 'attrLangForm('.$attrId .', this.value)');

HtmlHelper::formatFormFields($langFrm, 6);

$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);


$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);
?>
<div class="form-edit-head">
    <nav class="nav nav-tabs navTabsJs">
        <a class="nav-link" href="javascript:void(0);" onclick='editAttr(<?php echo $attrId ;?>);' title="<?php echo Labels::getLabel('LBL_GENERAL', $siteLangId); ?>">
            <?php echo Labels::getLabel('LBL_GENERAL', $siteLangId); ?>
        </a>
        <a class="nav-link active" href="javascript:void(0);" title="<?php echo Labels::getLabel('LBL_LANGUAGE_DATA', $siteLangId); ?>">
            <?php echo Labels::getLabel('LBL_LANGUAGE_DATA', $siteLangId); ?>
        </a>
    </nav>
</div>
<div class="form-edit-body loaderContainerJs">
    <?php echo $langFrm->getFormHtml();

    require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php');?>
</div>
