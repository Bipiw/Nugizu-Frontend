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

        var afile_attachment_type = $('.slideAttachmentTypeJs').val();
        /* 2: Video */
        if ('undefined' != typeof afile_attachment_type && 2 == afile_attachment_type) {
            if (!$($("#slideMediaFormJs").get(0)).validate()) {
                $('input[name="dropzoneInput"]').val("");
                return;
            }
        }
        loadImageCropper(inputBtn);
    }
}

$(document).on('change', '#imageLanguageJs', function (e) {
    e.stopPropagation();
    let langId = $(this).val();
    let recordId = $(this).closest("form").find('input[name="slide_id"]').val();
    let slideScreen = $(this).closest("form").find('[name="slide_screen"]').val();
    loadImages(recordId, 'THUMB', slideScreen, langId);
});

var cropper;
(function () {
    cropImage = function (file, options, callback, inputBtn) {
        $('#loader-js').remove();
        var uploadedImageType = '';
        var container = document.querySelector('.img-container');
        if (/^image\/\w+/.test(file.type)) {
            uploadedImageType = file.type;
            var uploadedImageName = file.name;
            $('#new-img').attr('src', URL.createObjectURL(file));
            var image = container.getElementsByTagName('img').item(0);
        } else if (typeof file.src != 'undefined') {
            console.log('b');
            var image = file;
            var uploadedImageType = 'image/png';
            var uploadedImageName = 'cropped.png';
        } else {
            window.alert('Please choose an image file.');
        }

        cropper = new Cropper(image, options);
        var originalImageURL = image.src;
        var uploadedImageURL;

        document.querySelector('.mediaCropButtonsJs').onclick = function (event) {
            var e = event || window.event;
            var target = e.target || e.srcElement;
            var cropped;
            var result;
            var input;
            var data;
            if (!cropper) {
                return;
            }

            while (target !== this) {
                if (target.getAttribute('data-method')) {
                    break;
                }

                target = target.parentNode;
            }

            if (target === this || target.disabled || target.className.indexOf('disabled') > -1) {
                return;
            }

            data = {
                method: target.getAttribute('data-method'),
                target: target.getAttribute('data-bs-target'),
                option: target.getAttribute('data-option') || undefined,
                secondOption: target.getAttribute('data-second-option') || undefined
            };

            cropped = cropper.cropped;

            if (data.method) {
                if (typeof data.target !== 'undefined') {
                    input = document.querySelector(data.target);

                    if (!target.hasAttribute('data-option') && data.target && input) {
                        try {
                            data.option = JSON.parse(input.value);
                        } catch (e) {
                            console.log(e.message);
                        }
                    }
                }
                switch (data.method) {

                    case 'rotate':
                        if (cropped && options.viewMode > 0) {
                            cropper.clear();
                        }

                        break;

                    case 'getCroppedCanvas':
                        $('.mediaCropButtonsJs').find('[data-method="getCroppedCanvas"]').prop("disabled", true);
                        $('.imgContainerJs').prepend(fcom.getLoader());
                        try {
                            data.option = JSON.parse(data.option);
                        } catch (e) {

                        }

                        if (uploadedImageType === 'image/jpeg') {
                            if (!data.option) {
                                data.option = {};
                            }

                            data.option.fillColor = '#fff';
                        }

                        break;
                }

                result = cropper[data.method](data.option, data.secondOption);
                switch (data.method) {
                    case 'rotate':
                        if (cropped && options.viewMode > 0) {
                            cropper.crop();
                        }

                        break;

                    case 'scaleX':
                    case 'scaleY':
                        target.setAttribute('data-option', -data.option);
                        break;

                    case 'getCroppedCanvas':
                        if (result) {
                            var formData = new FormData($('#slideMediaFormJs').get(0));
                            var canvas;
                            canvas = cropper.clear().getCroppedCanvas();
                            canvas.toBlob(function (blob) {
                                formData.append('org_image', blob, 'org' + uploadedImageName);
                                result.toBlob(function (blobs) {
                                    formData.append('cropped_image', blobs, uploadedImageName);
                                    formData.append("action", "avatar");
                                    if (inputBtn) {
                                        /* var frmName = $(inputBtn).attr('data-frm');*/
                                        var frmName = $(inputBtn).closest('form').attr('name');
                                        formData.append("frmName", frmName);
                                    }
                                    var fileType = $(inputBtn).attr('data-file_type');
                                    if (typeof fileType !== typeof undefined && fileType !== false) {
                                        formData.append("file_type", fileType);
                                    }
                                    window[callback](formData);
                                    setTimeout(function () {
                                        $('.mediaCropButtonsJs').find('[data-method="getCroppedCanvas"]').prop("disabled", false);
                                    }, 1000);
                                }, uploadedImageType);
                            }, uploadedImageType);
                        }

                        break;

                    case 'destroy':
                        cropper = null;

                        if (uploadedImageURL) {
                            URL.revokeObjectURL(uploadedImageURL);
                            uploadedImageURL = '';
                            image.src = originalImageURL;
                        }

                        break;
                }

                if (typeof result === 'object' && result !== cropper && input) {
                    try {
                        input.value = JSON.stringify(result);
                    } catch (e) {
                        console.log(e.message);
                    }
                }
            }
        };

        // Import image
        var inputImage = document.getElementById('inputImage');
        if (URL) {
            inputImage.onchange = function () {
                var files = this.files;
                var file;

                if (cropper && files && files.length) {
                    file = files[0];

                    if (/^image\/\w+/.test(file.type)) {
                        uploadedImageType = file.type;
                        uploadedImageName = file.name;

                        if (uploadedImageURL) {
                            URL.revokeObjectURL(uploadedImageURL);
                        }

                        image.src = uploadedImageURL = URL.createObjectURL(file);
                        cropper.destroy();
                        cropper = new Cropper(image, options);
                        inputImage.value = null;
                    } else {
                        window.alert('Please choose an image file.');
                    }
                }
            };
        } else {
            inputImage.disabled = true;
            inputImage.parentNode.className += ' disabled';
        }
    }
})();


