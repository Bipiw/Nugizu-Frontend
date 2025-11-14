<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'setupAttr($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'editAttr(' . $recordId . ',' . $attrId . ')');
$frm->setFormTagAttribute('class', 'form modalFormJs');


$fld = $frm->getField('attr_options[' . CommonHelper::getDefaultFormLangId() . ']');
$fld->setWrapperAttribute('class', 'attr-options-js');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];

$fld = $frm->getField('attr_display_in_filter');
$fld->setWrapperAttribute('class', 'display-in-filter-field-js');

$attrtypeFld = $frm->getField('attr_type');
$attrtypeFld->setFieldTagAttribute('id', 'attr-type-js');

$fld = $frm->getField('auto_update_other_langs_data');
if ($fld != null) {
    if (!isset($fld->developerTags['colWidthValues'])) {
        $fld->developerTags['colWidthValues'] = [null, '12', null, null];
    }
    HtmlHelper::configureSwitchForCheckbox($fld);
}

HtmlHelper::formatFormFields($frm, 6);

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
    'isActive' => true
];

if (!empty($languages)) {
    $otherButtons[] = [
        'attr' => [
            'href' => 'javascript:void(0)',
            'onclick' => (0 < $attrId) ? 'attrLangForm(' . $recordId . ',' . $attrId . ',' . array_key_first($languages) . ')' : '',
            'title' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        'isActive' => false
    ];
}

$formTitle = Labels::getLabel('LBL_CUSTOM_FIELDS_SETUP', $siteLangId);

$disbled = ($attrId > 0) ? false : 'disabled';
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php');
?>
<div class="form-edit-body loaderContainerJs">
    <?php echo $frm->getFormHtml(); ?>
</div>
<?php
    require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php'); ?>
<script>
    $('#attr-type-js').trigger('change');
</script>