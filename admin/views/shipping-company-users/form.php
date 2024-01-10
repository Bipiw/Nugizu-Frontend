<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$colWidthValuesDefault = 6;

$frm->setFormTagAttribute('data-onclear', "editRecord(" . $recordId . ", false, 'modal-dialog-vertical-md')");
if ($recordId > 0) {
    $fld_credential_username = $frm->getField('credential_username');
    $fld_credential_username->setFieldTagAttribute('disabled', 'disabled');
    $user_email = $frm->getField('credential_email');
    $user_email->setFieldTagAttribute('disabled', 'disabled');
}

$countryFld = $frm->getField('user_country_id');
$countryFld->setFieldTagAttribute('id', 'user_country_id');
$countryFld->setFieldTagAttribute('onChange', 'getCountryStates(this.value,' . $stateId . ',\'#user_state_id\')');
$stateFld = $frm->getField('user_state_id');
$stateFld->setFieldTagAttribute('id', 'user_state_id');
$otherButtons = [];

$fld = $frm->getField('user_order_tracking_url');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];

$formTitle = Labels::getLabel('LBL_SHIPPING_COMPANY_USER_SETUP', $siteLangId);

if (FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)) {
    $frm->addHtml('', 'g-map', $this->includeTemplate('shipping-company-users/map.php', [], false, true));
    $fld = $frm->getField('g-map');
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
}

require_once(CONF_THEME_PATH . '_partial/listing/form.php');
?>
<script language="javascript">
    $(document).ready(function() {
        getCountryStates($("#user_country_id").val(), <?php echo $stateId; ?>, '#user_state_id');
        /* $('.user_dob_js').datepicker('option', {
            maxDate: new Date()
        }); */
    });
</script>