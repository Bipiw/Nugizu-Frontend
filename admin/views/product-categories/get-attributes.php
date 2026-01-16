<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$displayLangTab = false;
$generalTab = [
    'attr' => [
        'href' => 'javascript:void(0)',
        'onclick' => 'catCustomFieldForm(' . $recordId . ')',
        'title' => Labels::getLabel('LBL_LISTING', $siteLangId),
    ],
    'label' => Labels::getLabel('LBL_LISTING', $siteLangId),
    'isActive' => true
];

$otherButtons[] = [
    'attr' => [
        'href' => 'javascript:void(0);',
        'onclick' => 'editAttr(' . $recordId . ',0)',
        'title' => Labels::getLabel('LBL_ADD_FIELDS', $siteLangId)
    ],
    'label' => Labels::getLabel('LBL_ADD_FIELDS', $siteLangId),
    'isDisabled' => false,
];

if (!empty($languages) && 1 < count($languages)) {
    $otherButtons[] = [
        'attr' => [
            'href' => 'javascript:void(0)',
            'title' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_FIELDS_LANG_DATA', $siteLangId),
        'isActive' => false
    ];
}

$formTitle = Labels::getLabel('LBL_CUSTOM_FIELDS_SETUP', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php'); ?>
<div class="form-edit-body" id="attr_form">
    <div class="accordion" id="accordionCustomField">
        <?php foreach ($attributes as $grp => $data) { ?>

            <div class="accordion-item" data-id="<?php echo CommonHelper::createSlug(strtolower($grp)); ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOne<?php echo CommonHelper::createSlug(strtolower($grp)); ?>"
                    aria-expanded="false"
                    aria-controls="collapseOne<?php echo CommonHelper::createSlug(strtolower($grp)); ?>">
                    <?php echo $grp; ?>
                </button>
                <div class="accordion-collapse collapse"
                    id="collapseOne<?php echo CommonHelper::createSlug(strtolower($grp)); ?>"
                    data-bs-parent="#accordionCustomField"
                    id="fields-<?php echo CommonHelper::createSlug(strtolower($grp)); ?>">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th width="25%"><?php echo Labels::getLabel('LBL_Field_Name', $adminLangId); ?>
                                    </th>
                                    <th width="25%"><?php echo Labels::getLabel('LBL_Field_Type', $adminLangId); ?>
                                    </th>
                                    <th width="15%"><?php echo Labels::getLabel('LBL_For_Filters', $adminLangId); ?>
                                    </th>
                                    <th width="10%"><?php echo Labels::getLabel('LBL_Prefix', $adminLangId); ?>
                                    </th>
                                    <th width="10%"><?php echo Labels::getLabel('LBL_Postfix', $adminLangId); ?>
                                    </th>
                                    <th width="15%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $val) { ?>
                                    <tr>
                                        <td><?php echo $val['attr_name']; ?></td>
                                        <td><?php echo (!empty($attrTypes[$val['attr_type']])) ? $attrTypes[$val['attr_type']] : 'N/A'; ?>
                                        </td>
                                        <td><?php if ($val['attr_type'] == AttrGroupAttribute::ATTRTYPE_SELECT_BOX || $val['attr_type'] == AttrGroupAttribute::ATTRTYPE_CHECKBOXES) {
                                                $yesNoArr = applicationConstants::getYesNoArr($adminLangId);
                                                echo $yesNoArr[$val['attr_display_in_filter']];
                                            } else {
                                                echo 'N/A';
                                            }
                                            ?></td>
                                        <td><?php echo $val['attr_prefix']; ?></td>
                                        <td><?php echo $val['attr_postfix']; ?></td>
                                        <td class="align-right">
                                            <?php
                                            $actionButtons = [
                                                'siteLangId' => $siteLangId
                                            ];
                                            $actionButtons['editButton'] = [
                                                'onclick' => 'editAttr(' . $recordId . ', ' . $val['attr_id'] . ')'
                                            ];
                                            $actionButtons['deleteButton'] = [
                                                'onclick' => 'deleteAttr(' . $val['attr_id'] . ')'
                                            ];

                                            echo $this->includeTemplate('_partial/listing/listing-action-buttons.php', $actionButtons, false, true); ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        <?php } ?>
    </div>
</div>
<script>
    var catId = <?php echo $recordId; ?>;
    <?php if (empty($attributes)) { ?>
        editAttr(<?php echo $recordId; ?>, 0);
    <?php } ?>
</script>