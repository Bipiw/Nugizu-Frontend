<?php defined('SYSTEM_INIT') or die('Invalid Usage');
$openSerachForm = $openSerachForm ?? false;
$headerSrchFrm->getFormTag();

$keywordFld = $headerSrchFrm->getField('keyword');
$keywordFld->overrideFldType('search');
$keywordFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_I_am_looking_for...', $siteLangId));

$keywordFld->setFieldTagAttribute('id', 'header_search_keyword');
$keywordFld->setFieldTagAttribute('aria-label', 'Search');

$selectFld = $headerSrchFrm->getField('category');
$selectFld->setFieldTagAttribute('id', 'searched_category');
?>

<?php if ($openSerachForm) {
    $headerSrchFrm->setFormTagAttribute('class', ' open-search-form');
    $headerSrchFrm->setFormTagAttribute('role', 'Search');
    $headerSrchFrm->setFormTagAttribute('id', 'frm-main-search');
    $keywordFld->setFieldTagAttribute('class', 'open-search-input search--keyword search--keyword--js');
    ?>
    <div class="open-search">
        <?php echo $headerSrchFrm->getFormTag();

        if (!empty($productTypes) && count($productTypes) > 1) {
            ?>
            <div class="dropdown productTypeDropdown">
                <button id="" class="btn btn-select dropdown-toggle productvalueJs" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <?php echo Labels::getLabel('LBL_ALL_PRODUCTS', $siteLangId) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-anim dropdown-menu-browse">
                    <li class="dropdown-menu-item">
                        <button class=" dropdown-menu-link productTypeJS active" type="button" data-value="0">
                            <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                <path
                                    d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z" />
                            </svg>
                            <?php echo Labels::getLabel('LBL_ALL_PRODUCTS', $siteLangId) ?>

                        </button>
                    </li>
                    <?php foreach ($productTypes as $key => $type) { ?>
                        <li class="dropdown-menu-item">
                            <button class="dropdown-menu-link productTypeJS" type="button"
                                data-value="<?php echo htmlspecialchars($key); ?>">
                                <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                    <path
                                        d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z" />
                                </svg>
                                <?php echo htmlspecialchars($type); ?>
                            </button>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <?php
        }
        echo $headerSrchFrm->getFieldHTML('keyword'); ?>
        <button type="submit" class="open-search-btn" aria-label="Search">
            <svg class="svg" width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="currentColor" aria-hidden="true">
                <path
                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                </path>
            </svg></button>
        <?php echo $headerSrchFrm->getFieldHTML('category'); ?>
        </form>
        <div id="search-suggestions-js" class="search-suggestions-js"> </div>
        <?php echo $headerSrchFrm->getExternalJS(); ?>
    </div>
<?php } else {
    $headerSrchFrm->setFormTagAttribute('class', ' mega-search-form');
    $keywordFld->setFieldTagAttribute('class', 'mega-search-input search--keyword search--keyword--js');
    ?>
    <div class="offcanvas offcanvas-top offcanvas-mega-search" tabindex="-1" id="mega-nav-search">
        <div class="mega-search">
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
                <a href="<?php echo UrlHelper::generateUrl(); ?>">
                    <img <?php if (AttachedFile::FILE_ATTACHMENT_TYPE_OTHER == $fileData['afile_attachment_type'] && $fileData['afile_aspect_ratio'] > 0) { ?>
                            data-ratio="<?php echo $aspectRatioArr[$fileData['afile_aspect_ratio']]; ?>" <?php } ?>
                        src="<?php echo $siteLogo; ?>"
                        alt="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                        title="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                        <?php echo $logoWidth; ?> />
                </a>
            </div>
            <div class="mega-search-inner">
                <?php echo $headerSrchFrm->getFormTag(); ?>
                <div class="mega-search-fieldset">
                    <?php if (!empty($productTypes) && count($productTypes) > 1) {
                        ?>
                        <div class="dropdown productTypeDropdown">
                            <button id="" class="btn btn-select dropdown-toggle productvalueJs" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo Labels::getLabel('LBL_ALL_PRODUCTS', $siteLangId) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-anim dropdown-menu-browse">
                                <li class="dropdown-menu-item">
                                    <button class=" dropdown-menu-link  productTypeJS active" type="button" data-value="0">
                                        <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                            <path
                                                d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z" />
                                        </svg>
                                        <?php echo Labels::getLabel('LBL_ALL_PRODUCTS', $siteLangId) ?>
                                    </button>
                                </li>
                                <?php foreach ($productTypes as $key => $type) { ?>
                                    <li class="dropdown-menu-item">
                                        <button class=" dropdown-menu-link productTypeJS" type="button"
                                            data-value="<?php echo htmlspecialchars($key); ?>">
                                            <svg class="svg" width="16" height="16" id="uuid-ca96c965-3f29-4003-bd95-f0a1f770eb74"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                                <path
                                                    d="M8,16c-.06,0-.11,0-.17-.01-.13-.03-.23-.07-.35-.13L.31,12.24c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.12.06-.22.11-.34.13-.06.01-.12.02-.18.02ZM8,12.26c-.06,0-.12,0-.17-.02-.13-.02-.23-.07-.35-.13L.31,8.5c-.28-.14-.39-.47-.25-.75.14-.28.47-.39.75-.25l7.19,3.62h.01s7.18-3.62,7.18-3.62c.27-.14.61-.03.75.25.14.28.03.61-.25.75l-7.18,3.61c-.11.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,11.16h0ZM8,8.51c-.06,0-.12,0-.17-.02-.13-.02-.22-.07-.34-.13L.31,4.76C.12,4.66,0,4.47,0,4.26s.12-.4.31-.5L7.48.15c.12-.06.22-.11.35-.13.11-.02.23-.02.35,0,.13.02.22.07.34.13l7.18,3.61c.19.09.31.29.31.5s-.12.4-.31.5l-7.18,3.61c-.12.06-.22.11-.35.13-.06.01-.11.02-.17.02ZM8.08,7.41h0ZM1.8,4.26l6.2,3.12h.01s6.18-3.12,6.18-3.12L8,1.14h-.01S1.8,4.26,1.8,4.26ZM7.93,1.1h0Z" />
                                            </svg> <?php echo htmlspecialchars($type); ?>
                                        </button>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                        <?php
                    }
                    echo $headerSrchFrm->getFieldHTML('keyword'); ?>
                    <button type="submit" class="mega-search-btn" aria-label="Click to search"><svg class="svg" width="18"
                            height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                            </path>
                        </svg></button>
                </div>
                <div id="search-suggestions-js"> </div>
                <?php echo $headerSrchFrm->getFieldHTML('category'); ?>
                </form>
                <?php echo $headerSrchFrm->getExternalJS(); ?>
            </div>
            <button type="button" class="btn btn-close text-reset btn-search-close" data-bs-dismiss="offcanvas"
                aria-label="Close">
            </button>
        </div>
    </div>
<?php } ?>
<input type="hidden" name="product_type" id="selectedProductType" value="0">