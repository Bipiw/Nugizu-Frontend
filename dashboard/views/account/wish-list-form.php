<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'setupWishList2(this,event); return(false);');
$frm->addFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$titleFld = $frm->getField('uwlist_title');
$titleFld->changeCaption(Labels::getLabel('LBL_Enter_List_Name', $siteLangId));
$titleFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Enter_List_Name', $siteLangId));
$titleFld->setFieldTagAttribute('title', Labels::getLabel('LBL_List_Name', $siteLangId));
$titleFld->setFieldTagAttribute('maxlength', 20);

$btnSubmitFld = $frm->getField('btn_submit');
$btnSubmitFld->setFieldTagAttribute('class', 'btn btn-brand btn-block');
$btnSubmitFld->value = Labels::getLabel('LBL_Create', $siteLangId);
$btnSubmitFld->developerTags['noCaptionTag'] = true;
?>
<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_ADD_WISHLIST', $siteLangId) ?>
    </h5>
</div>
<div class="modal-body form-edit">
    <div class="form-edit-body loaderContainerJs">
        <?php
        echo $frm->getFormHtml(); ?>
    </div>
</div>