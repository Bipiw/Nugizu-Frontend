<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_TRANSACTION_HISTORY', $siteLangId); ?>
    </h5>
</div>
<div class="modal-body form-edit">
    <div class="form-edit-body">
        <?php
        $totalRecords = count($arrListing);
        if ($totalRecords == 0) {
            $this->includeTemplate('_partial/no-record-found.php');
        } else {
        ?>
            <ul class="timeline-transaction mb-3 appendRowsJs">
                <?php require_once('get-rows.php'); ?>
            </ul>
        <?php
            $lastRecord = current(array_reverse($arrListing));
            $postedData['reference'] = date('Y-m-d', strtotime($lastRecord['utxn_date']));
            $data = [
                'siteLangId' => $siteLangId,
                'postedData' => $postedData,
                'page' => $page,
                'pageCount' => $pageCount,
            ];
            $this->includeTemplate('_partial/load-more-pagination.php', $data);
        }
        ?>
    </div>
</div>