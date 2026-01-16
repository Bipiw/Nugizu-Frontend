<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$nextPage = $page + 1;
if ($nextPage <= $pageCount) { ?>
	<a class="loadmore text--uppercase btn btn-outline-gray" id="loadMoreBtn" href="javascript:void(0)"
		onClick="goToLoadMoreReviews(<?php echo $nextPage; ?>);"><?php echo Labels::getLabel('LBL_Load_More', $siteLangId); ?></a>
	<?php
}
?>