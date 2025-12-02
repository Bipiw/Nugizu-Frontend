<?php

use Automattic\WooCommerce\Client;

class Woocommerce extends DataMigrationBase
{

    public const KEY_NAME = __CLASS__;

    public $requiredKeys;

    private $nextLink = [];

    public $langId;
    public const SELLER_EMAIL_ID = 'woocommerceseller@dummyid.com';
    public const SHOP_CITY = 'mohali';
    public const SHOP_COUNTRY_CODE = 'IN';
    public const SHOP_COUNTRY_NAME = 'India';
    public const SHOP_STATE_CODE = 'PB';
    public const SHOP_STATE_NAME = 'Punjab';
    public const SHOP_POSTALCODE = '160055';
    public const BRAND_ID = 1;
    public const CUSTOMER = 'customer';
    public const CATEGORY = 'category';
    public const BRAND = 'brand';
    public const PRODUCT = 'product';
    public const ORDERS = 'orders';
    /**
     * init
     *
     * @return void
     */
    public function __construct(int $langId, int $userId = 0)
    {

        $this->langId = $langId;
        $this->userId = $userId;
        if (1 > $this->langId) {
            $this->langId = CommonHelper::getLangId();
        }
    }

    public function init()
    {

        if ($this->vendorType === DataMigration::SINGLE_VENDOR && 1 > $this->userId) {
            $this->error = 'User id is not set';
            return false;
        }

        $this->requiredKeys = ['shop_url', 'consumer_key', 'consumer_secret', 'conversion_rate'];
        return $this->validateSettings();
    }

    public function getUsers()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_USER);

        $paginationParam = $this->getData($paginationSavedString);
        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }

        $paginationParam = $paginationParam === null ? 1 :  $paginationParam;
        $this->nextLink = $paginationParam;
        $param = ['per_page' => 50, 'page' => $paginationParam];

        $users = $this->get(self::CUSTOMER, $param);
        $mappedUsers = [];

        if (1 > count($users)) {
            $this->nextLink = [];
            return $mappedUsers;
        }

        foreach ($users as $key => $user) {
            $mappedUser = array(
                'user_name' => $user->first_name . " " . $user->last_name,
                'user_phone' => $user->billing->phone,
                'credential_email' => $user->email,
                'user_preferred_dashboard' => User::USER_BUYER_DASHBOARD,
                'user_registered_initially_for' => User::USER_TYPE_BUYER,
                'user_verify' => 1,
                'user_active' => 1,
                'user_is_buyer' => 1,
                'user_is_supplier' => 0,
                'user_is_advertiser' => 0,
                'credential_username' => '',
                'id' => $user->id
            );

            $mappedAddress[] = array(
                'addr_title' => $user->billing->first_name . ' ' . $user->billing->last_name,
                'addr_name' => $user->billing->first_name . ' ' . $user->billing->last_name,
                'addr_address1' => $user->billing->address_1 ?? '',
                'addr_address2' => $user->billing->address_2 ?? '',
                'addr_city' => $user->billing->city ?? '',
                'addr_zip' => $user->billing->postcode ?? '',
                'addr_phone' => $user->billing->phone ?? '',
                'addr_is_default' => 0,
                'country_code' => $user->billing->country ?? '',
                'country_name' => $user->billing->country ?? '',
                'state_code' => $user->billing->state ?? '',
                'state_name' => $user->billing->state ?? '',
            );

            $mappedUsers[] = $mappedUser + array('addresses' => $mappedAddress);
        }


        return $mappedUsers;
    }

    public function getSellers()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_SELLER);
        $paginationParam = $this->getData($paginationSavedString);
        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }

        $mappedSellers = [];
        $mappedSeller = array(
            'user_name' => 'Woocommerce seller',
            'user_phone' => '',
            'credential_email' => self::SELLER_EMAIL_ID,
            'user_preferred_dashboard' => User::USER_SELLER_DASHBOARD,
            'user_registered_initially_for' => User::USER_TYPE_SELLER,
            'user_verify' => 1,
            'user_active' => 1,
            'user_is_buyer' => 1,
            'user_is_supplier' => 1,
            'user_is_advertiser' => 1,
            'credential_username' => '',
            'profile_photo' => '',
            'id' => '',
        );

        $shop = array(
            'shop_identifier' => 'woocommerce wordpress shop identifier',
            'shop_name' => 'E-commerce Store',
            'urlrewrite_custom' => '',
            'shop_contact_person' => '',
            'shop_phone' => '',
            'shop_city' => self::SHOP_CITY,
            'shop_country_code' => self::SHOP_COUNTRY_CODE,
            'shop_country_name' => self::SHOP_COUNTRY_NAME,
            'shop_state_code' => self::SHOP_STATE_CODE,
            'shop_state_name' => self::SHOP_STATE_NAME,
            'shop_postalcode' => self::SHOP_POSTALCODE,
            'shop_active' => 1,
            'shop_cod_min_wallet_balance' => 0,
            'shop_fulfillment_type' => Shipping::FULFILMENT_SHIP_AND_PICKUP,
            'shop_return_age' => 0,
            'shop_cancellation_age' => 0,
            'shop_seller_info' => '',
            'shop_description' => '',
            'shop_payment_policy' => '',
            'shop_banner' => '',
            'shop_logo' => '',
            'shop_supplier_display_status' => 1
        );

        $mappedSellers[] = $mappedSeller + array('shop' => $shop);
        return $mappedSellers;
    }


    public function getBrands()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_BRAND);
        $paginationParam = $this->getData($paginationSavedString);
        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }
        $paginationParam = $paginationParam === null ? 1 :  $paginationParam;
        $this->nextLink = $paginationParam;
        $param = ['order' => 'asc', 'orderby' => 'id', 'per_page' => 100, 'page' => $paginationParam];

        $brands = $this->get(self::BRAND, $param);
        if (1 > count($brands)) {
            $this->nextLink = [];
            return [];
        }
        $mappedBrands = [];
        foreach ($brands as $key => $brand) {
            $url = '';
            if (!empty($brand->image)) {
                $url = $brand->image->src;
            }
            $mappedBrands[] = array(
                'brand_identifier' => $brand->name,
                'brand_url' => $brand->name,
                'brand_comments' => $brand->description,
                'brand_src' => $url
            );
        }

        return $mappedBrands;
    }

    public function getCategories()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_CATEGORY);
        $paginationParam = $this->getData($paginationSavedString);
        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }
        $paginationParam = $paginationParam === null ? 1 :  $paginationParam;
        $this->nextLink = $paginationParam;
        $param = ['order' => 'asc', 'orderby' => 'id', 'per_page' => 100, 'page' => $paginationParam];

        $categories = $this->get(self::CATEGORY, $param);

        if (1 > count($categories)) {
            $this->nextLink = [];
            return [];
        }
        $mappedCategories = [];
        foreach ($categories as $key => $cat) {
            $mappedCategories[] = array(
                'prodcat_id' => $cat->id,
                'prodcat_parent' => $cat->parent,
                'prodcat_identifier' => $cat->name,
                'prodcat_display_order' => $cat->menu_order,
                'prodcat_content_block' => $cat->description,
                'prodcat_url' => $cat->name
            );
        }

        return $mappedCategories;
    }

    public function getProducts()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_PRODUCT);
        $paginationParam = $this->getData($paginationSavedString);

        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }

        $paginationParam = $paginationParam === null ? 1 :  $paginationParam;
        $this->nextLink = $paginationParam;
        $param = ['order' => 'asc', 'orderby' => 'id', 'per_page' => 100, 'page' => $paginationParam];
        $products = $this->get(self::PRODUCT, $param);
        if (1 > count($products)) {
            $this->nextLink = [];
        }
        return $this->mappedProducts($products);
    }

    public function getOrders()
    {
        $paginationSavedString = $this->getPaginationStringName(DataMigration::TYPE_ORDER);
        $paginationParam = $this->getData($paginationSavedString);

        if ($this->isSyncCompleted($paginationParam)) {
            return [];
        }
        $paginationParam = $paginationParam === null ? 1 :  $paginationParam;
        $this->nextLink = $paginationParam;
        $param = ['per_page' => 10, 'page' => $paginationParam];
        $orders = $this->get(self::ORDERS, $param);

        $mappedOrders = [];
        if (1 > count($orders)) {
            $this->nextLink = [];
            return $mappedOrders;
        }

        foreach ($orders as $order) {

            $discountValue = 0;
            $discountCouponCode = "";
            if (!empty($order->coupon_lines)) {
                foreach ($order->coupon_lines as $disApp) {
                    $discountValue += $disApp->discount;
                    $discountCouponCode .= $disApp->code . ", ";
                }
            }

            /* if (!isset($order->customer_id)) {
                continue;
            } */

            $mappedOrder = [
                'id' => $order->id,
                'created_at' => $order->date_created,
                'buyer_id' => $order->customer_id,
                'currency_code' => $order->currency,
                'total_price' => $order->total,
                'subtotal_price' => $order->total,
                'total_weight' => isset($order->total_weight) ? $order->total_weight : '',
                'total_tax' => $order->total_tax,
                'currency' => $order->currency, // total_price_usd  need to check
                'total_tax' => $order->total_tax,
                'payment_status' => in_array($order->status, ['completed', 'paid', 'partially_refunded', 'refunded', 'processing']) ? 1 : 0, /// need to update  or confirmed
                'discount_total' => $order->discount_total,
                'discount_value' => $discountValue,
                'discount_coupon_code' => $discountCouponCode,
                'shipping_total' => $order->shipping_total,
            ];

            $billingAddress = [];
            if (!empty($order->billing)) {
                $billingAddress = array(
                    "name" => $order->billing->first_name . ' ' . $order->billing->last_name,
                    "address1" => $order->billing->address_1,
                    "address2" => $order->billing->address_2 ?? '',
                    "phone" => $order->billing->phone ?? '',
                    "city" => $order->billing->city ?? '',
                    "zip" => $order->billing->postcode ?? '',
                    "state" => $order->billing->state ?? '',
                    "country" => $order->billing->country ?? '',
                    "country_code" => $order->billing->country ?? '',
                    "state_code" => $order->billing->state ?? '',
                    "latitude" => $order->billing->latitude ?? '',
                    "longitude" => $order->billing->longitude ?? '',
                );
            }

            $shippingAddress = [];
            if (!empty($order->shipping)) {
                $shippingAddress = array(
                    "name" => $order->shipping->first_name . ' ' . $order->shipping->last_name,
                    "address1" => $order->shipping->address_1,
                    "address2" => $order->shipping->address_2 ?? '',
                    "phone" => $order->shipping->phone ?? '',
                    "city" => $order->shipping->city ?? '',
                    "zip" => $order->shipping->postcode ?? '',
                    "state" => $order->shipping->state ?? '',
                    "country" => $order->shipping->country ?? '',
                    "country_code" => $order->shipping->country ?? '',
                    "state_code" => $order->shipping->state ?? '',
                    "latitude" => $order->shipping->latitude ?? '',
                    "longitude" => $order->shipping->longitude ?? '',
                );
            }

            $tProdAmt = 0;
            foreach ($order->line_items as $lineItem) {
                $tProdAmt += $lineItem->price;
            }

            $totalShippingAmount = 0;
            foreach ($order->shipping_lines as $shipItem) {
                $totalShippingAmount += $shipItem->total;
            }

            $products = [];
            foreach ($order->line_items as $lineItemKey => $lineItem) {
                $taxLines = [];
                $shippingCost = 0;
                $totalDiscount = 0;
                $products[$lineItem->variation_id] = array(
                    'id' => $lineItem->variation_id ?? 0,
                    'title' => $lineItem->name,
                    'quantity' => $lineItem->quantity,
                    'price' => $lineItem->price,
                    'total_discount' => $totalDiscount,
                    'volume_discount' => 0,
                    'shipping_cost' => $shippingCost,
                    'tax_lines' => $taxLines,
                    'refund_amount' => 0,
                    'refund_quantity' => 0,
                    'refund_shipping' => 0,
                    'status' => 1,
                );
            }

            $totalRefund = 0;
            foreach ($order->refunds as $refund) {
                $totalRefund += $refund->total;
            }

            $mappedOrder['refund_amount'] = $totalRefund;
            $mappedOrders[] = $mappedOrder + ["products" => $products, "billingAddress" => $billingAddress, "shippingAddress" => $shippingAddress];
        }

        return $mappedOrders;
    }

    public function createWebhooks()
    {
        try {
            $woocommerce = $this->sendSingleVendorGetRequest();
            $returnAddress = UrlHelper::generateFullUrl('', '', [], CONF_WEBROOT_FRONTEND);
            $webhooks = [
                [
                    'name'   => 'Product Created Webhook',
                    'topic'  => 'product.created',
                    'delivery_url' => $returnAddress . 'data/product-callback?pluginCode=' . self::KEY_NAME . '&action=create&userId=' . $this->userId,
                    'status' => 'active',
                    'secret' => $this->settings['webhook_secret'],
                ],
                [
                    'name'   => 'Product Deleted Webhook',
                    'topic'  => 'product.deleted',
                    'delivery_url' => $returnAddress . 'data/product-callback?pluginCode=' . self::KEY_NAME . '&action=delete&userId=' . $this->userId,
                    'status' => 'active',
                    'secret' => $this->settings['webhook_secret'],
                ],
                [
                    'name'   => 'Product Updated Webhook',
                    'topic'  => 'product.updated',
                    'delivery_url' => $returnAddress . 'data/product-callback?pluginCode=' . self::KEY_NAME . '&action=update&userId=' . $this->userId,
                    'status' => 'active',
                    'secret' => $this->settings['webhook_secret'],
                ],
            ];

            foreach ($webhooks as $wh) {
                $result = $woocommerce->post('webhooks', $wh);

                if (!empty($result->id)) {
                    SystemLog::system("Webhook created: {$wh['topic']} (ID {$result->id})", self::KEY_NAME, SystemLog::TYPE_INFO);
                } else {
                    SystemLog::system("Failed to create webhook: {$wh['topic']}", self::KEY_NAME);
                }
            }
        } catch (Exception $e) {
            SystemLog::system("Webhook error: " . $e->getMessage(), self::KEY_NAME);
        }
    }

    public function removeWebhooks()
    {
        try {
            $woocommerce = $this->sendSingleVendorGetRequest();
            $webhooks = $woocommerce->get('webhooks');
            foreach ($webhooks as $wh) {
                $id = $wh->id ?? null;
                $deliveryUrl = $wh->delivery_url ?? '';
                if ($id && strpos($deliveryUrl, 'pluginCode=' . self::KEY_NAME) !== false) {
                    $woocommerce->delete('webhooks/' . $id, ['force' => true]);
                    SystemLog::system("Plugin webhook moved to trash: ID {$id} | URL: {$deliveryUrl}", self::KEY_NAME);
                }
            }
        } catch (Exception $e) {
            SystemLog::system("Delete plugin webhook error: " . $e->getMessage(), self::KEY_NAME);
        }
    }

    public function savePaginationData($type, $userId = 0)
    {
        $paginationSavedString = $this->getPaginationStringName($type);
        $data = [$paginationSavedString => $this->getNextPageParams()];

        $this->saveData($data, $userId);
    }

    public function isSyncCompleted($paginationParam)
    {
        if (is_array($paginationParam) && 1 > count($paginationParam)) {
            return true;
        }
        return false;
    }
    public function updateLiveStock($selProdId, $stock)
    {
        if ($selProdId < 1 || $stock < 1) {
            return false;
        }

        $woocommerce = $this->sendSingleVendorGetRequest();

        $data = SellerProduct::getPluginDetailsByProdId($selProdId);
        $product_id = SellerProduct::getAttributesById($selProdId, 'selprod_product_id');
        $productData = Product::getPluginDetailsByProdId($product_id);

        $variantId = $data['spps_plugin_selprod_id'];
        $pluginProductId = $productData['ptpp_plugin_product_id'];

        try {
            // Case 1: Simple product (no separate variant)
            if ($data['spps_plugin_id'] == $productData['ptpp_plugin_id'] && $variantId == $pluginProductId) {
                $product = $woocommerce->get("products/{$pluginProductId}");

                if (empty($product->manage_stock) || !$product->manage_stock) {
                    // Manage stock not enabled — nothing to update
                    return true;
                }

                $currentStock = $product->stock_quantity ?? 0;
                $newStock = max(0, $currentStock - $stock);

                $response = $woocommerce->put("products/{$pluginProductId}", [
                    'manage_stock'   => true,
                    'stock_quantity' => $newStock,
                ]);

                return isset($response->id);
            }

            // Case 2: Product variation
            $variation = $woocommerce->get("products/{$pluginProductId}/variations/{$variantId}");

            if (empty($variation->manage_stock) || !$variation->manage_stock) {
                return true;
            }

            $currentStock = $variation->stock_quantity ?? 0;
            $newStock = max(0, $currentStock - $stock);

            $response = $woocommerce->put("products/{$pluginProductId}/variations/{$variantId}", [
                'manage_stock'   => true,
                'stock_quantity' => $newStock,
            ]);

            return isset($response->id);
        } catch (\Exception $e) {
            SystemLog::plugin('WooCommerce Stock Update Failed: ', $e->getMessage(), 'woocommerce');
            return false;
        }
    }

    public function getMappedProduct($product)
    {
        return $this->mappedProducts([$product]);
    }

    private function mappedProducts($products)
    {
        $userId =  $this->userId;
        $mappedProducts = [];
        $conversion_rate = (float)($this->settings['conversion_rate'] > 0 ? $this->settings['conversion_rate'] : 1);
        foreach ($products as $product) {
            $product_type = Product::PRODUCT_TYPE_PHYSICAL;

            $weightUnit = 0;
            $categoryData = [];
            if (!empty($product->categories)) {
                $categoryData = current($product->categories);
            }
            if (!empty($product->brands)) {
                $brandData = current($product->brands);
            }

            $metaTitle = $metaDescription = '';
            foreach ($product->meta_data as $metaData) {
                if ($metaData->key === '_yoast_wpseo_title') {
                    $metaTitle = $metaData->value;
                }
                if ($metaData->key === '_yoast_wpseo_metadesc') {
                    $metaDescription = $metaData->value;
                }
            }

            if (empty($metaTitle)) {
                $metaKeywords = preg_replace('/\s+?(\S+)?$/', '', substr($product->name, 0, 100));
            } else {
                $metaKeywords = preg_replace('/\s+?(\S+)?$/', '', substr($metaTitle, 0, 100));
            }

            //below mentioned code can be used if clinet does not want to list the draft products.
            // if ($product->status != 'publish') {
            //     continue;
            // }


            $catalog = [
                'id' => $product->id,
                'product_model' => str_pad($product->id, 6, "0", STR_PAD_LEFT),
                'product_identifier' => $product->name,
                'product_type' => $product_type,
                'brand_name' => $brandData->name ?? '',
                'brand_slug' => $brandData->slug ?? '',
                'upc_code' => $product->global_unique_id ?? '',
                'category_name' => !empty($categoryData) ? $categoryData->name : '',
                'category_slug' => !empty($categoryData) ? $categoryData->slug : '',
                'product_min_selling_price' => round((0 < (float)$product->price ? (float)$product->price * $conversion_rate : $conversion_rate), 2),
                'product_approved' => 1,
                'product_active' => ($product->status == 'publish') ? 1 : 0,
                'product_fulfillment_type' => 2, /* Ship Only */
                'product_name' => $product->name,
                'product_description' => $product->description,
                'product_short_description' => $product->short_description,
                'product_category' => !empty($categoryData) ? $categoryData->id : '',
                'user_id' => $this->userId,
                'product_weight_unit' => applicationConstants::WEIGHT_KILOGRAM,
                'product_weight' => $product->weight != 0 ? $product->weight : 1,
                'product_youtube_video' => '',
                'product_warranty' => 0,
                'product_warranty_unit' => 0,
                'product_meta_data' => [
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDescription,
                    'meta_keywords' => $metaKeywords,
                ]
            ];

            $tags = [];
            if (!empty($product->tags)) {
                foreach ($product->tags as $tag) {
                    $tags[] = $tag->name;
                }
            }

            $mappedOptions = [];
            $mappedSpecifications = [];
            if (!empty($product->attributes)) {
                $colorSpellings = ['color', 'colour'];

                foreach ($product->attributes as $option) {
                    if ($option->variation == true) {

                        $normalizedName = $option->name;

                        $isColor = in_array($normalizedName, $colorSpellings, true);
                        if ($isColor) {
                            $colorOption = $option->name;
                        }
                        $values = $option->options;

                        $mappedOptions[$option->name] = [
                            'option_name'              => $option->name,
                            'option_is_color'          => $isColor ? 1 : 0,
                            'option_is_separate_images' => $isColor ? 1 : 0,
                            'option_display_in_filter' => 1,
                            'values'                   => $values,
                        ];
                    } else {
                        $mappedSpecifications[$option->name] = [
                            'name' => $option->name,
                            'value' => implode(", ", $option->options),
                        ];
                    }
                }
                if (empty($colorOption)) {
                    foreach ($product->attributes as $option) {
                        if ($option->variation == true) {
                            $colorOption = $option->name;
                            if (isset($mappedOptions[$colorOption])) {
                                $mappedOptions[$colorOption]['option_is_color'] = 1;
                                $mappedOptions[$colorOption]['option_is_separate_images'] = 1;
                            }
                            break;
                        }
                    }
                }
            }

            $sellerProducts = [];
            $productImages = [];
            if (!empty($product->images)) {
                foreach ($product->images as $image) {
                    $productImages[$image->id] = ['url' => $image->src, 'option' => '', 'optionValue' => ''];
                }
            }
            $fulfilmenttype = Shop::getAttributesByUserId($userId, 'shop_fulfillment_type');
            if (!empty($product->variations)) {

                foreach ($product->variations as $varientId) {

                    $woocommerce = $this->sendSingleVendorGetRequest();
                    $varientInfo = $woocommerce->get('products/' . $product->id . '/variations/' . $varientId);
                    $productQtyStock = 0;
                    if ($product->stock_status == 'instock') {
                        $productQtyStock  = 1;
                    }

                    $inventory = [
                        'id' => $varientId,
                        'selprod_title' => $product->name,
                        'selprod_url_keyword' => $product->name . '-' . $varientId,
                        'selprod_subtract_stock' => isset($varientInfo->stock_quantity) ? 1 : 0,
                        'selprod_threshold_stock_level' => isset($varientInfo->low_stock_amount) ? $varientInfo->low_stock_amount : 0,
                        'selprod_track_inventory' => isset($varientInfo->stock_quantity) ? 1 : 0,
                        'selprod_active' => ($product->status == 'publish') ? 1 : 0,
                        'selprod_available_from' => date('Y-m-d'),
                        'selprod_condition' => Product::CONDITION_NEW,
                        'selprod_fulfillment_type' => $fulfilmenttype,
                        'selprod_cost' => round(((float)$varientInfo->regular_price * $conversion_rate), 2),
                        'selprod_price' => ($varientInfo->sale_price) ? round(((float)$varientInfo->sale_price * $conversion_rate), 2) : round(((float)$varientInfo->regular_price * $conversion_rate), 2),
                        'selprod_stock' => ($varientInfo->stock_quantity) ? $varientInfo->stock_quantity : $productQtyStock,
                        'selprod_sku' => $varientInfo->sku,
                        'selprod_min_order_qty' => 1,
                        'selprod_comments' => '',
                        'user_id' => $userId,
                        'static_seller_id' => $userId,
                    ];


                    $combination = [];
                    if (0 < count($mappedOptions)) {

                        foreach ($varientInfo->attributes as $option) {
                            $combination[$option->name] = $option->option;
                        }
                    }
                    if (!$colorOption) {
                        $colorOption = array_key_first($combination);
                        $mappedOptions[$colorOption]['option_is_color'] = 1;
                        $mappedOptions[$colorOption]['option_is_separate_images'] = 1;
                    }
                    $imageUrl = '';
                    $imageId = 0;

                    if (!empty($varientInfo->image) && isset($varientInfo->image->id)) {
                        $imageId = $varientInfo->image->id;
                        $imageUrl = $varientInfo->image->src;
                    } elseif (!empty($product->images)) {
                        $firstImage = reset($product->images);
                        $imageId = $firstImage->id;
                        $imageUrl = $firstImage->src;
                    }

                    if ($imageUrl) {
                        $optionValue = $colorOption && isset($combination[$colorOption]) ? $combination[$colorOption] : '';
                        $productImages[$imageId] = [
                            'url' => $imageUrl,
                            'option' => $colorOption ?? '',
                            'optionValue' => $optionValue
                        ];
                    }
                    $sellerProducts[$inventory['id']] = $inventory + ['combination' => $combination];
                }
            } else {
                $inventory = [
                    'id' => $product->id,
                    'selprod_title' => $product->name,
                    'selprod_url_keyword' => trim(str_replace($this->settings['shop_url'], '', $product->permalink), '/'),
                    'selprod_subtract_stock' => isset($product->stock_quantity) ? 1 : 0,
                    'selprod_threshold_stock_level' => isset($product->low_stock_amount) ? $product->low_stock_amount : 0,
                    'selprod_track_inventory' => isset($product->stock_quantity) ? 1 : 0,
                    'selprod_active' => ($product->status == 'publish') ? 1 : 0,
                    'selprod_available_from' => date('Y-m-d'),
                    'selprod_condition' => Product::CONDITION_NEW,
                    'selprod_fulfillment_type' => $fulfilmenttype,
                    'selprod_cost' => round(((float)$product->regular_price * $conversion_rate), 2),
                    'selprod_price' => ($product->sale_price) ? round(((float)$product->sale_price * $conversion_rate), 2) : round(((float)$product->regular_price * $conversion_rate), 2),
                    'selprod_stock' => (isset($product->stock_quantity) ? $product->stock_quantity : 1),
                    'selprod_sku' => $product->sku,
                    'selprod_min_order_qty' => 1,
                    'selprod_comments' => '',
                    'user_id' => $userId,
                    'static_seller_id' => $userId,
                ];

                $combination = [];
                $sellerProducts[$inventory['id']] = $inventory + ['combination' => $combination];
            }

            $mappedProducts[] = ['catalog' => $catalog, 'options' => $mappedOptions, 'images' => $productImages, 'sellerProducts' => $sellerProducts, 'tags' => $tags, 'specifications' => $mappedSpecifications];
        }
        return $mappedProducts;
    }

    private function sendSingleVendorGetRequest()
    {
        $woocommerce = new Client(
            $this->settings['shop_url'],
            $this->settings['consumer_key'],
            $this->settings['consumer_secret'],
            [
                'version' => 'wc/v3',
                'verify_ssl' => true,
                'wp_api' => true,
                'query_string_auth' => true
            ]
        );

        return $woocommerce;
    }

    private function getPaginationStringName($type)
    {
        $stringName = 'PaginationParam';
        switch ($type) {
            case DataMigration::TYPE_CATEGORY:
                $stringName = 'category' . $stringName;
                break;
            case DataMigration::TYPE_PRODUCT:
                $stringName = 'product' . $stringName;
                break;
            case DataMigration::TYPE_USER:
                $stringName = 'user' . $stringName;
                break;
            case DataMigration::TYPE_SELLER:
                $stringName = 'seller' . $stringName;
                break;
            case DataMigration::TYPE_PRODUCT_TAG:
                $stringName = 'tags' . $stringName;
                break;
            case DataMigration::TYPE_ORDER:
                $stringName = 'order' . $stringName;
                break;
            case DataMigration::TYPE_BRAND:
                $stringName = 'product_brand' . $stringName;
                break;
        }
        return $stringName;
    }

    private function getNextPageParams()
    {
        if (!empty($this->nextLink)) {
            $this->nextLink = $this->nextLink + 1;
        }
        return $this->nextLink;
    }

    /*
    * function is used to intract with the library hence used try catch
    */
    private function get($type, $params = []): array
    {
        try {
            $response = $this->sendSingleVendorGetRequest();

            switch ($type) {
                case self::CATEGORY:
                    return $response->get('products/categories', $params);
                case self::BRAND:
                    return $response->get('products/brands', $params);
                case self::CUSTOMER:
                    return $response->get('customers', $params);
                case self::PRODUCT:
                    return $response->get('products', $params);
                case self::ORDERS:
                    return $response->get('orders', $params);
                default:
                    throw new InvalidArgumentException("Unsupported type: {$type}");
            }
        } catch (Exception $e) {
            SystemLog::system($e->getMessage(), self::KEY_NAME);
            return [''];
        }
    }
}
