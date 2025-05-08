<div class="content-body">
    <div class="card">
        <div class="card-body">
            <ul class="list-stats list-stats-double">
                <li class="list-stats-item">
                    <span class="label"><?php echo Labels::getLabel('LBL_Subscription_Name', $siteLangId); ?>: </span>
                    <span class="value"><?php echo OrderSubscription::getSubscriptionTitle($orderDetail, $siteLangId); ?></span>
                </li>
                <li class="list-stats-item">
                    <span class="label"><?php echo Labels::getLabel('LBL_Subscription_Period', $siteLangId); ?>: </span>
                    <span class="value">
                        <?php if (SellerPackagePlans::SUBSCRIPTION_PERIOD_UNLIMITED == $orderDetail['ossubs_frequency']) {
                            echo $subcriptionPeriodArr[$orderDetail['ossubs_frequency']];
                        } else {
                            if ($orderDetail['ossubs_from_date'] == 0 || $orderDetail['ossubs_till_date'] == 0) {
                                echo Labels::getLabel("LBL_N/A", $siteLangId);
                            } else {
                                echo FatDate::format($orderDetail['ossubs_from_date']) . " - " . FatDate::format($orderDetail['ossubs_till_date']);
                            }
                        } ?>
                    </span>
                </li>
                <li class="list-stats-item">
                    <span class="label"><?php echo Labels::getLabel('LBL_Status', $siteLangId); ?>:</span>
                    <span class="value">
                        <?php if ($orderDetail['ossubs_status_id'] == FatApp::getConfig('CONF_DEFAULT_SUBSCRIPTION_PAID_ORDER_STATUS') && $orderDetail['ossubs_till_date'] < date("Y-m-d")) {
                            echo Labels::getLabel('LBL_Expired', $siteLangId);
                        } else {
                            echo $orderStatuses[$orderDetail['ossubs_status_id']];
                        } ?>
                    </span>
                </li>
                <li class="list-stats-item">
                    <span class="label"><?php echo Labels::getLabel('LBL_Date', $siteLangId); ?>: </span>
                    <span class="value"><?php echo FatDate::format($orderDetail['order_date_added'], true); ?></span>
                </li>
                <li class="list-stats-item">
                    <span class="label">
                        <?php echo Labels::getLabel('LBL_Product_Upload_Limit', $siteLangId); ?>:</span>
                    <span class="value"><?php echo $totalProduct . '/' . $orderDetail['ossubs_products_allowed']; ?></span>
                </li>
                <li class="list-stats-item">
                    <span class="label">
                        <?php echo Labels::getLabel('LBL_Inventory_Upload_Limit', $siteLangId); ?>:</span>
                    <span class="value"><?php echo $totalinventoryProducts . '/' . $orderDetail['ossubs_inventory_allowed']; ?></span>
                </li>
                <?php if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0)) { ?>
                    <li class="list-stats-item">
                        <span class="label">
                            <?php echo Labels::getLabel('LBL_RFQ_OFFERS_LIMIT', $siteLangId); ?>:</span>
                        <span class="value"><?php echo $orderDetail['ossubs_rfq_offers_allowed']; ?></span>
                    </li>
                <?php } ?>
                <li class="list-stats-item">
                    <span class="label">
                        <?php echo Labels::getLabel('LBL_Images_Limit', $siteLangId); ?>:</span>
                    <span class="value"><?php echo $orderDetail['ossubs_images_allowed']; ?></span>
                </li>
            </ul>
        </div>

    </div>
</div>