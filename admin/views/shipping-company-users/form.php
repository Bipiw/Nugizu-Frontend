<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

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

$fld = $frm->getField('credential_username');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_name');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_dob');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_phone');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('credential_email');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_country_id');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_state_id');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_city');
$fld->developerTags['colWidthValues'] = [null, '6', null, null];
$fld = $frm->getField('user_order_tracking_url');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];

$fldDocument = $frm->getField('user_documents_upload[]');
$fldDocument->developerTags['colWidthValues'] = [null, '10', null, null];
if ($recordId < 1 || empty($attachedFiles)) {;
    $fldDocument->requirements()->setRequired(true);
}
$htmlFld = $frm->getField('add_remove_document');
$htmlFld->developerTags['colWidthValues'] = [null, '2', null, null];
$htmlFld->value = '<button class="add_document btn-sm btn-brand" onclick="addDocument(this, \'1\');"><svg class="svg" width="18" height="18"><use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg#add"></use></svg></button>';

$formTitle = Labels::getLabel('LBL_SHIPPING_COMPANY_USER_SETUP', $siteLangId);
$recordId = $recordId ?? 0;
$colWidthValuesDefault = $colWidthValuesDefault ?? 12;
$formClassExtra = $formClassExtra ?? '';
$displayFooterButtons = $displayFooterButtons ?? true;

HtmlHelper::formatFormFields($frm, $colWidthValuesDefault);
if (!$frm->getFormTagAttribute('data-onclear')) {
    $frm->setFormTagAttribute('data-onclear', 'editRecord(' . $recordId . ')');
}
$frm->setFormTagAttribute('class', 'form modalFormJs '. $formClassExtra);
if (!$frm->getFormTagAttribute('onsubmit')) {
    $frm->setFormTagAttribute('onsubmit', 'saveRecord($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
}
$fld = $frm->getField('auto_update_other_langs_data');
if ($fld != null) {    
    if(!isset($fld->developerTags['colWidthValues'])){
        $fld->developerTags['colWidthValues'] = [null, '12', null, null];
    }
    HtmlHelper::configureSwitchForCheckbox($fld);
}

$activeGentab = $activeGentab ?? true;
$disabled = (isset($recordId) && 1 > $recordId) ? 'disabled' : '';
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php'); ?>
    <div class="form-edit-body loaderContainerJs">
        <?php echo $frm->getFormHtml(); ?>
        <?php if (count($attachedFiles) > 0) { ?>
        <div class="row">
            <div class="col-md-12">
                <div class="field-set">
                    <ul class="uploaded-media uploaded-media-vertical">
                        <?php
                        $i = 0;
                        foreach ($attachedFiles as $val) {
                            $i++;
                        ?>
                            <li class="uploaded-media-item file_<?php echo $i; ?>">
                                <div class="uploaded-file">
                                    <span class="form-text text-muted"> <?php echo $val['afile_name']; ?></span>
                                    <a class="btn-close text-reset file-remove" href="javascript:void(0)" onclick="removeAttachment('<?php echo $val['afile_id']; ?>', '<?php echo $i; ?>')"></a>
                                    <a class="uploaded-file-download" href='<?php echo UrlHelper::generateUrl('ShippingCompanyUsers', 'downloadAttachment', array($val['afile_id'])); ?>'>
                                    <svg class="svg" width="18" height="18">
                                        <use
                                            xlink:href=" <?php echo CONF_WEBROOT_URL?>images/retina/sprite-actions.svg#download">
                                        </use>
                                    </svg>
                                    </a>
                                </div>
                            </li>
                        <?php }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php
    }?>
    </div>
    <?php if (true === $displayFooterButtons) {
        require_once(CONF_THEME_PATH . '_partial/listing/form-edit-foot.php');
    } ?>
</div>
<script language="javascript">
    $(document).ready(function() {
        getCountryStates($("#user_country_id").val(), <?php echo $stateId; ?>, '#user_state_id');
        /* $('.user_dob_js').datepicker('option', {
            maxDate: new Date()
        }); */
        $(document).on('click', '.remove_document', function () {
        $(this).closest('.row').remove();
    });
    });
    var langId = getCurrentFrmLangId();
    addDocument = function(ob, reqFrom = '') {
        var fileDv = 6;
        var required = 'data-fatreq="{&quot;required&quot;:true}"';
        if (reqFrom == '1') {
            fileDv = 12;
        }

        $('<div class="row"><div class="col-md-' + fileDv + '"><div class="field-set"><div class="caption-wraper"><label class= "field_label"> </label></div> <div class="field-wraper"><div class="field_cover"><div class="input-group"><input class="document_upload user_documents_upload" data-field-caption="<?php echo $fldDocument->getCaption(); ?>" ' + required + ' type="file" name="user_documents_upload[]" value=""><button class="remove_document btn-sm btn-brand btn-icon"><svg class="svg" width="18" height="18"><use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg#delete"></use></svg></button></div></div></div></div></div></div>').insertAfter($(ob).closest('.row'));
    };
    /* select2('user_parent', fcom.makeUrl('Users', 'autoComplete'), {
                    joinShop: 1,
                    user_is_supplier: 1,
                    langId
                }, function(e) {
                    // getShippingProfileOptions(e.params.args.data.id)
                }); */
</script>