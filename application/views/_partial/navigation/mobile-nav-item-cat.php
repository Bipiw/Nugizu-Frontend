<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$selectorClass = $selectorClass ?? '';
$isMegaMenuEnabled = $isMegaMenuEnabled ?? 0;
$isMegaMenuclass = $isMegaMenuEnabled == 0 ? 'cat-filter-noicn' : '';
$href = UrlHelper::generateUrl('category', 'view', array($link['prodcat_id']));
$childHtml = '';
if (0 < count($link['children'])) {
    $childHtml = $this->includeTemplate('_partial/navigation/mobile-nav-item-cat-level.php', ['prodcatId' => $link['prodcat_id'], 'level' => 2, 'children' => $link['children'], 'selectorClass' => $selectorClass], false, true);
}
$caption = $link['prodcat_name'];
$imageDimensions = ImageDimension::getData(ImageDimension::TYPE_CATEGORY_ICON, ImageDimension::VIEW_MINI);
$uploadedTime = AttachedFile::setTimeParam();
?>

<li class="grouping-item groupingItemJs">
    <span class="grouping-section groupingSectionJs <?php echo $isMegaMenuclass; ?>">
        <?php
        if ($isMegaMenuEnabled == Navigations::LAYOUT_MEGA_MENU) {

            echo '<span class="cat-sidebar-icn"><img class="cat-sidebar-img" data-aspect-ratio = "' . $imageDimensions[ImageDimension::VIEW_MINI]['aspectRatio'] . '" title="' . $link['prodcat_name'] . '" alt="' . $link['prodcat_name'] . '" src="' . UrlHelper::getCachedUrl(UrlHelper::generateFileUrl('category', 'icon', array($link['prodcat_id'], $siteLangId, ImageDimension::VIEW_MINI), CONF_WEBROOT_FRONT_URL) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg') . '"></span>';
        } ?>

        <a class="grouping-title level-1 groupingLinkJs" href="<?php echo $href; ?>" title="<?php echo $caption; ?>">
            <?php echo $caption; ?></a>
        <?php if (0 < count($link['children'])) { ?>
            <button class="grouping-arrow dropdown-toggle-custom collapseBtnJs collapsed" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#<?php echo $selectorClass; ?>navCatItem-<?php echo $link['prodcat_id']; ?>"
                aria-expanded="false"
                aria-controls="<?php echo $selectorClass; ?>navCatItem-<?php echo $link['prodcat_id']; ?>">
                <?php if (0 < count($link['children'])) { ?>
                    <i class="grouping-arrow-icon dropdown-toggle-custom-arrow"></i>
                <?php } ?>
            </button>
        <?php } ?>
    </span>
    <?php if (0 < count($link['children'])) { ?>
        <div class="collapse collapseJs" id="<?php echo $selectorClass; ?>navCatItem-<?php echo $link['prodcat_id']; ?>"
            aria-labelledby="" data-bs-parent="#sidebarNavLinks">
            <?php echo $childHtml; ?>
        </div>
    <?php } ?>
</li>