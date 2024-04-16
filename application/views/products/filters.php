<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$catCodeArr = array();

if (isset($prodcat_code)) {
    $currentCategoryCode = substr($prodcat_code, 0, -1);
    $catCodeArr = explode("_", $currentCategoryCode);
    array_walk($catCodeArr, function (&$n) {
        $n = FatUtility::int($n);
    });
}
?>
<?php if ($shopCatFilters) {
    $searchFrm->setFormTagAttribute('onSubmit', 'searchProducts(this); return(false);');
    $keywordFld = $searchFrm->getField('keyword');
    $keywordFld->addFieldTagAttribute('placeholder', Labels::getLabel('LBL_PRODUCT_SEARCH', $siteLangId)); ?>
    <div class="product-search">
        <?php
        $searchFrm->addFormTagAttribute('class', 'form');
        $searchFrm->setFormTagAttribute('id', 'filterSearchForm');
        echo $searchFrm->getFormTag();
        $fld = $searchFrm->getField('keyword');
        $fld->overrideFldType('search');
        $fld->addFieldTagAttribute("class", "form-control omni-search filterSearchJs");
        echo $searchFrm->getFieldHTML('keyword');
        echo $searchFrm->getFieldHTML('shop_id');
        echo $searchFrm->getFieldHTML('join_price');
        echo '</form>';
        echo $searchFrm->getExternalJS(); ?>
    </div>
<?php
} ?>

<div class="" id="filters_body--js">
    <div class="sidebar-widget resetFilterSectionJs" style="display: none;">
        <div class="selected-filters-head">
            <h5>
                <?php echo Labels::getLabel('LBL_Filtered_by_:', $siteLangId); ?>
            </h5>
            <button class="link-underline link-underline-black" type="button" id="resetAllJs" onClick="resetListingFilter()" style="display:none;">
                <?php echo Labels::getLabel('LBL_Clear_All', $siteLangId); ?>
            </button>
        </div>
        <div class="selected-filters selectedFiltersJs"></div>
    </div>
    <?php if (isset($categoriesArr) && $categoriesArr) {
    ?>
        <div class="sidebar-widget">
            <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#category" aria-expanded="true">
                <?php echo Labels::getLabel('LBL_Categories', $siteLangId); ?>
            </div>
            <div class="sidebar-widget-body collapse show" id="category">
                <?php if (!$shopCatFilters) { ?>
                    <ul class="grouping grouping-level sidebarNavLinksJs">
                        <?php
                        foreach ($categoriesArr as $link) {
                            $href = UrlHelper::generateUrl('category', 'view', array($link['prodcat_id']));
                            $OrgnavUrl = UrlHelper::generateUrl('category', 'view', array($link['prodcat_id']), '', false);
                            if (0 < count($link['children'])) {
                                $href = '#';
                            }
                            $selectorClass = 'filters';
                            require CONF_THEME_PATH . '_partial/navigation/mobile-nav-item-cat.php';
                        }
                        ?>
                    </ul>
                <?php } else { ?>
                    <div class="scrollbar-filters scroll scroll-y" id="scrollbar-filters">
                        <ul class="list-options list-options-brand">
                            <?php
                            $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                            foreach ($categoriesArr as $cat) {
                                $catName = $cat['prodcat_name'];
                                $productCatCode = explode("_", $cat['prodcat_code']);
                                $productCatName = '';
                                $seprator = '';
                                foreach ($productCatCode as $code) {
                                    $code = FatUtility::int($code);
                                    if ($code) {
                                        if (isset($categoriesArr[$code]['prodcat_name'])) {
                                            $productCatName .= $seprator . $categoriesArr[$code]['prodcat_name'];
                                            $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                                        }
                                    }
                                } ?>
                                <li class="list-options-item">
                                    <label class="checkbox brand" id="prodcat_<?php echo $cat['prodcat_id']; ?>">
                                        <input name="category" value="<?php echo $cat['prodcat_id']; ?>" type="checkbox" data-title="<?php echo $catName; ?>" <?php echo (in_array($cat['prodcat_id'], $prodcatArr)) ? "checked" : ""; ?>>
                                        <?php echo $productCatName; ?>
                                    </label>
                                </li>
                            <?php
                            } ?>
                        </ul>

                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
    <?php if (isset($priceArr) && $priceArr) { ?>
        <div class="sidebar-widget">
            <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#price" aria-expanded="true">
                <?php echo Labels::getLabel('LBL_Price', $siteLangId) . ' (' . (CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft()) . ')'; ?>
            </div>
            <div class="sidebar-widget-body collapse show" id="price">
                <div class="filter-content toggle-target">
                    <div class="prices" id="perform_price">
                        <div class="rangeSlider"></div>
                    </div>
                    <div class="clear"></div>
                    <div class="price-input">
                        <?php $symbol = CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft(); ?>

                        <div class="price-input-box">
                            <span class="price-input-symbol">
                                <?php echo $symbol; ?>
                            </span>
                            <input class="price-input-filter" value="<?php echo floor($priceArr['minPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMinValue; ?>" name="priceFilterMinValue" type="text" id="priceFilterMinValue">
                        </div>
                        <span class="dash"></span>
                        <div class="price-input-box">
                            <span class="price-input-symbol">
                                <?php echo $symbol; ?>
                            </span>
                            <input class="price-input-filter" value="<?php echo ceil($priceArr['maxPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMaxValue; ?>" name="priceFilterMaxValue" type="text" id="priceFilterMaxValue">

                        </div>

                    </div>

                </div>
            </div>
        </div>
    <?php
    } ?>
    <?php if (isset($brandsArr) && count($brandsArr) > 1) {
        $brandsCheckedArr = (isset($brandsCheckedArr) && !empty($brandsCheckedArr)) ? $brandsCheckedArr : array(); ?>
        <div class="sidebar-widget">
            <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#brand" aria-expanded="true">
                <?php echo Labels::getLabel('LBL_Brand', $siteLangId); ?>
            </div>
            <div class="sidebar-widget-body collapse show" id="brand">
                <div class="scrollbar-filters scroll scroll-y" id="scrollbar-filters">
                    <ul class="list-options list-options-brand brandFilter-js">
                        <?php foreach ($brandsArr as $brand) {
                            if ($brand['brand_id'] == null) {
                                continue;
                            } ?>
                            <li class="list-options-item">
                                <label class="checkbox brand" id="brand_<?php echo $brand['brand_id']; ?>"><input name="brands" data-id="brand_<?php echo $brand['brand_id']; ?>" value="<?php echo $brand['brand_id']; ?>" data-title="<?php echo $brand['brand_name']; ?>" type="checkbox" <?php if (in_array($brand['brand_id'], $brandsCheckedArr)) {
                                                                                                                                                                                                                                                                                                    echo "checked='true'";
                                                                                                                                                                                                                                                                                                } ?>><span class="lb-txt"><?php echo $brand['brand_name']; ?>
                                    </span> </label>
                            </li>
                        <?php
                        } ?>
                    </ul>
                </div>
            </div>
            <?php if (count($brandsArr) >= 10) { ?>
                <div class="sidebar-widget-foot">
                    <div class="view-all">
                        <button type="button" onClick="brandFilters()" class="link-underline">
                            <?php echo Labels::getLabel('LBL_View_More', $siteLangId); ?>
                        </button>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php
    } ?>



    <?php
    $optionIds = array();
    $optionValueCheckedArr = (isset($optionValueCheckedArr) && !empty($optionValueCheckedArr)) ? $optionValueCheckedArr : array();

    if (isset($options) && $options) { ?>
        <?php function sortByOrder($a, $b)
        {
            return $a['option_id'] - $b['option_id'];
        }

        usort($options, 'sortByOrder');
        $optionName = '';
        $liData = '';

        foreach ($options as $optionRow) {
            if ($optionName != $optionRow['option_name']) {
                if ($optionName != '') {
                    echo "</div></ul></div> </div>";
                }
                $optionName = ($optionRow['option_name']) ? $optionRow['option_name'] : $optionRow['option_identifier']; ?>

                <div class="sidebar-widget">
                    <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#option<?php echo $optionRow['option_id']; ?>" aria-expanded="true">
                        <?php echo ($optionRow['option_name']) ? $optionRow['option_name'] : $optionRow['option_identifier']; ?>
                    </div>
                    <div class="sidebar-widget-body collapse show" id="option<?php echo $optionRow['option_id']; ?>">
                        <div class="scrollbar-filters scroll scroll-y">
                            <ul class="list-options list-options-color">
                            <?php
                        }
                        $optionValueId = $optionRow['option_id'] . '_' . $optionRow['optionvalue_id'];
                        //$liData.= "<li>".$optionRow['optionvalue_name']."</li>";
                            ?>
                            <li class="list-options-item">
                                <label class="checkbox list-options-color-checkbox optionvalue" id="optionvalue_<?php echo $optionRow['optionvalue_id']; ?>">
                                    <input class="color-checkbox" name="optionvalues" value="<?php echo $optionValueId; ?>" type="checkbox" <?php if (in_array($optionRow['optionvalue_id'], $optionValueCheckedArr)) {
                                                                                                                                                echo "checked='true'";
                                                                                                                                            } ?>>
                                    <?php if ($optionRow['option_is_color'] == 1) { ?>
                                        <span class="color-dot" style="background-color: <?php echo $optionRow['optionvalue_color_code']; ?>;">
                                        </span>

                                    <?php } ?>
                                    <?php echo ($optionRow['optionvalue_name']) ? $optionRow['optionvalue_name'] : $optionRow['optionvalue_identifier']; ?>
                                </label>
                            </li>

                    <?php
                }
                echo "</div></ul></div> </div>";
            } ?>

                    <?php if (isset($shopTypesArr) && count($shopTypesArr) > 1) {
                        $shopTypesCheckedArr = (isset($shopTypesCheckedArr) && !empty($shopTypesCheckedArr)) ? $shopTypesCheckedArr : array(); ?>

                        <div class="sidebar-widget">
                            <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#shop_type" aria-expanded="true">
                                <?php echo Labels::getLabel('LBL_SHOP_TYPE', $siteLangId); ?>
                            </div>
                            <div class="sidebar-widget-body collapse show" id="shop_type">
                                <ul class="list-options list-options-condition">
                                    <?php foreach ($shopTypesArr as $condition) {
                                        if (empty($condition)) {
                                            continue;
                                        } ?>
                                        <li class="list-options-item">
                                            <label class="checkbox condition" id="stype_<?php echo $condition['shop_type']; ?>">
                                                <input value="<?php echo $condition['shop_type']; ?>" data-id="condition_<?php echo $condition['shop_type']; ?>" name="stype" type="checkbox" <?php if (in_array($condition['shop_type'], $shopTypesCheckedArr)) {
                                                                                                                                                                                                    echo "checked='true'";
                                                                                                                                                                                                } ?>>
                                                <?php echo Shop::getTypes($siteLangId)[$condition['shop_type']]; ?>
                                            </label>
                                        </li>
                                    <?php
                                    } ?>
                                </ul>
                            </div>
                        </div>

                    <?php
                    } ?>


                    <?php if (isset($conditionsArr) && count($conditionsArr) > 1) {
                        $conditionsCheckedArr = (isset($conditionsCheckedArr) && !empty($conditionsCheckedArr)) ? $conditionsCheckedArr : array(); ?>

                        <div class="sidebar-widget">
                            <div class="sidebar-widget-head" data-bs-toggle="collapse" data-bs-target="#condition" aria-expanded="true">
                                <?php echo Labels::getLabel('LBL_Condition', $siteLangId); ?>
                            </div>
                            <div class="sidebar-widget-body collapse show" id="condition">
                                <ul class="list-options list-options-condition">
                                    <?php foreach ($conditionsArr as $condition) {
                                        if (empty($condition) || $condition['selprod_condition'] == 0) {
                                            continue;
                                        } ?>
                                        <li class="list-options-item">
                                            <label class="checkbox condition" id="condition_<?php echo $condition['selprod_condition']; ?>">
                                                <input value="<?php echo $condition['selprod_condition']; ?>" data-id="condition_<?php echo $condition['selprod_condition']; ?>" name="conditions" type="checkbox" <?php if (in_array($condition['selprod_condition'], $conditionsCheckedArr)) {
                                                                                                                                                                                                                        echo "checked='true'";
                                                                                                                                                                                                                    } ?>>
                                                <?php echo Product::getConditionArr($siteLangId)[$condition['selprod_condition']]; ?>
                                            </label>
                                        </li>
                                    <?php
                                    } ?>
                                </ul>
                            </div>
                        </div>

                    <?php
                    } ?>



                    <?php
                    if (isset($availabilityArr) && count($availabilityArr) > 1) {
                        $availability = isset($availability) ? $availability : 0; ?>

                        <div class="sidebar-widget">
                            <div class="sidebar-widget__head  collapsed" data-bs-toggle="collapse" data-bs-target="#availability" aria-expanded="true">
                                <?php echo Labels::getLabel('LBL_Availability', $siteLangId); ?>
                            </div>
                            <div class="sidebar-widget-body collapse show" id="availability">
                                <div class="toggle-target">
                                    <ul class="list-options list-options-availability">
                                        <li class="list-options-item">
                                            <label class="checkbox availability" id="availability_1"><input name="out_of_stock" value="1" type="checkbox" <?php if ($availability == 1) {
                                                                                                                                                                echo "checked='true'";
                                                                                                                                                            } ?>><?php echo Labels::getLabel('LBL_Exclude_out_of_stock', $siteLangId); ?>
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php
                    } ?>

                        </div>

                        <script>
                            var catCodeArr = <?php echo json_encode($catCodeArr); ?>;
                            $.each(catCodeArr, function(key, value) {
                                if ($("ul li a[data-id='" + value + "']").parent().find('span')) {
                                    $("ul li a[data-id='" + value + "']").parent().find('span:first').addClass(
                                        'is-active');
                                    $("ul li a[data-id='" + value + "']").parent().find('ul:first').css('display',
                                        'block');
                                }

                            });

                            $("document").ready(function() {
                                var min = 0;
                                var max = 0;
                                <?php if (isset($priceArr) && $priceArr) { ?>
                                    var $from = $('input[name="priceFilterMinValue"]');
                                    var $to = $('input[name="priceFilterMaxValue"]');
                                    var range,
                                        min = Math.floor(<?php echo $filterDefaultMinValue; ?>),
                                        max = Math.ceil(<?php echo $filterDefaultMaxValue; ?>),
                                        from,
                                        to;

                                    const len = 4;
                                    var step = (max - min) / (len - 1);
                                    var steps = Array(len).fill().map((_, idx) => min + (idx * step));
                                    $('.rangeSlider').each(function() {
                                        var rangeSlider = $(this).get(0);
                                        noUiSlider.create(rangeSlider, {
                                            start: [$from.val(), $to.val()],
                                            step: Math.floor(step / len),
                                            range: {
                                                'min': [min],
                                                'max': [max]
                                            },
                                            connect: true,
                                            tooltips: true,
                                            direction: '<?php echo CommonHelper::getLayoutDirection(); ?>',
                                            pips: {
                                                mode: 'values',
                                                values: steps,
                                                density: 4
                                            }
                                        });

                                        rangeSlider.noUiSlider.on('change', function(values, handle) {
                                            var value = values[handle];
                                            /* handle return 0,1(min hanle and max handle) in RTL it return opposite */
                                            if (handle) {
                                                to = value;
                                            } else {
                                                from = value;
                                            }
                                            updateValues();
                                            addPricefilter(true);
                                        });

                                        var updateRange = function() {
                                            rangeSlider.noUiSlider.set([from, to]);
                                            updateValues();
                                        };

                                        $from.on("change", function() {
                                            from = $(this).prop("value");
                                            if (!$.isNumeric(from)) {
                                                from = 0;
                                            }
                                            if (from < min) {
                                                from = min;
                                            }
                                            if (from >= max) {
                                                from = (max - 1);
                                            }
                                            updateRange();
                                        });

                                        $to.on("change", function() {
                                            to = $(this).prop("value");
                                            if (!$.isNumeric(to)) {
                                                to = 0;
                                            }
                                            if (to > max) {
                                                to = max;
                                            }
                                            if (to < min) {
                                                to = min;
                                            }
                                            updateRange();
                                        });

                                        var updateValues = function() {
                                            $from.prop("value", from);
                                            $to.prop("value", to);
                                        };
                                    });

                                <?php } ?>

                                /* left side filters expand-collapse functionality [ */
                                $('.span--expand').bind('click', function() {
                                    $(this).parent('li.level').toggleClass('is-active');
                                    $(this).toggleClass('is-active');
                                    $(this).next('ul').toggle("");
                                });
                                $('.span--expand').click();
                                /* ] */

                                updatePriceFilter(<?php echo floor($priceArr['minPrice']); ?>,
                                    <?php echo ceil($priceArr['maxPrice']); ?>);
                            });

                            $("#accordian li span.acc-trigger").on('click', function() {
                                var link = $(this);
                                var closest_ul = link.siblings("ul");

                                if (link.hasClass("is-active")) {
                                    closest_ul.slideUp();
                                    link.removeClass("is-active");
                                } else {
                                    closest_ul.slideDown();
                                    link.addClass("is-active");
                                }
                            });
                            $('.dropdown-menu').on('click', function(e) {
                                e.stopPropagation();
                            });
                        </script>