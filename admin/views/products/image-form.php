<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($frm);
$frm->setFormTagAttribute('class', 'form');
$frm->setFormTagAttribute('onsubmit', 'setupUrl($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'imageForm();');
$frm->setFormTagAttribute('data-callbackfn', 'productImagesCallback');

$fld = $frm->getField('prod_image');
$fld->addFieldTagAttribute('id', "prod_image");
$fld->addFieldTagAttribute('onChange', "loadImageCropper(this)");
$fld->addFieldTagAttribute('accept', "image/*");
$fld->addFieldTagAttribute('data-name', Labels::getLabel("FRM_PRODUCT_IMAGE", $siteLangId));

$fld = $frm->getField('option_id');
$fld->addFieldTagAttribute('id', "image_option_id");

$fld = $frm->getField('file_type');
if (null != $fld) {
    $fld->addFieldTagAttribute('id', "image_file_type");
}

$fld = $frm->getField('remove_bg');
if (null != $fld) {
    $fld->addFieldTagAttribute('id', "remove_bg");
}

$fld = $frm->getField('input_keyword');
if (null != $fld) {
    $aiBtnLabel = Labels::getLabel('LBL_GENERATE_IMAGE', $siteLangId);
    $onClickAction = 'generateAiImage(this)';
    $fld->htmlAfterField = $this->includeTemplate('_partial/ai-generate-img-button.php', ['aiBtnLabel' => $aiBtnLabel, 'siteLangId' => $siteLangId, 'onClickAction' => $onClickAction], false, true);
}

$fld = $frm->getField('lang_id');
$fld->addFieldTagAttribute('id', "image_lang_id");

$fld = $frm->getField('record_id');
$fld->addFieldTagAttribute('id', "image_record_id");

$fld = $frm->getField('images');
$fld->value = '<div class="upload__files"><ul class="upload__list" id="productImagesJs"></ul></div>';

// $displayFooterButtons = false;
$includeTabs = false;
$formTitle = Labels::getLabel('LBL_MEDIA_SETUP', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form.php');
