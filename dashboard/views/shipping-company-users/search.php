<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$tbl = new HtmlElement('table', array('width' => '100%', 'class' => 'table table-justified'));
$th = $tbl->appendElement('thead')->appendElement('tr');
$serialNo = ($page - 1) * $pageSize + 1;
foreach ($fields as $key => $val) {
    if ('select_all' == $key) {
        $th->appendElement('th')->appendElement('plaintext', array(), '<label class="checkbox"><input title="' . $val . '" type="checkbox" onclick="selectAll( $(this) )" class="selectAll-js"></label>', true);
    } else {
        $th->appendElement('th', array(), $val);
    }
}

foreach ($arrListing as $sn => $row) {
    $cls = (($serialNo % 2) == 0) ? 'even' : 'odd';
    $tr = $tbl->appendElement('tr', ['class' => $cls, 'data-row' => $serialNo, 'id' => $row['user_id']]);
    foreach ($fields as $key => $val) {
        $tdAttr = ('action' == $key) ? ['class' => 'align-right'] : (('select_all' == $key) ? ['class' => 'col-check'] : []);
        $td = $tr->appendElement('td', $tdAttr);
        switch ($key) {
            case 'select_all':
                $td->appendElement('plaintext', $tdAttr, '<label class="checkbox"><input class="selectItem--js" type="checkbox" name="record_ids[]" value=' . $row['user_id'] . '><i class="input-helper"></i></label>', true);
                break;
            case 'listSerial':
                $td->appendElement('plaintext', $tdAttr, $serialNo);
                break;
            case 'credential_active':
                $statusAct = ($canEdit) ? 'updateStatus(event, this, ' . $row['user_id'] . ', ' . ((int) !$row[$key]) . ')' : 'return false;';
                $statusClass = ($canEdit) ? '' : 'disabled';
                $checked = applicationConstants::ACTIVE == $row[$key] ? 'checked' : '';

                $htm = '<span class="switch switch-sm switch-icon">
                                    <label>
                                        <input type="checkbox" data-old-status="' . $row[$key] . '" value="' . $row['user_id'] . '" ' . $checked . ' onclick="' . $statusAct . '" ' . $statusClass . '>
                                        <span class="input-helper"></span>
                                    </label>
                                </span>';
                $td->appendElement('plaintext', $tdAttr, $htm, true);
                break;

            case 'action':
                $data = [
                    'siteLangId' => $siteLangId,
                    'recordId' => $row['user_id']
                ];

                if ($canEdit) {
                    $data['editButton'] = [];
                }
                $data['otherButtons'] = [
                    [
                        'attr' => [
                            'href' => 'javascript:void(0)',
                            'onclick' => 'addTransaction(' . $row['user_id'] . ')',
                            'title' => Labels::getLabel('LBL_ADD_TRANSACTIONS', $siteLangId)
                        ],
                        'label' => '<i class="icn">
                        <svg class="svg" width="18" height="18">
                            <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg#add">
                            </use>
                        </svg>
                    </i>'
                    ],
                    [
                        'attr' => [
                            'href' => 'javascript:void(0)',
                            'onclick' => 'getTransactions(' . $row['user_id'] . ')',
                            'title' => Labels::getLabel('LBL_TRANSACTIONS', $siteLangId)
                        ],
                        'label' => '<i class="icn">
                                            <svg class="svg" width="18" height="18">
                                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg#history">
                                                </use>
                                            </svg>
                                        </i>'
                    ],
                    [
                        'attr' => [
                            'href' => 'javascript:void(0)',
                            'onclick' => 'changeUserPassword(' . $row['user_id'] . ')',
                            'title' => Labels::getLabel('LBL_CHANGE_PASSWORD', $siteLangId)
                        ],
                        'label' => '<i class="icn">
                                            <svg class="svg" width="18" height="18">
                                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg#password">
                                                </use>
                                            </svg>
                                        </i>'
                    ],
                    [
                        'attr' => [
                            'href' => UrlHelper::generateUrl('Users', 'login', array($row['user_id']), CONF_WEBROOT_ADMIN_URL),
                            'onclick' => '',
                            'title' => Labels::getLabel('LBL_LOGIN_TO_USER_PROFILE', $siteLangId)
                        ],
                        'label' => '<i class="icn">
                                            <svg class="svg" width="18" height="18">
                                                <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite.yokart.svg#login">
                                                </use>
                                            </svg>
                                        </i>'
                    ]
                ];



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
$frm = new Form('frmSearchListing', ['id' => 'frmSearchListing', 'class' => 'actionButtons-Js']);
$frm->setFormTagAttribute('action', UrlHelper::generateUrl('ShippingCompanyUsers', 'toggleBulkStatuses'));
$frm->setFormTagAttribute('onsubmit', 'formAction(this, reloadList ); return(false);');
$frm->addHiddenField('', 'status'); ?>
<div class="js-scrollable table-wrap table-responsive">
    <?php echo $frm->getFormTag();
    echo $frm->getFieldHtml('status');
    echo $tbl->getHtml();
    echo '</form>';
    $postedData['page'] = $page;
    echo FatUtility::createHiddenFormFromData($postedData, array(
        'name' => 'frmSrchPaging'
    ));
    $pagingArr = array('pageCount' => $pageCount, 'page' => $page, 'recordCount' => $recordCount, 'siteLangId' => $siteLangId);
    $this->includeTemplate('_partial/pagination.php', $pagingArr, false); ?>
</div>