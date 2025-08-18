<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<main id="main" class="main">
    <?php $this->includeTemplate('_partial/page-head-section.php', ['headLabel' => ($collection['collection_name'] ?? '')]); ?>
    <section class="section" data-section="section">
        <div class="container">
            <div id="listing"></div>
            <div id="loadMoreBtnDiv"></div>
        </div>
    </section>
</main>
<?php echo $searchForm->getFormHtml();