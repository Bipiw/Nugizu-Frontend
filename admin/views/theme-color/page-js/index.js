$(document).ready(function () {
    var fontFamilyElement = $("input[name='CONF_THEME_FONT_FAMILY']");
    if (0 < fontFamilyElement.length) {
        if ("" != fontFamilyElement.val()) {
            $(".tagifyWeightJs").removeAttr("disabled");
        }

        $.ajax({
            url: fcom.makeUrl("ThemeColor", "getGoogleFonts"),
            type: "post",
            dataType: "json",
            success: function (data) {
                if (0 == data.status) {
                    return;
                }
                var fonts = $.map(data.fonts, function (item) {
                    return {
                        label: item["text"],
                        value: item["text"],
                        id: item["weight"],
                    };
                });

                fontFamilyElement
                    .autocomplete({
                        classes: {
                            "ui-autocomplete": "custom-ui-autocomplete",
                        },
                        source: fonts,
                        minLength: 0,
                        scroll: true,
                        change: function (request, ui) {
                            if (null == ui.item) {
                                $(".tagifyWeightJs")
                                    .val("")
                                    .attr("disabled", "disabled");
                            }
                        },
                        select: function (event, ui) {
                            if (null != ui.item) {
                                $(".tagifyWeightJs").removeAttr("disabled");
                            }
                        },
                    })
                    .focus(function () {
                        $(this).autocomplete("search", $(this).val());
                    });
            },
            error: function (xhr, ajaxOptions, thrownError) {
                fcom.displayErrorMessage(
                    thrownError +
                        "\r\n" +
                        xhr.statusText +
                        "\r\n" +
                        xhr.responseText
                );
            },
        });

        fontFamilyElement.on("search", function () {
            if ("" == $(this).val()) {
                $(".tagifyWeightJs").val("").attr("disabled", "disabled");
            }
        });
    }

    if (0 < $(".colorPickerJs").length) {
        $(document).on("input", ".colorPickerJs", function () {
            var hex = $(this).val();
            var rgb = hexToRgb(hex);
            var hsl = hexToHsl(hex);
            var colorBlock = $(this).closest(".colorBlockJs");
            if (0 < colorBlock.length) {
                colorBlock.find(".hexJs").text(hex);
                colorBlock.find(".rgbJs").text(rgb);
                colorBlock.find(".hslJs").text(hsl);

                colorBlock.find(".inputRgbJs").val(rgb);
                colorBlock.find(".inputHslJs").val(hsl);
            }

            if ($(this).hasClass("themeColorJs")) {
                $("[data-colorselector-js]:not(text)").attr("fill", hex);
            }

            if ($(this).hasClass("themeColorInverseJs")) {
                $("text[data-colorselector-js]").attr("fill", hex);
            }
            setColorPickerContrastChecker("primaryTheme");
        });
    }

    if (0 < $(".colorPickerSecondaryJs").length) {
        $(document).on("input", ".colorPickerSecondaryJs", function () {
            var hex = $(this).val();
            var rgb = hexToRgb(hex);
            var hsl = hexToHsl(hex);
            var colorBlock = $(this).closest(".colorBlockJs");
            if (0 < colorBlock.length) {
                colorBlock.find(".hexJs").text(hex);
                colorBlock.find(".rgbJs").text(rgb);
                colorBlock.find(".hslJs").text(hsl);

                colorBlock.find(".inputRgbJs").val(rgb);
                colorBlock.find(".inputHslJs").val(hsl);
            }

            if ($(this).hasClass("themeColorJs")) {
                $("[data-secondarycolor-js]:not(text)").attr("fill", hex);
            }

            if ($(this).hasClass("themeColorInverseJs")) {
                $("text[data-secondarycolor-js]").attr("fill", hex);
            }
            setColorPickerContrastChecker("secondaryTheme");
        });
    }

    setColorPickerContrastChecker("primaryTheme");
    setColorPickerContrastChecker("secondaryTheme");
    loadFontText();
});

(function () {
    setColorPickerContrastChecker = function (labelClass) {
        let foreground = $("#" + labelClass + "Color").val();
        let background = $("#" + labelClass + "ColorInverse").val();
        let ratio = getContrastRatio(foreground, background);
        let roundedRatio = ratio.toFixed(2);
        let smallTextRating = 1;
        let largeTextRating = 1;
        let rating = 1;
        let lblText = "Poor contrast for all text sizes.";
        let lblTextOption = "";

        if (ratio >= 7) {
            smallTextRating = 3;
            largeTextRating = 3;
            rating = 5;
            lblText = "Great contrast for all text sizes.";
        } else if (ratio >= 4.5) {
            smallTextRating = 2;
            largeTextRating = 3;
            rating = 3;
            lblText = "Good contrast for all text sizes.";
            lblTextOption += `<li><a class="dropdown-item" href="javascript:void(0);" onClick="adjustForegroundColor('${labelClass}')">Adjust text color</a></li>`;
        } else if (ratio >= 3) {
            largeTextRating = 2;
            rating = 2;
            lblText =
                "Poor contrast for small text and good contrast for large text .";
            lblTextOption += `<li><a class="dropdown-item" href="javascript:void(0);" onClick="adjustForegroundColor('${labelClass}')">Adjust text color</a></li>                             
                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="adjustColor('${labelClass}')">Adjust both colors</a></li>`;
        } else {
            lblTextOption += `<li><a class="dropdown-item" href="javascript:void(0);" onClick="adjustForegroundColor('${labelClass}')">Adjust text color</a></li>
                             <li> <a class="dropdown-item" href="javascript:void(0);" onClick="adjustBackgroundColor('${labelClass}')">Adjust background color</a></li >
                            <li><a class="dropdown-item" href="javascript:void(0);" onClick="adjustColor('${labelClass}')">Adjust both colors</a></li>`;
        }

        const output = `<div class="cc-top">
                <div class="contrast-checker-contrast-value">${roundedRatio}</div>
                <div class="contrast-checker-contrast-rating">
                    <div class="contrast-checker-contrast-rating-text">${displayText(
                        roundedRatio
                    )}</div>
                    <div class="contrast-checker-contrast-rating-stars" data-rating="5">
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="16" height="16" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="16" height="16" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="16" height="16" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="16" height="16" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="16" height="16" src="images/retina/star-fill.svg" alt=""></i>
                    </div>
                </div>
            </div>
            <div class="cc-bottom">
                <div class="contrast-checker-small-text" data-rating="${smallTextRating}">
                    <div>Small text</div>
                    <div>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                    </div>
                </div>
                <div class="contrast-checker-large-text" data-rating="${largeTextRating}">
                    <div>Large text</div>
                    <div>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                        <i class="icon icon-shape-star-filled-24px">
                            <img width="11" height="11" src="images/retina/star-fill.svg" alt=""></i>
                    </div>
                </div>
            </div>`;

        if (lblTextOption.trim()) {
            lblText += `<button class="btn btn-link dropdown-toggle" type="button" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Click to fix
                                    </button>
                                    <ul class="dropdown-menu">`;
            lblText += lblTextOption;
            lblText += `</ul>`;
        }
        $("." + labelClass + "Contrast").html(output);
        $("." + labelClass + "Text").html(lblText);
        $("." + labelClass + "Rating").attr("data-rating", rating);
        updatePreviewColor();
    };

    displayText = function (rating) {
        if (rating >= 4) {
            return "Very Good";
        } else if (rating > 3) {
            return "Good";
        } else if (rating > 2) {
            return "Poor";
        } else {
            return "Failed";
        }
    };

    loadFontText = function () {
        jsonString = $("input[name='CONF_THEME_FONT_WEIGHT']").val();
        data = JSON.parse(jsonString);
        var htm = "";
        $.each(data, function (index, item) {
            htm += `<div class="contrast-checker-title" style="font-weight: ${item.id};">
                <span class="hint">${item.value}</span>
                Lorem Ipsum is simply dummy text of the printing and typesetting industry.
            </div>`;
        });
        $(".lblText").html(htm);
        updatePreviewColor();
    };

    updatePreviewColor = function () {
        $(".lblTextThemeColor").css(
            "background-color",
            $("#primaryThemeColor").val()
        );
        $(".lblTextThemeColor").css(
            "color",
            $("#primaryThemeColorInverse").val()
        );
        $(".lblTextSecondaryColor").css(
            "background-color",
            $("#secondaryThemeColor").val()
        );
        $(".lblTextSecondaryColor").css(
            "color",
            $("#secondaryThemeColorInverse").val()
        );
    };

    adjustForegroundColor = function (labelClass) {
        $("#" + labelClass + "Color").val(
            getContrastColor($("#" + labelClass + "ColorInverse").val())
        );
        setColorPickerContrastChecker(labelClass);
    };

    adjustBackgroundColor = function (labelClass) {
        $("#" + labelClass + "ColorInverse").val(
            getContrastColor($("#" + labelClass + "Color").val())
        );
        setColorPickerContrastChecker(labelClass);
    };

    adjustColor = function (labelClass) {
        fgHex = $("#" + labelClass + "Color").val();
        bgHex = $("#" + labelClass + "ColorInverse").val();
        const colorPairs = [
            { fg: fgHex, bg: bgHex },
            { fg: fgHex, bg: "#000000" },
            { fg: fgHex, bg: "#FFFFFF" },
            { fg: "#FFFFFF", bg: bgHex },
            /* { fg: '#000000', bg: bgHex },
            { fg: '#000000', bg: '#FFFFFF' },
            { fg: '#FFFFFF', bg: '#000000' } */
        ];

        let best = { fg: fgHex, bg: bgHex };
        let bestContrast = 0;

        $.each(colorPairs, function (i, pair) {
            const fgRgb = hexToRgbColor(pair.fg);
            const bgRgb = hexToRgbColor(pair.bg);
            const contrast = getContrast(fgRgb, bgRgb);
            if (contrast > bestContrast) {
                bestContrast = contrast;
                best = pair;
            }
        });

        $("#" + labelClass + "Color").val(best.fg);
        $("#" + labelClass + "ColorInverse").val(best.bg);
        /* $('#' + labelClass + 'Color').val('#000000');
        $('#' + labelClass + 'ColorInverse').val('#ffffff'); */
        setColorPickerContrastChecker(labelClass);
    };

    getContrastColor = function (hex) {
        hex = hex.replace("#", "");
        var r = parseInt(hex.substr(0, 2), 16);
        var g = parseInt(hex.substr(2, 2), 16);
        var b = parseInt(hex.substr(4, 2), 16);

        // YIQ value (brightness)
        var yiq = (r * 299 + g * 587 + b * 114) / 1000;

        // If text is dark, return light bg; if text is light, return dark bg
        return yiq >= 128 ? "#000000" : "#ffffff";
    };

    hexToLuminance = function (hex) {
        const rgb = hex
            .replace("#", "")
            .match(/.{2}/g)
            .map((h) => parseInt(h, 16) / 255);
        const lum = rgb.map((c) =>
            c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4)
        );
        return 0.2126 * lum[0] + 0.7152 * lum[1] + 0.0722 * lum[2];
    };

    getContrastRatio = function (fg, bg) {
        const L1 = hexToLuminance(fg);
        const L2 = hexToLuminance(bg);
        return (Math.max(L1, L2) + 0.05) / (Math.min(L1, L2) + 0.05);
    };

    loadGoogleFont = function (item) {
        var name = item.font;
        name =
            0 < name.indexOf(" - ")
                ? name.substring(0, name.indexOf(" - "))
                : name;
        $.ajax({
            url: fcom.makeUrl("ThemeColor", "loadGoogleFont"),
            data: {
                fIsAjax: 1,
                name: name,
                weight: item.weight,
                subset: item.subset,
            },
            dataType: "json",
            type: "post",
            success: function (resp) {
                if (null != resp.html) {
                    $('link[data-font="googleFontCssJs"]').remove();
                    $("head").append(resp.html);
                    $(".googleFontsJs").find("text").attr("font-family", name);
                    $("input[name='CONF_THEME_FONT_FAMILY_URL']").val(
                        $(resp.html).attr("href")
                    );
                }
                loadFontText();
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(
                    thrownError +
                        "\r\n" +
                        xhr.statusText +
                        "\r\n" +
                        xhr.responseText
                );
            },
        });
    };

    setupFontStyle = function (frm) {
        if (!$(frm).validate()) return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(
            fcom.makeUrl("ThemeColor", "setupFontStyle"),
            data,
            function (t) {
                fcom.displaySuccessMessage(t.msg);
            }
        );
    };

    resetToDefault = function () {
        if (!confirm(langLbl.confirmReset)) {
            return;
        }
        fcom.updateWithAjax(
            fcom.makeUrl("ThemeColor", "resetToDefault"),
            "",
            function (t) {
                fcom.displaySuccessMessage(t.msg);
                location.reload();
            }
        );
    };

    addElement = function (e) {
        var weight = e.detail.data.id;
        var subsetArr = e.detail.data.subset;
        var selectedWeights = $("input[name='CONF_THEME_FONT_WEIGHT']").val();
        if ("" != selectedWeights) {
            var weightsArr = JSON.parse(selectedWeights);
            for (let i = 0; i < weightsArr.length; i++) {
                weight += "," + weightsArr[i]["id"];
            }
        }
        var selectedFont = $('input[name="CONF_THEME_FONT_FAMILY"]').val();
        let subsets = subsetArr.join();

        const item = {
            font: selectedFont,
            weight: weight,
            subset: subsets,
        };
        loadGoogleFont(item);
    };

    getVariants = function (e) {
        var fontName = $("input[name='CONF_THEME_FONT_FAMILY']").val();
        if ("" == fontName) {
            fcom.displayErrorMessage(langLbl.selectFont);
            return false;
        }

        var keyword = e.detail.value;
        keyword = "undefined" == typeof keyword ? "" : keyword;

        var list = [];
        var data = "fontName=" + fontName + "&keyword=" + keyword;
        tagify.loading(true);
        fcom.ajax(
            fcom.makeUrl("ThemeColor", "getVariants"),
            data,
            function (t) {
                var ans = JSON.parse(t);
                if (0 == ans.status) {
                    return;
                }
                var fonts = ans["fonts"];
                for (i = 0; i < fonts.length; i++) {
                    list.push({
                        id: fonts[i].weight,
                        value: fonts[i].name,
                        subset: fonts[i].subset,
                    });
                }
                tagify.settings.whitelist = list;
                tagify.loading(false).dropdown.show.call(tagify, keyword);
            }
        );
    };

    tagifyElement = function () {
        var input = document.querySelector(
            "input[name=CONF_THEME_FONT_WEIGHT]"
        );
        if (null == input) {
            return false;
        }

        tagify = new Tagify(input, {
            whitelist: [],
            dropdown: {
                enabled: 0, // show suggestions dropdown after 1 typed character
            },
        })
            .on("input", getVariants)
            .on("focus", getVariants)
            .on("dropdown:select", addElement);
    };
    tagifyElement();

    hexToRgb = function (hex) {
        hex = hex.replace(/#/g, "");
        if (hex.length === 3) {
            hex = hex
                .split("")
                .map(function (hex) {
                    return hex + hex;
                })
                .join("");
        }
        // validate hex format
        var result = /^([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})[\da-z]{0,0}$/i.exec(
            hex
        );
        if (result) {
            var red = parseInt(result[1], 16);
            var green = parseInt(result[2], 16);
            var blue = parseInt(result[3], 16);

            return [red, green, blue];
        } else {
            // invalid color
            return null;
        }
    };

    hexToHsl = function (hex) {
        hex = hex.replace(/#/g, "");
        if (hex.length === 3) {
            hex = hex
                .split("")
                .map(function (hex) {
                    return hex + hex;
                })
                .join("");
        }
        var result = /^([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})[\da-z]{0,0}$/i.exec(
            hex
        );
        if (!result) {
            return null;
        }
        var r = parseInt(result[1], 16);
        var g = parseInt(result[2], 16);
        var b = parseInt(result[3], 16);
        (r /= 255), (g /= 255), (b /= 255);
        var max = Math.max(r, g, b),
            min = Math.min(r, g, b);
        var h,
            s,
            l = (max + min) / 2;
        if (max == min) {
            h = s = 0;
        } else {
            var d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r:
                    h = (g - b) / d + (g < b ? 6 : 0);
                    break;
                case g:
                    h = (b - r) / d + 2;
                    break;
                case b:
                    h = (r - g) / d + 4;
                    break;
            }
            h /= 6;
        }
        s = s * 100;
        s = Math.round(s);
        l = l * 100;
        l = Math.round(l);
        h = Math.round(360 * h);

        return [h, s + "%", l + "%"];
    };

    getLuminance = function (r, g, b) {
        const a = [r, g, b].map(function (v) {
            v = v / 255;
            return v <= 0.03928
                ? v / 12.92
                : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return a[0] * 0.2126 + a[1] * 0.7152 + a[2] * 0.0722;
    };

    hexToRgbColor = function (hex) {
        hex = hex.replace("#", "");
        return {
            r: parseInt(hex.substr(0, 2), 16),
            g: parseInt(hex.substr(2, 2), 16),
            b: parseInt(hex.substr(4, 2), 16),
        };
    };

    getContrast = function (rgb1, rgb2) {
        let lum1 = getLuminance(rgb1.r, rgb1.g, rgb1.b);
        let lum2 = getLuminance(rgb2.r, rgb2.g, rgb2.b);
        let brightest = Math.max(lum1, lum2);
        let darkest = Math.min(lum1, lum2);
        return (brightest + 0.05) / (darkest + 0.05);
    };
})();
