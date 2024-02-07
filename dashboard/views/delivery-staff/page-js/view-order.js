(function () {
    updateStatus = function (frm) {
        var canShipByPlugin = 1;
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
        if (0 < canShipByPlugin && 1 != manualShipping && orderShippedStatus == orderStatusId) {
            proceedToShipment(op_id);
        } else {
            fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'changeOrderStatus'), data, function (t) {
                setTimeout("pageRedirect(" + op_id + ")", 1000);
            });
        }
    };

    getOrderCommentForm = function (orderId, opId) {
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'orderCommentsForm', [orderId]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };
})();