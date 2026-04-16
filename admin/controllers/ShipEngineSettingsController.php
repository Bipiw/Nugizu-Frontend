<?php

class ShipEngineSettingsController extends ShippingServicesSettingsController
{
    public static function getMaskedFieldArray(): array
    {
        return ['api_key', 'live_api_key'];
    }
}
