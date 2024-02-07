<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form markAsShipped-js');
$frm->setFormTagAttribute('onsubmit', 'updateShippingUser($("#' . $frm->getFormTagAttribute('id') . '")[0]); return(false);');
$frm->setFormTagAttribute('data-onclear', 'getShippingUsersForm(' . $orderId . ', ' . $recordId . ')');

if (true === $isShippingUserAssigned) {
    $fld = $frm->getField('optsu_user_id');
    $fld->setFieldTagAttribute('disabled', 'disabled');
    $displayFooterButtons = false;
}

if (true === $displayForm) {
    $generalTab = [
        'attr' => [
            'href' => 'javascript:void(0);',
            'onclick' => "getShippingUsersForm(" . $orderId . ", " . $recordId . ");",
            'title' => Labels::getLabel('LBL_DELIVERY_AGENT', $siteLangId)
        ],
        'label' => Labels::getLabel('LBL_DELIVERY_AGENT', $siteLangId),
        'isActive' => true
    ];

    $otherButtons = [
        [
            'attr' => [
                'href' => 'javascript:void(0);',
                'onclick' => "getOrderCommentForm(" . $orderId . ", " . $recordId . ")",
                'title' => Labels::getLabel('LBL_ORDER_STATUS', $siteLangId)
            ],
            'label' => Labels::getLabel('LBL_ORDER_STATUS', $siteLangId),
            'isActive' => false
        ]
    ];
}
require_once(CONF_THEME_PATH . '_partial/listing/form.php');
