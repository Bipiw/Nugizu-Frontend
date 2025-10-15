<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$getOrgUrl = (CONF_DEVELOPMENT_MODE) ? true : false;
$dashboardOrgUrl = 'javascript:void(0);';
$userActiveTab = false;
if (User::canViewSupplierTab() && (isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'S')) {
    $userActiveTab = true;
    $dashboardOrgUrl = UrlHelper::generateUrl('Seller', '', array(), CONF_WEBROOT_DASHBOARD, null, false, $getOrgUrl);
} elseif (User::canViewBuyerTab() && (isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'B')) {
    $userActiveTab = true;
    $dashboardOrgUrl = UrlHelper::generateUrl('Buyer', '', array(), CONF_WEBROOT_DASHBOARD, null, false, $getOrgUrl);
} elseif (User::canViewAdvertiserTab() && (isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'Ad')) {
    $userActiveTab = true;
    $dashboardOrgUrl = UrlHelper::generateUrl('Advertiser', '', array(), CONF_WEBROOT_DASHBOARD, null, false, $getOrgUrl);
} elseif (User::canViewAffiliateTab() && (isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'AFFILIATE')) {
    $userActiveTab = true;
    $dashboardOrgUrl = UrlHelper::generateUrl('Affiliate', '', array(), CONF_WEBROOT_DASHBOARD, null, false, $getOrgUrl);
}

if (!$userActiveTab) {
    $dashboardOrgUrl = UrlHelper::generateUrl('Account', '', array(), CONF_WEBROOT_DASHBOARD, null, false, $getOrgUrl);
}
?>
<footer class="footer">
    <div class="copyright">
        <p class="copyright-txt">
            <?php
            $str = CommonHelper::getTechPartner(true);
            $includeVesion = !empty($str) ? true : false;
            echo CommonHelper::getCopyRight($siteLangId, true, $includeVesion); ?>
        </p>
        <p class="version">
            <?php $str = CommonHelper::getTechPartner(true);
            echo !empty($str) ? $str : CONF_WEB_APP_VERSION; ?>
        </p>
    </div>
    <div class="mobile-actions">
        <div class="mobile-actions-item">
            <a class="mobile-actions-link"
                href="<?php echo UrlHelper::generateUrl('', '', [], CONF_WEBROOT_FRONTEND, null, false, false, true, $siteLangId); ?>">
                <svg class="svg" width="24" height="24">
                    <use
                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#home">
                    </use>
                </svg>
                <span class="txt"><?php echo Labels::getLabel("NAV_HOME", $siteLangId); ?></span>
            </a>
        </div>
        <div class="mobile-actions-item">
            <button
                class="mobile-actions-link  <?php echo (trim($_SERVER['REQUEST_URI'], '/') != trim($dashboardOrgUrl, '/') ? 'active' : ''); ?>"
                type="button" data-trigger="sidebar">
                <svg class="svg" width="24" height="24">
                    <use
                        xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#menu">
                    </use>
                </svg>
                <span class="txt"><?php echo Labels::getLabel("NAV_MENU", $siteLangId); ?></span>
            </button>
        </div>
        <div class="mobile-actions-item">
            <button
                class="mobile-actions-link <?php echo (trim($_SERVER['REQUEST_URI'], '/') == trim($dashboardOrgUrl, '/') ? 'active' : ''); ?>"
                type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-account"
                aria-controls="offcanvas-account">
                <svg class="svg" width="24" height="24">
                    <use
                        xlink:href="<?php echo CONF_WEBROOT_FRONT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#mbl-account">
                    </use>
                </svg>
                <span class="txt"><?php echo Labels::getLabel("LBL_Account", $siteLangId); ?></span>
            </button>
        </div>
    </div>
</footer>
</main>

<?php if (CommonHelper::demoUrl()) { ?>
    <div class="no-print">
        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
            var Tawk_API = Tawk_API || {},
                Tawk_LoadStart = new Date();
            (function () {
                var s1 = document.createElement("script"),
                    s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = 'https://embed.tawk.to/5fe08aa9df060f156a8ef9fd/1eq2hracf';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        </script>
        <!--End of Tawk.to Script-->
    </div>
<?php } ?>

</div>
<div class="modal fade" id="search-main">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?php echo Labels::getLabel('LBL_PAGE_SEARCH', $siteLangId) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-5">
                <div class="quick-search">
                    <form method="get" class="form  quick-search-form">
                        <div class="quick-search-head">
                            <input id="quickSearchJs" type="search" class="form-control" placeholder="Go To..">
                        </div>
                        <div class="quick-search-body">
                            <?php
                            if (User::canViewSupplierTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'S') {
                                $this->includeTemplate('_partial/seller/sellerDashboardNavigation.php', ['quickSearch' => true]);
                            } elseif (User::canViewAdvertiserTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'Ad') {
                                $this->includeTemplate('_partial/advertiser/advertiserDashboardNavigation.php', ['quickSearch' => true]);
                            } elseif (User::canViewAffiliateTab() && isset($_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab']) && $_SESSION[UserAuthentication::SESSION_ELEMENT_NAME]['activeTab'] == 'AFFILIATE') {
                                $this->includeTemplate('_partial/affiliate/affiliateDashboardNavigation.php', ['quickSearch' => true]);
                            } else {
                                $this->includeTemplate('_partial/buyerDashboardNavigation.php', ['quickSearch' => true]);
                            } ?>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <div class="search-native">
                    <label class="checkbox" for="">
                        <?php echo CommonHelper::replaceStringData(Labels::getLabel('LBL_PRESS_{KEY}_AGAIN_TO_USE_NATIVE_BROWSER_SEARCH', $siteLangId), ['{KEY}' => '<kbd>Ctrl-F</kbd>']); ?>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $mapApiKey = FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, '');
if (!empty($mapApiKey)) { ?>
    <script async src="https://maps.google.com/maps/api/js?key=<?php echo $mapApiKey; ?>&libraries=places&callback=loadMap">
    </script>
<?php } ?>

<?php
include(CONF_THEME_PATH . '_partial/footer-part/offcanvas-elements.php'); ?>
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
</body>

</html>