<?php

class ShipRocketSettingsController extends ShippingServicesSettingsController
{
    private const KEY_NAME = 'ShipRocket';
    public static function form(int $langId)
    {
        $frm = new Form('frm' . self::KEY_NAME);

        $plugin = LibHelper::callPlugin(self::KEY_NAME, [$langId], $error, $langId, false);
        $labelsArr = $plugin->getFormFieldsArr();
        foreach ($labelsArr as $colName => $colLabel) {
            $fieldFn = ('password' == strtolower($colName)) ? 'addPasswordField' : 'addTextBox';
            $fld = $frm->$fieldFn($colLabel, $colName);
            $fld->requirement->setRequired(true);
        }

        $fld = $frm->addCheckBox(Labels::getLabel("FRM_ALWAYS_USE_SHOP_ADDRESS", $langId), 'use_shop_address', 1, array(), true, 0);
        HtmlHelper::configureSwitchForCheckbox($fld);
        return $frm;
    }

    public static function getMaskedFieldArray(): array
    {
        return ['email', 'password'];
    }
}
