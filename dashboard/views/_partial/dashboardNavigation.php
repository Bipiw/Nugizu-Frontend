<?php $siteLangId = CommonHelper::getLangId(); ?>
<sidebar class="sidebar no-print" id="sidebar" data-close-on-click-outside="sidebar">
    <div class="sidebar-sticky"> <?php require CONF_THEME_PATH . '_partial/dashboardNavigationTop.php'; ?>
        <div class="sidebar-body sidebarMenuJs" id="scrollElement-js">
            <?php
            if (User::canViewSupplierTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'S') {
                $this->includeTemplate('_partial/seller/sellerDashboardNavigation.php');
            } elseif (User::canViewAdvertiserTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'Ad') {
                $this->includeTemplate('_partial/advertiser/advertiserDashboardNavigation.php');
            } elseif (User::canViewAffiliateTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'AFFILIATE') {
                $this->includeTemplate('_partial/affiliate/affiliateDashboardNavigation.php');
            } elseif (User::canViewDeliveryStaffTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'D') {
                $this->includeTemplate('_partial/delivery-staff/deliveryStaffDashboardNavigation.php');
            } else {
                $this->includeTemplate('_partial/buyerDashboardNavigation.php');
            } ?>
        </div>
        <div class="sidebar-foot">
            <!-- <label class="ui-switch">
                <input type="checkbox">
                <div class="slider">
                    <div class="circle"></div>
                </div>
            </label> -->


            <div class="theme-switch">
                <input type="checkbox" class="checkbox" id="checkbox" />
                <label for="checkbox" class="label">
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
        </div>
    </div>
</sidebar>
<main id="main-area" class="main">
    <?php $this->includeTemplate('_partial/topHeaderDashboard.php', ['siteLangId' => $siteLangId], false); ?>