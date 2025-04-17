<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_TAX_DETAIL', $siteLangId); ?>
    </h5>
</div>
<div class="modal-body form-edit opTaxChargesJs">
    <div class="form-edit-body loaderContainerJs">
        <div class="js-scrollable table-wrap table-responsive">
            <table class="table table-justified">
                <thead>
                    <tr>
                        <th>#</td>
                        <th><?php echo Labels::getLabel('LBL_Product', $siteLangId); ?></th>
                        <th><?php echo Labels::getLabel('LBL_TAX_AMOUNT', $siteLangId); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k = 1;
                    $totalTax = 0;
                    foreach ($opsShippingDetail as $op) {
                        $taxCost = CommonHelper::orderProductAmount($op, 'TAX');
                        $totalTax += $taxCost;
                    ?>
                        <tr>
                            <td><?php echo $k; ?></td>
                            <td>
                                <?php $this->includeTemplate('_partial/product/order-product-info-card.php', ['order' => $op, 'siteLangId' => $siteLangId, 'horizontalAlignOptions' => 'list-options--horizontal'], false); ?>
                            </td>
                            <td>
                                <?php
                                if (1 < count($op['taxOptions'])) {
                                    echo '<div class="form-text text-muted">';
                                    $strCount = 1;
                                    foreach ($op['taxOptions'] as $taxStr) {
                                        echo $taxStr['name'] . " - " . CommonHelper::displayMoneyFormat($taxStr['value'], true, true);
                                        if ($strCount != count($op['taxOptions'])) {
                                            echo "<br/>";
                                        }
                                        $strCount++;
                                    }
                                    echo '</div><hr>';
                                    echo CommonHelper::displayMoneyFormat($taxCost, true, true);
                                } else { ?>
                                    <div class="form-text text-muted"><?php echo Labels::getLabel('LBL_N/A', $siteLangId); ?></div>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th class='align-right'> <strong><?php echo Labels::getLabel('LBL_TOTAL_TAX', $siteLangId); ?></strong></th>
                        <th class='text-right'><strong><?php echo CommonHelper::displayMoneyFormat($totalTax, true, true); ?></strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>