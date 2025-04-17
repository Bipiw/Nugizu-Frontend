(function() {
    $(document).on('change', '#brandlogoLanguageJs', function() {
        var lang_id = $(this).val();
        var brand_id = $(this).closest("form").find('input[name="brand_id"]').val();
        loadImages(brand_id, 'logo', 0, lang_id);
    });

    $(document).on('change', '#brandBannerLanguageJs', function() {
        var lang_id = $(this).val();
        var brand_id = $(this).closest("form").find('input[name="brand_id"]').val();
        var slide_screen = $("#slideScreenJs").val();
        loadImages(brand_id, 'image', slide_screen, lang_id);
    });

    generateAiImage = function (obj) {
        var frm = $(obj).closest("form")[0];
        if (!$(frm).validate()) {
            return;
        }
        var data = fcom.frmData(frm);
        var keyword = $(frm.input_keyword).val();
        data += '&keyword=' + keyword;
        fcom.updateWithAjax(fcom.makeUrl('Brands', 'generateImage', []), data, function (t) {
            $(frm.input_keyword).val('');
            if(0 < t.slideScreen){
                loadImages(t.recordId, 'image', t.slideScreen, t.langId);
            } else {
                loadImages(t.recordId, 'logo', t.slideScreen, t.langId);
            }
            
        });
        return;
    };
})();