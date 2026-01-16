<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
ksort($shippingRates);
$selectedShippingProducts = (object)[];
if (isset($cartOrderData['shopping_cart']['product_shipping_methods']['product'])) {
    $selectedShippingProducts = $cartOrderData['shopping_cart']['product_shipping_methods']['product'];
}
foreach ($shippingRates as $shippedBy => $shippedByItemArr) {
    ksort($shippedByItemArr);
    foreach ($shippedByItemArr as $shipLevel => $items) {
        $data = [];
        switch ($shipLevel) {
            case Shipping::LEVEL_ORDER:
                if (isset($items['products']) && !empty($items['products'])) {
                    $productData = $items['products'];
                    $productInfo = current($productData);

                    if (!isset($productItems[$shippedBy]['title'])) {
                        $productItems[$shippedBy]['title'] = ($shipLevel == Shipping::LEVEL_SHOP) ? $productInfo['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, '');
                    }

                    $shippingCharges = [];
                    if (isset($shippedByItemArr[$shipLevel]['rates'])) {
                        $shippingCharges = $shippedByItemArr[$shipLevel]['rates'];
                    }

                    $data['rates']['totalShippingCost'] = 0;
                    $data['rates']['data'] = $preferredSlots = [];
                    foreach ($productData as $product) {
                        $uploadedTime = AttachedFile::setTimeParam();
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', [$product['selprod_id']]);
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                        $selectedRates = isset($selectedShippingProducts[$product['selprod_id']]) ? $selectedShippingProducts[$product['selprod_id']] : [];
                        if (array_key_exists('mshipapi_cost', $selectedRates)) {
                            $data['rates']['totalShippingCost'] += $selectedRates['mshipapi_cost'];
                            $selectedRates['mshipapi_cost'] = CommonHelper::displayMoneyFormat($selectedRates['mshipapi_cost']);
                        }
                        if (!empty($selectedRates)) {
                            $data['rates']['data'][] = (object)$selectedRates;
                        }
                        if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                            $product['service_slots_count'] = count($product['service_slots']);
                            $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                        }
                        if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                            $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                        }

                        $data['products'][] = $product;
                    }
                    $data['rates']['totalShippingCost'] = CommonHelper::displayMoneyFormat($data['rates']['totalShippingCost']);
                    $data['shipLevel'] = $shipLevel;
                    $data['preferredDeliverySlots'] = $preferredSlots;

                    $productItems[$shippedBy]['data'][] = $data;
                }
                break;
            case Shipping::LEVEL_SHOP:
                foreach ($items as $itemListShopId => $itemList) {
                    $data['products'] = [];
                    if (isset($itemList['products']) && !empty($itemList['products'])) {
                        $shippingOptions = $itemList['shipping_options'] ?? [];
                        $hasDistanceBasedShipping = 0 < count(array_filter($shippingOptions, function ($arr) {
                            return (isset($arr['shiprate_condition_type']) && ShippingRate::CONDITION_TYPE_DISTANCE == $arr['shiprate_condition_type']);
                        }));

                        $productData = $itemList['products'];
                        $productInfo = current($productData);

                        if (!isset($productItems[$shippedBy . '-' . $shipLevel . '-' . $itemListShopId]['title'])) {
                            $productItems[$shippedBy . '-' . $shipLevel . '-' . $itemListShopId]['title'] = ($shipLevel == Shipping::LEVEL_SHOP) ? $productInfo['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, '');
                        }

                        $shippingCharges = [];
                        if (isset($shippedByItemArr[$shipLevel]['rates'])) {
                            $shippingCharges = $shippedByItemArr[$shipLevel]['rates'];
                        }

                        $data['rates']['totalShippingCost'] = 0;
                        $data['rates']['data'] = $preferredSlots = [];
                        foreach ($productData as $product) {
                            $uploadedTime = AttachedFile::setTimeParam();
                            $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', [$product['selprod_id']]);
                            $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                            $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                            $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                            $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                            $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                            if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                                $product['service_slots_count'] = count($product['service_slots']);
                                $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                            }
                            $selectedRates = isset($selectedShippingProducts[$product['selprod_id']]) ? $selectedShippingProducts[$product['selprod_id']] : [];
                            if (array_key_exists('mshipapi_cost', $selectedRates)) {
                                $data['rates']['totalShippingCost'] += $selectedRates['mshipapi_cost'];
                                $selectedRates['mshipapi_cost'] = CommonHelper::displayMoneyFormat($selectedRates['mshipapi_cost']);
                            }
                            if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                                $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                            }

                            $data['rates']['data'][] = (object)$selectedRates;

                            $data['products'][] = $product;
                        }
                        $data['rates']['totalShippingCost'] = CommonHelper::displayMoneyFormat($data['rates']['totalShippingCost']);
                        $data['shipLevel'] = $shipLevel;
                        $data['preferredDeliverySlots'] = $preferredSlots;

                        $productItems[$shippedBy . '-' . $shipLevel . '-' . $itemListShopId]['data'][] = $data;
                    }
                }
                break;
            case Shipping::LEVEL_PRODUCT:
                if (isset($items['products']) && !empty($items['products'])) {
                    $data['rates']['totalShippingCost'] = 0;
                    $data['rates']['data'] = $preferredSlots = [];
                    foreach ($items['products'] as $selProdid => $product) {
                        if (!isset($productItems[$shippedBy]['title'])) {
                            $productItems[$shippedBy]['title'] = $product['shop_name'];
                        }
                        $uploadedTime = AttachedFile::setTimeParam();
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                        if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                            $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                        }
                        $data['products'] = [$product];
                        $data['shipLevel'] = $shipLevel;
                        $data['preferredDeliverySlots'] = $preferredSlots;
                        $selectedRates = isset($selectedShippingProducts[$product['selprod_id']]) ? $selectedShippingProducts[$product['selprod_id']] : (object)[];
                        if (array_key_exists('mshipapi_cost', $selectedRates)) {
                            $data['rates']['totalShippingCost'] += $selectedRates['mshipapi_cost'];
                            $selectedRates['mshipapi_cost'] = CommonHelper::displayMoneyFormat($selectedRates['mshipapi_cost']);
                        }
                        $data['rates']['data'] = [$selectedRates];
                        $productItems[$shippedBy]['data'][] = $data;
                    }
                    $data['rates']['totalShippingCost'] = CommonHelper::displayMoneyFormat($data['rates']['totalShippingCost']);
                }

                if (isset($items['digital_products']) && !empty($items['digital_products'])) {
                    $data['rates']['data'] = [];
                    foreach ($items['digital_products'] as $selProdid => $product) {
                        if (!isset($productItems[$shippedBy]['title'])) {
                            $productItems[$shippedBy]['title'] = $product['shop_name'];
                        }
                        $uploadedTime = AttachedFile::setTimeParam();
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                        if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                            $product['service_slots_count'] = count($product['service_slots']);
                            $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                        }
                        $data['products'] = [$product];
                        $data['shipLevel'] = $shipLevel;
                        if (is_array($selectedShippingProducts) && isset($selectedShippingProducts[$product['selprod_id']])) {
                            $data['rates']['data'][] = $selectedShippingProducts[$product['selprod_id']];
                        }
                        $productItems[$shippedBy]['data'][] = $data;
                    }
                }
                break;
        }
    }
}
