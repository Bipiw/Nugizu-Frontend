<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$theDay = '';
$count = 1;
?>
<ul class="timeline-transaction">
    <?php
    foreach ($arrListing as $sn => $row) {
        $headTitle = HtmlHelper::getTheDay($row['utxn_date'], $siteLangId);
        if ($theDay != $headTitle) {
            $theDay = $headTitle;
    ?>
            <li class="timeline-transaction-item day">
                <span class="day-seprator"><?php echo $headTitle; ?></span>
            </li>
        <?php }
        $credit = FatUtility::float($row['utxn_credit']);
        $debit = FatUtility::float($row['utxn_debit']);
        $amt = ((!empty($credit) && $credit > 0) ? $credit : $debit);
        $amtClass = ((!empty($credit) && $credit > 0) ? 'badge badge-success' : 'badge badge-danger');
        $amtLiClass = ((!empty($credit) && $credit > 0) ? 'credit' : 'debit');
        $amtType = ((!empty($row['utxn_credit']) && $row['utxn_credit'] > 0) ? Labels::getLabel('LBL_CREDIT', $siteLangId) : Labels::getLabel('LBL_DEBIT', $siteLangId));
        ?>

        <li class="timeline-transaction-item <?php echo $amtLiClass; ?>">
            <div class="node" aria-hidden="true">
                <?php if (!empty($credit) && $credit > 0) { ?>
                    <svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M12 2l6 6h-4v10h-4V8H6z"></path>
                    </svg>
                <?php } else { ?>
                    <svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M12 22l-6-6h4V6h4v10h4z"></path>
                    </svg>
                <?php } ?>
            </div>
            <div class="timeline-transaction-data">
                <h6 class="title"><?php echo $amtType ?> <span
                        class="transaction-id"><?php echo Labels::getLabel('LBL_Transaction_Id', $siteLangId); ?> <span
                            class="value"><?php echo CommonHelper::displayText($row['utxn_id']); ?></span></span> </h6>
                <p class="amount"> <?php
                                    echo CommonHelper::displayMoneyFormat($amt, true);
                                    ?></p>
                <p class="desc"><?php echo CommonHelper::displayText(ucfirst($row['utxn_comments'])); ?></p>
                <time class="datetime" datetime=""><?php echo date('H:i', strtotime($row['utxn_date'])); ?></time>
            </div>
        </li>
    <?php
    }
