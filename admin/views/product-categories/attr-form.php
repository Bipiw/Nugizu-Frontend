<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$frm->setFormTagAttribute('onsubmit', 'setupAttr($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'editAttr(' . $attrId . ')');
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

$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);

$disbled = ($attrId > 0) ? false : 'disabled';

?>
<div class="form-edit-head">
    <nav class="nav nav-tabs navTabsJs">
        <a class="nav-link active" href="javascript:void(0);" title="<?php echo Labels::getLabel('LBL_GENERAL', $siteLangId); ?>">
            <?php echo Labels::getLabel('LBL_GENERAL', $siteLangId); ?>
        </a>
        <a class="nav-link <?php echo $disbled;?>" href="javascript:void(0);" onclick='attrLangForm(<?php echo $attrId ;?>, <?php echo  array_key_first($languages) ?>);' title="<?php echo Labels::getLabel('LBL_LANGUAGE_DATA', $siteLangId); ?>">
            <?php echo Labels::getLabel('LBL_LANGUAGE_DATA', $siteLangId); ?>
        </a>
    </nav>
</div>
<div class="form-edit-body loaderContainerJs">
    <?php echo $frm->getFormHtml();

    require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php');?>
</div>

<script>
    $('#attr-type-js').trigger('change');
</script>
