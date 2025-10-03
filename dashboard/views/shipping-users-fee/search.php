<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table table-justified'));
$th = $tbl->appendElement('thead')->appendElement('tr');
$serialNo = ($page - 1) * $pageSize + 1;
if (1 > count($arrListing) || !$canEdit) {
    unset($fields['select_all']);
}
foreach ($fields as $key => $val) {
    if ('select_all' == $key) {
        $th->appendElement('th')->appendElement('plaintext', array(), '<label class="checkbox"><input title="' . $val . '" type="checkbox" onclick="selectAll( $(this) )" class="selectAll-js"></label>', true);
    } else {
        $e = $th->appendElement('th', array(), $val);
    }
}

foreach ($arrListing as $sn => $row) {
    $cls = (($serialNo % 2) == 0) ? 'even' : 'odd';
    $tr = $tbl->appendElement('tr', ['class' => $cls, 'data-row' => $serialNo, 'id' => $row['suserfee_id']]);
    foreach ($fields as $key => $val) {
        $tdAttr = ('action' == $key) ? ['class' => 'align-right'] : (('select_all' == $key) ? ['class' => 'col-check'] : []);
        $td = $tr->appendElement('td', $tdAttr);
        switch ($key) {
            case 'select_all':
                if(0 == $row['suserfee_user_id']) {
                    
                } else {
                    $td->appendElement('plaintext', $tdAttr, '<label class="checkbox"><input class="selectItem--js" type="checkbox" name="record_ids[]" value=' . $row['suserfee_id'] . '><i class="input-helper"></i></label>', true);
                }
                break;
            case 'user_name':
                if(0 == $row['suserfee_user_id']) {
                    $txt = Labels::getLabel('LBL_Seller_Fee_(Default)', $siteLangId);
                } else {
                    $txt = $row['user_name'];
                }
                $td->appendElement('plaintext', array(), $txt, true);
                break;
            case 'listSerial':
                $td->appendElement('plaintext', $tdAttr, $serialNo);
                break;
            case 'credential_active':
                $statusAct = ($canEdit) ? 'updateStatus(event, this, ' . $row['suserfee_id'] . ', ' . ((int) !$row[$key]) . ')' : 'return false;';
                $statusClass = ($canEdit) ? '' : 'disabled';
                $checked = applicationConstants::ACTIVE == $row[$key] ? 'checked' : '';

                $htm = '<span class="switch switch-sm switch-icon">
                                    <label>
                                        <input type="checkbox" data-old-status="' . $row[$key] . '" value="' . $row['suserfee_id'] . '" ' . $checked . ' onclick="' . $statusAct . '" ' . $statusClass . '>
                                        <span class="input-helper"></span>
                                    </label>
                                </span>';
                $td->appendElement('plaintext', $tdAttr, $htm, true);
                break;

            case 'action':
                $data = [
                    'siteLangId' => $siteLangId,
                    'recordId' => $row['suserfee_id']
                ];

                if ($canEdit) {
                    $data['editButton'] = [
                        'onclick' => "editRecord(" . $row['suserfee_id'] . ", false, 'modal-dialog-vertical')"
                    ];
                    if(0 != $row['suserfee_user_id']) {
                        $data['deleteButton'] = [];
                    }
                }
                
                $actionItems = $this->includeTemplate('_partial/listing/listing-action-buttons.php', $data, false, true);
                $td->appendElement('plaintext', $tdAttr, $actionItems, true);
                break;
            default:
                $td->appendElement('plaintext', $tdAttr, $row[$key], true);
                break;
        }
    }
    $serialNo++;
}

if (count($arrListing) == 0) {
    $img = $this->includeTemplate('_partial/no-record-found.php', [], false, true);
    $tbl->appendElement('tr')->appendElement(
        'td',
        array(
            'colspan' => isset($fields) ? count($fields) : 1,
            'class' => 'noRecordFoundJs'
        ),
        $img,
        true
    );
}
$frm = new Form('frmSearchListing', ['id' => 'frmSearchListing', 'class' => 'actionButtons-Js']); ?>
<div class="js-scrollable table-wrap table-responsive">
    <?php echo $frm->getFormTag();
    echo $tbl->getHtml();
    echo '</form>';
    $postedData['page'] = $page;
    echo FatUtility::createHiddenFormFromData($postedData, array(
        'name' => 'frmSrchPaging'
    ));
    $pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'recordCount' => $recordCount, 'siteLangId' => $siteLangId);
    $this->includeTemplate('_partial/pagination.php', $pagingArr, false); ?>
</div>


