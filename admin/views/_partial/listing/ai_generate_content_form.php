<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

HtmlHelper::formatFormFields($frm);
$frm->setFormTagAttribute('class', 'form');

$fld = $frm->getField('input_keyword');
if (null != $fld) {
    $aiBtnLabel = Labels::getLabel('LBL_GENERATE_DESCRIPTION', $siteLangId);
    $onClickAction = 'generateDescription(this)';
    $fld->htmlAfterField = $this->includeTemplate('_partial/ai-generate-img-button.php', ['aiBtnLabel' => $aiBtnLabel, 'siteLangId' => $siteLangId, 'onClickAction' => $onClickAction], false, true);
}
$displayFooterButtons = false;
$includeTabs = false;
$formTitle = Labels::getLabel('LBL_GENERATE_PRODUCT_DESCRIPTION', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form.php');
