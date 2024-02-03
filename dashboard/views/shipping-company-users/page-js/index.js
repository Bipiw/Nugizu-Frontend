var defaultController = controllerName;

$(document).ready(function() {
    searchRecords(document.frmRecordSearch);
});
(function() {
    var transactionUserId = 0;
    var dv = '#shippingUserListing';

    searchRecords = function(frm) {
        /*[ this block should be written before overriding html of 'form's parent div/element, otherwise it will through exception in ie due to form being removed from div */
        var data = fcom.frmData(frm);
        /*]*/

        $(dv).prepend(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('ShippingCompanyUsers', 'search'), data, function(res) {
            fcom.removeLoader();
            $(dv).html(res);
        });
    };
    transactions = function(userId) {
        transactionUserId = userId;
        $.facebox(function() {
            getTransactions(userId);
        });
    };

    toggleBulkStatues = function(status) {
        if (!confirm(langLbl.confirmUpdateStatus)) {
            return false;
        }
        $("#frmSearchListing input[name='status']").val(status);
        $("#frmSearchListing").submit();
    };

    updateStatus = function(e, obj, recordId, status, callback = "") {
        if (false === checkControllerName()) {
            return false;
        }
        fcom.displayProcessing();
        e.stopPropagation();

        var oldStatus = $(obj).attr("data-old-status");
        // $(listingTableJs).prepend(fcom.getLoader());

        if (1 > recordId) {
            $(obj).prop("checked", 1 == oldStatus);
            fcom.displayErrorMessage(langLbl.invalidRequest);
            fcom.removeLoader();
            return false;
        }

        data = "recordId=" + recordId + "&status=" + status;
        fcom.ajax(fcom.makeUrl(controllerName, "updateStatus"), data,
            function(ans) {
                fcom.removeLoader();
                fcom.closeProcessing();
                $(obj).prop("checked", 1 == status);
                if (ans.status == 1) {
                    fcom.displaySuccessMessage(ans.msg);
                    $(obj).attr({ onclick: "updateStatus(event, this, " + recordId + ", " + oldStatus + ", '" + callback + "')", "data-old-status": status });
                    if ("" != callback) {
                        eval(callback);
                    }
                } else {
                    $(obj).prop("checked", 1 == oldStatus);
                    fcom.displayErrorMessage(ans.msg);
                }
                fcom.removeLoader();
            }, { 'fOutMode': 'json' }
        );
    };

    reloadList = function() {
        searchRecords(document.frmRecordSearchPaging);
    };

    getTransactions = function(userId, frm = '') {
        var data = 'utxn_user_id=' + userId;
        if (frm) {
            data = fcom.frmData(frm);
        }
        fcom.updateWithAjax(fcom.makeUrl('Transactions', 'shippingTransactionSearch'), data, function(t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, false, '');
            fcom.removeLoader();
        });
    };
    addNew = function() {
        /* Uncheck all if checked. */
        $(".selectAllJs, .selectItemJs").prop("checked", false)

        fcom.updateWithAjax(fcom.makeUrl(controllerName, "form"), "", function(t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, false, 'modal-dialog-vertical');
            fcom.removeLoader();
        });
    }
    editRecord = function(recordId, displayInPopup = false, dialogClass = '') {
        if (false === checkControllerName()) {
            return false;
        }
        fcom.resetEditorInstance();
        data = "recordId=" + recordId;
        fcom.updateWithAjax(fcom.makeUrl(controllerName, "form"), data, function(t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, displayInPopup, dialogClass);
            fcom.removeLoader();
        });
    };
    goToSearchPage = function(page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmShippingSearchPaging;
        $(frm.page).val(page);
        getTransactions(0, frm);
    }

    setTranPageSize = function(pageSize) {
        var frm = document.frmShippingSearchPaging;
        $(frm).append("<input type='hidden' name='pageSize' value='" + pageSize + "' />");
        getTransactions(0, frm);
    };

    addTransaction = function(userId) {
        var data = 'utxn_user_id=' + userId;
        fcom.updateWithAjax(fcom.makeUrl('transactions', 'form'), data, function(t) {
            fcom.closeProcessing();
            $.ykmodal(t.html, false);
            fcom.removeLoader();
        });
        controllerName = defaultController;
    };

    saveTransaction = function(frm, callback = '') {
        if (false === checkControllerName()) {
            return false;
        }

        if (!$(frm).validate()) {
            return;
        }
        $.ykmodal(fcom.getLoader());
        var data = fcom.frmData(frm);
        fcom.ajax(fcom.makeUrl(controllerName, 'setup'), data, function(res) {
            $("." + $.ykmodal.element + ' .submitBtnJs').removeClass('loading');
            fcom.removeLoader();
            var t = JSON.parse(res);
            if (t.status == 0) {
                fcom.displayErrorMessage(t.msg);
                return false;
            }
            fcom.displaySuccessMessage(t.msg);
            if (controllerName == 'Transactions') {
                $.ykmodal.close();
            } else {
                reloadList();
            }
            controllerName = defaultController;
            return;
        });
    };

    saveRecord = function(frm, callback = '') {
        if (false === checkControllerName()) {
            return false;
        }

        if (!$(frm).validate()) {
            return;
        }

        var data = new FormData();
        data.append('fIsAjax', 1);
        $(frm).find('select,input[type=hidden],input[type=text]').each(function() {
            data.append(this.name, $(this).val());
        });

        $(frm).find('input[type=file]').each(function(i, v) {
            data.append(v.name, v.files[0]);
        });
        $.ykmodal(fcom.getLoader());
        $.ajax({
            url: fcom.makeUrl(controllerName, 'setup'),
            type: "POST",
            data: data,
            dataType: "json",
            processData: false,
            contentType: false,
            success: function(t) {
                fcom.removeLoader();
                if (t.status == 0) {
                    fcom.displayErrorMessage(t.msg);
                    return;
                }
                fcom.displaySuccessMessage(t.msg);
                reloadList();
                $.ykmodal.close();
                controllerName = defaultController;
                return;
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert("Error Occurred.");
            }
        });
        /* fcom.ajax(fcom.makeUrl(controllerName, 'setup'), data, function (res) {
            $("." + $.ykmodal.element + ' .submitBtnJs').removeClass('loading');
            fcom.removeLoader();
            var t = JSON.parse(res);
            if (t.status == 0) {
                fcom.displayErrorMessage(t.msg);
                return false;
            }
            fcom.displaySuccessMessage(t.msg);
            if (controllerName == 'Transactions') {
                $.ykmodal.close();
            } else {
                reloadList();
            }
            controllerName = defaultController;
            return;
        }); */
    };

    removeAttachment = function(id, index) {
        if (!confirm(langLbl.confirmDelete)) {
            return;
        }

        fcom.updateWithAjax(fcom.makeUrl('ShippingCompanyUsers', 'removeAttachment', [id]), '', function(res) {
            fcom.displaySuccessMessage(res.msg);
            $('.file_' + index).remove();
        });
    };

    getCurrentFrmLangId = function() {
        return $("#addProductfrm [name='lang_id']").val();
    };

    goToTransactionPage = function(page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmTransactionSearchPaging;
        $(frm.page).val(page);
        data = fcom.frmData(frm);
        fcom.displayProcessing();
        fcom.ajax(fcom.makeUrl('Users', 'transaction', [transactionUserId]), data, function(t) {
            $.ykmodal(t);
        });
    };

    loadMore = function() {
        if (false === checkControllerName()) {
            return false;
        }

        var frm = document.frmLoadMoreRecordsPaging;
        var page = 1;
        if ("undefined" != typeof frm.page.value && "" != frm.page.value && 0 < frm.page.value) {
            page += parseInt(frm.page.value);
        }

        $(frm.page).val(page);
        var reference = $(".appendRowsJs .rowJs:last").data("reference");
        if ("undefined" != typeof reference && "undefined" != typeof frm.reference) {
            $(frm.reference).val(reference);
        }

        var data = fcom.frmData(frm);

        var loadMoreBtn = $('.loadMoreBtnJs');
        var btnText = loadMoreBtn.text();
        loadMoreBtn.html(fcom.getRowSpinner());

        fcom.updateWithAjax(fcom.makeUrl('transactions', "getRows"), data, function(rows) {
            fcom.closeProcessing();
            $(".appendRowsJs").append(rows.html);
            loadMoreBtn.html(btnText);

            var similarElement = '.appendRowsJs [data-reference="' + reference + '"]';
            var lastSimilar = $(similarElement + ':last');
            if (1 < $(similarElement).length) {
                var li = lastSimilar.find('.ulJs').html();
                lastSimilar.remove();
                $(similarElement + ':last ul.ulJs').append(li);
            }

            if (page == frm.pageCount.value) {
                $(".loadMorePaginationJs").remove();
            }
        });
    };

    changeUserPassword = function(id) {
        fcom.updateWithAjax(fcom.makeUrl('Users', 'changePasswordForm', [id], siteConstants.webroot_admin), '', function(t) {
            fcom.displaySuccessMessage(t.msg);
            $.ykmodal(t.html, true);
            fcom.removeLoader();
        });
    };

    updatePassword = function(frm) {
        if (!$(frm).validate()) return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl(controllerName, 'updatePassword', [], siteConstants.webroot_admin), data, function(t) {
            fcom.displaySuccessMessage(t.msg);
            fcom.removeLoader();
            $.ykmodal.close();
        });
    }


})();

$(document).bind("close.ykmodal", function() {
    controllerName = defaultController;
    $.ykmodal.close();
});
$(document).on("hidden.bs.modal", "." + $.ykmodal.element, function() {
    controllerName = defaultController;
    $.ykmodal.close()
});