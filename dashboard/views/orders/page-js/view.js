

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

    getShippingUsersForm = function (orderId, opId = 0) {
        fcom.updateWithAjax(fcom.makeUrl('Seller', 'shippingUsersForm', [orderId]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };

    getOrderCommentForm = function (orderId, opId = 0) {
        fcom.updateWithAjax(fcom.makeUrl('Seller', 'orderCommentsForm', [orderId]), 'op_id=' + opId, function (ans) {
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
            $('.navTabsJs .active').click();
            fcom.removeLoader();
            fcom.displaySuccessMessage(t.msg);
        });
    };

    viewPaymemntGatewayResponse = function (orderId) {
        fcom.ajax(fcom.makeUrl('Orders', 'viewPaymemntGatewayResponse'), 'order_id=' + orderId, function (t) {
            $.ykmodal(t.html, true, "modal-lg");
        }, { fOutMode: 'json' });
    };

    getOpCharges = function (orderId, chargeType) {
        fcom.updateWithAjax(fcom.makeUrl('Orders', 'orderProductsCharges', [orderId, chargeType]), '', function (t) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(t.html, true, "modal-lg");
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