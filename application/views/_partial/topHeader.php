<div class="wrapper">
    <?php if (FatApp::getConfig('CONF_LOADER', FatUtility::VAR_INT, 0)) { ?>
    <div class="page-loader">
        <span><?php echo Labels::getLabel('LBL_Loading...'); ?><i class="loader-line"></i></span>
    </div>
    <?php } ?>
    <!--header start here-->
    <header id="header"
        class="header <?php echo (FatApp::getConfig('CONF_HEADER_FULL_WIDTH', FatUtility::VAR_INT, 1) ? 'fluid' : '') ?> no-print">
        <?php if (FatApp::getConfig('CONF_AUTO_RESTORE_ON', FatUtility::VAR_INT, 1) && CommonHelper::demoUrl()) {
            $this->includeTemplate('restore-system/top-header.php');
        } ?>

        <div class="top-bar no-print">
            <div class="container">
                <div class="top-bar__inner">
                    <div class="top-bar__left">
                        <?php
                        $imgDataType = '';
                        $logoWidth = '';
                        $fileData = AttachedFile::getAttachment(AttachedFile::FILETYPE_FRONT_LOGO, 0, 0, $siteLangId, false);
                        $uploadedTime = AttachedFile::setTimeParam($fileData['afile_updated_at']);
                        if (AttachedFile::FILE_ATTACHMENT_TYPE_SVG == $fileData['afile_attachment_type']) {
                            $siteLogo = UrlHelper::getStaticImageUrl($fileData['afile_physical_path']) . $uploadedTime;
                            $imgDataType = 'data-type="svg"';
                            $logoWidth = 'width="120"';
                        } else {
                            $aspectRatioArr = AttachedFile::getRatioTypeArray($siteLangId);
                            $siteLogo = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('Image', 'siteLogo', array($siteLangId), CONF_WEBROOT_FRONT_URL) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        }
                        ?>
                        <div class="logo" <?php echo $imgDataType; ?>>
                            <a href="<?php echo UrlHelper::generateUrl('', '', [], CONF_WEBROOT_FRONTEND); ?>">
                                <img <?php if (AttachedFile::FILE_ATTACHMENT_TYPE_OTHER == $fileData['afile_attachment_type'] && $fileData['afile_aspect_ratio'] > 0) { ?>
                                    data-ratio="<?php echo $aspectRatioArr[$fileData['afile_aspect_ratio']]; ?>"
                                    <?php } ?> src="<?php echo $siteLogo; ?>"
                                    alt="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                                    title="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                                    <?php echo $logoWidth; ?> />
                            </a>
                        </div>
                        <?php
                        $diplayGeoLocation = ($controllerName != 'Cart') ? true : false;
                        if ($controllerName == 'Cart' && !isset($_COOKIE['_ykGeoLat'])) {
                            $diplayGeoLocation = true;
                        }

                        if (FatApp::getConfig('CONF_ENABLE_GEO_LOCATION', FatUtility::VAR_INT, 0) && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, '')) && $diplayGeoLocation) { ?>
                        <div class="geo-location">
                            <div class="geo-location_inner">
                                <div class="dropdown">
                                    <?php
                                        $geoAddress = '';
                                        if ((!isset($_COOKIE['_ykGeoLat']) || !isset($_COOKIE['_ykGeoLng']) || !isset($_COOKIE['_ykGeoCountryCode'])) && FatApp::getConfig('CONF_DEFAULT_GEO_LOCATION', FatUtility::VAR_INT, 0)) {
                                            $geoAddress = FatApp::getConfig('CONF_GEO_DEFAULT_ADDR', FatUtility::VAR_STRING, '');
                                            if (empty($address)) {
                                                $address = FatApp::getConfig('CONF_GEO_DEFAULT_ZIPCODE', FatUtility::VAR_INT, 0) . '-' . FatApp::getConfig('CONF_GEO_DEFAULT_STATE', FatUtility::VAR_STRING, '');
                                            }
                                        }
                                        if (empty($geoAddress)) {
                                            $geoAddress = Labels::getLabel("LBL_Location", $siteLangId);
                                        }
                                        $geoAddress =  isset($_COOKIE["_ykGeoAddress"]) ? $_COOKIE["_ykGeoAddress"] : $geoAddress;
                                        ?>
                                    <button class="button-geo-location geo-location_trigger" type="button"
                                        onclick="setGeoLocation()">

                                        <svg class="svg" width="18" height="18">
                                            <use
                                                xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#gps">
                                            </use>
                                        </svg>

                                        <div class="geo-location-selected">
                                            <?php echo $geoAddress; ?>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php }
                        $this->includeTemplate('_partial/footer-part/headerSearchFormArea.php', ['openSerachForm' => true]);
                        ?>
                    </div>
                    <div class="top-bar__right">
                        <ul class="quick-nav">

                            <?php if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0) && 0 < FatApp::getConfig('CONF_GLOBAL_RFQ_MODULE', FatUtility::VAR_INT, 0) && (User::isBuyer(true) || !UserAuthentication::isUserLogged())) { ?>
                            <li class="quick-nav-item item-mobile">
                                <button class="quick-nav-link btn-rfq" type="button" onclick="requestForQuoteFn(0);">
                                    <svg class="svg" width="16" height="16" aria-hidden="true">
                                        <use
                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#rfq">
                                        </use>
                                    </svg>
                                    <span class="txt">
                                        <?php echo Labels::getLabel('LBL_REQUEST_FOR_QUOTE', $siteLangId); ?></span>
                                </button>
                            </li>
                            <?php } ?>

                            <li class="quick-nav-item item-desktop wishListJs">
                                <button class="quick-nav-link button-store" type="button" aria-label="Add To Wishlist">
                                    <svg class="svg" width="20" height="20" aria-hidden="true">
                                        <use
                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#wishlist">
                                        </use>
                                    </svg>
                                    <span
                                        class="txt"><?php echo FatApp::getConfig('CONF_ADD_FAVORITES_TO_WISHLIST', FatUtility::VAR_INT, 1) ? Labels::getLabel('NAV_WISHLIST', $siteLangId) : Labels::getLabel('LBL_FAVORITES', $siteLangId); ?></span>
                                </button>
                            </li>
                            <?php $this->includeTemplate('_partial/headerUserArea.php', ['layoutType' => applicationConstants::SCREEN_DESKTOP]); ?>
                            <li class="quick-nav-item item-mobile">
                                <button class="quick-nav-link btn-mega-search toggle--search" role="button"
                                    data-bs-backdrop="true" data-bs-toggle="offcanvas" data-bs-target="#mega-nav-search"
                                    aria-label="search">
                                    <svg class="svg" width="20" height="20" aria-hidden="true">
                                        <use
                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#magnifying">
                                        </use>
                                    </svg>
                                </button>
                            </li>

                            <?php if ($controllerName != 'Cart' && (User::isBuyer(true) || (!UserAuthentication::isUserLogged()))) { ?>
                            <li class="quick-nav-item" id="cartSummaryJs">
                                <button class="quick-nav-link button-cart" type="button" data-bs-toggle="offcanvas"
                                    data-bs-target="#sideCartJs" aria-label="Cart">
                                    <svg class="svg" width="20" height="20" aria-hidden="true">
                                        <use
                                            xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-header.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#cart">
                                        </use>
                                    </svg>
                                    <span class="cart-qty">
                                        <?php
                                            $cartObj = new Cart();
                                            $qty = (Cart::CART_MAX_DISPLAY_QTY < $cartObj->countProducts()) ? Cart::CART_MAX_DISPLAY_QTY . '+' : $cartObj->countProducts();
                                            $qty = FatUtility::int($qty) - (isset($_SESSION['offer_checkout']) ? 1 : 0);
                                            echo (0 > $qty ? 0 : $qty);
                                            ?>
                                    </span>
                                    <span class="txt">
                                        <?php echo Labels::getLabel("LBL_Cart", $siteLangId); ?>
                                    </span>
                                </button>
                            </li>
                            <?php }

                            if (FatApp::getConfig("CONF_ENABLE_ENGAGESPOT_PUSH_NOTIFICATION", FatUtility::VAR_STRING, '') && UserAuthentication::getLoggedUserId(true) > 0) {
                            ?>
                            <li class="quick-nav-item">
                                <div class="btn-engagespot" id="engagespotUI"></div>
                            </li>
                            <?php } ?>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- static -->
        <div class="middle-bar no-print">
            <div class="container"><form name="frmSiteSearch" method="post" id="frm-main-search" class=" open-search-form" autocomplete="off" onsubmit="submitSiteSearch(this, 12); return(false);" role="Search">            <div class="dropdown productTypeDropdown">
                <button id="" class="btn btn-select dropdown-toggle productvalueJs" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    All products                </button>
                <ul class="dropdown-menu dropdown-menu-anim dropdown-menu-browse">
                    <li class="dropdown-menu-item">
                        <button class=" dropdown-menu-link productTypeJS active" type="button" data-value="0">
                            <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                <path d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z"></path>
                            </svg>
                            All products
                        </button>
                    </li>
                                            <li class="dropdown-menu-item">
                            <button class="dropdown-menu-link productTypeJS" type="button" data-value="1">
                                <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                    <path d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z"></path>
                                </svg>
                                Physical                            </button>
                        </li>
                                            <li class="dropdown-menu-item">
                            <button class="dropdown-menu-link productTypeJS" type="button" data-value="2">
                                <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                    <path d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z"></path>
                                </svg>
                                Digital                            </button>
                        </li>
                                            <li class="dropdown-menu-item">
                            <button class="dropdown-menu-link productTypeJS" type="button" data-value="3">
                                <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                    <path d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z"></path>
                                </svg>
                                Service                            </button>
                        </li>
                                            <li class="dropdown-menu-item">
                            <button class="dropdown-menu-link productTypeJS" type="button" data-value="4">
                                <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                    <path d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z"></path>
                                </svg>
                                Classified                            </button>
                        </li>
                                    </ul>
            </div>
            <input placeholder="I am looking for..." id="header_search_keyword" aria-label="Search" class="open-search-input search--keyword search--keyword--js" data-field-caption="I am looking for..." data-fatreq="{&quot;required&quot;:false}" type="search" name="keyword" value="">        <button type="submit" class="open-search-btn" aria-label="Search">
            <svg class="svg" width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                </path>
            </svg></button>
        <input id="searched_category" data-field-caption="" data-fatreq="{&quot;required&quot;:false}" type="hidden" name="category" value="">        </form></div>
        </div>
<!-- /static -->

        <div class="main-bar no-print">
            <div class="container">
                <div class="main-bar__inner">
                    <?php $this->includeTemplate('_partial/headerNavigation.php', ['layoutType' => applicationConstants::SCREEN_DESKTOP]); ?>
                    <div class="main-bar-end">
                        <?php
                        if (CommonHelper::demoUrl()) { ?>
                        <a class="btn btn-secondary btn-cta-outline"
                            href="https://www.yo-kart.com/contact-us.html?demo-cta" rel="noopener" target="_blank"
                            title="Connect with Yo!Kart team to build a Multivendor Marketplace">Start Your
                            Marketplace</a>
                        <?php } ?>

                        <?php if ($layoutType == applicationConstants::SCREEN_DESKTOP) {
                            if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0) && 0 < FatApp::getConfig('CONF_GLOBAL_RFQ_MODULE', FatUtility::VAR_INT, 0) && (User::isBuyer(true) || !UserAuthentication::isUserLogged())) { ?>

                        <button class="btn btn-brand btn-rfq-sm" type="button" onclick="requestForQuoteFn(0);">
                            <?php echo Labels::getLabel('LBL_REQUEST_FOR_QUOTE', $siteLangId); ?>
                        </button>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </header>