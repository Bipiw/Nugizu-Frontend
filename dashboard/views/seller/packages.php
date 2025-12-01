<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$this->includeTemplate('_partial/dashboardNavigation.php');
$totalPackages = count($packagesArr);
?>

<div class="content-wrapper content-space">
    <div class="content-body">
        <?php if (!empty($pageData)) { ?>
        <header class="section-head section-head-center my-4">
            <div class="section-heading">
                <?php echo html_entity_decode($pageData['epage_content']); ?>
            </div>
        </header>
        <?php
        }
        if (1 > $currentActivePlanId && !$canEdit) {
            echo HtmlHelper::getErrorMessageHtml(Labels::getLabel('ERR_PARENT_MERCHANT_MUST_NEED_TO_BUY_A_VALID_SUBSCRIPTION.', $siteLangId));
        }

        if ($totalPackages > 0) { ?>
        <ul class="packages-box">
            <?php
                $packageArrClass = SellerPackages::getPackageClass();
                $inc = 1;
                foreach ($packagesArr as $package) {
                    $planIds = array_column($package['plans'], SellerPackagePlans::DB_TBL_PREFIX . 'id');
                    $selectedClass = '';
                    if (in_array($currentActivePlanId, $planIds)) {
                        $selectedClass = 'is-active';
                    } ?>
            <li class="packages-box-item packagesBoxJs box <?php echo $packageArrClass[$inc] . " " . $selectedClass ?>">
                <div class="packages-box-head">
                    <div class="name">
                        <?php echo $package['spackage_name']; ?>
                        <span><?php echo $package['spackage_text']; ?></span>
                    </div>
                    <div class="valid">
                        <?php
                                if (in_array($currentActivePlanId, $planIds)) {
                                    echo SellerPackagePlans::getCheapPlanPriceWithPeriod($currentPlanData, $currentPlanData[SellerPackagePlans::DB_TBL_PREFIX . 'price']);
                                } else {
                                    echo SellerPackagePlans::getCheapPlanPriceWithPeriod($package['cheapPlan'], $package['cheapPlan'][SellerPackagePlans::DB_TBL_PREFIX . 'price']);
                                }
                                ?>
                    </div>
                </div>
                <div class="packages-box-body">
                    <div class="trial">
                        <ul class="features p-0">
                            <?php if ($package['spackage_type'] != SellerPackages::ADDON_TYPE) { ?>
                            <li class="features-item">
                                <span><?php echo CommonHelper::displayComissionPercentage($package[SellerPackages::DB_TBL_PREFIX . 'commission_rate']); ?>%</span>
                                <?php echo Labels::getLabel('LBL_Commision_rate', $siteLangId); ?>
                                <span class="icon"><svg class="" width="16" height="16"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 6.8 5.2" role="img"
                                        aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <li class="features-item">
                                <span><?php echo $package[SellerPackages::DB_TBL_PREFIX . 'products_allowed']; ?></span>
                                <?php echo ($package[SellerPackages::DB_TBL_PREFIX . 'products_allowed'] == 1) ? Labels::getlabel('LBL_active_product', $siteLangId) : Labels::getlabel('LBL_active_products', $siteLangId); ?><span
                                    class="icon"><svg class="" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 6.8 5.2" role="img" aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <?php if (1 > FatApp::getConfig('CONF_WITHOUT_PROD_VARIANTS', FatUtility::VAR_INT, 0)) { ?>
                            <li class="features-item">
                                <span><?php echo $package[SellerPackages::DB_TBL_PREFIX . 'inventory_allowed']; ?></span>
                                <?php echo Labels::getlabel('LBL_Product_Inventory', $siteLangId) ?><span
                                    class="icon"><svg class="" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 6.8 5.2" role="img" aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <?php } ?>
                            <li class="features-item">
                                <span><?php echo $package[SellerPackages::DB_TBL_PREFIX . 'images_per_product']; ?></span>
                                <?php echo ($package[SellerPackages::DB_TBL_PREFIX . 'images_per_product'] == 1) ? Labels::getlabel('LBL_image_per_product', $siteLangId) : Labels::getlabel('LBL_images_per_product', $siteLangId); ?><span
                                    class="icon"><svg class="" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 6.8 5.2" role="img" aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <?php } ?>
                            <li class="features-item">
                                <span>
                                    <?php echo  $listingVisibility[$package[SellerPackages::DB_TBL_PREFIX . 'listing_priority']] . ' ' . Labels::getlabel('LBL_LISTING_PRIORITY', $siteLangId); ?></span><span
                                    class="icon"><svg class="" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 6.8 5.2" role="img" aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <?php if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0)) { ?>
                            <li class="features-item">
                                <span><?php echo CommonHelper::replaceStringData(Labels::getLabel('LBL_{LIMIT}_RFQ_OFFERS', $siteLangId), ['{LIMIT}' => $package[SellerPackages::DB_TBL_PREFIX . 'rfq_offers_allowed']]); ?></span><span
                                    class="icon"><svg class="" width="16" height="16" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 6.8 5.2" role="img" aria-label="Tick">
                                        <path fill=" #21c17a"
                                            d="M6.7.8L2.9 5c-.1.1-.3.2-.4.2-.1 0-.3-.1-.4-.2l-2-2c-.1-.2-.1-.5 0-.7s.5-.2.7 0L2.5 4 6 .2c.2-.2.5-.2.7 0 .2.1.2.4 0 .6z">
                                        </path>
                                    </svg></span>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php if ($canEdit) { ?>
                <div class="packages-box-foot">
                    <p>
                        <?php
                                    echo CommonHelper::replaceStringData(Labels::getLabel('LBL_SELECT_YOUR_{PACKAGE-NAME}_PRICE', $siteLangId), ['{PACKAGE-NAME}' => $package['spackage_name']]);
                                    ?>
                    </p>
                    <?php $disabled = (!$canEdit) ? 'disabled=disabled' : ''; ?>
                    <select name="packages" class="form-select packagesJS" <?php echo $disabled; ?>>
                        <?php foreach ($package['plans'] as $plan) {
                                        $isActive = ($currentActivePlanId == $plan[SellerPackagePlans::DB_TBL_PREFIX . 'id']) ? 'selected=selected' : '';
                                    ?>
                        <option value="<?php echo $plan[SellerPackagePlans::DB_TBL_PREFIX . 'id']; ?>"
                            <?php echo $isActive; ?>>
                            <?php echo SellerPackagePlans::getPlanPriceWithPeriod($plan, $plan[SellerPackagePlans::DB_TBL_PREFIX . 'price']); ?>
                        </option>
                        <?php } ?>
                    </select>

                    <?php if ($currentActivePlanId && $plan['spackage_type'] != SellerPackages::ADDON_TYPE) {
                                    $buyPlanText = Labels::getLabel('LBL_CHANGE_PLAN', $siteLangId);
                                } else {
                                    if ($plan['spackage_type'] != SellerPackages::ADDON_TYPE) {
                                        $buyPlanText = Labels::getLabel('LBL_BUY_PLAN', $siteLangId);
                                    } else {
                                        $buyPlanText = Labels::getLabel('LBL_BUY_ADD_ON', $siteLangId);
                                    }
                                } ?>
                    <button class="btn btn-brand btn-block buySubscription--js " type="button"
                        data-id="<?php echo $package[SellerPackages::DB_TBL_PREFIX . 'id']; ?>"><?php echo $buyPlanText; ?>
                    </button>
                </div>
                <?php } ?>
            </li>
            <?php $inc++;
                } ?>
        </ul>
        <?php } else {
            $message = Labels::getLabel('LBL_NO_SUBSCRIPTION_PACKAGE_FOUND', $siteLangId);
            $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
        } ?>
    </div>
</div>

<script>
var currentActivePlanId = <?php echo ($currentActivePlanId) ? $currentActivePlanId : 0; ?>
</script>