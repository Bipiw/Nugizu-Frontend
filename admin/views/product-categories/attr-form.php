<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$frm->setFormTagAttribute('onsubmit', 'setupAttr($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('class', 'form modalFormJs');

$fld = $frm->getField('attr_options[' . CommonHelper::getDefaultFormLangId() . ']');
$fld->setWrapperAttribute('class', 'attr-options-js');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];

$attrtypeFld = $frm->getField('attr_type');
$attrtypeFld->setFieldTagAttribute('id', 'attr-type-js');

HtmlHelper::formatFormFields($frm, 6);

$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);
?>
<div class="form-edit-body loaderContainerJs">
    <?php require_once(CONF_THEME_PATH . '_partial/listing/form.php');
    //echo $frm->getFormHtml();
    //require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php');?>
</div>

<script>
$('#attr-type-js').trigger('change');
</script>