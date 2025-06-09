<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$otherButtons = [
    [
        'attr' => [
            'href' => 'javascript:void(0)',
            'onclick' => 'catMediaForm(' . $recordId . ')',
            'title' => Labels::getLabel('LBL_MEDIA', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_MEDIA', $siteLangId),
        'isActive' => false
    ],
    [
        'attr' => [
            'href' => 'javascript:void(0)',
            'onclick' => 'catCustomFieldForm(' . $recordId . ')',
            'title' => Labels::getLabel('LBL_CUSTOM_FIELD', $siteLangId),
        ],
        'label' => Labels::getLabel('LBL_CUSTOM_FIELD', $siteLangId),
        'isActive' => true
    ]
];
$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php'); ?>
<script>
    var catId = <?php echo $recordId; ?>;
</script>

<?php if (empty($attributes)) { ?>
    <script>
        editAttr(0);
    </script>
<?php } ?>
<div class="form-edit-body" id="attr_form">
    <div class="mt-2 mb-2 align-right">
        <a href="javascript:void(0)" class="btn btn-icon btn-outline-brand" onclick="editAttr(0)" id="add_custom_form"
            title="" data-bs-toggle="tooltip" data-placement="top"
            data-bs-original-title="<?php echo Labels::getLabel('LBL_New_Record', $adminLangId); ?>">
            <svg class="svg btn-icon-start" width="18" height="18">
                <use xlink:href="/admin/images/retina/sprite-actions.svg#add">
                </use>
            </svg><span><?php echo Labels::getLabel('LBL_New', $adminLangId); ?></span>
        </a>
    </div>
    <div class="card-body">
        <?php foreach ($attributes as $grp => $data) { ?>
            <ul class="sorting-categories">
                <li class="form__heading accordianheader p-2"
                    data-id="<?php echo CommonHelper::createSlug(strtolower($grp)); ?>">
                    <svg class="svg btn-icon-start" width="18" height="18">
                        <use xlink:href="/admin/images/retina/sprite-actions.svg#add">
                        </use>
                    </svg>&nbsp;<?php echo $grp; ?>
                    <div class="row accordianbody" id="fields-<?php echo CommonHelper::createSlug(strtolower($grp)); ?>"
                        style="display:none;">
                        <div class="col-md-12">
                            <div class="tablewrap" style="width:100%;">
                                <table class="table table-responsive table--hovered" width="100%">
                                    <thead>
                                        <tr>
                                            <th width="25%"><?php echo Labels::getLabel('LBL_Field_Name', $adminLangId); ?>
                                            </th>
                                            <th width="25%"><?php echo Labels::getLabel('LBL_Field_Type', $adminLangId); ?>
                                            </th>
                                            <th width="15%"><?php echo Labels::getLabel('LBL_For_Filters', $adminLangId); ?>
                                            </th>
                                            <th width="10%"><?php echo Labels::getLabel('LBL_Postfix', $adminLangId); ?>
                                            </th>
                                            <th width="25%"></th>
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
                                                <td><?php echo $val['attr_postfix']; ?></td>
                                                <td class="text-right">
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit"
                                                        onclick="editAttr(<?php echo $val['attr_id']; ?>)"><i
                                                            class="fa fa-edit"></i></a>
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Delete"
                                                        onclick="deleteAttr(<?php echo $val['attr_id']; ?>)"><i
                                                            class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        <?php } ?>

    </div>
</div>