$(function () {
    $(".cancel").on("click", function () {
        $(this).closest(".addon--js").toggleClass("cancelled--js ");
        $(this).toggleClass("remove-add-on");
    });

    $(".be-first").on("click", function () {
        $("html, body").animate(
            { scrollTop: $("#itemRatings").offset().top - 130 },
            "slow"
        );
        fcom.scrollToTop($("#itemRatings"));
    });

    $(".itemthumb").on("click", function () {
        var mainSrc = $(this).find("img").attr("main-src");
        $(".item__main").find("img").attr("src", mainSrc);
    });

    $(".link_li").on("click", function (event) {
        event.preventDefault();

        var target_offset = $(".product--specifications").offset();
        var target_top = target_offset.top - 100;
        $("html, body").animate({ scrollTop: target_top }, 1000);
    });

    $(".link--write").on("click", function () {
        $("html, body").animate(
            { scrollTop: $("#itemRatings").offset().top - 130 },
            "slow"
        );
        fcom.scrollToTop($("#itemRatings"));
    });

    /* bannerAdds(); */
    reviews(document.frmReviewSearch);

    $(document).on("click", ".btnAddToCart--js", function (event) {
        event.preventDefault();
        var data = $("#frmBuyProduct").serialize();
        var selprod_id = $(this).attr("data-id");
        var quantity = $(this).attr("data-min-qty");
        var cartHasProducts = $(this).data("cartHasProduct");
        if (0 < cartHasProducts && !confirm(langLbl.overwriteCartItems)) {
            return false;
        }
        data = "selprod_id=" + selprod_id + "&quantity=" + quantity;
        ykevents.addToCart();
        fcom.updateWithAjax(fcom.makeUrl("cart", "add"), data, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            if (ans["redirect"]) {
                location = ans["redirect"];
                return false;
            }
            $("span.cartQuantity").html(ans.total);
            cart.loadCartSummary();
        });
        return false;
    });
});

$(window).on("load", function () {
    /* Product Gallery */
    $("#detail .main-img-slider").slick({
        rtl: "rtl" == langLbl.layoutDirection ? true : false,
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: false,
        arrows: true,
        fade: true,
        autoplay: true,
        autoplaySpeed: 4000,
        speed: 300,
        lazyLoad: "ondemand",
        asNavFor: ".thumb-nav",
        prevArrow: '<button class="btn btn-prev"><span></span> </button>',
        nextArrow: '<button class="btn btn-next"><span></span> </button>',
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    dots: true,
                },
            },
            {
                breakpoint: 600,
                settings: {
                    dots: true,
                },
            },
            {
                breakpoint: 480,
                settings: {
                    dots: true,
                },
            },
        ],
    });

    /* Thumbnail/alternates slider for product page */
    $(".thumb-nav").slick({
        rtl: "rtl" == langLbl.layoutDirection ? true : false,
        slidesToShow: 4,
        slidesToScroll: 1,
        infinite: false,
        centerMode: true,
        centerPadding: "0px",
        asNavFor: ".main-img-slider",
        dots: false,
        arrows: false,
        draggable: false,
        speed: 200,
        focusOnSelect: true,
        vertical: true,
        verticalSwiping: true,
        prevArrow: '<button class="btn btn-prev"><span></span> </button>',
        nextArrow: '<button class="btn btn-next"><span></span> </button>',
        responsive: [
            {
                breakpoint: 1600,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                },
            },
            {
                breakpoint: 1024,
                settings: {
                    slidesToScroll: 1,
                    settings: "unslick",
                },
            },
            {
                breakpoint: 600,
                settings: {
                    settings: "unslick",
                },
            },
            {
                breakpoint: 480,
                settings: {
                    settings: "unslick",
                },
            },
        ],
    });

    /* keeps thumbnails active when changing main image, via mouse/touch drag/swipe */
    $(".main-img-slider").on(
        "afterChange",
        function (_event, _slick, currentSlide, _nextSlide) {
            /* remove all active class */
            $(".thumb-nav .slick-slide").removeClass("slick-current");
            /* set active class for current slide */
            $(".thumb-nav .slick-slide:not(.slick-cloned)")
                .eq(currentSlide)
                .addClass("slick-current");
        }
    );
    /* Product Gallery */
});

function moreSellerRows(selprodCode, sellerId) {
    fcom.ajax(
        fcom.makeUrl("Products", "moreSellersRows", [selprodCode, sellerId]),
        "",
        function (res) {
            $(".moreSellerRows--js").append(res);
        }
    );
}

function getSortedReviews(elm) {
    if ($(elm).length) {
        var sortBy = $(elm).data("sort");
        if (sortBy) {
            document.frmReviewSearch.orderBy.value = $(elm).data("sort");
            $(elm).parent().siblings().removeClass("is-active");
            $(elm).parent().addClass("is-active");
        }
    }
    $(".sortByTxtJs").text($(elm).text());
    $(".sortByEleJs").removeClass("active");
    $(elm).addClass("active");
    reviews(document.frmReviewSearch);
}

function reviewAbuse(reviewId) {
    if (reviewId) {
        $.facebox(function () {
            fcom.ajax(
                fcom.makeUrl("Reviews", "reviewAbuse", [reviewId]),
                "",
                function (t) {
                    $.facebox(t);
                }
            );
        });
    }
}

function setupReviewAbuse(frm) {
    if (!$(frm).validate()) return;
    var data = fcom.frmData(frm);
    fcom.updateWithAjax(
        fcom.makeUrl("Reviews", "setupReviewAbuse"),
        data,
        function (_t) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $(document).trigger("close.facebox");
        }
    );
    return false;
}

(function () {
    var setProdWeightage = false;
    var timeSpendOnProd = false;
    bannerAdds = function () {
        fcom.ajax(fcom.makeUrl("Banner", "products"), "", function (res) {
            $("#productBanners").html(res);
        });
    };

    setProductWeightage = function (code) {
        var data = "selprod_code=" + code;
        if (setProdWeightage == true && timeSpendOnProd == true) {
            return;
        }
        if (setProdWeightage == true) {
            timeSpendOnProd = true;
            data += "&timeSpend=true";
        }
        setProdWeightage = true;
        fcom.ajax(
            fcom.makeUrl("Products", "logWeightage"),
            data,
            function (_res) { }
        );
    };

    /* reviews section[ */
    var dv = "#itemRatings .reviewListJs";
    var currPage = 1;

    reviews = function (frm, append) {
        if (typeof append == undefined || append == null) {
            append = 0;
        }

        var data = fcom.frmData(frm);
        if (append == 1) {
            $(dv).prepend(fcom.getLoader());
        } else {
            $(dv).html(fcom.getLoader());
        }
        data += "&productView=1";
        fcom.updateWithAjax(
            fcom.makeUrl("Reviews", "searchForProduct"),
            data,
            function (ans) {
                fcom.closeProcessing();
                fcom.removeLoader();
                if (ans.totalRecords) {
                    $("#reviews-pagination-strip--js").show();
                }
                if (append == 1) {
                    $(dv).find(".loader-yk").remove();
                    $(dv).find('form[name="frmSearchReviewsPaging"]').remove();
                    $(dv).append(ans.html);
                    $("#reviewEndIndex").html(
                        Number($("#reviewEndIndex").html()) +
                        ans.recordsToDisplay
                    );
                } else {
                    $(dv).html(ans.html);
                    $("#reviewStartIndex").html(ans.startRecord);
                    $("#reviewEndIndex").html(ans.recordsToDisplay);
                }
                $("#reviewsTotal").html(ans.totalRecords);
                $("#loadMoreReviewsBtnDiv").html(ans.loadMoreBtnHtml);
            },
            "",
            false
        );
    };

    let lastIndex = 0;
    let pageNumber = 1;
    reviewsWithImages = function (selprodId, page = 1) {
        riDv = "#itemRatings .reviewImagesListJs";
        data = "productView=1&selprod_id=" + selprodId + "&page=" + page;
        $(riDv).prepend(fcom.getLoader());
        fcom.updateWithAjax(
            fcom.makeUrl("Reviews", "getReviewsImages"),
            data,
            function (ans) {
                fcom.closeProcessing();
                fcom.removeLoader();
                $(".revsMoreImagesJs").remove();
                if ("" == ans.html && 1 < page) {
                    lastIndex = 0;
                    return;
                }

                if ("" == ans.html) {
                    $(".reviewsWithImagesSectionJs").remove();
                } else {
                    $(".reviewsImageblockJs").show();
                    $(".reviewsWithImagesSectionJs").fadeIn();
                    $(riDv).append(ans.html);
                    pageNumber = ans.page;
                    /* 
                $.fancybox.close();
                let selector = riDv + " [data-fancybox]";
                $(selector).fancybox({
                    afterShow: function (instance, current) {
                        if (current.index === instance.group.length - 1) {
                            if (ans.total_records > instance.group.length) {
                                lastIndex = current.index;
                                fancyboxInstance = instance;
                                reviewsWithImages(selprodId, page + 1);
                            }
                        }
                    },
                    afterClose: function () {
                        if (1 < pageNumber && 0 < lastIndex) {
                            // $.fancybox.open($(selector), {}, (lastIndex + 1));
                            $(selector + ':eq(' + (lastIndex + 1) + ')').click();
                            lastIndex = 0;
                        }
                    }
                }); */
                }
            },
            "",
            false
        );
    };

    goToLoadMoreReviews = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        currPage = page;
        var frm = document.frmSearchReviewsPaging;
        $(frm.page).val(page);
        reviews(frm, 1);
    };

    displaySlots = function (shopId, prodType, code) {
        fcom.displayProcessing();
        var slotId = $(".js-slot-id" + code).val();
        var data =
            "shopId=" +
            shopId +
            "&slotId=" +
            slotId +
            "&code=" +
            code +
            "&prodType=" +
            prodType;
        fcom.ajax(
            fcom.makeUrl("Products", "getAvailabilitySlots"),
            data,
            function (rsp) {
                $.ykmsg.close();
                $.ykmodal(rsp, true, "modal-lg");
            }
        );
    };

    loadProductSlots = function (selprod_id = 0) {
        if (0 == selprod_id) {
            selprod_id = mainSelprodId;
        }
        if (mainSelprodId != selprod_id) {
            return;
        }
        fcom.displayProcessing();
        fcom.ajax(
            fcom.makeUrl("Products", "getSelectedSlots", [selprod_id]),
            "",
            function (rsp) {
                $("#serviceSlotsJs").html(rsp);
                if ($("#serviceSlotsJs div.slotsDateJs").length === 0) {
                    $("#serviceSlotsJs").remove();
                }
            }
        );
    };

    contactSeller = function (shopId, selprod_id) {
        if (
            typeof selprod_id == undefined ||
            selprod_id == null ||
            selprod_id < 1
        ) {
            return false;
        }
        if (typeof shopId == undefined || shopId == null || shopId < 1) {
            return false;
        }
        if (isUserLogged() == 0) {
            loginPopUpBox(true);
            return false;
        }
        fcom.displayProcessing();
        fcom.ajax(
            fcom.makeUrl("Shops", "sendMessage", [shopId, selprod_id, true]),
            "",
            function (t) {
                $.ykmodal(t, true, "modal-lg");
                $.ykmsg.close();
                fcom.removeLoader();
                $(".modal-header").addClass("d-none");
            }
        );
    };

    var runningAjaxReq = false;
    setUpSendMessage = function (frm) {
        if (!$(frm).validate()) return;
        if (runningAjaxReq == true) {
            console.log(langLbl.requestProcessing);
            return;
        }
        runningAjaxReq = true;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(
            fcom.makeUrl("Shops", "setUpSendMessage"),
            data,
            function (t) {
                fcom.closeProcessing();
                fcom.removeLoader();
                runningAjaxReq = false;
                if (t.status) {
                    document.frmSendMessage.reset();
                }
                $.ykmodal.close();
            }
        );
        return false;
    };

    /*] */

    markReviewHelpful = function (reviewId, isHelpful) {
        if (isUserLogged() == 0) {
            loginPopUpBox();
            return false;
        }
        isHelpful = isHelpful ? isHelpful : 0;
        var data = "reviewId=" + reviewId + "&isHelpful=" + isHelpful;
        fcom.updateWithAjax(
            fcom.makeUrl("Reviews", "markHelpful"),
            data,
            function (_ans) {
                fcom.closeProcessing();
                fcom.removeLoader();
                reviews(document.frmReviewSearch);
            }
        );
    };

    rateAndReviewProduct = function (product_id) {
        if (isUserLogged() == 0) {
            loginPopUpBox();
            return false;
        }
        /* var data = 'product_id=' + product_id; */
        window.location = fcom.makeUrl("Reviews", "write", [product_id]);
    };

    checkUserLoggedIn = function () {
        if (isUserLogged() == 0) {
            loginPopUpBox();
            return false;
        } else return true;
    };

    loadMoreImages = function (obj, e) {
        e.preventDefault();
        $(obj).removeAttr("onclick");
        $(obj).find(".moreMediaCountJs").remove();
        $(obj).siblings(".moreMediaJs").removeClass("d-none");
        return false;
    };
})();

/* jQuery(document).ready(function ($) {
    $('a[rel*=facebox]').facebox()
}); */

/* for sticky things*/
if ($(window).width() > 1050) {
    function sticky_relocate() {
        var window_top = $(window).scrollTop();
        var div_top = $(".fixed__panel").offset().top - 110;
        var sticky_left = $("#fixed__panel");
        if (
            window_top + sticky_left.height() >=
            $(".unique-heading").offset().top - 40
        ) {
            var to_reduce =
                window_top +
                sticky_left.height() -
                ($(".unique-heading").offset().top - 40);
            var set_stick_top = -40 - to_reduce;
            sticky_left.css("top", set_stick_top + "px");
        } else {
            sticky_left.css("top", "110px");
            if (window_top > div_top) {
                $("#fixed__panel").addClass("stick");
            } else {
                $("#fixed__panel").removeClass("stick");
            }
        }
    }
}

$(".gallery").modaal({
    type: "image",
});

function playVideo(videoPath, _type, filename) {
    fcom.updateFaceboxContent(function () {
        $.facebox.reveal(
            '<div class="modal-body"><div class="jwplayer--content"><div id="jwplayer-blk"></div></div></div>'
        );
        $("." + $.facebox.element + " .modal-header").prepend(
            "<h4>" + filename + "</h4>"
        );
        /* 
        ------following code can be used if need to set height/width of jw player and need to set the . Other wise we have the option to set the aspect ratio.

        var width = $('.jwplayer--content').width() || 0;
        var height = $('.jwplayer--content').height() || 0;

        if (1 > width) {
            width = $('#facebox').width();
        }
        if (1 > height) {
            height = $('#facebox').height();
        } */

        var type = type || "mp4";
        var jwplayerInst = jwplayer("jwplayer-blk")
            .setup({
                file: videoPath,
                type: type,
                /* width: width,
            height: height, */
                aspectratio: "16:9",
                events: {
                    onTime: function (object) {
                        if (object.position > object.duration - 1) {
                            this.pause();
                        }
                    },
                },
            })
            .play();
    });
}
function initMap(lat, lng) {

    lat = lat || 28.5835;
    lng = lng || 77.2190;

    const centerLocation = {
        lat: parseFloat(lat),
        lng: parseFloat(lng)
    };

    const map = new google.maps.Map(document.getElementById("map"), {
        center: centerLocation,
        zoom: 17,
        mapTypeControl: false, // Default + satellite toggle
        zoomControl: true,
        streetViewControl: true,
        fullscreenControl: true,
        mapId: "DEMO_MAP_ID"
    });

    if (Producttype == CLASSIFIED) {
        var svg = `
        <svg id="a" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 136.36"><defs><style>.j{fill:#fff;}</style></defs><g id="b"><path d="M86.67,83.95c-12.71,13.16-23.05,28.42-30.55,45.11l-1.94,4.55c-.46,1.07-1.31,1.92-2.38,2.38-2.31.99-4.98-.08-5.97-2.38l-.87-2.05c-7.9-17.68-18.71-33.9-31.98-47.99C4.05,73.79-.6,60.84.06,47.62,1.4,21.59,22.42.92,48.46.03c13.54-.48,26.69,4.61,36.36,14.09,19.5,18.9,20.32,49.92,1.85,69.83Z"/></g><circle class="j" cx="50" cy="49.76" r="41.96"/><g id="c"><g id="d"><path d="M70.25,60.99l-.71-1.24s-.11-.22-.18-.29l-14.06-25.02s-.14-.26-.21-.33l-.74-1.35c-.57-.98-1.76-1.33-2.74-.76s-1.33,1.76-.76,2.74l.11.22-27.48,28.44c-.62.64-.74,1.62-.28,2.39l2.51,4.49c.35.62,1.04,1.03,1.72,1.04.18,0,.29,0,.47-.07l7.26-1.61,1.45,2.55c1.06,1.86,2.78,3.19,4.84,3.75.69.19,1.37.27,2.06.28,1.38.02,2.76-.33,4.03-1.07,1.82-1.03,3.22-2.78,3.75-4.8.42-1.41.4-2.86.05-4.24l15.32-3.35.11.18c.35.66,1.04,1.03,1.72,1.04.33,0,.73-.1,1.02-.24.98-.57,1.29-1.76.76-2.74h-.04ZM47.37,69.32c-.27,1.01-.93,1.87-1.84,2.4-.91.5-2,.66-3.05.36-1.01-.27-1.87-.97-2.37-1.84l-.81-1.46,8.02-1.74c.24.73.23,1.56.04,2.28ZM47.93,62.74l-12.24,2.67-7.23,1.57-1.06-1.82,25.57-26.54,11.58,20.53-16.63,3.63v-.04Z"/></g><g id="e"><path d="M55.89,20.51l-.07,5.25c-.01,1.12-.93,2.02-2.05,2s-2.02-.93-2-2.05l.07-5.25c.01-1.16.93-2.02,2.05-2s2.02.89,2,2.05Z"/></g><g id="f"><path d="M81.09,46.25c-.01,1.12-.93,2.02-2.05,2l-5.29-.07c-1.12-.01-2.02-.93-2-2.05s.93-2.02,2.05-2l5.29.07c1.12.01,2.02.93,2,2.05Z"/></g><g id="g"><path d="M35.33,45.67c-.01,1.12-.93,2.02-2.05,2l-5.29-.07c-1.12-.01-2.02-.93-2-2.05s.93-2.02,2.05-2l5.29.07c1.12.01,2.02.93,2,2.05Z"/></g><g id="h"><path d="M40.81,32.92c-.4.36-.91.57-1.42.56-.54,0-1.05-.23-1.44-.6l-3.68-3.78c-.75-.77-.73-2.07.04-2.86.81-.75,2.11-.73,2.86.04l3.68,3.78c.75.77.77,2.07-.04,2.86Z"/></g><g id="i"><path d="M73.22,29.56l-3.78,3.68c-.37.36-.91.57-1.42.56s-1.05-.23-1.44-.6c-.75-.81-.73-2.11.04-2.86l3.78-3.68c.77-.75,2.07-.73,2.82.04.79.81.77,2.11-.04,2.86h.04Z"/></g></g></svg>`;
    }

    if (Producttype == SERVICE) {
        var svg = `
        <svg id="a" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 136.36"><defs><style>.c{fill:#fff;}</style></defs><g id="b"><path d="M86.67,83.95c-12.71,13.16-23.05,28.42-30.55,45.11l-1.94,4.55c-.46,1.07-1.31,1.92-2.38,2.38-2.31.99-4.98-.08-5.97-2.38l-.87-2.05c-7.9-17.68-18.71-33.9-31.98-47.99C4.05,73.79-.6,60.84.06,47.62,1.4,21.59,22.42.92,48.46.03c13.54-.48,26.69,4.61,36.36,14.09,19.5,18.9,20.32,49.92,1.85,69.83Z"/></g><circle class="c" cx="50" cy="49.76" r="41.96"/><path d="M76.19,28.69c-.17-.33-4.64-4.84-5.04-5.1-.89-.6-1.59-.3-2.42.23-1.03.7-6.16,6-6.66,7.02-.66,1.39-.5,2.88-.1,4.31l-17.89,17.86c-1.06-.93-2.65-3.28-4.31-2.52l-14.88,14.91-1.42,2.88v2.88c.46,2.78,2.42,4.87,5.3,5.07h2.65c.99-.43,2.02-.7,2.88-1.42l14.68-14.68c.73-1.13.3-1.72-.43-2.65-.5-.6-2.15-1.62-1.66-2.32l17.56-17.46c1.56.63,3.21.53,4.67-.23,1.13-.6,6-5.37,6.79-6.46.56-.83.86-1.26.33-2.25l-.07-.07ZM45.01,59.24l-13.15,13.12c-2.88,1.95-6.43-1.69-4.51-4.51l13.25-13.22c.2-.07.3.1.43.2.43.27,3.58,3.45,3.88,3.88.13.2.33.3.1.56v-.03ZM72.14,29.88c-.13.3-4.17,4.27-4.54,4.51-1.42.93-3.08-.33-2.52-1.86.17-.43,4.54-5,4.87-5.07.27-.03,2.42,1.95,2.19,2.42Z"/><path d="M23.47,33.43c1.42-2.39,3.18.07,5.17,0,2.39-.07,4.9-2.32,4.94-4.77,0-1.59-1.49-3.25-.8-4.57s2.35-.73,3.45-.43c4.08,1.13,7.12,5.2,7.12,9.44,0,.6-.5,2.12-.33,2.55.43,1.13,4.7,3.78,4.74,5.37.03,1.46-1.19,2.25-2.48,1.62-.4-.2-5.23-5-5.57-5.47-.8-1.26,0-1.82.1-2.98.27-2.62-.6-5-2.75-6.49-.07,5.3-3.78,9.21-9.14,9.14,1.59,2.12,3.61,3.02,6.3,2.75,1.13-.1,1.89-.8,3.08-.2.33.17,3.78,3.61,3.98,3.98.96,1.66-.7,3.35-2.58,2.15-.76-.5-2.32-2.52-2.78-2.72-.27-.1-2.19.33-2.95.3-3.84-.2-7.49-2.78-8.85-6.36l-.63-1.79v-1.56.03Z"/><path d="M67.61,76.2c-.63.07-2.02.07-2.65,0-4.14-.53-7.82-4.47-8.32-8.55-.13-1.06.27-3.41.13-3.88-.17-.66-2.85-2.52-3.28-3.55-.7-1.62.6-3.08,2.15-2.39.33.13,4.21,3.94,4.47,4.34.86,1.29,0,1.89-.17,3.15-.83,6.13,6.73,10.01,11.13,5.7s1.36-11.2-4.44-11.4c-1.49-.07-2.98,1.09-4.21.23-1.99-1.39-3.98-4.37-5.96-5.96-.7-1.72.86-3.31,2.42-2.19,1.06.76,4.14,4.57,4.9,4.8.6.17,2.82-.27,3.91-.17,11.36,1.16,11.7,18.52-.1,19.81v.03Z"/><path d="M64.62,67.99c-1.69-1.76.33-5.27,3.08-3.88,3.35,1.69-.4,6.73-3.08,3.88Z"/></svg>`;
    }

    const svgUrl = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);

    const markerWrapper = document.createElement("div");
    markerWrapper.style.width = "48px";
    markerWrapper.style.height = "48px";

    const img = document.createElement("img");
    img.src = svgUrl;
    img.style.width = "100%";
    img.style.height = "100%";
    img.style.display = "block";

    markerWrapper.appendChild(img);

    new google.maps.marker.AdvancedMarkerElement({
        map: map,
        position: centerLocation,
        content: markerWrapper,
        anchor: new google.maps.Point(24, 48)
    });

    return map;
}
