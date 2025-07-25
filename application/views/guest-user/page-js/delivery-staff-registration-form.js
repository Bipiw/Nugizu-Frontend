(function () {
    signUpWithPhone = function () {
        fcom.ajax(fcom.makeUrl('GuestUser', 'deliveryStaffSignUpWithPhone', [1]), '', function (t) {
            $('#sign-up').html(t);
            stylePhoneNumberFld();
            loadCalanderFor18Plus();
        });
    };

    signUpWithEmail = function () {
        fcom.ajax(fcom.makeUrl('GuestUser', 'deliveryStaffSignUpWithEmail'), '', function (t) {
            $('#sign-up').html(t);
            stylePhoneNumberFld();
            loadCalanderFor18Plus();
        });
    };

    addDocument = function (ob) {
        $('<div class="row"><div class="col-md-12"><div class="field-set"><div class="field-wraper"><div class="field_cover input-group"><input class="document_upload documentUploadJs" data-field-caption="Upload Documents" data-fatreq="{&quot;required&quot;:true}" type="file" name="user_documents_upload[]" value=""> <button class="removeDocumentJs btn btn-outline-gray"><svg class="svg" width="16" height="16"><use xlink:href="/images/retina/sprite.svg#minus"></use></svg></button></div></div></div></div></div>').insertAfter($(ob).closest('.row'));
    }
    registerDeliveryStaff = function (frm) {
        if (!$(frm).validate()) return;
        $('#sign-up').prepend(fcom.getLoader());

        var data = new FormData();
        data.append('fOutMode', 'json');
        $(frm).find('select,input').each(function () {
            data.append(this.name, $(this).val());
        });

        $(frm).find('input[type=file]').each(function (_i, v) {
            data.append(v.name, v.files[0]);
        });
        $.ajax({
            url: fcom.makeUrl('GuestUser', 'deliveryStaffRegister'),
            type: "POST",
            data: data,
            dataType: "json",
            processData: false,
            contentType: false,
            success: function (t) {
                fcom.removeLoader();
                if (t.status == 0) {
                    fcom.displayErrorMessage(t.msg);
                    return;
                }
                fcom.displaySuccessMessage(t.msg);
                if ('undefined' != typeof t.html) {
                    $('.deliveryLocationMapJs').remove();
                    $('.registerationFormJs').html(t.html);
                    $('#logoOtp').addClass('d-none');
                    $('.delivery-staff-registration-head').addClass('mb-0');
                    $(".countdownFld--js, .resendOtp-js").parent().removeClass("d-none");
                    $(".otpFieldBlock--js, .countdownFld--js").removeClass("d-none");
                    startOtpInterval();
                }

                if ('undefined' != typeof t.redirectUrl) {
                    location.href = t.redirectUrl;
                }
                return;
            },
            error: function (_jqXHR, _textStatus, _errorThrown) {
                alert("Error Occurred.");
            }
        });
        return false;
    }

    resendOtp = function (userId, getOtpOnly = 0) {
        fcom.displayProcessing();
        $('.registerationFormJs').prepend(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('GuestUser', 'resendOtp', [userId, getOtpOnly]), '', function (t) {
            fcom.removeLoader();
            t = $.parseJSON(t);
            if (typeof t.status != 'undefined' && 1 > t.status) {
                fcom.displayErrorMessage(t.msg);
                return false
            }
            fcom.displaySuccessMessage(t.msg);
            $('.registerationFormJs').html(t.html);
            $('#logoOtp').addClass('d-none');
            $('.delivery-staff-registration-head').addClass('mb-0');
            startOtpInterval();
        });
        return false;
    };

    loadCalanderFor18Plus = function () {
        var date = new Date();
        date.setFullYear(date.getFullYear() - 18);
        $('.fldDateJs').datepicker('option', {
            maxDate: date,
            yearRange: '1950:' + (new Date).getFullYear(),
            onClose: function () {
                $(this).closest('form').find('.phoneJs').focus();
            }
        });
    }
})();

$(document).ready(function () {
    $('body').on('click', '.removeDocumentJs', function () {
        $(this).closest('.row').remove();
    });

    $(document).on('change', '.documentUploadJs', function () {
        let ele = this;
        if (ele.files && ele.files[0]) {
            var file = ele.files[0];
            var data = new FormData();
            data.append('fIsAjax', 1);
            data.append('document', file);
            $.ajax({
                url: fcom.makeUrl('GuestUser', 'validateDocument'),
                type: "POST",
                data: data,
                dataType: "json",
                processData: false,
                contentType: false,
                success: function (t) {
                    fcom.removeLoader();
                    if (t.status == 0) {
                        $(ele).val('');
                        fcom.displayErrorMessage(t.msg);
                        return;
                    }
                },
                error: function (_jqXHR, _textStatus, _errorThrown) {
                    alert("Error Occurred.");
                }
            });
        }
    });

    loadCalanderFor18Plus();
}); 