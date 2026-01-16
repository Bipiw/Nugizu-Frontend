(function () {
    sellerProductDownloadFrm = function (selprod_id) {
        if (false === checkControllerName()) {
            return false;
        }
        fcom.resetEditorInstance();
        fcom.updateWithAjax(
            fcom.makeUrl(controllerName, "sellerProductDownloadFrm", [
                selprod_id,
            ]),
            "",
            function (t) {
                fcom.closeProcessing();
                $.ykmodal(t.html, false, "modal-dialog-vertical-md");
                getDigitalDownloads();
                fcom.removeLoader();
            }
        );
    };

    getDigitalDownloads = function () {
        if (false === checkControllerName()) {
            return false;
        }
        var recordId = $("#frmDownload input[name=record_id]").val();
        var downloadType = $("#frmDownload select[name='download_type']").val();
        var langId = $("#frmDownload select[name='lang_id']").val();
        var optionCombi = "";
        if (0 < $("#frmDownload select[name='option_comb_id']").length) {
            optionCombi = $("#frmDownload select[name='option_comb_id']").val();
        }

        if (optionCombi == "") {
            optionCombi = "0";
        }
        var data = {
            recordId,
            download_type: downloadType,
            option_comb: optionCombi,
            langId: langId,
        };
        fcom.updateWithAjax(
            fcom.makeUrl(controllerName, "getInventoryDigitalDownloads"),
            data,
            function (res) {
                fcom.closeProcessing();
                $("#digital_download_list").html(res.html);
            }
        );
    };
    getUniqueSlugUrl = function (obj, str, recordId) {
        if (str == "") {
            return;
        }
        var data = { url_keyword: str, recordId: recordId };
        fcom.ajax(
            fcom.makeUrl("SellerProducts", "isProductRewriteUrlUnique"),
            data,
            function (t) {
                var ans = $.parseJSON(t);
                $('#linkText').html(ans.msg);
                if (ans.status == 0) {
                    $(obj)
                        .next()
                        .removeClass("text-muted")
                        .addClass("text-danger");
                } else {
                    $(obj)
                        .next()
                        .addClass("text-muted")
                        .removeClass("text-danger");
                }
            }
        );
    };
    productMissingInfo = function (selProdId) {
        fcom.updateWithAjax(
            fcom.makeUrl("SellerProducts", "productMissingInfo"),
            { recordId: selProdId },
            function (t) {
                fcom.closeProcessing();
                $.ykmodal(t.html);
                fcom.removeLoader();
            }
        );
    };

    serviceSlotsForm = function (selProdId) {
        fcom.updateWithAjax(
            fcom.makeUrl("SellerProducts", "serviceSlotsForm", [selProdId, 1]),
            [],
            function (t) {
                fcom.closeProcessing();
                $.ykmodal(t.html, false, "modal-dialog-vertical-md");
                fcom.removeLoader();
                setTimeout(function () {
                    $(".fromTime-js").change();
                }, 400);
            }
        );
    };

    bookableDatesForm = function (selProdId) {
        fcom.updateWithAjax(
            fcom.makeUrl("SellerProducts", "bookableDatesForm", [selProdId]),
            [],
            function (t) {
                fcom.closeProcessing();
                $.ykmodal(t.html, false);
                fcom.removeLoader();
            }
        );
    };

    setupServiceSlots = function (frm) {
        if (false === checkControllerName()) {
            return false;
        }
        if (!$(frm).validate()) {
            return;
        }
        $.ykmodal(fcom.getLoader());
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(
            fcom.makeUrl(controllerName, "setupServiceSlot"),
            data,
            function (t) {
                fcom.removeLoader();
                if ("undefined" != typeof t.msg) {
                    fcom.displaySuccessMessage(t.msg);
                }
                serviceSlotsForm($(frm).find("input[name=selprod_id]").val());
            }
        );
    };

    setupBookableDates = function (frm) {
        if (false === checkControllerName()) {
            return false;
        }
        if (!$(frm).validate()) {
            return;
        }
        $.ykmodal(fcom.getLoader());
        var data = fcom.frmData(frm);
        var data = fcom.frmData(frm);
        if (typeof data === "string") {
            data = Object.fromEntries(new URLSearchParams(data));
        }
        var unavilableData = getBookableDatesData();
        data = $.extend(data, unavilableData);
        var data = jQuery.param(data);

        fcom.updateWithAjax(
            fcom.makeUrl(controllerName, "setupBookableDates"),
            data,
            function (t) {
                fcom.removeLoader();
                if ("undefined" != typeof t.msg) {
                    fcom.displaySuccessMessage(t.msg);
                }
                $.ykmodal.close();
            }
        );
    };

    function getBookableDatesData() {
        var result = {};

        if (flatpickrInstance && flatpickrInstance.selectedDates.length > 0) {
            result["bookable_dates[]"] = flatpickrInstance.selectedDates.map(
                function (date) {
                    return flatpickrInstance.formatDate(date, "Y-m-d");
                }
            );
        }

        return result;
    }
})();

$(function () {
    $(document).on("change", "select[name='download_type']", function () {
        getDigitalDownloads();
    });
    $(document).on("change", "select[name='lang_id']", function () {
        getDigitalDownloads();
    });
});
