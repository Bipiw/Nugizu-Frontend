<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$colWidthValuesDefault = 6;

$frm->setFormTagAttribute('data-onclear', "editRecord(" . $recordId . ", false, 'modal-dialog-vertical')");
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
$fldDocument = $frm->getField('user_documents_upload[]');
$fldDocument->developerTags['colWidthValues'] = [null, '12', null, null];
$fldDocument->developerTags['fldWidthValues'] = ['input-group', '', '', ''];
if ($recordId < 1 || empty($attachedFiles)) {;
    $fldDocument->requirements()->setRequired(true);
}

$fldDocument->htmlAfterField = '<button class="btn btn-brand h-auto" onclick="addDocument(this, \'1\');" type="button"><svg class="svg" width="18" height="18"><use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#add"></use></svg></button>';
$fldDocument->setWrapperAttribute('class', 'documentElementsJs');

if (count($attachedFiles) > 0) {
    $frm->addHtml('', 'attached-files', $this->includeTemplate('shipping-company-users/attached-files.php', $this->variables, false, true));
    $fld = $frm->getField('attached-files');
    $fld->developerTags['colWidthValues'] = [null, '12', null, null];
}

$formTitle = Labels::getLabel('LBL_SHIPPING_COMPANY_USER_SETUP', $siteLangId);



require_once(CONF_THEME_PATH . '_partial/listing/form.php');
?>
<script language="javascript">
    $(document).ready(function() {
        getCountryStates($("#user_country_id").val(), <?php echo $stateId; ?>, '#user_state_id');
        $('.user_dob_js').datepicker('option', {
            maxDate: new Date()
        });
        loadCalanderFor18Plus();
        $(document).on('click', '.removeDocumentJs', function() {
            $(this).closest('.documentElementJs').remove();
        });
    });
    var langId = getCurrentFrmLangId();
    addDocument = function(ob, reqFrom = '') {
        var fileDv = 6;
        var required = 'data-fatreq="{&quot;required&quot;:true}"';
        if (reqFrom == '1') {
            fileDv = 12;
        }
        var htm = '<div class="col-md-' + fileDv + ' documentElementJs"><div class="form-group"><div class="input-group"><input class="document_upload user_documents_upload" data-field-caption="<?php echo $fldDocument->getCaption(); ?>" ' + required + ' type="file" name="user_documents_upload[]" value=""><button class="btn btn-brand h-auto removeDocumentJs" type="button"><svg class="svg" width="18" height="18"><use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#delete"></use></svg></button></div></div></div>';
        $(htm).insertAfter('.documentElementsJs');
    };
    loadCalanderFor18Plus = function() {
        var date = new Date();
        date.setFullYear(date.getFullYear() - 18);
        $('.fldDateJs').datepicker('option', {
            maxDate: date,
            yearRange: '1950:' + (new Date).getFullYear(),
            onClose: function() {
                $(this).closest('form').find('.phoneJs').focus();
            }
        });
    }
    /* select2('user_parent', fcom.makeUrl('Users', 'autoComplete'), {
                    joinShop: 1,
                    user_is_supplier: 1,
                    langId
                }, function(e) {
                    // getShippingProfileOptions(e.params.args.data.id)
                }); */
</script>