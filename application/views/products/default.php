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
    <section class="section" data-section="section">
        <div class="container">
            <?php include('prod-desc-nav-detail.php'); ?>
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