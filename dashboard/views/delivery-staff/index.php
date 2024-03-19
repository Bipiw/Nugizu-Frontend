<?php $this->includeTemplate('_partial/dashboardNavigation.php'); ?>

<div class="content-wrapper content-space">
    <?php
    $data = [
        'headingLabel' => Labels::getLabel('LBL_DELIVERY_STAFF', $siteLangId),
        'siteLangId' => $siteLangId,
    ];
    $this->includeTemplate('_partial/header/content-header.php', $data); ?>

    <div class="content-body">
        <div class="row">
            <div class="col-lg-4 order-lg-2">
                <div class="widget-scroll">
                    <div class="widget widget-stats">
                        <a class="card card-commerce card-commerce-bg" href="<?php echo CommonHelper::generateUrl('DeliveryStaff', 'newOrders'); ?>" title="<?php echo Labels::getLabel('LBL_VIEW_NEW_ORDERS_LISTING', $siteLangId); ?>" style="background-image: url(<?php echo CONF_WEBROOT_URL; ?>images/card-commerce-bg-1.png);">
                            <div class="card-head border-0">
                                <h4 class="card-title">
                                    <?php echo Labels::getLabel('LBL_NEW_ORDERS', $siteLangId); ?>
                                </h4>
                                <div class="stats-number">
                                    <ul>
                                        <li>
                                            <span class="total-numbers">
                                                <?php echo $recordCount; ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body"></div>
                        </a>
                    </div>
                    <div class="widget widget-stats">
                        <a class="card card-commerce card-commerce-bg" href="javascript:void(0);" onclick="acceptedOrders()" title="<?php echo Labels::getLabel('LBL_VIEW_ACCEPTED_ORDERS_LISTING', $siteLangId); ?>" style="background-image: url(<?php echo CONF_WEBROOT_URL; ?>images/card-commerce-bg-2.png);">
                            <div class="card-head border-0">
                                <h4 class="card-title">
                                    <?php echo Labels::getLabel('LBL_ACCEPTED_ORDERS', $siteLangId); ?>
                                </h4>
                                <div class="stats-number">
                                    <ul>
                                        <li>
                                            <span class="total-numbers">
                                                <?php echo $acceptedOrders; ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body"></div>
                        </a>
                    </div>
                    <div class="widget widget-stats">
                        <a class="card card-commerce card-commerce-bg" href="javascript:void(0);" onclick="outForDeliveryOrders()" title="<?php echo Labels::getLabel('LBL_VIEW_OUT_FOR_DELIVERY_ORDERS', $siteLangId); ?>" style="background-image: url(<?php echo CONF_WEBROOT_URL; ?>images/card-commerce-bg-3.png);">
                            <div class="card-head border-0">
                                <h4 class="card-title">
                                    <?php echo Labels::getLabel('LBL_OUT_FOR_DELIVERY', $siteLangId); ?>
                                </h4>
                                <div class="stats-number">
                                    <ul>
                                        <li>
                                            <span class="total-numbers">
                                                <?php echo $shippedOrders; ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body"></div>
                        </a>
                    </div>
                    <div class="widget widget-stats">
                        <a class="card card-commerce card-commerce-bg" href="javascript:void(0);" onclick="deliveredOrders()" title="<?php echo Labels::getLabel('LBL_VIEW_DELIVERED_ORDERS', $siteLangId); ?>" style="background-image: url(<?php echo CONF_WEBROOT_URL; ?>images/card-commerce-bg-3.png);">
                            <div class="card-head border-0">
                                <h4 class="card-title">
                                    <?php echo Labels::getLabel('LBL_DELIVERED_ORDERS', $siteLangId); ?>
                                </h4>
                                <div class="stats-number">
                                    <ul>
                                        <li>
                                            <span class="total-numbers">
                                                <?php echo $deliveredOrders; ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body"></div>
                        </a>
                    </div>
                    <div class="widget widget-stats">
                        <a class="card card-commerce card-commerce-bg" href="<?php echo UrlHelper::generateUrl('Account', 'credits'); ?>" title="<?php echo Labels::getLabel('LBL_EARNINGS', $siteLangId); ?>" style="background-image: url(<?php echo CONF_WEBROOT_URL; ?>images/card-commerce-bg-3.png);">
                            <div class="card-head border-0">
                                <h4 class="card-title">
                                    <?php echo Labels::getLabel('LBL_CREDITS', $siteLangId); ?>
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="stats-number">
                                    <ul>
                                        <li>
                                            <span class="total">
                                                <?php echo Labels::getLabel('LBL_NET_EARNINGS', $siteLangId); ?>
                                            </span>
                                            <span class="total-numbers">
                                                <?php echo CommonHelper::displayMoneyFormat($userWalletBalance); ?>
                                            </span>
                                        </li>
                                        <li>
                                            <span class="total">
                                                <?php echo Labels::getLabel('LBL_TODAY_EARNINGS', $siteLangId); ?>
                                            </span>
                                            <span class="total-numbers">
                                                <?php echo CommonHelper::displayMoneyFormat($todayEarning); ?>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-head">
                        <h4 class="card-title">
                            <?php echo Labels::getLabel('LBL_NEW_ORDERS', $siteLangId); ?>
                        </h4>
                    </div>
                    <?php
                    if (!empty($newOrdersHtml)) { ?>
                        <div class="card-table">
                            <?php echo $newOrdersHtml; ?>
                        </div>
                    <?php } else { ?>
                        <div class="card-body">
                            <?php $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId), false); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>