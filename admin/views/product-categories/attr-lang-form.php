<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($langFrm);

$langFrm->setFormTagAttribute('onsubmit', 'setupAttrLang($("#' . $langFrm->getFormTagAttribute('id') . '")[0]); return(false);');
$langFrm->setFormTagAttribute('class', 'modal-body form form-edit modalFormJs');
if (CommonHelper::getLayoutDirection() != $formLayout) {
    $langFrm->addFormTagAttribute('class', "layout--" . $formLayout);
    $langFrm->setFormTagAttribute('dir', $formLayout);
}

$fld = $langFrm->getField('attr_options[' . $langId . ']');
if ($fld) {
    $fld->setWrapperAttribute('class', 'attr-options-js');
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];

}

$langFld = $langFrm->getField('lang_id');
$langFld->setFieldTagAttribute('onChange', 'attrLangForm('.$attrId .', this.value)');

if (!isset($langFld->htmlAfterField) || empty($langFld->htmlAfterField)) {
    $translatorSubscriptionKey = FatApp::getConfig('CONF_TRANSLATOR_SUBSCRIPTION_KEY', FatUtility::VAR_STRING, '');
    if (!empty($translatorSubscriptionKey) && $langId != CommonHelper::getDefaultFormLangId()) {
        $langFld->developerTags['fldWidthValues'] = ['d-flex', '', '', ''];
        $langFld->htmlAfterField = '<a href="javascript:void(0);" onclick="attrLangForm(' . $attrId . ', ' . $langId . ', 1)" class="btn" title="' .  Labels::getLabel('BTN_AUTOFILL_LANGUAGE_DATA', $siteLangId) . '">
                            <svg class="svg" width="18" height="18">
                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite.yokart.svg#icon-translate">
                                </use>
                            </svg>
                        </a>';
    }
}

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
