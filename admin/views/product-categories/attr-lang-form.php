<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($langFrm);

$langFrm->setFormTagAttribute('onsubmit', 'setupAttrLang($("#' . $langFrm->getFormTagAttribute('id') . '")[0]); return(false);');
$langFrm->setFormTagAttribute('class', 'form modalFormJs');

$fld = $langFrm->getField('attr_options[' . $langId . ']');
$fld->setWrapperAttribute('class', 'attr-options-js');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];

HtmlHelper::formatFormFields($langFrm, 6);

$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);


$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);
//require_once(CONF_THEME_PATH . '_partial/listing/lang-form.php');
?>
<div class="form-edit-body loaderContainerJs">
<?php echo $langFrm->getFormHtml();

require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php');?>
</div>
