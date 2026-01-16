<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="card-head border-0 py-4">
    <div class="card-head-label">
        <h5 class="card-title"><?php echo Labels::getLabel('LBL_AVAILABLE_SLOTS', $siteLangId); ?></h5>
    </div>
    <?php
    $btnData = [
        'statusButtons' => false,
        'siteLangId' => $siteLangId,
        'canEdit' => $canEdit
    ];

    $btnData['listTopButtons'] = [
        [
            'attr' => [
                'class' => 'btn btn-outline-gray btn-icon',
                'onclick' => 'deliverySlotsForm()',
                'title' => (0 < count($slotData)) ? Labels::getLabel('BTN_EDIT_SLOTS', $siteLangId) : Labels::getLabel('BTN_ADD_SLOTS', $siteLangId)
            ],
            'label' => '<svg class="svg btn-icon-start" width="18" height="18">
                                    <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#' . ((0 < count($slotData)) ? 'edit' : 'add') . '">
                                    </use>
                                </svg>' . ((0 < count($slotData)) ? Labels::getLabel('BTN_EDIT', $siteLangId) : Labels::getLabel('BTN_ADD', $siteLangId))
        ],
    ];
    $this->includeTemplate('_partial/listing/action-buttons.php', $btnData);
    ?>
</div>
<div class="card-table">
    <div id="shopSettingsBlock" class="table-wrap">
        <?php require_once 'search-delivery-slots.php'; ?>
    </div>
</div>
<script>
    // searchDeliverySlots();
</script>