<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<div class="modal-header">
    <h5 class="modal-title">
        <?php echo Labels::getLabel('LBL_SHIPPING_DETAIL', $siteLangId); ?>
    </h5>
</div>
<div class="modal-body form-edit opShippingChargesJs">
    <div class="form-edit-body loaderContainerJs">
        <div class="js-scrollable table-wrap table-responsive">
            <table class="table table-justified">
                <thead>
                    <tr>
                        <th>#</td>
                        <th><?php echo Labels::getLabel('LBL_Product', $siteLangId); ?></th>
                        <th><?php echo Labels::getLabel('LBL_Shipping_Detail', $siteLangId); ?></th>
                        <th class='text-right'><?php echo Labels::getLabel('LBL_Shipping', $siteLangId); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k = 1;
                    $totalShipping = 0;
                    foreach ($opsShippingDetail as $op) {
                        $shippingCost = CommonHelper::orderProductAmount($op, 'SHIPPING');
                        $totalShipping += $shippingCost;
                    ?>
                        <tr>
                            <td><?php echo $k; ?></td>
                            <td>
                                <?php $this->includeTemplate('_partial/product/order-product-info-card.php', ['order' => $op, 'siteLangId' => $siteLangId, 'horizontalAlignOptions' => 'list-options--horizontal'], false); ?>
                            </td>
                            <td>
                                <?php echo CommonHelper::displayNotApplicable($siteLangId, $op["opshipping_label"]); ?>
                                <br>
                                <?php if (!empty($op["opshipping_service_code"])) { ?>
                                    <strong>
                                        <?php echo Labels::getLabel('LBL_SHIPPING_SERVICES:', $siteLangId); ?>
                                    </strong>
                                <?php echo CommonHelper::displayNotApplicable($siteLangId, $op["opshipping_service_code"]);
                                } ?>
                            </td>
                            <td class='text-right'>
                                <?php echo CommonHelper::displayMoneyFormat($shippingCost, true, true); ?>
                            </td>
                        </tr>
                    <?php $k++;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th></th>
                        <th></th>
                        <th class='text-right'><strong><?php echo Labels::getLabel('LBL_TOTAL_SHIPPING', $siteLangId); ?></strong></th>
                        <th class='text-right'><strong><?php echo CommonHelper::displayMoneyFormat($totalShipping, true, true); ?></strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>