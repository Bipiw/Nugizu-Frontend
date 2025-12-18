<main id="main" class="main detail-page">
    <section class="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="breadcrumb">
                        <?php $this->includeTemplate('_partial/custom/header-breadcrumb.php'); ?>
                    </div>
                    <div class="detail-first-fold">
                        <?php include('product-detail-gallery.php'); ?>
                        <?php include('product-description.php'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section" data-section="detail">
        <div class="container">
            <?php include('prod-desc-nav-detail.php'); ?>
        </div>
    </section>
    <div class="divider"></div>
    <section class="section" data-section="service-map">
        <div class="container">
            <header class="section-head">
                <div class="section-heading">
                    <h2><?php echo Labels::getLabel('LBL_Where_you_will_be', $siteLangId); ?></h2>
                </div>
            </header>
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    if ($product['product_type'] == Product::PRODUCT_TYPE_SERVICE && !empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) { ?>
                    <div class="service-map">
                        <div class="service-map-body" id="map" style="height: 600px;"></div>
                    </div>
                    <script>
                    var lat =
                        <?php echo $product['selprod_has_location'] ? $product['selprod_lat'] : $shop['shop_lat']; ?>;
                    var lng =
                        <?php echo $product['selprod_has_location'] ? $product['selprod_lng'] : $shop['shop_lng']; ?>;
                    $.getScript(
                        "https://maps.googleapis.com/maps/api/js?key=<?= FatApp::getConfig('CONF_GOOGLEMAP_API_KEY'); ?>&libraries=places",
                        function() {
                            initProductMap(lat, lng);
                        });
                    </script>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <div class="relatedProductsSectionJs"></div>
    <div class="recommendedProductsSectionJs"></div>
    <?php if (FatApp::getConfig("CONF_ALLOW_REVIEWS", FatUtility::VAR_INT, 0) && (!empty($reviews) || $canSubmitFeedback)) {
        echo $frmReviewSearch->getFormHtml();
        $product_id = $product['product_id'];
        include(CONF_THEME_PATH . '_partial/product-reviews.php');
    } ?>
    <!-- Banners -->
    <?php include('banners.php'); ?>
    <!-- Banners -->
    <div class="recentlyViewedProductsSectionJs"></div>
</main>