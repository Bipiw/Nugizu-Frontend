<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form layout--' . $formLayout);
$frm->setFormTagAttribute('onsubmit', 'setupFontStyle(this); return(false);');

$fld = $frm->getField('btn_clear');
$fld->addFieldTagAttribute('onclick', 'resetToDefault();');

$googleFontFamily = "Montserrat";
$fontWeight = FatApp::getConfig('CONF_THEME_FONT_WEIGHT', FatUtility::VAR_STRING, "");
$disabled = empty($fontWeight) ? 'disabled="disabled"' : '';

$googleFontFamilyUrl = FatApp::getConfig('CONF_THEME_FONT_FAMILY_URL', FatUtility::VAR_STRING, '');
$themeColor = FatApp::getConfig('CONF_THEME_COLOR', FatUtility::VAR_STRING, "#FF3A59");
$themeColorRgb = FatApp::getConfig('CONF_THEME_COLOR_RGB', FatUtility::VAR_STRING, "255,58,89");
$themeColorHsl = FatApp::getConfig('CONF_THEME_COLOR_HSL', FatUtility::VAR_STRING, "351,100%,61%");

$themeColorInverse = FatApp::getConfig('CONF_THEME_COLOR_INVERSE', FatUtility::VAR_STRING, "#ffffff");
$themeColorInverseRgb = FatApp::getConfig('CONF_THEME_COLOR_INVERSE_RGB', FatUtility::VAR_STRING, "255,255,255");
$themeColorInverseHsl = FatApp::getConfig('CONF_THEME_COLOR_INVERSE_HSL', FatUtility::VAR_STRING, "0,0%,100%");

$secondaryThemeColor = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR', FatUtility::VAR_STRING, "#6DCDEF");
$secondaryThemeColorRgb = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR_RGB', FatUtility::VAR_STRING, "109 205 239");
$secondaryThemeColorHsl = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR_HSL', FatUtility::VAR_STRING, "196,80%,68%");

$secondaryThemeColorInverse = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR_INVERSE', FatUtility::VAR_STRING, "#ffffff");
$secondaryThemeColorInverseRgb = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR_INVERSE_RGB', FatUtility::VAR_STRING, "255,255,255");
$secondaryThemeColorInverseHsl = FatApp::getConfig('CONF_SECONDARY_THEME_COLOR_INVERSE_HSL', FatUtility::VAR_STRING, "0,0%,100%");

if (!empty($googleFontFamilyUrl)) {
    $googleFontFamily = FatApp::getConfig('CONF_THEME_FONT_FAMILY', FatUtility::VAR_STRING, '');
    $googleFontFamily = str_replace("+", " ", explode('-', $googleFontFamily)[0]);

    ?>
    <link href="<?php echo $googleFontFamilyUrl; ?>" rel="stylesheet">
    <?php
}
?>
<main class="main">
    <div class="container">
        <?php $this->includeTemplate('_partial/header/header-breadcrumb.php', [], false); ?>
        <?php echo $frm->getFormTag();
        if (null != $frm->getField('CONF_THEME_FONT_FAMILY_URL')) {
            echo $frm->getFieldHtml('CONF_THEME_FONT_FAMILY_URL');
        }
        ?>
        <div class="card">
            <div class="card-head">
                <div class="card-head-label">
                    <h3 class="card-head-title">
                        Theme Settings
                    </h3>
                </div>
                <div class="card-head-toolbar">
                    <div class="row">
                        <div class="col">
                            <?php
                            $fld = $frm->getField('btn_clear');
                            $fld->addFieldTagAttribute('class', 'btn btn-outline-brand');
                            echo $frm->getFieldHtml('btn_clear'); ?>
                        </div>
                        <div class="col-auto">
                            <?php
                            $fld = $frm->getField('btn_submit');
                            $fld->addFieldTagAttribute('class', 'btn btn-brand');
                            echo $frm->getFieldHtml('btn_submit'); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="color-block">
                            <div class="title">
                                <h6 class="h6">Brand Color</h6>
                                <p class="form-text text-muted">Configure the contrast ratio of text and background
                                    colors. </p>
                            </div>
                            <div class="contrast-checker primaryThemeRating" data-rating="3">
                                <div class="contrast-checker-info">
                                    <?php if (!empty($apiKey)) { ?>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group custom-select-wrap ">
                                                    <label
                                                        class="form-label"><?php echo Labels::getLabel('LBL_FONT_FAMILY', $siteLangId); ?>*</label>
                                                    <input class="form-control form-input" type="search"
                                                        name="CONF_THEME_FONT_FAMILY"
                                                        placeholder="<?php echo Labels::getLabel('LBL_SEARCH_FONTS', $siteLangId); ?>"
                                                        value="<?php echo $googleFontFamily; ?>">
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label
                                                        class="form-label"><?php echo Labels::getLabel('LBL_SELECT_FONT_WEIGHT', $siteLangId); ?>*</label>
                                                    <input class="form-control form-input" name='CONF_THEME_FONT_WEIGHT'
                                                        class='form-control tagify--outside tagifyWeightJs'
                                                        placeholder='<?php echo Labels::getLabel('LBL_SELECT_WEIGHT', $siteLangId); ?>'
                                                        <?php echo $disabled; ?>
                                                        value="<?php echo htmlentities($fontWeight); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="row">
                                        <div class="col-lg-12">

                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="contrast-checker-text-input"><?php echo Labels::getLabel('FRM_PRIMARY_THEME_COLOR', $siteLangId); ?></label>
                                                <div class="color-data colorBlockJs">
                                                    <?php
                                                    $fld = $frm->getField('CONF_THEME_COLOR_RGB');
                                                    $fld->addFieldTagAttribute('class', 'inputRgbJs');

                                                    $fld = $frm->getField('CONF_THEME_COLOR_HSL');
                                                    $fld->addFieldTagAttribute('class', 'inputHslJs');

                                                    echo $frm->getFieldHtml('CONF_THEME_COLOR_RGB');
                                                    echo $frm->getFieldHtml('CONF_THEME_COLOR_HSL');
                                                    ?>
                                                    <div class="color-swatch" title="Selected color">
                                                        <input id="primaryThemeColor" type="color"
                                                            value="<?php echo $themeColor; ?>"
                                                            class="themeColorJs colorPickerJs" name="CONF_THEME_COLOR">
                                                    </div>
                                                    <div class="color-label color-hex">
                                                        <h5><?php echo Labels::getLabel('LBL_HEX', $siteLangId); ?></h5>
                                                        <span class="hex hexJs"><?php echo $themeColor; ?></span>
                                                    </div>
                                                    <div class="color-label color-rgb">
                                                        <h5><?php echo Labels::getLabel('LBL_RGB', $siteLangId); ?></h5>
                                                        <span class="rgb rgbJs"><?php echo $themeColorRgb; ?></span>
                                                    </div>
                                                    <div class="color-label color-hsl">
                                                        <h5><?php echo Labels::getLabel('LBL_HSL', $siteLangId); ?></h5>
                                                        <span class="hsl hslJs"><?php echo $themeColorHsl; ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="contrast-checker-background-input"><?php echo Labels::getLabel('FRM_PRIMARY_THEME_COLOR_INVERSE', $siteLangId); ?></label>
                                                <div class="color-data colorBlockJs">
                                                    <?php
                                                    $fld = $frm->getField('CONF_THEME_COLOR_INVERSE_RGB');
                                                    $fld->addFieldTagAttribute('class', 'inputRgbJs');

                                                    $fld = $frm->getField('CONF_THEME_COLOR_INVERSE_HSL');
                                                    $fld->addFieldTagAttribute('class', 'inputHslJs');

                                                    echo $frm->getFieldHtml('CONF_THEME_COLOR_INVERSE_RGB');
                                                    echo $frm->getFieldHtml('CONF_THEME_COLOR_INVERSE_HSL');
                                                    ?>
                                                    <div class="color-swatch" title="Selected color">
                                                        <input id="primaryThemeColorInverse" type="color"
                                                            value="<?php echo $themeColorInverse; ?>"
                                                            class="themeColorInverseJs colorPickerJs"
                                                            name="CONF_THEME_COLOR_INVERSE">
                                                    </div>
                                                    <div class="color-label color-hex">
                                                        <h5><?php echo Labels::getLabel('LBL_HEX', $siteLangId); ?></h5>
                                                        <span class="hex hexJs"><?php echo $themeColorInverse; ?></span>
                                                    </div>
                                                    <div class="color-label color-rgb">
                                                        <h5><?php echo Labels::getLabel('LBL_RGB', $siteLangId); ?></h5>
                                                        <span
                                                            class="rgb rgbJs"><?php echo $themeColorInverseRgb; ?></span>
                                                    </div>
                                                    <div class="color-label color-hsl">
                                                        <h5><?php echo Labels::getLabel('LBL_HSL', $siteLangId); ?></h5>
                                                        <span
                                                            class="hsl hslJs"><?php echo $themeColorInverseHsl; ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <label class="form-label">Contrast</label>
                                            <div class="contrast-checker-contrast primaryThemeContrast">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-muted form-text pt-4 primaryThemeText">
                                        <span>Good contrast for small text (below 18pt) and
                                            great contrast
                                            for large text (above 18pt or bold above
                                            14pt).</span>
                                    </div>
                                </div>
                                <div class="contrast-checker-preview"
                                    style="background-color: rgb(0, 47, 255); color: rgb(255, 255, 255);">
                                    <span class="contrast-checker-preview-txt">Preview:</span>
                                    <div class="lblText"></div>

                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="color-block">
                            <div class="title">
                                <h6 class="h6">Secondary color</h6>
                                <p class="form-text text-muted">Configure the contrast ratio of text and background
                                    colors. </p>
                            </div>
                            <div class="form contrast-checker secondaryThemeRating" data-rating="4">
                                <div class="contrast-checker-info">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="contrast-checker-text-input"><?php echo Labels::getLabel('FRM_SECONDARY_THEME_COLOR', $siteLangId); ?></label>
                                                <div class="color-data colorBlockJs">
                                                    <?php
                                                    $fld = $frm->getField('CONF_SECONDARY_THEME_COLOR_RGB');
                                                    $fld->addFieldTagAttribute('class', 'inputRgbJs');

                                                    $fld = $frm->getField('CONF_SECONDARY_THEME_COLOR_HSL');
                                                    $fld->addFieldTagAttribute('class', 'inputHslJs');

                                                    echo $frm->getFieldHtml('CONF_SECONDARY_THEME_COLOR_RGB');
                                                    echo $frm->getFieldHtml('CONF_SECONDARY_THEME_COLOR_HSL');
                                                    ?>
                                                    <div class="color-swatch" title="Selected color">
                                                        <input id="secondaryThemeColor" type="color"
                                                            value="<?php echo $secondaryThemeColor; ?>"
                                                            class="themeColorJs colorPickerSecondaryJs"
                                                            name="CONF_SECONDARY_THEME_COLOR">
                                                    </div>
                                                    <div class="color-label color-hex">
                                                        <h5><?php echo Labels::getLabel('LBL_HEX', $siteLangId); ?></h5>
                                                        <span
                                                            class="hex hexJs"><?php echo $secondaryThemeColor; ?></span>
                                                    </div>
                                                    <div class="color-label color-rgb">
                                                        <h5><?php echo Labels::getLabel('LBL_RGB', $siteLangId); ?></h5>
                                                        <span
                                                            class="rgb rgbJs"><?php echo $secondaryThemeColorRgb; ?></span>
                                                    </div>
                                                    <div class="color-label color-hsl">
                                                        <h5><?php echo Labels::getLabel('LBL_HSL', $siteLangId); ?></h5>
                                                        <span
                                                            class="hsl hslJs"><?php echo $secondaryThemeColorHsl; ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="contrast-checker-background-input"><?php echo Labels::getLabel('FRM_SECONDARY_THEME_COLOR_INVERSE', $siteLangId); ?></label>
                                                <div class="color-data colorBlockJs">
                                                    <?php
                                                    $fld = $frm->getField('CONF_SECONDARY_THEME_COLOR_INVERSE_RGB');
                                                    $fld->addFieldTagAttribute('class', 'inputRgbJs');

                                                    $fld = $frm->getField('CONF_SECONDARY_THEME_COLOR_INVERSE_HSL');
                                                    $fld->addFieldTagAttribute('class', 'inputHslJs');

                                                    echo $frm->getFieldHtml('CONF_SECONDARY_THEME_COLOR_INVERSE_RGB');
                                                    echo $frm->getFieldHtml('CONF_SECONDARY_THEME_COLOR_INVERSE_HSL');
                                                    ?>
                                                    <div class="color-swatch" title="Selected color">
                                                        <input id="secondaryThemeColorInverse" type="color"
                                                            value="<?php echo $secondaryThemeColorInverse; ?>"
                                                            class="themeColorInverseJs colorPickerSecondaryJs"
                                                            name="CONF_SECONDARY_THEME_COLOR_INVERSE">
                                                    </div>
                                                    <div class="color-label color-hex">
                                                        <h5><?php echo Labels::getLabel('LBL_HEX', $siteLangId); ?></h5>
                                                        <span
                                                            class="hex hexJs"><?php echo $secondaryThemeColorInverse; ?></span>
                                                    </div>
                                                    <div class="color-label color-rgb">
                                                        <h5><?php echo Labels::getLabel('LBL_RGB', $siteLangId); ?></h5>
                                                        <span
                                                            class="rgb rgbJs"><?php echo $secondaryThemeColorInverseRgb; ?></span>
                                                    </div>
                                                    <div class="color-label color-hsl">
                                                        <h5><?php echo Labels::getLabel('LBL_HSL', $siteLangId); ?></h5>
                                                        <span
                                                            class="hsl hslJs"><?php echo $secondaryThemeColorInverseHsl; ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <label class="form-label">Contrast</label>
                                            <div class="contrast-checker-contrast secondaryThemeContrast"> </div>
                                        </div>
                                    </div>

                                    <button class="btn btn-link dropdown-toggle" type="button" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Click to fix
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Adjust text color</a></li>
                                        <li><a class="dropdown-item" href="#">Adjust background color</a></li>
                                        <li><a class="dropdown-item" href="#">Adjust both colors</a></li>
                                    </ul>

                                    <div class="text-muted form-text pt-4 secondaryThemeText">
                                        <span>Good contrast for small text (below 18pt) and
                                            great contrast
                                            for large text (above 18pt or bold above
                                            14pt).</span>

                                    </div>
                                </div>
                                <div class="contrast-checker-preview"
                                    style="background-color: rgb(0, 47, 255); color: rgb(255, 255, 255);">
                                    <span class="contrast-checker-preview-txt">Preview:</span>
                                    <div class="lblText"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="mt-2">How does it work?</h5>
                <p class="text">
                    This tool follows the Web Content Accessibility Guidelines (WCAG), which are a series of
                    recommendations for making the web more accessible.<br>Regarding colors, the standard defines two
                    levels of contrast ratio: AA (minimum contrast) and AAA (enhanced contrast).<br>The level AA
                    requires a contrast ratio of at least 4.5:1 for normal text and 3:1 for large text (at least 18pt)
                    or bold text.<br>The level AAA requires a contrast ratio of at least 7:1 for normal text and 4.5:1
                    for large text or bold text.
                </p>

            </div>
        </div>
        </form>
        <?php echo $frm->getExternalJS(); ?>
    </div>
</main>