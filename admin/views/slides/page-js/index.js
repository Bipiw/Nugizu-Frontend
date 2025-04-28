$(document).ready(function () {
    bindSortable();
});
$(document).ajaxComplete(function () {
    bindSortable();
});

bindSortable = function () {
    if (1 > $('[data-field="dragdrop"]').length) {
        return;
    }
    $("#listingTableJs > tbody").sortable({
        handle: '.handleJs',
        helper: fixWidthHelper,
        start: fixPlaceholderStyle,
        update: function (event, ui) {
            fcom.displayProcessing();
            $('.listingTableJs').prepend(fcom.getLoader());

            var order = $(this).sortable('toArray');
            var data = '';
            const bindData = new Promise((resolve, reject) => {
                for (let i = 0; i < order.length; i++) {
                    data += 'record_ids[]=' + order[i];
                    if (i + 1 < order.length) {
                        data += '&';
                    }
                }
                resolve(data);
            });
            bindData.then(
                function (value) {
                    fcom.ajax(fcom.makeUrl(controllerName, 'updateOrder'), value, function (res) {
                        fcom.removeLoader();
                        fcom.closeProcessing();
                        var ans = $.parseJSON(res);
                        if (ans.status == 1) {
                            fcom.displaySuccessMessage(ans.msg);
                            return;
                        }
                        fcom.displayErrorMessage(ans.msg);
                    });
                },
                function (error) {
                    fcom.removeLoader();
                    fcom.closeProcessing();
                }
            );
        },
    });
}

deleteMedia = function (recordId, afileId, fileType, langId, slideScreen) {
    if (!confirm(langLbl.confirmDelete)) { return; }
    fcom.updateWithAjax(fcom.makeUrl(controllerName, 'removeMedia'), { recordId, afileId, fileType, langId, slideScreen }, function (t) {
        fcom.displaySuccessMessage(t.msg);
        loadImages(recordId, 'THUMB', slideScreen, langId);
        reloadList();
        $('.resetModalFormJs').click();
    });
};

mediaForm = function (recordId, langId = 0, slide_screen = 1) {
    if (false === checkControllerName()) {
        return false;
    }

    fcom.updateWithAjax(fcom.makeUrl(controllerName, "media", [recordId, langId, slide_screen]), "",
        function (t) {
            fcom.closeProcessing();
            fcom.removeLoader();
            $.ykmodal(t.html, false, "modal-dialog-vertical-md");
        }
    );
};

loadImages = function (recordId, imageType, slide_screen, langId) {
    fcom.updateWithAjax(fcom.makeUrl(controllerName, 'images'), { recordId, imageType, langId, slide_screen }, function (t) {
        fcom.closeProcessing();
        fcom.removeLoader();
        $('#imageListingJs').html(t.html);
    });
};

generateAiImage = function (obj) {
    var frm = $(obj).closest("form")[0];
    if (!$(frm).validate()) {
        return;
    }
    var data = fcom.frmData(frm);
    var keyword = $(frm.input_keyword).val();
    data += '&keyword=' + keyword;
    fcom.updateWithAjax(fcom.makeUrl('Slides', 'generateImage', []), data, function (t) {
        $(frm.input_keyword).val('');
        loadImages(t.recordId, 'THUMB', t.slideScreen, t.langId);
    });
    reloadList();
};


uploadSlideImage = function (inputBtn) {
    if (inputBtn.files && inputBtn.files[0]) {
        if (!validateFileUpload(inputBtn.files[0])) {
            return;
        }

        var afile_attachment_type = $('.slideAttachmentTypeJs').val()
            ;
        /* 2: Video */
        if ('undefined' != typeof afile_attachment_type && 2 == afile_attachment_type) {
            if (!$($("#slideMediaFormJs").get(0)).validate()) {
                $('input[name="dropzoneInput"]').val("");
                return;
            }
            var file = inputBtn.files[0];
            var formData = new FormData($('#slideMediaFormJs').get(0));
            formData.append('cropped_image', file);
            formData.append('frmName', $('#slideMediaFormJs').attr('name'));
            uploadImages(formData);
        } else {
            loadImageCropper(inputBtn);
        }
    }
}

$(document).on('change', '#imageLanguageJs', function (e) {
    e.stopPropagation();
    let langId = $(this).val();
    let recordId = $(this).closest("form").find('input[name="slide_id"]').val();
    let slideScreen = $(this).closest("form").find('[name="slide_screen"]').val();
    loadImages(recordId, 'THUMB', slideScreen, langId);
});

