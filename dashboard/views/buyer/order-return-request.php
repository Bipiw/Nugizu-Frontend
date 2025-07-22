<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmOrderReturnRequest->setFormTagAttribute('class', 'form form--horizontal');
$frmOrderReturnRequest->setFormTagAttribute('onsubmit', 'setupOrderReturnRequest(this); return(false);');
$frmOrderReturnRequest->developerTags['colClassPrefix'] = 'col-md-';
$frmOrderReturnRequest->developerTags['fld_default_col'] = 6;

$orRequestTypeFld = $frmOrderReturnRequest->getField('orrequest_type');
$orRequestTypeFld->setOptionListTagAttribute('class', 'list-inline');

$btn = $frmOrderReturnRequest->getField('btn_submit');
$btn->setFieldTagAttribute('class', 'btn btn-brand');

$fld = $frmOrderReturnRequest->getField('orrequest_qty');
$fld->setFieldTagAttribute('class', 'input-number');

$this->includeTemplate('_partial/dashboardNavigation.php'); ?> 
    <div class="content-wrapper content-space">
        <?php 
        $data = [
            'headingLabel' => Labels::getLabel('LBL_Order_Return/Refund/Replace_Request',$siteLangId),
            'siteLangId' => $siteLangId,         
        ];
        $this->includeTemplate('_partial/header/content-header.php', $data); ?>
        <div class="content-body">
            <div class="card">

                <div class="card-body">
                    <?php echo $frmOrderReturnRequest->getFormHtml(); ?>
                </div>
            </div>
        </div>
    </div>

