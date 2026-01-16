<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$colWidthValuesDefault = 6;

$frm->setFormTagAttribute('data-onclear', "editRecord(" . $recordId . ", false, 'modal-dialog-vertical')");
$fld = $frm->getField('suserfee_user_id');
$fld->developerTags['colWidthValues'] = [null, '12', null, null];
if(1 == $isGlobal) {
    $fld = $frm->getField('suserfee_user_id'); 
    $fld->setFieldTagAttribute('disable', 'disable');
}

$formTitle = Labels::getLabel('LBL_SHIPPING_USER_FEE_SETUP', $siteLangId);

require_once(CONF_THEME_PATH . '_partial/listing/form.php');
?>
<script language="javascript">
    var langId = getCurrentFrmLangId();
    var userParentId = <?php echo $userParentId; ?>;
    <?php if (1 != $isGlobal) { ?>
        select2('suserfee_user_id', fcom.makeUrl('Users', 'autoComplete', [], <?php echo CONF_WEBROOT_BACKEND ?>), {
        user_is_shipping_company: 1,
        user_parent:userParentId,
        langId
    }, function(e) {
        // getShippingProfileOptions(e.params.args.data.id)
    });
    <?php } else { ?>
        $('select[name=\'suserfee_user_id\']').attr('disabled', true);
    <?php } ?>
</script>
