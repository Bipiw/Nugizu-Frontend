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
        'isActive' => false
    ]
];
$formTitle = Labels::getLabel('LBL_CATEGORY_SETUP', $siteLangId);
//require_once(CONF_THEME_PATH . '_partial/listing/form.php');
require_once(CONF_THEME_PATH . '_partial/listing/form-head.php');  ?>
<script>
   var catId = <?php echo $recordId;?>;
    /* 
    $('#add_custom_form').on('click', function(){
        $('.form-edit-body').show();
        $('.form-edit-foot').show();
    }); */
</script>

<div id="attr_form"></div>

<a href="javascript:void(0);" onclick="editAttr(0);" id="add_custom_form"><?php echo Labels::getLabel('LBL_Add', $adminLangId);?></a>
<?php foreach($attributes as $grp => $data) { ?>
<div class="group-filed">
	<h3 class="form__heading"><?php echo $grp;?></h3>
	<div class="row">
		<div class="col-md-12">
			<div class="tablewrap" style="width:100%;">
				<table class="table table-responsive table--hovered" width="100%">
					<thead>
						<tr>
							<th width="25%"><?php echo Labels::getLabel('LBL_Field_Name', $adminLangId);?></th>
							<th width="25%"><?php echo Labels::getLabel('LBL_Field_Type', $adminLangId);?></th>
							<th width="15%"><?php echo Labels::getLabel('LBL_For_Filters', $adminLangId);?></th>
							<th width="10%"><?php echo Labels::getLabel('LBL_Postfix', $adminLangId);?></th>
							<th width="25%"></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($data as $val) { ?> 
						<tr>
							<td><?php echo $val['attr_name'];?></td>
							<td><?php echo (!empty($attrTypes[$val['attr_type']])) ? $attrTypes[$val['attr_type']] : 'N/A';?></td>
							<td><?php 
                            $yesNoArr = applicationConstants::getYesNoArr($adminLangId);
                            echo $yesNoArr[$val['attr_display_in_filter']];?></td>
							<td><?php echo $val['attr_postfix'];?></td>
							<td class="text-right">
								<a href="javascript:void(0)" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Edit" onclick="editAttr(<?php echo $val['attr_id'];?>)"><i class="fa fa-edit"></i></a>
								<a href="javascript:void(0)" class="btn btn-sm btn-clean btn-icon btn-icon-md" title="Delete" onclick="deleteAttr(<?php echo $val['attr_id'];?>)"><i class="fa fa-trash"></i></a>
							</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>        
			</div>
		</div>
	</div>
</div>
<?php } ?>
