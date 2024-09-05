$(document).ready(function () {
    $(document).on("keyup", "input.otpVal-js", function (e) {
        if (8 != e.which && "" != $(this).val()) {
            $(this).nextAll('.otpVal-js:first').focus();
            $(this).removeClass('error');
        } else {
            $(this).prevAll('.otpVal-js:first').focus();
        }
    });
});

(function () {
    updateStatus = function (frm) {
        if (!$(frm).validate()) { return; }
        if (0 < $('.otpVal-js').length) {
            let emptyOtpSelector = $('.otpVal-js').filter(function() { return this.value == ""; });
            if (0 < emptyOtpSelector.length) {
                emptyOtpSelector.addClass('error');
                return;
            }
        }
        var op_id = $(frm.op_id).val();
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'changeOrderStatus'), data, function (t) {
            $.ykmodal.close();
            setTimeout(location.reload(), 1500);
        });
    };

    getOrderCommentForm = function (orderId, opId) {
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'orderCommentsForm', [orderId]), 'op_id=' + opId, function (ans) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(ans.html);
        });
    };

    getOtp = function (osId) {
        fcom.updateWithAjax(fcom.makeUrl('DeliveryStaff', 'getOtp', [osId]), '', function (ans) {
            $('.getOtpFldJs').hide();
            setTimeout(() => {
                $('.getOtpFldJs').show();
            }, 30000);
        });
    }
})();