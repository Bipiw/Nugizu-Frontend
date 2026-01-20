<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
ksort($shippingRates);

foreach ($shippingRates as $shippedBy => $shippedByItemArr) {
    ksort($shippedByItemArr);
    foreach ($shippedByItemArr as $shipLevel => $items) {
        $data = [];
        switch ($shipLevel) {
            case Shipping::LEVEL_ORDER:
                if (isset($items['products']) && !empty($items['products'])) {
                    $productData = $items['products'];
                    $productInfo = current($productData);
                    if (!isset($productItems[$shippedBy . '-' . $shipLevel]['title'])) {
                        $productItems[$shippedBy . '-' . $shipLevel]['title'] = ($shipLevel == Shipping::LEVEL_SHOP) ? $productInfo['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, '');
                    }

                    $shippingCharges = [];
                    if (isset($shippedByItemArr[$shipLevel]['rates'])) {
                        $shippingCharges = $shippedByItemArr[$shipLevel]['rates'];
                    }

                    $data['rates']['data'] = [];
                    if (count($shippingCharges) > 0) {
                        $name = current($shippingCharges)['code'];
                        $data['rates']['code'] =  $name;
                        foreach ($shippingCharges as $key => $shippingcharge) {
                            if (!empty($orderShippingData)) {
                                foreach ($orderShippingData as $shipdata) {
                                    if ($shipdata['opshipping_code'] == $name && ($key == $shipdata['opshipping_carrier_code'] . "|" . $shipdata['opshipping_label'] || $key == $shipdata['opshipping_rate_id'])) {
                                        $data['rates']['selected'] = $key;
                                        break;
                                    }
                                }
                            }

                            $data['rates']['data'][] = [
                                'title' => $shippingcharge['title'],
                                'cost' => CommonHelper::displayMoneyFormat($shippingcharge['cost']),
                                'id' => $shippingcharge['id'],
                                'carrier_code' => $shippingcharge['carrier_code'],
                                'service_code' => $key,
                            ];
                        }
                    }
                    $preferredSlots = [];
                    foreach ($productData as $product) {
                        $uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);

                        if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                            $product['service_slots_count'] = count($product['service_slots']);
                            $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                            if (false === SellerProduct::isPriceHidden($product['selprod_hide_price'], $product['shop_rfq_enabled'])) {
                                $product['shop_ship_by_me'] = Product::getShopIdForSlots($product['shop_id'], $product['shop_ship_by_me']) != 0 ? 1 : 0;
                            }
                        }
                        if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                            $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                        }
                        $data['products'][] = $product;
                    }
                    $data['preferredDeliverySlots'] = $preferredSlots;
                    $data['shipLevel'] = $shipLevel;

                    $shippingOptions = $items['shipping_options'] ?? [];
                    $hasDistanceBasedShipping = 0 < count(array_filter($shippingOptions, function ($arr) {
                        return (isset($arr['shiprate_condition_type']) && ShippingRate::CONDITION_TYPE_DISTANCE == $arr['shiprate_condition_type']);
                    }));

                    $data['hasDistanceBasedShipping'] = $hasDistanceBasedShipping;
                    $productItems[$shippedBy . '-' . $shipLevel]['data'][] = $data;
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
                            if ($hasDistanceBasedShipping) {
                                $title = $productInfo['shop_name'];
                            } else {
                                $title = ($shipLevel == Shipping::LEVEL_SHOP) ? $productInfo['shop_name'] : FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, null, '');
                            }

                            $productItems[$shippedBy . '-' . $shipLevel . '-' . $itemListShopId]['title'] = $title;
                        }

                        $shippingCharges = [];
                        if (isset($shippedByItemArr[$shipLevel][$itemListShopId]['rates'])) {
                            foreach ($shippedByItemArr[$shipLevel][$itemListShopId]['rates'] as $shipRates) {
                                if ($shipRates['shipprofile_user_id'] != $productInfo['psbs_user_id']) {
                                    continue;
                                }
                                $shippingCharges[$shipRates['id']] = $shipRates;
                            }
                        }

                        $data['rates']['data'] = [];
                        if (count($shippingCharges) > 0) {
                            $name = current($shippingCharges)['code'];
                            $data['rates']['code'] =  $name;
                            foreach ($shippingCharges as $key => $shippingcharge) {
                                if (!empty($orderShippingData)) {
                                    foreach ($orderShippingData as $shipdata) {
                                        if ($shipdata['opshipping_code'] == $name && ($key == $shipdata['opshipping_carrier_code'] . "|" . $shipdata['opshipping_label'] || $key == $shipdata['opshipping_rate_id'])) {
                                            $data['rates']['selected'] = $key;
                                            break;
                                        }
                                    }
                                }

                                $data['rates']['data'][] = [
                                    'title' => $shippingcharge['title'],
                                    'cost' => CommonHelper::displayMoneyFormat($shippingcharge['cost']),
                                    'id' => $shippingcharge['id'],
                                    'carrier_code' => $shippingcharge['carrier_code'],
                                    'service_code' => $key,
                                ];
                            }
                        }
                        $preferredSlots = [];
                        foreach ($productData as $product) {
                            $uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
                            $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                            $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                            $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                            $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                            $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                            $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                            if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                                $product['service_slots_count'] = count($product['service_slots']);
                                $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                                if (false === SellerProduct::isPriceHidden($product['selprod_hide_price'], $product['shop_rfq_enabled'])) {
                                    $product['shop_ship_by_me'] = Product::getShopIdForSlots($product['shop_id'], $product['shop_ship_by_me']) != 0 ? 1 : 0;
                                }
                            }
                            if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                                $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                            }
                            $data['products'][] = $product;
                        }
                        $data['preferredDeliverySlots'] = $preferredSlots;
                        $data['shipLevel'] = $shipLevel;
                        $data['hasDistanceBasedShipping'] = $hasDistanceBasedShipping;
                        $productItems[$shippedBy . '-' . $shipLevel . '-' . $itemListShopId]['data'][] = $data;
                    }
                }
                break;
            case Shipping::LEVEL_PRODUCT:
                if (isset($items['products']) && !empty($items['products'])) {
                    foreach ($items['products'] as $selProdid => $product) {
                        if (!isset($productItems[$shippedBy]['title'])) {
                            $productItems[$shippedBy]['title'] = $product['shop_name'];
                        }

                        $priceListCount = isset($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']]) ? count($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']]) : 0;
                        $data['rates']['data'] = [];
                        if ($priceListCount > 0) {
                            $name = current($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']])['code'];
                            $data['rates']['code'] =  $name;
                            foreach ($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']] as $key => $shippingcharge) {
                                if (!empty($orderShippingData)) {
                                    foreach ($orderShippingData as $shipdata) {
                                        if ($shipdata['opshipping_code'] == $name && ($key == $shipdata['opshipping_carrier_code'] . "|" . $shipdata['opshipping_label'] || $key == $shipdata['opshipping_rate_id'])) {
                                            $data['rates']['selected'] = $key;
                                            break;
                                        }
                                    }
                                }
                                $plugin = new Plugin();
                                $keyName = $plugin->getDefaultPluginKeyName(Plugin::TYPE_SHIPPING_SERVICES);
                                $data['rates']['data'][] = [
                                    'title' => $shippingcharge['title'],
                                    'cost' => CommonHelper::displayMoneyFormat($shippingcharge['cost']),
                                    'id' => (MOBILE_APP_API_CALL && ('ShipStationShipping' == $keyName)) ? $key : $shippingcharge['id'],
                                    'carrier_code' => $shippingcharge['carrier_code'],
                                    'service_code' => $key,
                                ];
                            }
                        }
                        $preferredSlots = [];
                        $uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        if (Product::PRODUCT_TYPE_PHYSICAL == $product['product_type'] && $fulfillmentType == Shipping::FULFILMENT_INSTANT_DELIVERY) {
                            $preferredSlots[] = CommonHelper::getSlotData($preferredDeliverySlots, $product['selprod_id']);
                        }
                        $data['products'] = [$product];
                        $data['shipLevel'] = $shipLevel;
                        $data['preferredDeliverySlots'] = $preferredSlots;

                        $shippingOptions = $items['shipping_options'][$product['selprod_id']] ?? [];
                        $hasDistanceBasedShipping = 0 < count(array_filter($shippingOptions, function ($arr) {
                            return (isset($arr['shiprate_condition_type']) && ShippingRate::CONDITION_TYPE_DISTANCE == $arr['shiprate_condition_type']);
                        }));

                        $data['hasDistanceBasedShipping'] = $hasDistanceBasedShipping;
                        $productItems[$shippedBy]['data'][] = $data;
                    }
                }

                if (isset($items['digital_products']) && !empty($items['digital_products'])) {
                    foreach ($items['digital_products'] as $selProdid => $product) {
                        if (!isset($productItems[$shippedBy]['title'])) {
                            $productItems[$shippedBy]['title'] = $product['shop_name'];
                        }

                        $priceListCount = isset($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']]) ? count($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']]) : 0;
                        $data['rates']['data'] = [];
                        if ($priceListCount > 0) {
                            $name = current($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']])['code'];
                            $data['rates']['code'] =  $name;
                            foreach ($shippedByItemArr[$shipLevel]['rates'][$product['selprod_id']] as $key => $shippingcharge) {
                                if (!empty($orderShippingData)) {
                                    foreach ($orderShippingData as $shipdata) {
                                        if ($shipdata['opshipping_code'] == $name && ($key == $shipdata['opshipping_carrier_code'] . "|" . $shipdata['opshipping_label'] || $key == $shipdata['opshipping_rate_id'])) {
                                            $data['rates']['selected'] = $key;
                                            break;
                                        }
                                    }
                                }
                                $data['rates']['data'][] = [
                                    'title' => $shippingcharge['title'],
                                    'cost' => CommonHelper::displayMoneyFormat($shippingcharge['cost']),
                                    'id' => $shippingcharge['id'],
                                    'carrier_code' => $shippingcharge['carrier_code'],
                                    'service_code' => $key,
                                ];
                            }
                        }
                        $uploadedTime = AttachedFile::setTimeParam($product['product_updated_on']);
                        $product['productUrl'] = UrlHelper::generateFullUrl('Products', 'View', array($product['selprod_id']));
                        $product['shopUrl'] = UrlHelper::generateFullUrl('Shops', 'View', array($product['shop_id']));
                        $product['imageUrl'] = UrlHelper::getCachedUrl(UrlHelper::generateFullFileUrl('image', 'product', array($product['product_id'], ImageDimension::VIEW_THUMB, $product['selprod_id'], 0, $siteLangId)) . $uploadedTime, CONF_IMG_CACHE_TIME, '.jpg');
                        $product['discount'] = ($product['selprod_price'] > $product['theprice']) ? CommonHelper::showProductDiscountedText($product, $siteLangId) : '';
                        $product['theprice'] = CommonHelper::displayMoneyFormat($product['theprice']);
                        $product['selprod_price'] = CommonHelper::displayMoneyFormat($product['selprod_price']);
                        if (Product::PRODUCT_TYPE_SERVICE == $product['product_type']) {
                            $product['service_slots_count'] = count($product['service_slots']);
                            $product['service_slots'] = CommonHelper::setSlotsForMobile($product['service_slots']);
                            if (false === SellerProduct::isPriceHidden($product['selprod_hide_price'], $product['shop_rfq_enabled'])) {
                                $product['shop_ship_by_me'] = Product::getShopIdForSlots($product['shop_id'], $product['shop_ship_by_me']) != 0 ? 1 : 0;
                            }
                        }
                        $data['products'] = [$product];
                        $data['shipLevel'] = $shipLevel;

                        $productItems[$shippedBy]['data'][] = $data;
                    }
                }
                break;
        }
    }
}
