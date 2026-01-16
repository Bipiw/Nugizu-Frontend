<?php
$brandsCheckedArr = (isset($brandsCheckedArr) && !empty($brandsCheckedArr)) ? $brandsCheckedArr : array();

$charArr = array();
$firstCharacter = '';
$brandHtml = '';
$mySelection = array();
$count = 0;
$rangeArr = [];

foreach ($brandsArr as $brand) {
    if (in_array($brand['brand_id'], $brandsCheckedArr)) {
        $mySelection[$brand['brand_id']] = $brand;
        continue;
    }

    $str = mb_substr(strtolower($brand['brand_name']), 0, 1);
    if (is_numeric($str)) {
        $str = '0-9';
    }

    // Start a new group whenever the first letter changes
    if ($str != $firstCharacter) {
        if ($firstCharacter != '') {
            $brandHtml .= '</ul></li>'; // close previous group
        }
        $brandHtml .= '<li><ul class="filter-directory_indices_inner">';
        $brandHtml .= '<li class="filter-directory_list_title ' . $str . '" data-item="' . $str . '" id="' . $str . '">' . strtoupper($str) . '</li>';
        $firstCharacter = $str;
    }

    $charArr[$str] = $rangeArr[] = strtoupper($str);
    $brandHtml .= '<li class="brandList-js b-' . $str . '" data-caption="' . $str . '">
        <label class="checkbox brand">
            <input name="brands" value="' . $brand['brand_id'] . '" data-id="brand_' . $brand['brand_id'] . '" data-title="' . $brand['brand_name'] . '" type="checkbox">
            <span class="lb-txt">' . $brand['brand_name'] . '</span>
        </label>
    </li>';
}

// Close last open group
if ($firstCharacter != '') {
    $brandHtml .= '</ul></li>';
}
?>

<div class="modal-header">
    <h5 class="modal-title"><?php echo Labels::getLabel('LBL_All_brands', $siteLangId); ?></h5>
</div>
<div class="modal-body">
    <div class="filter-directory">
        <div class="filter-directory_bar">
            <input type="text" placeholder="<?php echo Labels::getLabel('LBL_SEARCH_BRAND'); ?>" class="form-control filter-directory_search_input omni-search" onKeyup="autoKeywordSearch(this.value)">
            <ul class="filter-directory_indices bfilter-js">
                <?php
                $rangeArr = array_unique($rangeArr);
                foreach ($rangeArr as $char) {
                    $disabled = '';
                    if (!in_array($char, $charArr)) {
                        $disabled = 'class="filter-directory_disabled"';
                    }
                ?>
                    <li data-item="<?php echo $char; ?>" <?php echo $disabled; ?>><a href="#<?php echo $char; ?>"><?php echo $char; ?></a>
                    <?php } ?>
            </ul>
        </div>
        <div>
            <ul class="filter-directory_list">
                <?php foreach ($mySelection as $brand) { ?>
                    <li>
                        <label class="checkbox brand">
                            <input name="brands" value="<?php echo $brand['brand_id']; ?>" data-id="brand_<?php echo $brand['brand_id']; ?>" type="checkbox" checked="true" data-title="<?php echo $brand['brand_name']; ?>">
                            <span class="lb-txt"><?php echo $brand['brand_name']; ?></span>
                        </label>
                    </li>
                <?php } ?>
                <?php echo $brandHtml; ?>
            </ul>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.filter-directory_indices a', function(e) {
        e.preventDefault(); // prevent page jump

        var targetId = $(this).attr('href').substring(1); // e.g. "A"
        var $targetEl = $('#' + targetId);

        if ($targetEl.length) {
            var $modalBody = $('.modal-body');

            var modalHeight = $modalBody.height();
            var targetTop = $targetEl.position().top;
            var targetHeight = $targetEl.outerHeight();

            // Scroll so the target is centered in the modal
            var scrollTo = targetTop + $modalBody.scrollTop() - (modalHeight / 2) + (targetHeight / 2);

            $modalBody.animate({
                scrollTop: scrollTo
            }, 400); // smooth scroll
        }
    });
</script>