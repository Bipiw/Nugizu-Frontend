<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'updateStatus($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('class', 'form markAsShipped-js');

$frm->setFormTagAttribute('data-onclear', 'getOrderCommentForm(' . $op['order_id'] . ', ' . $op['op_id'] . ')');

$submitBtn = $frm->getField('btn_submit');
$frm->removeField($submitBtn);

$manualFld = $frm->getField('manual_shipping');
if ($manualFld != null) {
    if ($manualFld->fldType == 'checkbox') {
        HtmlHelper::configureSwitchForCheckbox($manualFld);
        $manualFld->developerTags['noCaptionTag'] = true;
    } else {
        $manualFld->developerTags['rdLabelAttributes'] = ['class' => 'radio'];
    }
}

$statusFld = $frm->getField('op_status_id');
$statusFld->setFieldTagAttribute('data-old-value', $statusFld->value);
$statusFld->setFieldTagAttribute('class', 'statusJs fieldsVisibilityJs');
$statusFld->developerTags['col'] = (null != $manualFld) ? 4 : 6;

$notiFld = $frm->getField('customer_notified');
$notiFld->setFieldTagAttribute('class', 'notifyCustomerJs');
$notiFld->developerTags['col'] = (null != $manualFld) ? 4 : 6;

if (null != $manualFld) {
    $manualFld->setFieldTagAttribute('class', 'manualShippingJs fieldsVisibilityJs');
    $manualFld->developerTags['col'] = 4;

    $fldTracking = $frm->getField('tracking_number');
    $fldTracking->developerTags['col'] = 4;

    $fld = $frm->getField('opship_tracking_url');
    $courierFld = $frm->getField('oshistory_courier');
    if (null != $fld) {
        $fld->developerTags['col'] = 4;
        $fld->setWrapperAttribute('class', 'trackingUrlBlk--js');
        $fld->setFieldTagAttribute('class', 'trackingUrlFld--js');
        if (null != $courierFld) {
            $fld->htmlAfterField = '<a href="javascript:void(0)" onclick="courierFld()">' . Labels::getLabel(
                'LBL_OR_SELECT_COURIER_?',
                $siteLangId
            ) . '</a>';
        }
    }

    if (null != $courierFld) {
        $courierFld->developerTags['col'] = 4;
        $courierFld->setWrapperAttribute('class', 'courierBlk--js d-none');
        $courierFld->setFieldTagAttribute('class', 'courierFld--js');
        $courierFld->htmlAfterField = '<a href="javascript:void(0)" onclick="trackingUrlFld()">' . Labels::getLabel(
            'LBL_OR_TRACK_THROUGH_URL_?',
            $siteLangId
        ) . '</a>';
    }
}

$formTitle = $op['op_selprod_title'];

if (true === $displayForm) {
    $recordId = $op['op_id'];
    $generalTab = [
        'attr' => [
            'href' => 'javascript:void(0);',
            'onclick' => "getShippingUsersForm(" . $op['order_id'] . ", " . $op['op_id'] . ");",
            'title' => Labels::getLabel('LBL_DELIVERY_AGENT', $siteLangId)
        ],
        'label' => Labels::getLabel('LBL_DELIVERY_AGENT', $siteLangId),
        'isActive' => false
    ];

    $otherButtons = [
        [
            'attr' => [
                'href' => 'javascript:void(0);',
                'onclick' => "getOrderCommentForm(" . $op['order_id'] . ", " . $op['op_id'] . ")",
                'title' => Labels::getLabel('LBL_ORDER_STATUS', $siteLangId)
            ],
            'label' => Labels::getLabel('LBL_ORDER_STATUS', $siteLangId),
            'isActive' => true
        ]
    ];
}
require_once(CONF_THEME_PATH . '_partial/listing/form.php');
