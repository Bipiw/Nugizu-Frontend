

(function () {
    getItemStatusHistory = function (orderId, opId) {
        if (0 < $(".opStausLogJs" + opId).length) {
            $.ykmodal.show();
        } else {
            fcom.updateWithAjax(fcom.makeUrl('Orders', 'getItemStatusHistory', [orderId]), 'recordId=' + opId, function (ans) {
                fcom.closeProcessing();
                fcom.removeLoader();
                $.ykmodal(ans.html);
            });
        }
    };

    getShippingUsersForm = function (orderId, opId) {
        fcom.updateWithAjax(fcom.makeUrl('Seller', 'shippingUsersForm', [orderId]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };

    getOrderCommentForm = function (orderId, opId, updateToAll = 0) {
        fcom.updateWithAjax(fcom.makeUrl('Seller', 'orderCommentsForm', [orderId, updateToAll]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };

    updateShippingUser = function (frm) {
        var data = fcom.frmData(frm);
        if (!$(frm).validate()) { return; }
        $.ykmodal(fcom.getLoader());
        fcom.updateWithAjax(fcom.makeUrl('Seller', 'updateShippingUser'), data, function (t) {
            fcom.removeLoader();
            $('.navTabsJs .active').click(); 
            $('.itemSummaryJs').prepend(fcom.getLoader());
            fcom.displaySuccessMessage(t.msg);
            setTimeout(() => {
                location.reload();
            }, 1000);
        });
    };

    updateStatus = function (frm) {
        if (!$(frm).validate()) { return; }
        var op_id = $(frm.op_id).val();
        var manualShipping = 0;
        var orderStatusId = $(frm.op_status_id).val();
        if (0 < $("input.manualShippingJs").length) {
            manualShipping = $("input.manualShippingJs:checked").val();
        } else if (0 < $("select.manualShippingJs").length) {
            manualShipping = $("select.manualShippingJs").val();
        }

        var data = fcom.frmData(frm);
        if (0 < canShipByPlugin && 1 != manualShipping && orderShippedStatus == orderStatusId && 1 != instantDeliveryOrder) {
            proceedToShipment(op_id);
        } else {
            fcom.updateWithAjax(fcom.makeUrl('Seller', 'changeOrderStatus'), data, function (t) {
                $('.navTabsJs .active').click();
                fcom.removeLoader();
                fcom.displaySuccessMessage(t.msg);
                location.reload();
            });
        }
    };

    proceedToShipment = function (opId) {
        fcom.displayProcessing();
        if ('' == $(".shippingUser-js").val()) {
            fcom.displayErrorMessage(langLbl.shippingUser);
            return;
        }
        fcom.ajax(fcom.makeUrl('ShippingServices', 'proceedToShipment', [opId]), '', function (t) {
            $.ykmsg.close();
            t = $.parseJSON(t);
            if (1 > t.status) {
                fcom.displayErrorMessage(t.msg);
                return;
            }

            var form = "form.markAsShipped-js";
            if (0 < $(form).length) {
                $(form + " .status-js").val(orderShippedStatus).change();
                $(form + " .notifyCustomer-js").val(1);
                $(form + " #shippedByPluginJs").val(1);
                $(form + " input[name='tracking_number']").val(t.tracking_number);
                canShipByPlugin = 0;
                if ('' != t.tracking_number) {
                    $(form + ' .manualShippingJs').attr('data-fatreq', '{"required":false}');
                }
                updateStatus($(form)[0]);
            } else {
                window.location.reload();
            }
        });
    }

    viewPaymemntGatewayResponse = function (orderId) {
        fcom.ajax(fcom.makeUrl('Orders', 'viewPaymemntGatewayResponse'), 'order_id=' + orderId, function (t) {
            $.ykmodal(t.html, true, "modal-lg");
        }, { fOutMode: 'json' });
    };

    getOpCharges = function (orderId, chargeType) {
        fcom.updateWithAjax(fcom.makeUrl('Orders', 'orderProductsCharges', [orderId, chargeType]), '', function (t) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(t.html, false, 'modal-dialog-vertical-md');
        });
    };

    getItem = function (orderId, opId) {
        if (0 < $(".opDetailsJs" + opId).length) {
            $.ykmodal.show();
        } else {
            fcom.updateWithAjax(fcom.makeUrl('Orders', 'getItem', [orderId]), 'op_id=' + opId, function (ans) {
                fcom.closeProcessing();
                fcom.removeLoader();
                $.ykmodal(ans.html);
            });
        }
    };

    loadOpShippingCharges = function (orderId, chargeType) {
        if (0 < $(".opShippingChargesJs").length) {
            $.ykmodal.show();
        } else {
            getOpCharges(orderId, chargeType);
        }
    };

    loadOpTaxCharges = function (orderId, chargeType) {
        if (0 < $(".opTaxChargesJs").length) {
            $.ykmodal.show();
        } else {
            getOpCharges(orderId, chargeType);
        }
    };

    loadOpVolDiscount = function (orderId, chargeType) {
        if (0 < $(".opVolDiscountJs").length) {
            $.ykmodal.show();
        } else {
            getOpCharges(orderId, chargeType);
        }
    };

    loadOpRewards = function (orderId, chargeType) {
        if (0 < $(".opRewardsJs").length) {
            $.ykmodal.show();
        } else {
            getOpCharges(orderId, chargeType);
        }
    };
})();