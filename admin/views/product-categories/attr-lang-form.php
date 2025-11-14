<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($langFrm);

$langFrm->setFormTagAttribute('onsubmit', 'setupAttrLang($("#' . $langFrm->getFormTagAttribute('id') . '")[0]); return(false);');
$langFrm->setFormTagAttribute('class', 'modal-body form form-edit modalFormJs');
$langFrm->setFormTagAttribute('data-onclear', 'attrLangForm(' . $recordId . ',' . $attrId . ')');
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
$langFld->setFieldTagAttribute('onChange', 'attrLangForm(' . $recordId . ',' . $attrId . ', this.value)');

if (!isset($langFld->htmlAfterField) || empty($langFld->htmlAfterField)) {
    $translatorSubscriptionKey = FatApp::getConfig('CONF_TRANSLATOR_SUBSCRIPTION_KEY', FatUtility::VAR_STRING, '');
    if (!empty($translatorSubscriptionKey) && $langId != CommonHelper::getDefaultFormLangId()) {
        $langFld->developerTags['fldWidthValues'] = ['d-flex', '', '', ''];
        $langFld->htmlAfterField = '<a href="javascript:void(0);" onclick="attrLangForm(' . $recordId . ',' . $attrId . ', ' . $langId . ', 1)" class="btn" title="' .  Labels::getLabel('BTN_AUTOFILL_LANGUAGE_DATA', $siteLangId) . '">
                            <svg class="svg" width="18" height="18">
                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite.yokart.svg#icon-translate">
                                </use>
                            </svg>
                        </a>';
    }
}

HtmlHelper::formatFormFields($langFrm, 6);

$displayLangTab = false;
$generalTab = [
    'attr' => [
        'href' => 'javascript:void(0)',
        'onclick' => 'catCustomFieldForm(' . $recordId . ')',
        'title' => Labels::getLabel('LBL_LISTING', $siteLangId),
    ],
    'label' => Labels::getLabel('LBL_LISTING', $siteLangId),
    'isActive' => false
];

$otherButtons[] = [
    'attr' => [
        'href' => 'javascript:void(0);',
        'onclick' => 'editAttr(' . $recordId . ',' . $attrId . ')',
        'title' => Labels::getLabel('LBL_ADD_FIELDS', $siteLangId)
    ],
    'label' => Labels::getLabel('LBL_ADD_FIELDS', $siteLangId),
    'isActive' => false
];

if (!empty($languages)) {
    $otherButtons[] = [
        'attr' => [
            'href' => 'javascript:void(0)',
            'onclick' => (0 < $attrId) ? 'attrLangForm(' . $recordId . ',' . $attrId . ',' . array_key_first($languages) . ')' : '',
            'title' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        'isActive' => true
    ];
}
$formTitle = Labels::getLabel('LBL_CUSTOM_FIELDS_SETUP', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php');
?>
<div class="form-edit-body loaderContainerJs">
    <?php echo $langFrm->getFormHtml(); ?>
</div>
<?php
    require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php'); ?>