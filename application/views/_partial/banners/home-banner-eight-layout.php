<?php
defined('SYSTEM_INIT') or die('Invalid Usage');

$bCount = 0;
$posterCount = 0;
$maxPosters = 2;
$itemsPerPoster = 7;
?>

<section class="section" data-section="banner" style="background-color:<?php echo $collection['collection_background_color'] ?>; color: <?php echo $collection['collection_heading_color'] ?>;">
    <div class="container">
    <?php if (1 == $collection['collection_show_heading']) { ?>
            <header class="section-head section-head-center">
                <div class="section-heading">
                    <h2><?php echo $collection['collection_name'] ?></h2>
                </div>
            </header>
        <?php } ?>
        <div class="poster-layout-6">
            <?php foreach ($bannerLayout1['banners'] as $val) {

                $desktopUrl = $desktopWebpUrl = '';
                $tabletUrl = $tabletWebpUrl = '';
                $mobileUrl = $mobileWebpUrl = '';

                if (!AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId)) {
                    continue;
                } else {
                    $slideArr = AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId);
                    foreach ($slideArr as $slideScreen) {
                        $uploadedTime = AttachedFile::setTimeParam($slideScreen['afile_updated_at']);
                        switch ($slideScreen['afile_screen']) {
                            case applicationConstants::SCREEN_MOBILE:
                                $mobileUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_MOBILE, ImageDimension::VIEW_MOBILE)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.jpg'
                                );
                                $mobileWebpUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_MOBILE, 'webp' . ImageDimension::VIEW_MOBILE)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.webp'
                                );
                                break;
                            case applicationConstants::SCREEN_IPAD:
                                $tabletUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_IPAD, ImageDimension::VIEW_TABLET)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.jpg'
                                );
                                $tabletWebpUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_IPAD, 'webp' . ImageDimension::VIEW_TABLET)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.webp'
                                );
                                break;
                            case applicationConstants::SCREEN_DESKTOP:
                                $desktopUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_DESKTOP, ImageDimension::VIEW_DESKTOP)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.jpg'
                                );
                                $desktopWebpUrl = UrlHelper::getCachedUrl(
                                    UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_DESKTOP, 'webp' . ImageDimension::VIEW_DESKTOP)) . $uploadedTime,
                                    CONF_IMG_CACHE_TIME,
                                    '.webp'
                                );
                                break;
                        }
                    }
                }
                if ($desktopUrl == '') {
                    $desktopUrl = UrlHelper::getCachedUrl(
                        UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_DESKTOP, ImageDimension::VIEW_DESKTOP)) . $uploadedTime,
                        CONF_IMG_CACHE_TIME,
                        '.jpg'
                    );
                    $desktopWebpUrl = UrlHelper::getCachedUrl(
                        UrlHelper::generateFileUrl('Image', 'Banner', array($val['banner_id'], Collections::TYPE_BANNER_LAYOUT8, $siteLangId, applicationConstants::SCREEN_DESKTOP, 'webp' . ImageDimension::VIEW_DESKTOP)) . $uploadedTime,
                        CONF_IMG_CACHE_TIME,
                        '.webp'
                    );
                }
                if ($val['banner_record_id'] > 0 && $val['banner_type'] == Banner::TYPE_PPC) {
                    Promotion::updateImpressionData($val['banner_record_id']);
                }
                if ($bCount % $itemsPerPoster == 0) {
                    echo '<div class="poster-row">';
                    $posterCount++;
                }
            ?>
                <div class="poster">
                    <a target="<?php echo $val['banner_target']; ?>"
                        href="<?php echo UrlHelper::generateUrl('Banner', 'track', array($val['banner_id'])); ?>"
                        aria-label="<?php echo $val['banner_title']; ?>">
                        <?php
                        $bannerDimension = ImageDimension::getBannerData('', Collections::TYPE_BANNER_LAYOUT8);
                        $pictureAttr = [
                            'webpImageUrl' => [
                                ImageDimension::VIEW_MOBILE => $mobileWebpUrl,
                                ImageDimension::VIEW_TABLET => $tabletWebpUrl,
                                ImageDimension::VIEW_DESKTOP => $desktopWebpUrl
                            ],
                            'jpgImageUrl' => [
                                ImageDimension::VIEW_MOBILE => $mobileUrl,
                                ImageDimension::VIEW_TABLET => $tabletUrl,
                                ImageDimension::VIEW_DESKTOP => $desktopUrl
                            ],
                            'imageUrl' => $desktopUrl,
                            'alt' => !empty($val['banner_title']) ? $val['banner_title'] : $val['promotion_name'],
                            'siteLangId' => $siteLangId,
                        ];
                        $this->includeTemplate('_partial/picture-tag.php', $pictureAttr);
                        ?>
                    </a>
                </div>
            <?php
                $bCount++;
                if ($bCount % $itemsPerPoster == 0) {
                    echo '</div>';
                }
            }
            if ($bCount % $itemsPerPoster != 0) {
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>