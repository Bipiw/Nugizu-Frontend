<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_REWARD_POINTS', $siteLangId); ?>
    </h5>
</div>
<div class="modal-body form-edit opRewardsJs">
    <div class="form-edit-body loaderContainerJs">
        <div class="js-scrollable table-wrap table-responsive">
            <table class="table table-justified">
                <thead>
                    <tr>
                        <th>#</td>
                        <th><?php echo Labels::getLabel('LBL_PRODUCT', $siteLangId); ?></th>
                        <th><?php echo Labels::getLabel('LBL_REWARD_POINTS', $siteLangId); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k = 1;
                    $totalRewards = 0;
                    foreach ($opsShippingDetail as $op) {
                        $rewards = CommonHelper::orderProductAmount($op, 'REWARDPOINT');
                        $totalRewards += $rewards;
                    ?>
                        <tr>
                            <td><?php echo $k; ?></td>
                            <td>
                                <?php $this->includeTemplate('_partial/product/order-product-info-card.php', ['order' => $op, 'siteLangId' => $siteLangId, 'horizontalAlignOptions' => 'list-options--horizontal'], false); ?>
                            </td>
                            <td>
                                <?php echo CommonHelper::displayMoneyFormat($rewards, true, true); ?>
                            </td>
                        </tr>
                    <?php $k++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <td><?php echo Labels::getLabel('LBL_TOTAL_REWARD_POINTS', $siteLangId); ?></td>
                        <td><?php echo CommonHelper::displayMoneyFormat($totalRewards, true, true); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>