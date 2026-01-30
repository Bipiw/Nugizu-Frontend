function bindFeatherLight() {
    if (0 < $('.featherLightGalleryJs').length) {
        if ('undefined' == typeof $.fn.featherlightGallery) {
            fcom.displayErrorMessage('Please Include Feather Light JS Library Files.');
            return;
        }

        $('.featherLightGalleryJs').each(function () {
            $(this).find('[data-featherlight]').featherlightGallery({
                previousIcon: '«',
                nextIcon: '»',
                galleryFadeIn: 300,
                openSpeed: 300
            });
        });
    }
}

$(function () {
    if (/ip(hone|od)|ipad/i.test(navigator.userAgent)) {
        $("body").css("cursor", "pointer");
    }

    if ("undefined" == typeof $.cookie("adminSidebar")) {
        $("body").attr("data-sidebar-minimize", "on");
        $('.sidebarOpenerBtnJs').removeClass("active");
    }

    /* Bind Max Length validator. */
    bindMaxLengthValidator();

    if ('function' == typeof $.fn.popover) {
        $('[data-bs-toggle="popover"]').popover({
            html: true,
            content: function () {
                var content = $(this).attr("data-popover-html");
                if ('undefined' != typeof content) {
                    return $(content).html();
                }
                return $(this).attr("data-bs-content");
            },
        });
    }
    /* Bind bootstrap tooltip with ajax elements. */
    $('[data-bs-toggle="tooltip"]').tooltip({
        trigger: 'hover'
    }).on('click', function () {
        setTimeout(() => {
            $(this).tooltip('hide');
        }, 100);
    });

    /* Binding Feather Light gallery */
    bindFeatherLight();
    /* Binding Feather Light gallery */
});

(function () {
    window.onresize = function () {
    };

    $.extend(fcom, {
        processingCounter: 0,
        processingClass: 'processingJs',
        scrollToTop: function (obj) {
            if (typeof obj == undefined || obj == null) {
                $("html, body").animate(
                    {
                        scrollTop: $("html, body").offset().top - 100,
                    },
                    "slow"
                );
            } else {
                $("html, body").animate(
                    {
                        scrollTop: $(obj).offset().top - 100,
                    },
                    "slow"
                );
            }
        },

        resetEditorInstance: function () {
            if (typeof oUtil != "undefined") {
                var editors = oUtil.arrEditor;
                for (x in editors) {
                    eval("delete window." + editors[x]);
                }
                oUtil.arrEditor = [];
            }
        },

        resetEditorWidth: function (width = "100%") {
            if (typeof oUtil != "undefined") {
                oUtil.arrEditor.forEach(function (input) {
                    var oEdit1 = eval(input);
                    $("#idArea" + oEdit1.oName).attr("width", width);
                });
            }
        },

        setEditorLayout: function (lang_id) {
            var editors = oUtil.arrEditor;
            layout = langLbl["language" + lang_id];
            for (x in editors) {
                var oEdit1 = eval(editors[x]);
                if ($("#idArea" + oEdit1.oName).parents(".layout--rtl").length) {
                    $("#idContent" + editors[x])
                        .contents()
                        .find("body")
                        .css("direction", layout);
                    $("#idArea" + oEdit1.oName + ' td[dir="ltr"]').attr("dir", layout);
                }
            }
        },

        getLoader: function (addAsNew) {
            if (typeof addAsNew === 'undefined') {
                $(document.body).css({ cursor: "wait" });
                $(".loaderJs").remove();
            }
            return '<div class="table-processing loaderJs"><div class="spinner spinner--sm spinner--brand"></div></div>';
        },

        getModalBody: function () {
            return '<div class="modal fade" id="modalBoxJs"  data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalBoxJsLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-lg" role="document"><div class="modal-content"><div class="modal-header"><h6 class="modal-title"></h6><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><div class="table-processing loaderJs"><div class="spinner spinner--sm spinner--brand"></div></div></div><div class="modal-footer"></div></div></div></div>';
        },

        displayProcessing: function () {
            $.ykmsg.clear();
            fcom.processingCounter++;
            $.ykmsg.info(langLbl.processing, -1, fcom.processingClass + " " + fcom.processingClass + '-' + fcom.processingCounter);
        },

        closeProcessing: function (counter) {
            var cls = fcom.processingClass;
            if (typeof counter !== "undefined") {
                cls += '-' + counter
            }
            $("." + cls).remove();
            //$.ykmsg.close();
        },

        displaySuccessMessage: function (msg) {
            $.ykmsg.close();
            $.ykmsg.success(msg);
        },

        displayErrorMessage: function (msg) {
            $.ykmsg.close();
            $.ykmsg.error(msg);
        },

        removeLoader: function () {
            $(document.body).css({ cursor: "default" });
            $(".loaderJs").remove();
            $(".submitBtnJs").removeClass("loading");
        },

        getRowSpinner: function () {
            return '<div class="spinner spinner--v2 spinner--sm spinner--brand"></div>';
        },
    });

    clearCache = function () {
        fcom.updateWithAjax(fcom.makeUrl("Home", "clear"), "", function (t) {
            fcom.displaySuccessMessage(t.msg);
            window.location.reload();
        });
    };

    resetQuickSearchResults = function () {
        var ul = '.quickMenujs';
        var li = ul + ' li.navItemJs';
        var searchResult = li + ' .navLinkJs';

        $(ul + " mark").contents().unwrap();
        $(li + ', ' + searchResult).show();
        $(ul + ' li.dropdownJs').show();
        $(ul + ' li.hasNestedChildJs').show();
        $('.noResultsFoundJs').hide();
    };

    quickMenuItemSearch = function (ele, event) {
        event.stopPropagation();
        var ul = '.quickMenujs';
        $(ul + " mark").contents().unwrap();
        var value = ele.val().toLowerCase();
        if (value.length < 1) {
            return;
        }
        var noResults = '.noResultsFoundJs';
        var li = ul + ' li.navItemJs';
        var searchResult = li + ' .navLinkJs';
        $(noResults + ', ' + searchResult).hide();
        $(li).each(function () {
            var liObj = this;
            $(liObj).hide();
            $(".navLinkJs", liObj).each(function () {
                var resultObj = $(this);
                var textEle = resultObj.find('.navTextJs');
                var orignalText = textEle.text();
                var text = orignalText.toLowerCase();
                var textPos = text.indexOf(value.toLowerCase());

                var parentTextEle = resultObj.closest('.dropdownJs').find('.menuTitleJs');
                var orignalParentText = parentTextEle.text();
                var parentText = orignalParentText.toLowerCase();
                var parentTextPos = parentText.indexOf(value.toLowerCase());

                var search = text.search(value);
                var parentSearch = parentText.search(value);
                if (-1 < search || -1 < parentSearch) {
                    resultObj.show();
                    $(liObj).show();

                    var endAt = value.length;
                    if (textPos >= 0) {
                        var filter_text = orignalText.substr(textPos, endAt);
                        var replaceWith = "<mark>" + filter_text + "</mark>";
                        textEle.html(orignalText.replace(filter_text, replaceWith));
                    }

                    if (parentTextPos >= 0) {
                        var filter_text = orignalParentText.substr(parentTextPos, endAt);
                        var replaceWith = "<mark>" + filter_text + "</mark>";
                        parentTextEle.html(orignalParentText.replace(filter_text, replaceWith));
                    }
                }
            });
        });

        $(ul + ' li.dropdownJs').each(function () {
            var liObj = this;
            $(liObj).show();
            if (1 > $('.navItemJs:visible', liObj).length) {
                $(liObj).hide();
            }
        });

        $(ul + ' li.hasNestedChildJs').each(function () {
            var liObj = this;
            $(liObj).show();
            if (1 > $('.navItemJs:visible', liObj).length) {
                $(liObj).hide();
            }
        });

        if (1 > $(li + ":visible").length) {
            $(noResults).show();
        }
    };

    isJson = function (str) {
        try {
            var json = JSON.parse(str);
        } catch (e) {
            return false;
        }
        return json;
    };

    getCountryStates = function (countryId, stateId, dv) {
        fcom.displayProcessing();
        fcom.ajax(
            fcom.makeUrl("Configurations", "getStates", [countryId, stateId]),
            "",
            function (res) {
                var json = JSON.parse(res);
                fcom.closeProcessing();
                $(dv).empty();
                $(dv).append(json.html);
            }
        );
    };

    getStatesByCountryCode = function (
        countryCode,
        stateCode,
        dv,
        idCol = "state_id"
    ) {
        fcom.displayProcessing();
        fcom.ajax(
            fcom.makeUrl("Configurations", "getStatesByCountryCode", [
                countryCode,
                stateCode,
                idCol,
            ]),
            "",
            function (res) {
                var json = JSON.parse(res);
                fcom.closeProcessing();
                $(dv).empty();
                $(dv).append(json.html).change();
            }
        );
    };

    sortObjectByKeys = function (o) {
        return Object.keys(o)
            .sort()
            .reduce((r, k) => ((r[k] = o[k]), r), {});
    };

    $(document).on("click", "#country-listbox li", function () {
        stylePhoneNumberFld('.phoneJs');
    });

    stylePhoneNumberFld = function (
        element = "input[name='user_phone']",
        destroy = false
    ) {
        var inputList = document.querySelectorAll(element);
        var country =
            "" == langLbl.defaultCountryCode ||
                "undefined" == typeof langLbl.defaultCountryCode
                ? "in"
                : langLbl.defaultCountryCode;
        inputList.forEach(function (input) {
            var form = input.closest("form");
            if (true == destroy) {
                if ('rtl' == langLbl.layoutDirection) {
                    $(input).removeAttr("style");
                }
                var clone = input.cloneNode(true);
                $(".iti").replaceWith(clone);
                $(".iti").css('display', 'block');
            } else {
                $(".iti").css('display', 'block');
                if ($(input).hasClass("hasFlag-js")) {
                    if ('rtl' == langLbl.layoutDirection) {
                        $(input).removeAttr("style");
                    }
                    return;
                }
                $(input).addClass("hasFlag-js");
                var elementName = $(input).attr("name") + "_dcode";
                var dialCodeElement = $('input[name="' + elementName + '"]');
                if (
                    0 < dialCodeElement.length &&
                    "" != dialCodeElement.val() &&
                    "undefined" != typeof dialCodeElement.val()
                ) {
                    var elementVal = dialCodeElement.val();
                    var countryCodePos = elementVal.indexOf("-");
                    if (0 < countryCodePos) {
                        country = elementVal.substring(
                            countryCodePos + 1,
                            elementVal.length
                        );
                    } else {
                        country = getCountryIso2CodeFromDialCode(parseInt(elementVal));
                    }
                }

                var iti = window.intlTelInput(input, {
                    separateDialCode: true,
                    initialCountry: country,
                });

                var dCode =
                    "+" +
                    iti.getSelectedCountryData().dialCode +
                    "-" +
                    iti.getSelectedCountryData().iso2;
                if (0 < dialCodeElement.length) {
                    if (
                        typeof iti.getSelectedCountryData().dialCode !== "undefined" &&
                        "" == dialCodeElement.val()
                    ) {
                        dialCodeElement.val(dCode);
                    }
                } else {
                    $("<input>")
                        .attr({
                            type: "hidden",
                            name: elementName,
                            value: dCode,
                        })
                        .insertAfter(input);
                }
                var paddingLeftValue = parseInt($(input, form).css('padding-left'));
                if (paddingLeftValue > 94) {
                    var codeLength = $('.iti__selected-dial-code').text().length;
                    var paddingVal = 74;
                    if (codeLength > 3) {
                        paddingVal = 94;
                    } else if (codeLength > 2) {
                        paddingVal = 87;
                    }
                    $(input, form).css('padding-left', paddingVal);
                }

                var paddingRightValue = parseInt($(input, form).css('padding-right'));
                if (paddingRightValue > 94) {
                    var codeLength = $('.iti__selected-dial-code').text().length;
                    var paddingVal = 72;
                    if (codeLength > 3) {
                        paddingVal = 94;
                    } else if (codeLength > 2) {
                        paddingVal = 87;
                    }
                    $(input, form).css('padding-right', paddingVal);
                }
                input.addEventListener("countrychange", function () {
                    if (typeof iti.getSelectedCountryData().dialCode !== "undefined") {
                        var dCode =
                            "+" +
                            iti.getSelectedCountryData().dialCode +
                            "-" +
                            iti.getSelectedCountryData().iso2;
                        if ($('input[name="' + elementName + '"]').length < 1) {
                            fcom.displayErrorMessage($(input).attr("name") + " " + langLbl.dialCodeFieldNotFound);
                            return;
                        }
                        $('input[name="' + elementName + '"]').val(dCode);
                    }
                });
            }
        });
        setTimeout(function () {
            var width = $('.iti--allow-dropdown').width();
            $('.iti__country-list').css('max-width', width);
        }, 200);
    };

    getCountryIso2CodeFromDialCode = function (dialCode) {
        var countriesData = window.intlTelInputGlobals.getCountryData();
        var countryData = countriesData.filter(function (country) {
            return country.dialCode == dialCode;
        });
        return countryData[0].iso2;
    }

    installJsColor = function () {
        if (0 < $(".jscolor").length) {
            $(".jscolor").each(function () {
                $(this).attr("data-jscolor", "{}");
            });
            jscolor.install();
        }
    };

    bindMaxLengthValidator = function () {
        $('[maxlength]').maxlength({
            alwaysShow: true,
            threshold: 10,
            warningClass: "badge badge-info",
            limitReachedClass: "badge badge-warning",
            placement: 'top',
            message: langLbl.maxLengthValidator
        });
    }
    /*
    $(document).ajaxStart(function () {
        Set loader height and width. 
        if (0 < $(".loaderJs").length) {
            $(".loaderJs").each(function () {
                if (0 < $(this).siblings('table:visible').length) {
                    var selector = $(this).siblings('table');
                } else {
                    var selector = $(this).parent();
                }
                var width = selector.outerWidth();
                var height = selector.outerHeight();

                $(this).css({ 'width': width, 'height': height });
            });
        }
    });
    */

    $(document).ajaxComplete(function () {
        setTimeout((function () {
            if ('undefined' != typeof $.fn.popover) {
                $('[data-bs-toggle="popover"]').popover();
            }
        }), 500);

        /* Bind bootstrap tooltip with ajax elements. */
        $('[data-bs-toggle="tooltip"]').tooltip({
            trigger: 'hover'
        }).on('click', function () {
            setTimeout(() => {
                $(this).tooltip('hide');
            }, 100);
        });

        /* Bind Scoll hand if table width is wider. */
        new ScrollHint(".js-scrollable");

        /* Bind colors with all color fields. */
        installJsColor();

        /* Bind Max Length validator. */
        bindMaxLengthValidator();

        /* Format Phone Number */
        setTimeout(() => {
            stylePhoneNumberFld('.phoneJs');
        }, 200);

        /* Disable Top Action button if no item selected. */
        if (typeof $(".selectItemJs:checked").val() === "undefined") {
            $(".toolbarBtnJs").addClass("btn-outline-gray disabled").removeClass("btn-outline-brand selected");
        }

        /* Binding Feather Light gallery */
        bindFeatherLight();
        /* Binding Feather Light gallery */

        let textArea = $('textarea');
        if (textArea.length > 0) {
            $.each(textArea, function (_key, item) {
                let id = $(item).attr('id');
                let editorEle = $('#idContentWordoEdit_' + id);
                if ('undefined' != id && item.style.display == 'none' && 0 < editorEle.length) {
                    editorEle.css('left', '0');
                }
            });
        }
    });
})();

function getAddressString() {
    addressStr = '';
    if ($('.addrLine1Js').length && '' != $('.addrLine1Js').val()) {
        addressStr = $('.addrLine1Js').val();
    }

    if ($('.addrLine2Js').length && '' != $('.addrLine2Js').val()) {
        addressStr += ', ' + $('.addrLine2Js').val();
    }

    if ($('.addrCityJs').length && '' != $('.addrCityJs').val()) {
        addressStr += ', ' + $('.addrCityJs').val();
    }

    if ($('.addrStateJs').length && '' != $('.addrStateJs').val()) {
        addressStr += ', ' + $(".addrStateJs option:selected").text();
    }

    if ($('.addrPostCodeJs').length && '' != $('.addrPostCodeJs').val()) {
        addressStr += ', ' + $('.addrPostCodeJs').val();
    }

    if ($('.addrCountryJs').length && '' != $('.addrCountryJs').val()) {
        addressStr += ', ' + $(".addrCountryJs option:selected").text();
    }
    return addressStr.replace(', ', '');
}

var map;
var marker;
var geocoder;
var infowindow;
var radiusCircle;
/* Initialize the map. */

function loadMap() {
    /* Not required. */
}

let autocompleteSessionToken = null;

async function initMap(lat = 40.72, lng = -73.96, elementId = "map") {
    var safeLat = parseFloat(lat) || 0;
    var safeLng = parseFloat(lng) || 0;

    var latlng = { lat: safeLat, lng: safeLng };
    var address = "";
    if (1 > $("#" + elementId).length) {
        return;
    }

    if (typeof google !== 'object' || typeof google.maps !== 'object') { return; }

    const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");
    map = new google.maps.Map(document.getElementById(elementId), {
        zoom: 12,
        center: latlng,
        mapId: "DEMO_MAP_ID"
    });
    geocoder = new google.maps.Geocoder();
    infowindow = new google.maps.InfoWindow();

    var sel = document.getElementById("geo_country_code");
    if (null != sel) {
        var country = sel.options[sel.selectedIndex].text;
        if (country != null || country != "") {
            address = country;
        }
    }

    var sel = document.getElementById("geo_state_code");
    if (null != sel) {
        var state = sel.options[sel.selectedIndex].text;
        if (state != null || state != "") {
            address = address + " " + state;
        }
    }

    var zip = document.getElementById("geo_postal_code");
    if (zip != null) {
        address = address + " " + zip.value;
    }

    marker = new AdvancedMarkerElement({
        map: map,
        position: latlng,
        gmpDraggable: true,
    });

    if (typeof $('#' + elementId).data('autocomplete') !== 'undefined') {
        let autoCompleteEle = $('#' + elementId).data('autocomplete');

        await customElements.whenDefined('gmp-place-autocomplete');

        const autocompleteElement = document.getElementById(autoCompleteEle);

        autocompleteElement.addEventListener("gmp-select", async ({ placePrediction }) => {
            const selectedPlace = placePrediction.toPlace();

            await selectedPlace.fetchFields({
                fields: ["location", "displayName"]
            });

            if (!selectedPlace.location) {
                console.error("No location data available for this selection.");
                return;
            }

            const newPos = {
                lat: selectedPlace.location.lat(),
                lng: selectedPlace.location.lng()
            };

            marker.position = new google.maps.LatLng(newPos.lat, newPos.lng);
            map.panTo(marker.position);
            marker.visible = true;

            $('#selprod_lat').val(newPos.lat);
            $('#selprod_lng').val(newPos.lng);

            geocoder.geocode({ location: marker.position }, (results, status) => {
                if (status === "OK") geocodeSetData(results);
            });
        });
    }

    let dragTimeout;

    google.maps.event.addListener(marker, 'dragend', function () {
        clearTimeout(dragTimeout);
        dragTimeout = setTimeout(() => {
            const currentPosition = marker.position;
            geocoder.geocode(
                { location: currentPosition },
                function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (typeof radiusCircle !== 'undefined' && radiusCircle) {
                            radiusCircle.setMap(null);
                        }
                        geocodeSetData(results);
                    }
                }
            );
        }, 500);
    });

    console.log('rreger');
    let radius = $('#' + elementId).data('radius');
    if ('undefined' != typeof radius && '' != radius) {
        google.maps.event.addListener(map, 'zoom_changed', function () {
            radiusCircle.setMap(null);
            radiusCircle = new google.maps.Circle({
                strokeColor: "#FF0000",
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: "#FF0000",
                fillOpacity: 0.35,
                map,
                center: marker.position,
                radius: radius,
            });
        });
    }

    if (0 == lat && 0 == lng && '' != getAddressString()) {
        geocodeAddress(geocoder, map, infowindow, { 'address': `${getAddressString()}` }, true);
    }

    if (null != document.getElementById('geo_postal_code')) {
        document
            .getElementById("geo_postal_code")
            .addEventListener("blur", function () {
                var sel = document.getElementById("geo_country_code");
                var country = sel.options[sel.selectedIndex].text;

                address = document.getElementById("geo_postal_code").value;
                address = country + " " + address;

                geocodeAddress(geocoder, map, infowindow, { address: address });
            });
    }

    if (null != document.getElementById('geo_state_code')) {
        document
            .getElementById("geo_state_code")
            .addEventListener("change", function () {
                var sel = document.getElementById("geo_country_code");
                var country = sel.options[sel.selectedIndex].text;

                var sel = document.getElementById("geo_state_code");
                var state = sel.options[sel.selectedIndex].text;

                address = country + " " + state;

                geocodeAddress(geocoder, map, infowindow, { address: address });
            });
    }

    if (null != document.getElementById('geo_country_code')) {
        document
            .getElementById("geo_country_code")
            .addEventListener("change", function () {
                var sel = document.getElementById("geo_country_code");
                var country = sel.options[sel.selectedIndex].text;

                geocodeAddress(geocoder, map, infowindow, { address: country });
            });
    }

    if ('undefined' == typeof $('#' + elementId).data('syncFormToMap') || 1 == $('#' + elementId).data('syncFormToMap')) {
        $(document).on('change', '.addrLine1Js, .addrLine2Js, .addrCityJs, .addrStateJs, .addrPostCodeJs, .addrCountryJs', function () {
            geocodeAddress(geocoder, map, infowindow, { 'address': `${getAddressString()}` });
        });
    }

    if ('undefined' != typeof radius && '' != radius && ('undefined' == typeof radiusCircle || '' == radiusCircle)) {
        radiusCircle = new google.maps.Circle({
            strokeColor: "#FF0000",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#FF0000",
            fillOpacity: 0.35,
            map,
            center: marker.position,
            radius: radius,
        });
    }
}

let geocodeTimeout;
function geocodeAddress(geocoder, resultsMap, _infowindow, address, setLatLngOnly = false, elementId = "map") {
    geocoder.geocode(address, function (results, status) {
        if (status === google.maps.GeocoderStatus.OK) {
            resultsMap.setCenter(results[0].geometry.location);

            if (marker) {
                marker.map = null; // Remove existing marker
            }

            marker = new google.maps.marker.AdvancedMarkerElement({
                map: resultsMap,
                position: results[0].geometry.location,
                gmpDraggable: true,
            });

            if (setLatLngOnly && document.getElementById("lat")) {
                document.getElementById('lat').value = marker.position.lat;
                document.getElementById('lng').value = marker.position.lng;
            }

            let radius = $('#' + elementId).data('radius');
            if ('undefined' != typeof radius && '' != radius) {
                google.maps.event.addListener(marker, "dragend", function () {
                    radiusCircle.setMap(null);
                });
            }

            google.maps.event.addListener(marker, 'dragend', function () {
                clearTimeout(geocodeTimeout);
                geocodeTimeout = setTimeout(() => {
                    const currentPosition = marker.position;
                    geocoder.geocode(
                        { location: currentPosition },
                        function (results, status) {
                            if (status == google.maps.GeocoderStatus.OK) {
                                geocodeSetData(results);
                            }
                        }
                    );
                }, 500);
            });

            console.log('rrergrgregegger');
            if ('undefined' != typeof radius && '' != radius) {
                radiusCircle = new google.maps.Circle({
                    strokeColor: "#FF0000",
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillColor: "#FF0000",
                    fillOpacity: 0.35,
                    map: resultsMap,
                    center: marker.position,
                    radius: radius,
                });
            }
        } else {
            fcom.displayErrorMessage(
                "Geocode was not successful for the following reason: " + status
            );
        }
    });
}

function bytesToSize(bytes) {
    var sizes = ["Bytes", "KB", "MB", "GB", "TB"];
    if (bytes == 0) return "0 Byte";
    var i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));
    return Math.round(bytes / Math.pow(1024, i), 2) + " " + sizes[i];
}

function geocodeSetData(results, elementId = 'map') {

    const currentPos = marker.position;

    document.getElementById("lat").value = currentPos.lat;
    document.getElementById("lng").value = currentPos.lng;

    let radius = $('#' + elementId).data('radius');
    if ('undefined' != typeof radius && '' != radius) {
        if (typeof radiusCircle !== 'undefined' && radiusCircle) {
            radiusCircle.setMap(null);
        }
        radiusCircle = new google.maps.Circle({
            strokeColor: "#FF0000",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#FF0000",
            fillOpacity: 0.35,
            map: map,
            center: currentPos,
            radius: radius,
        });
    }

    let syncLatLngOnly = $('#' + elementId).data('syncLatlngOnly');
    if (results[0] && ('undefined' == typeof syncLatLngOnly || 0 == syncLatLngOnly)) {
        infowindow.setContent(results[0].formatted_address);
        infowindow.open(map, marker);
        var address_components = results[0].address_components;
        var data = {};
        data["formatted_address"] = results[0].formatted_address;
        if (0 < address_components.length) {
            var addressComponents = address_components;
            for (var i = 0; i < addressComponents.length; i++) {
                var key = address_components[i].types[0];
                var value = address_components[i].long_name;
                if ("country" == key) {
                    data["country_code"] = address_components[i].short_name;
                    data["country"] = value;
                } else if ("administrative_area_level_1" == key) {
                    data["state_code"] = address_components[i].short_name;
                    data["state"] = value;
                } else if ("administrative_area_level_2" == key) {
                    data["city"] = value;
                } else if ("locality" == key) {
                    data["city"] = value;
                } else {
                    data[key] = value;
                }
            }
        }
        $("#geo_postal_code").val(data.postal_code);
        if (data.hasOwnProperty("city")) {
            $("#geo_city").val(data.city);
        } else {
            $("#geo_city").val(data.state);
        }

        $("#geo_country_code option").each(function () {
            if (this.text == data.country) {
                $("#geo_country_code").val(this.value);
                var state = 0;
                $("#geo_state_code option").each(function () {
                    if (this.value == data.state_code || this.text == data.state) {
                        return (state = this.value);
                    }
                });
                getStatesByCountryCode(
                    this.value,
                    state,
                    "#geo_state_code",
                    "state_code"
                );
                return false;
            }
        });

        if ($('.addrLine1Js').length) {
            var line1 = '';
            if ('undefined' != typeof data.plus_code) {
                line1 += data.plus_code + ', ';
            }
            if ('undefined' != typeof data.street_number) {
                line1 += data.street_number + ', ';
            }
            if ('undefined' != typeof data.route) {
                line1 += data.route + ', ';
            }
            if ('undefined' != typeof data.premise) {
                line1 += data.premise + ', ';
            }
            if ('undefined' != typeof data.subpremise) {
                line1 += data.subpremise + ', ';
            }
            if ('undefined' != typeof data.political) {
                line1 += data.political + ', ';
            }
            line1 = line1.replace(/, $/, '');
            $('.addrLine1Js').val(line1);
        }

        if ($('.addrLine2Js').length) {
            var line2 = '';
            if ('undefined' != typeof data.locality) {
                line2 += data.locality + ', ';
            }
            if ('undefined' != typeof data.neighborhood) {
                line2 += data.neighborhood + ', ';
            }
            if ('undefined' != typeof data.administrative_area_level_3) {
                line2 += data.administrative_area_level_3 + ', ';
            }
            line2 = line2.replace(/, $/, '');
            $('.addrLine2Js').val(line2);
        }

        if ($('.addrCityJs').length) {
            var city = data.city;
            if ('undefined' != typeof data.locality && 'undefined' == typeof city) {
                city = data.locality;
            }
            $('.addrCityJs').val(city);
        }

        if ($('.addrCountryJs').length) {
            $('.addrCountryJs option').each(function () {
                if (this.text.toLowerCase() == data.country.toLowerCase()) {
                    $('.addrCountryJs option:selected').removeAttr('selected');
                    $(this).attr('selected', 'selected');

                    if ($('.addrStateJs').length) {
                        $('.addrStateJs option:selected').removeAttr('selected');
                        var state = $('.addrStateJs').val() != '' ? $('.addrStateJs').val() : 0;
                        if (undefined != data.state_code) {
                            $('.addrStateJs option').each(function () {
                                if ($(this).val() == data.state_code || this.text == data.state || this.text == data.locality) {
                                    state = $(this).val();
                                    return false;
                                }
                            });
                        }
                        getStatesByCountryCode(data.country_code, state, '.addrStateJs', 'state_id');
                    }
                    return false;
                }
            });
        }

        if ($('.addrPostCodeJs').length) {
            $('.addrPostCodeJs').val(data.postal_code);
        }
    }
}

function displayGeoAddress(address) {
    if (marker && typeof marker === 'object') {
        marker.position = {
            lat: parseFloat(address.lat),
            lng: parseFloat(address.lng)
        };
        if (typeof map !== 'undefined' && map) {
            map.panTo(marker.position);
        }
    }
}

function loadGeoLocation(elementId = 'map') {
    if (!CONF_ENABLE_GEO_LOCATION) {
        return;
    }

    if (typeof navigator.geolocation == "undefined") {
        fcom.displayErrorMessage(langLbl.geoLocationNotSupported);
        return false;
    }

    navigator.geolocation.getCurrentPosition(
        function (position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;

            const currentPos = {
                lat: lat,
                lng: lng
            };

            let radius = $('#' + elementId).data('radius');
            if (typeof radius !== 'undefined' && radius !== '') {
                if (typeof radiusCircle !== 'undefined' && radiusCircle) {
                    radiusCircle.setMap(null);
                }

                radiusCircle = new google.maps.Circle({
                    strokeColor: "#FF0000",
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillColor: "#FF0000",
                    fillOpacity: 0.35,
                    map: map,
                    center: currentPos,
                    radius: Number(radius), // meters
                });
            }

            codeLatLng(lat, lng, displayGeoAddress);
        },
        function (error) {
            if (error.code === 1) {
                fcom.displayErrorMessage(error.message);
            }
        }
    );
}


function initialize() {
    if (typeof google == "undefined") {
        return;
    }

    if ('' != geocoder && 'undefined' != typeof geocoder) {
        return;
    }

    geocoder = new google.maps.Geocoder();
}

function codeLatLng(lat, lng, callback) {
    initialize();
    const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };
    geocoder.geocode({
        location: latlng,
    },
        function (results, status) {
            if (status == google.maps.GeocoderStatus.OK) {
                if (results[0]) {
                    const resLocation = results[0].geometry.location;
                    const latVal = (typeof resLocation.lat === 'function') ? resLocation.lat() : resLocation.lat;
                    const lngVal = (typeof resLocation.lng === 'function') ? resLocation.lng() : resLocation.lng;

                    let data = {
                        lat: latVal,
                        lng: lngVal,
                        formatted_address: results[0].formatted_address
                    };

                    const components = results[0].address_components;
                    for (let i = 0; i < components.length; i++) {
                        const type = components[i].types[0];
                        const longName = components[i].long_name;
                        const shortName = components[i].short_name;

                        if (type === "country") {
                            data.country = longName;
                            data.country_code = shortName;
                        } else if (type === "administrative_area_level_1") {
                            data.state = longName;
                            data.state_code = shortName;
                        } else if (type === "locality" || type === "administrative_area_level_2") {
                            data.city = longName;
                        } else if (type === "postal_code") {
                            data.postal_code = longName;
                        } else if (type === "political") {
                            data.address_line_1 = longName;
                        } else if (type === "sublocality") {
                            data.address_line_2 = longName;
                        }
                    }
                    callback(data);
                } else {
                    console.log("Geocoder No results found");
                }
            } else {
                console.log("Geocoder failed due to: " + status);
            }
        }
    );
}


/* Reset result on clear(cross) icon on keyword search field. */
$(document).on("search", "#quickSearchJs", function () {
    if ("" == $(this).val()) {
        resetQuickSearchResults();
    }
});

$(document).on("keyup", "#quickSearchJs", function (e) {
    if ("" == $(this).val()) {
        resetQuickSearchResults();
        return;
    }

    quickMenuItemSearch($(this), e);
});

$(document).on("shown.bs.modal", "#search-main", function () {
    if (0 < $("#quickSearchJs").length) {
        $("#quickSearchJs").focus();
    }
});


$(window).keydown(function (e) {
    if ((e.ctrlKey || e.metaKey) && e.keyCode === 70) {
        if ($("#search-main").is(':visible')) {
            $("#search-main").modal("hide");
            return;
        }
        $("#search-main").modal("show");
        e.preventDefault();
    }
});

$(document).on("click", ".sidebarOpenerBtnJs", function () {
    if ($(this).hasClass('active')) {
        $.cookie('adminSidebar', 0, { expires: 30, path: siteConstants.rooturl });
        $("body").attr("data-sidebar-minimize", "on");
        $(this).removeClass("active");
        $(this).attr('title', langLbl.clickToExpand);

    } else {
        $.cookie('adminSidebar', 1, { expires: 30, path: siteConstants.rooturl });
        $("body").attr("data-sidebar-minimize", "off");
        $(this).addClass("active");
        $(this).attr('title', langLbl.clickToHide);
    }
    $('#sidebar').addClass("animating");
    setInterval(function () { $('#sidebar').removeClass("animating"); }, 2000);
});

getOrderProductSlots = function (code) {
    if (code == 0) {
        return;
    }
    fcom.displayProcessing();
    fcom.ajax(
        fcom.makeUrl("Orders", "getProductOrderSlots", [code]), '',
        function (rsp) {
            $.ykmsg.close();
            $.ykmodal(rsp, true);
        }
    );
};