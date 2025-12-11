<?php if (FatApp::getConfig('CONF_AUTO_RESTORE_ON', FatUtility::VAR_INT, 1) && CommonHelper::demoUrl() && 'subscriptioncheckout' != strtolower($controllerName)) {
    $this->includeTemplate('restore-system/top-header.php');
    $this->includeTemplate('restore-system/page-content.php');
} ?>

<header id="header-dashboard" class="header-dashboard no-print">
    <?php if ((User::canViewSupplierTab() && User::canViewBuyerTab()) || (User::canViewSupplierTab() && User::canViewAdvertiserTab() && $userPrivilege->canViewPromotions(0, true)) || (User::canViewBuyerTab() && User::canViewAdvertiserTab()) || (User::canViewBuyerTab() && User::canViewAffiliateTab())) { ?>
        <div class="dropdown dashboard-user">
            <button class="btn dropdown-toggle-custom dropdown-toggle collapsed no-after" type="button"
                id="dashboardDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-display="static"
                aria-haspopup="true" aria-expanded="false">
                <?php
                $dashboardArr = [
                    'S' => Labels::getLabel('NAV_SELLER_DASHBOARD', $siteLangId),
                    'B' => Labels::getLabel('NAV_BUYER_DASHBOARD', $siteLangId),
                    'Ad' => Labels::getLabel('NAV_ADVERTISER_DASHBOARD', $siteLangId),
                    'AFFILIATE' => Labels::getLabel('NAV_AFFILIATE_DASHBOARD', $siteLangId),
                ];
                ?>
                <span class="meta">
                    <?php echo HtmlHelper::displayWordsFirstLetter($dashboardArr[$activeTab]); ?>
                </span>
                <?php echo $dashboardArr[$activeTab]; ?>
                <i class="dropdown-toggle-custom-arrow"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-fit dropdown-menu-anim choose-dashboard"
                aria-labelledby="dashboardDropdown">
                <?php if (User::canViewSupplierTab()) { ?>
                    <li class="dropdown-menu-item <?php echo ($activeTab == 'S') ? 'is-active' : ''; ?>">
                        <a class="dropdown-menu-link" href="<?php echo UrlHelper::generateUrl('Seller'); ?>">
                            <div class="meta-block">
                                <span
                                    class="meta-img"><?php echo HtmlHelper::displayWordsFirstLetter($dashboardArr['S']); ?></span>
                                <?php echo $dashboardArr['S']; ?>
                            </div>

                        </a>
                    </li>
                <?php } ?>
                <?php if (User::canViewBuyerTab()) { ?>
                    <li class="dropdown-menu-item <?php echo ($activeTab == 'B') ? 'is-active' : ''; ?>">
                        <a class="dropdown-menu-link" href="<?php echo UrlHelper::generateUrl('Buyer'); ?>">
                            <div class="meta-block">
                                <span
                                    class="meta-img"><?php echo HtmlHelper::displayWordsFirstLetter($dashboardArr['B']); ?></span>
                                <?php echo $dashboardArr['B']; ?>
                            </div>
                        </a>
                    </li>
                <?php } ?>
                <?php if (User::canViewAffiliateTab()) { ?>
                    <li class="dropdown-menu-item <?php echo ($activeTab == 'AFFILIATE') ? 'is-active' : ''; ?>">
                        <a class="dropdown-menu-link" href="<?php echo UrlHelper::generateUrl('Affiliate'); ?>">
                            <div class="meta-block">
                                <span
                                    class="meta-img"><?php echo HtmlHelper::displayWordsFirstLetter($dashboardArr['AFFILIATE']); ?></span>
                                <?php echo $dashboardArr['AFFILIATE']; ?>
                            </div>
                        </a>
                    </li>
                <?php } ?>
                <?php if (User::canViewAdvertiserTab() && $userPrivilege->canViewPromotions(0, true)) { ?>
                    <li class="dropdown-menu-item <?php echo ($activeTab == 'Ad') ? 'is-active' : ''; ?>">
                        <a class="dropdown-menu-link" href="<?php echo UrlHelper::generateUrl('Advertiser'); ?>">
                            <div class="meta-block">
                                <span
                                    class="meta-img"><?php echo HtmlHelper::displayWordsFirstLetter($dashboardArr['Ad']); ?></span>
                                <?php echo $dashboardArr['Ad']; ?>
                            </div>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php if (User::canViewDeliveryStaffTab()) { ?>
        <label class="switch switch-sm switch-green" title="">
            <input type="checkbox" class="onlineStatusJs" value="<?php echo $isOnline; ?>" <?php echo $isOnline ? 'checked' : ''; ?>>
            <span class="onlineLblJs">
                <?php
                if ($isOnline) {
                    echo Labels::getLabel('LBL_ONLINE', $siteLangId);
                } else {
                    echo Labels::getLabel('LBL_OFFLINE', $siteLangId);
                }
                ?>
            </span>
        </label>
    <?php } ?>
    <div class="header-icons-group">
        <div class="theme-switch c-header-icon">
            <input type="checkbox" class="checkbox" id="checkbox" />
            <label for="checkbox" class="label"
                    data-bs-toggle="tooltip" title="<?php echo Labels::getLabel('LBL_SWITCH_THEME', $siteLangId); ?>">
                <svg class="moon" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3 11.5066C3 16.7497 7.25034 21 12.4934 21C16.2209 21 19.4466 18.8518 21 15.7259C12.4934 15.7259 8.27411 11.5066 8.27411 3C5.14821 4.55344 3 7.77915 3 11.5066Z"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <svg class="sun" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18Z"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M22 12L23 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 2V1" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 23V22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M20 20L19 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M20 4L19 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4 20L5 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4 4L5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M1 12L2 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="ball"></div>
            </label>
        </div>
        <button type="button" class="c-header-icon quick-search" data-bs-toggle="modal" data-bs-target="#search-main"
            aria-label="search">
            <svg class="svg" width="20" height="20">
                <use
                    xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#icon-search">
                </use>
            </svg>
        </button>
        <?php if ($userPrivilege->canViewMessages(0, true)) {
            if ($activeTab == 'B' || $activeTab == 'S') {
                $getOrgUrl = (CONF_DEVELOPMENT_MODE) ? true : false;
        ?>
                <a class="c-header-icon bell"
                    data-org-url="<?php echo UrlHelper::generateUrl('Account', 'Messages', array(), '', null, false, $getOrgUrl); ?>"
                    href="<?php echo UrlHelper::generateUrl('Account', 'Messages'); ?>"
                    title="<?php echo Labels::getLabel('LBL_Messages', $siteLangId); ?>"
                    data-bs-toggle="tooltip">
                    <svg class="svg " width="20" height="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M6.45455 19L2 22.5V4C2 3.44772 2.44772 3 3 3H21C21.5523 3 22 3.44772 22 4V18C22 18.5523 21.5523 19 21 19H6.45455ZM5.76282 17H20V5H4V18.3851L5.76282 17ZM11 10H13V12H11V10ZM7 10H9V12H7V10ZM15 10H17V12H15V10Z">
                        </path>
                    </svg>
                    <?php if (0 < $todayUnreadMessageCount) { ?>
                        <span class="h-badge msg-count"></span>
                    <?php } ?>
                </a>
        <?php }
        } ?>
        <?php $this->includeTemplate('_partial/headerUserArea.php', ['layoutType' => applicationConstants::SCREEN_DESKTOP]); ?>
    </div>
</header>
<div class="display-in-print text-center">
    <?php
    $fileData = AttachedFile::getAttachment(AttachedFile::FILETYPE_INVOICE_LOGO, 0, 0, $siteLangId, false);
    $aspectRatioArr = AttachedFile::getRatioTypeArray($siteLangId);
    ?>
    <img <?php if ($fileData['afile_aspect_ratio'] > 0) { ?>
        data-ratio="<?php echo $aspectRatioArr[$fileData['afile_aspect_ratio']]; ?>" <?php } ?>
        src="<?php echo UrlHelper::generateFullUrl('Image', 'invoiceLogo', array($siteLangId), CONF_WEBROOT_FRONTEND); ?>"
        alt="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
        title="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>">
</div>