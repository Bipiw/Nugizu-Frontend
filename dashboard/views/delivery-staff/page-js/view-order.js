(function () {
    updateStatus = function (frm) {
        if (!$(frm).validate()) { return; }
        var op_id = $(frm.op_id).val();
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'changeOrderStatus'), data, function (t) {
            setTimeout("pageRedirect(" + op_id + ")", 1000);
        });
    };

    getOrderCommentForm = function (orderId, opId) {
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'orderCommentsForm', [orderId]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };
})();