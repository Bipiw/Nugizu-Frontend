<?php

class YocoSettingsController extends PaymentMethodSettingsController
{
    public static function getMaskedFieldArray(): array
    {
        return ['public_key', 'secret_key', 'live_public_key', 'live_secret_key'];
    }
}
