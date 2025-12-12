<?php

trait ProductSetup
{
    public function getSellerProductForm($product_id, $type = 'SELLER_PRODUCT')
    {
        $frm = new Form('frmSellerProduct');
        $defaultProductCond = '';

        if ($type == 'REQUESTED_CATALOG_PRODUCT') {
            $productData = [];
            if (0 < FatApp::getConfig('CONF_WITHOUT_PROD_VARIANTS', FatUtility::VAR_INT, 0)) {
                $productData = FatApp::getPostedData();
            } else {
                $reqData = ProductRequest::getAttributesById($product_id, array('preq_content'));
                if (is_array($reqData)) {
                    $productData = array_merge($reqData, json_decode($reqData['preq_content'], true));
                    $optionArr = isset($productData['product_option']) ? $productData['product_option'] : array();
                    foreach ($optionArr as $val) {
                        $val = FatUtility::int($val);
                        $optionSrch = Option::getSearchObject($this->siteLangId);
                        $optionSrch->addMultipleFields(array('IFNULL(option_name,option_identifier) as option_name', 'option_id'));
                        $optionSrch->doNotCalculateRecords();
                        $optionSrch->setPageSize(1);
                        $optionSrch->addCondition('option_id', '=', 'mysql_func_' . $val, 'AND', true);
                        $rs = $optionSrch->getResultSet();
                        $option = FatApp::getDb()->fetch($rs);
                        if ($option == false) {
                            continue;
                        }
                        $optionValues = Product::getOptionValues($option['option_id'], $this->siteLangId);
                        $option_name = ($option['option_name'] != '') ? $option['option_name'] : $option['option_identifier'];
                        $fld = $frm->addSelectBox($option_name, 'selprodoption_optionvalue_id[' . $option['option_id'] . ']', $optionValues, '', array(), Labels::getLabel('FRM_SELECT', $this->siteLangId));
                        $fld->requirements()->setRequired();
                    }
                }
            }
            $productData['sellerProduct'] = 0;
        } else {
            $productData = Product::getAttributesById($product_id, array('product_type', 'product_min_selling_price', 'if(product_seller_id > 0, 1, 0) as sellerProduct', 'product_seller_id', 'product_fulfillment_type'));

            if (in_array($productData['product_type'], [Product::PRODUCT_TYPE_DIGITAL, Product::PRODUCT_TYPE_CLASSIFIED])) {
                $defaultProductCond = Product::CONDITION_NEW;
            }

            $productOptions = Product::getProductOptions($product_id, $this->siteLangId, true);
            if ($productOptions) {
                foreach ($productOptions as $option) {
                    $option_name = ($option['option_name'] != '') ? $option['option_name'] : $option['option_identifier'];
                    $fld = $frm->addSelectBox($option_name, 'selprodoption_optionvalue_id[' . $option['option_id'] . ']', $option['optionValues'], '', array(), Labels::getLabel('FRM_SELECT', $this->siteLangId));
                }
            }
            $frm->addTextBox(Labels::getLabel('FRM_USER', $this->siteLangId), 'selprod_user_shop_name', '', array(' ' => ' '))->requirements()->setRequired();
        }

        $frm->addRequiredField(Labels::getLabel('FRM_TITLE', $this->siteLangId), 'selprod_title');

        $isPickupEnabled = applicationConstants::NO;
        if ($productData['sellerProduct'] > 0) {
            $isPickupEnabled = Shop::getAttributesByUserId($productData['product_seller_id'], 'shop_fulfillment_type');
        } else {
            $isPickupEnabled = FatApp::getConfig('CONF_FULFILLMENT_TYPE', FatUtility::VAR_INT, -1);
        }

        $frm->addHiddenField('', 'selprod_user_id');
        $frm->addTextBox(Labels::getLabel('FRM_URL_KEYWORD', $this->siteLangId), 'selprod_url_keyword');

        if ($productData['product_type'] != Product::PRODUCT_TYPE_CLASSIFIED) {
            $costPrice = $frm->addFloatField(Labels::getLabel('FRM_COST_PRICE', langId: $this->siteLangId) . ' [' . CommonHelper::getCurrencySymbol(true) . ']', 'selprod_cost');
            $costPrice->requirements()->setPositive();
        }

        $fld = $frm->addFloatField(Labels::getLabel('FRM_SELLING_PRICE', $this->siteLangId) . ' [' . CommonHelper::getCurrencySymbol(true) . ']', 'selprod_price');
        if (isset($productData['product_min_selling_price']) && $productData['product_type'] != Product::PRODUCT_TYPE_CLASSIFIED) {
            $fld->requirements()->setRange('0.01', '99999999.99');
            $fld->requirements()->setRange($productData['product_min_selling_price'], 99999999.99);
        }

        $fld = $frm->addIntegerField(Labels::getLabel('FRM_AVAILABLE_QUANTITY', $this->siteLangId), 'selprod_stock');
        $fld->requirements()->setPositive();
        $fld_sku = $frm->addTextBox(Labels::getLabel('FRM_PRODUCT_SKU', $this->siteLangId), 'selprod_sku');
        if (FatApp::getConfig("CONF_PRODUCT_SKU_MANDATORY", FatUtility::VAR_INT, 1) && !in_array($productData['product_type'], [Product::PRODUCT_TYPE_SERVICE, Product::PRODUCT_TYPE_CLASSIFIED])) {
            $fld_sku->requirements()->setRequired();
        }

        $fld = $frm->addIntegerField(Labels::getLabel('FRM_MINIMUM_PURCHASE_QUANTITY', $this->siteLangId), 'selprod_min_order_qty');
        $fld->requirements()->setPositive();

        if ($productData['product_type'] == Product::PRODUCT_TYPE_DIGITAL) {
            $fld = $frm->addIntegerField(Labels::getLabel('FRM_MAX_DOWNLOAD_TIMES', $this->siteLangId), 'selprod_max_download_times');
            $fld->htmlAfterField = '<small class="text--small">' . Labels::getLabel('FRM_-1_for_unlimited', $this->siteLangId) . '</small>';

            $fld1 = $frm->addIntegerField(Labels::getLabel('FRM_DOWNLOAD_VALIDITY_(days)', $this->siteLangId), 'selprod_download_validity_in_days');
            $fld1->htmlAfterField = '<small class="text--small">' . Labels::getLabel('FRM_-1_for_unlimited', $this->siteLangId) . '</small>';
        }

        if ($productData['product_type'] != Product::PRODUCT_TYPE_PHYSICAL) {
            $frm->addHiddenField('', 'selprod_condition', $defaultProductCond);
        }

        if ($productData['product_type'] == Product::PRODUCT_TYPE_PHYSICAL) {
            $fld = $frm->addSelectBox(Labels::getLabel('FRM_PRODUCT_CONDITION', $this->siteLangId), 'selprod_condition', Product::getConditionArr($this->siteLangId), '', array(), Labels::getLabel('FRM_SELECT_CONDITION', $this->siteLangId));
            $fld->requirements()->setRequired();

            $shopData = Shop::getAttributesByUserId($this->userParentId, ['shop_ship_by_me', 'shop_fulfillment_type', 'shop_instant_delivery']);
            if (!empty($shopData) && 0 < $shopData['shop_ship_by_me']) {
                $shopFulfillmentType = $shopData['shop_fulfillment_type'];
                $shopInstantDelivery = $shopData['shop_instant_delivery'];
            } else {
                $shopFulfillmentType = FatApp::getConfig('CONF_FULFILLMENT_TYPE', FatUtility::VAR_INT, Shipping::FULFILMENT_SHIP_AND_PICKUP);
                $shopInstantDelivery = SellerProduct::DELIVERY_TYPE_INSTANT_AND_STANDARD;
            }

            if (
                isset($productData['product_fulfillment_type']) &&
                Shipping::FULFILMENT_PICKUP != $productData['product_fulfillment_type'] &&
                Shipping::FULFILMENT_PICKUP != $shopFulfillmentType &&
                0 < FatApp::getConfig("CONF_DISTANCE_SHIPPING_ENABLE", FatUtility::VAR_INT, 0)
            ) {
                $deliveryTypeArr = SellerProduct::getDeliveryTypeArr($this->siteLangId);
                if (SellerProduct::DELIVERY_TYPE_INSTANT_AND_STANDARD != $shopInstantDelivery) {
                    $deliveryTypeArr = [$shopInstantDelivery => $deliveryTypeArr[$shopInstantDelivery]];
                }
                $fld = $frm->addSelectBox(Labels::getLabel('FRM_DELIVERY_SPEED', $this->siteLangId), 'selprod_instant_delivery', $deliveryTypeArr, current($deliveryTypeArr), array(), '');
                $fld->requirements()->setRequired();
            }
        }

        if ($productData['product_type'] == Product::PRODUCT_TYPE_PHYSICAL) {
            $codFld = $frm->addSelectBox(Labels::getLabel('FRM_AVAILABLE_FOR_COD', $this->siteLangId), 'selprod_cod_enabled', applicationConstants::getYesNoArr($this->siteLangId), '0', array(), '');
            $paymentMethod = new PaymentMethods();
            if (!$paymentMethod->cashOnDeliveryIsActive()) {
                $codFld->addFieldTagAttribute('disabled', 'disabled');
                $codFld->htmlAfterField = '<br/><small>' . Labels::getLabel('FRM_COD_OPTION_IS_DISABLED_IN_PAYMENT_GATEWAY_SETTINGS', $this->siteLangId) . '</small>';
            }

            $fulFillmentArr = Shipping::getFulFillmentArr($this->siteLangId, $isPickupEnabled);
            $fld = $frm->addSelectBox(Labels::getLabel('FRM_FULFILLMENT_METHOD', $this->siteLangId), 'selprod_fulfillment_type', $fulFillmentArr, applicationConstants::NO, array(), Labels::getLabel('FRM_SELECT', $this->siteLangId));
            $fld->requirement->setRequired(true);
        }

        $frm->addDateField(Labels::getLabel('FRM_DATE_AVAILABLE', $this->siteLangId), 'selprod_available_from', date("Y-m-d"), array('readonly' => 'readonly', 'class' => 'field--calender'))->requirements()->setRequired();

        if ($productData['product_type'] != Product::PRODUCT_TYPE_SERVICE) {
            $frm->addCheckBox(Labels::getLabel('FRM_SYSTEM_SHOULD_MAINTAIN_STOCK_LEVELS', $this->siteLangId), 'selprod_subtract_stock', applicationConstants::YES, array(), false, 0);
            $fld = $frm->addCheckBox(Labels::getLabel('FRM_SYSTEM_SHOULD_TRACK_PRODUCT_INVENTORY', $this->siteLangId), 'selprod_track_inventory', Product::INVENTORY_TRACK, ['class' => 'fieldsVisibilityJs'], false, 0);

            $stockLevelReqFld = new FormFieldRequirement('selprod_threshold_stock_level', Labels::getLabel('FRM_ALERT_STOCK_LEVEL', $this->siteLangId));
            $stockLevelReqFld->setRequired(true);

            $stockLevelUnReqFld = new FormFieldRequirement('selprod_threshold_stock_level', Labels::getLabel('FRM_ALERT_STOCK_LEVEL', $this->siteLangId));
            $stockLevelUnReqFld->setRequired(false);

            $fld->requirements()->addOnChangerequirementUpdate(1, 'eq', 'selprod_threshold_stock_level', $stockLevelReqFld);
            $fld->requirements()->addOnChangerequirementUpdate(1, 'ne', 'selprod_threshold_stock_level', $stockLevelUnReqFld);

            $fld = $frm->addTextBox(Labels::getLabel('FRM_ALERT_STOCK_LEVEL', $this->siteLangId), 'selprod_threshold_stock_level');
            $fld->requirements()->setInt();
        }

        $label = Labels::getLabel('FRM_USE_SHOP_RETURN_AND_CANCELLATION_AGE_POLICY', $this->siteLangId);
        if ($productData['product_type'] == Product::PRODUCT_TYPE_SERVICE) {
            $label = Labels::getLabel('FRM_USE_SHOP_CANCELLATION_AGE_POLICY', $this->siteLangId);
        }
        $useShopPolicy = $frm->addCheckBox($label, 'use_shop_policy', 1, ['id' => 'use_shop_policy'], false, 0);

        if ($productData['product_type'] == Product::PRODUCT_TYPE_PHYSICAL) {
            $fld = $frm->addIntegerField(Labels::getLabel('FRM_PRODUCT_ORDER_RETURN_PERIOD_(Days)', $this->siteLangId), 'selprod_return_age');
            $fld->htmlAfterField = '<span class="form-text text-muted">' . Labels::getLabel('FRM_WARRANTY_IN_DAYS', $this->siteLangId) . ' </span>';

            $orderReturnAgeReqFld = new FormFieldRequirement('selprod_return_age', Labels::getLabel('FRM_PRODUCT_ORDER_RETURN_PERIOD_(Days)', $this->siteLangId));
            $orderReturnAgeReqFld->setRequired(true);
            $orderReturnAgeReqFld->setPositive();

            $orderReturnAgeUnReqFld = new FormFieldRequirement('selprod_return_age', Labels::getLabel('FRM_PRODUCT_ORDER_RETURN_PERIOD_(Days)', $this->siteLangId));
            $orderReturnAgeUnReqFld->setRequired(false);
            $orderReturnAgeUnReqFld->setPositive();
        } else {
            $frm->addHiddenField('', 'selprod_return_age', 0);
        }

        if ($productData['product_type'] != Product::PRODUCT_TYPE_CLASSIFIED) {
            $fld = $frm->addIntegerField(Labels::getLabel('FRM_ORDER_CANCELLATION_PERIOD_(Days)', $this->siteLangId), 'selprod_cancellation_age');
            $fld->htmlAfterField = '<span class="form-text text-muted">' . Labels::getLabel('FRM_PERIOD_IN_DAYS', $this->siteLangId) . ' </span>';

            $orderCancellationAgeReqFld = new FormFieldRequirement('selprod_cancellation_age', Labels::getLabel('FRM_ORDER_CANCELLATION_PERIOD_(Days)', $this->siteLangId));
            $orderCancellationAgeReqFld->setRequired(true);
            $orderCancellationAgeReqFld->setPositive();

            $orderCancellationAgeUnReqFld = new FormFieldRequirement('selprod_cancellation_age', Labels::getLabel('FRM_ORDER_CANCELLATION_PERIOD_(Days)', $this->siteLangId));
            $orderCancellationAgeUnReqFld->setRequired(false);
            $orderCancellationAgeUnReqFld->setPositive();

            if ($productData['product_type'] == Product::PRODUCT_TYPE_PHYSICAL) {
                $useShopPolicy->requirements()->addOnChangerequirementUpdate(Shop::USE_SHOP_POLICY, 'eq', 'selprod_return_age', $orderReturnAgeUnReqFld);
                $useShopPolicy->requirements()->addOnChangerequirementUpdate(Shop::USE_SHOP_POLICY, 'ne', 'selprod_return_age', $orderReturnAgeReqFld);
            }

            $useShopPolicy->requirements()->addOnChangerequirementUpdate(Shop::USE_SHOP_POLICY, 'eq', 'selprod_cancellation_age', $orderCancellationAgeUnReqFld);
            $useShopPolicy->requirements()->addOnChangerequirementUpdate(Shop::USE_SHOP_POLICY, 'ne', 'selprod_cancellation_age', $orderCancellationAgeReqFld);
        }

        $frm->addCheckBox(Labels::getLabel('FRM_PUBLISH_INVENTORY', $this->siteLangId), 'selprod_active', applicationConstants::ACTIVE, [], false, applicationConstants::INACTIVE);

        if (0 < FatApp::getConfig('CONF_RFQ_MODULE', FatUtility::VAR_INT, 0) && 1 > FatApp::getConfig('CONF_HIDE_PRICES', FatUtility::VAR_INT, 0) && !in_array($productData['product_type'], [Product::PRODUCT_TYPE_CLASSIFIED, Product::PRODUCT_TYPE_SERVICE])) {
            $shopRfqEnabled = Shop::getAttributesByUserId($this->userParentId, 'shop_rfq_enabled', false);
            if (0 < $shopRfqEnabled) {
                $cartTypeFld = $frm->addSelectBox(Labels::getLabel('FRM_CART_TYPE', $this->siteLangId), 'selprod_cart_type', SellerProduct::getCartType(), SellerProduct::CART_TYPE_BOTH, array('class' => 'fieldsVisibilityJs onlyShowHideJs'), '');
                $cartTypeFld->requirements()->setRequired();
                $frm->addCheckBox(Labels::getLabel("FRM_HIDE_PRICE", $this->siteLangId), 'selprod_hide_price', 1, array(), false, 0);

                $hidePriceReqFld = new FormFieldRequirement('selprod_hide_price', Labels::getLabel('FRM_HIDE_PRICE', $this->siteLangId));
                $hidePriceReqFld->setRequired(true);
                $hidePriceReqFld->setPositive();

                $hidePriceUnReqFld = new FormFieldRequirement('selprod_hide_price', Labels::getLabel('FRM_HIDE_PRICE', $this->siteLangId));
                $hidePriceUnReqFld->setRequired(false);
                $hidePriceUnReqFld->setPositive();

                $cartTypeFld->requirements()->addOnChangerequirementUpdate(SellerProduct::CART_TYPE_RFQ_ONLY, 'eq', 'selprod_hide_price', $hidePriceReqFld);
                $cartTypeFld->requirements()->addOnChangerequirementUpdate(SellerProduct::CART_TYPE_RFQ_ONLY, 'ne', 'selprod_hide_price', $hidePriceUnReqFld);
            }
        }
        if (in_array($productData['product_type'], [Product::PRODUCT_TYPE_CLASSIFIED, Product::PRODUCT_TYPE_SERVICE])) {
            $frm->addTextArea(Labels::getLabel('FRM_PRODUCT_FEATURES', $this->siteLangId), 'selprod_features');
            if (!empty(FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, ''))) {
                $fld = $frm->addCheckBox(Labels::getLabel('FRM_USE_PRODUCT_LOCATION', $this->siteLangId), 'selprod_has_location', applicationConstants::ACTIVE, array(), false, applicationConstants::INACTIVE);
                $frm->addHiddenField('', 'selprod_lat', '', ['id' => "selprod_lat"]);
                $frm->addHiddenField('', 'selprod_lng', '', ['id' => "selprod_lng"]);
            }
        }

        $frm->addTextArea(Labels::getLabel('FRM_ANY_EXTRA_COMMENT_FOR_BUYER', $this->siteLangId), 'selprod_comments');

        $languageArr = Language::getDropDownList();
        $translatorSubscriptionKey = FatApp::getConfig('CONF_TRANSLATOR_SUBSCRIPTION_KEY', FatUtility::VAR_STRING, '');
        if (!empty($translatorSubscriptionKey) && 1 < count($languageArr)) {
            $frm->addCheckBox(Labels::getLabel('FRM_UPDATE_OTHER_LANGUAGES_DATA', $this->siteLangId), 'auto_update_other_langs_data', 1, array(), false, 0);
        }

        $frm->addHiddenField('', 'selprod_product_id', $product_id);
        $frm->addHiddenField('', 'selprod_id');
        return $frm;
    }

    public function setupInventory(int $prodId = 0, mixed $db = null, string $type = 'SELLER_PRODUCT')
    {
        $isDbObj = ($db instanceof Database);
        $return = ($type == 'REQUESTED_CATALOG_PRODUCT');
        $postedData = FatApp::getPostedData();
        $productId = FatApp::getPostedData('selprod_product_id', Fatutility::VAR_INT, $prodId);
        $cartType = FatApp::getPostedData('selprod_cart_type', Fatutility::VAR_INT, 0);

        $postedData['selprod_hide_price'] = (SellerProduct::CART_TYPE_RFQ_ONLY != $cartType ? 0 : FatApp::getPostedData('selprod_hide_price', FatUtility::VAR_INT, 0));
        if (0 < $prodId || $return) {
            $productSellerId = $postedData['product_seller_id'] ?? $this->userParentId ?? 0;
            $postedData['selprod_user_shop_name'] = $productSellerId;
            $postedData['selprod_user_id'] = $productSellerId;
            $postedData['selprod_price'] = $postedData['product_min_selling_price'] ?? 0;
            $postedData['selprod_title'] = $postedData['product_name'];
            $postedData['selprod_cod_enabled'] = $postedData['product_cod_enabled'] ?? 0;
            $postedData['selprod_fulfillment_type'] = $postedData['product_fulfillment_type'] ?? -1;
        }
        if (1 == FatApp::getPostedData('use_shop_policy', FatUtility::VAR_INT, 0)) {
            $postedData['selprod_cancellation_age'] = 0;
        }
        $frm = $this->getSellerProductForm($productId, $type);
        $post = $frm->getFormDataFromArray($postedData);
        if (false === $post) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(current($frm->getValidationErrors()), true);
        }
        $post['selprod_has_location'] = FatApp::getPostedData('selprod_has_location', FatUtility::VAR_INT, 0);
        if (0 < $prodId) {
            $post['selprod_product_id'] = $productId = $prodId;
        }

        if (1 > $productId && false == $return) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_INVALID_REQUEST_ID', $this->siteLangId), true);
        }

        $selProdId = Fatutility::int($post['selprod_id']);

        if (0 < $prodId || $return) {
            $productRow = $postedData;
        } else {
            $productRow = Product::getAttributesById($productId, array('product_type', 'product_active'));
        }

        if (empty($productRow)) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_INVALID_REQUEST_ID', $this->siteLangId), true);
        }

        /* if (0 < FatApp::getConfig('CONF_WITHOUT_PROD_VARIANTS', FatUtility::VAR_INT, 0)) {
            $post['selprod_active'] = $productRow['product_active'] ?? 1;
        } */

        if ($productRow['product_type'] == Product::PRODUCT_TYPE_DIGITAL && $post['selprod_max_download_times'] == 0) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_DOWNLOAD_TIMES_MUST_BE_-1_OR_GREATER_THAN_ZERO', $this->siteLangId), true);
        }

        if ($productRow['product_type'] == Product::PRODUCT_TYPE_DIGITAL && $post['selprod_download_validity_in_days'] == 0) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_DOWNLOAD_VALIDITY_MUST_BE_-1_OR_GREATER_THAN_ZERO', $this->siteLangId), true);
        }

        if ($productRow['product_type'] == Product::PRODUCT_TYPE_SERVICE) {
            $post['selprod_stock'] = (isset($post['selprod_stock']) && 0 <  $post['selprod_stock']) ? $post['selprod_stock'] : 1;
            $post['selprod_min_order_qty'] = (isset($post['selprod_min_order_qty']) && 0 <  $post['selprod_min_order_qty']) ? $post['selprod_min_order_qty'] : 1;
        }

        if ($productRow['product_type'] == Product::PRODUCT_TYPE_CLASSIFIED) {
            $post['selprod_url_keyword'] =  $postedData['product_name'] ?? $postedData['selprod_title'];
            $post['selprod_active'] = $postedData['product_active'] ?? $post['selprod_active'];
            $post['selprod_features'] = $postedData['selprod_features'] ?? '';
            $post['selprod_price'] = $postedData['product_min_selling_price'] ?? 0;
        }

        $post['selprod_has_location'] = FatApp::getPostedData('selprod_has_location', FatUtility::VAR_INT, 0);
        $selprod_lat = FatApp::getPostedData('selprod_lng', FatUtility::VAR_STRING, '');
        $selprod_lng = FatApp::getPostedData('selprod_lat', FatUtility::VAR_STRING, '');
        if (in_array($productData['product_type'], [Product::PRODUCT_TYPE_CLASSIFIED, Product::PRODUCT_TYPE_SERVICE]) && $post['selprod_has_location'] && (empty($selprod_lat) || empty($selprod_lng))) {
            Message::addErrorMessage(Labels::getLabel('LBL_PLEASE_CONFIGURE_LOCATION', $this->siteLangId));
            FatUtility::dieWithError(Message::getHtml());
        }

        $selprod_stock =  $post['selprod_stock'];
        $selprod_min_order_qty = $post['selprod_min_order_qty'];
        $selprod_threshold_stock_level = $post['selprod_threshold_stock_level'] = FatApp::getPostedData('selprod_threshold_stock_level', FatUtility::VAR_INT, 0);
        $useShopPolicy = FatApp::getPostedData('use_shop_policy', FatUtility::VAR_INT, 0);
        $post['use_shop_policy'] = $useShopPolicy;

        $status = Fatutility::int($post['selprod_active']);
        if (0 < $selProdId) {
            $selprodTitle = SellerProduct::getAttributesByLangId($this->siteLangId, $selProdId, 'selprod_title');
            $oldSelprodData = SellerProduct::getAttributesById($selProdId, ['selprod_user_id', 'selprod_active']);
            if (
                $oldSelprodData['selprod_active'] != $status &&
                $status == applicationConstants::ACTIVE &&
                FatApp::getConfig('CONF_ENABLE_SELLER_SUBSCRIPTION_MODULE', FatUtility::VAR_INT, 0) &&
                SellerProduct::getActiveCount($oldSelprodData['selprod_user_id']) >= SellerPackages::getAllowedLimit($oldSelprodData['selprod_user_id'], $this->siteLangId, 'ossubs_inventory_allowed')
            ) {
                $msg = Labels::getLabel('ERR_UNABLE_TO_CHANGE_STATUS_FOR_"{PRODUCT-NAME}"._AS_SELLER_SUBSCRIPTION_PACKAGE_LIMIT_CROSSED.', $this->siteLangId);
                $msg = CommonHelper::replaceStringData($msg, ['{PRODUCT-NAME}' => $selprodTitle]);
                if ($isDbObj) {
                    $db->rollbackTransaction();
                }
                LibHelper::exitWithError($msg, true);
            }
        }

        if (0 < $selProdId) {
            $srch = new SearchBase(SellerProductSpecialPrice::DB_TBL);
            $srch->addCondition('splprice_selprod_id', '=', $selProdId);
            $srch->addCondition('splprice_price', '>=', $post['selprod_price'] ?? 0);
            $srch->addCondition('splprice_end_date', '>=', date('Y-m-d H:i:s'));
            $srch->addFld('splprice_price');
            $srch->addOrder('splprice_price', 'DESC');
            $srch->doNotCalculateRecords();
            $srch->setPageSize(1);
            $result = FatApp::getDb()->fetch($srch->getResultSet());
            if (is_array($result) && !empty($result)) {
                $price = CommonHelper::displayMoneyFormat($result['splprice_price']);
                $msg = Labels::getLabel('ERR_SELLING_PRICE_MUST_BE_GREATER_THAN_SPECIAL_PRICE_{SPECIAL-PRICE}', $this->siteLangId);
                $msg = CommonHelper::replaceStringData($msg, ['{SPECIAL-PRICE}' => $price]);
                if ($isDbObj) {
                    $db->rollbackTransaction();
                }
                LibHelper::exitWithError($msg, true);
            }
        }

        if (isset($post['selprod_track_inventory']) && $post['selprod_track_inventory'] == Product::INVENTORY_NOT_TRACK) {
            $post['selprod_threshold_stock_level'] = 0;
        }

        if ($post['selprod_threshold_stock_level'] == 1 && $selprod_threshold_stock_level >= $selprod_stock) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_ALERT_STOCK_LEVEL_SHOULD_BE_LESS_THAN_STOCK_QUANTITY.', $this->siteLangId), true);
        }

        if ($post['selprod_threshold_stock_level'] == 1 && ($selprod_min_order_qty > $selprod_stock || 1 > $selprod_min_order_qty)) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError(Labels::getLabel('ERR_MINIMUM_QUANTITY_SHOULD_BE_LESS_THAN_EQUAL_TO_STOCK_QUANTITY.', $this->siteLangId), true);
        }

        if (0 < $prodId) {
            $post['selprod_code'] = $prodId . '_';
        }

        if ($return) {
            return $post;
        }

        $selProdId = $this->saveInventoryRecord($post, $productId, $selProdId, $db);

        if ($productRow['product_type'] == Product::PRODUCT_TYPE_SERVICE && 0 < $selProdId) {
            if (!$this->setupServiceSlots(FatApp::getPostedData(), $selProdId)) {
                $db->rollbackTransaction();
                LibHelper::exitWithError(Labels::getLabel('LBL_UNABLE_TO_SET_SERVICE_TIME_SLOTS', $this->siteLangId), true);
            }
            $unavilableDates = FatApp::getPostedData('unavailable_dates', null, []);
            $dateType = FatApp::getPostedData('selprod_unavilable_date_type', FatUtility::VAR_INT, TimeSlot::DATES_AVAILABLE);
            if (!$this->setupUnavilableDates($unavilableDates, $selProdId, $dateType)) {
                $db->rollbackTransaction();
                LibHelper::exitWithError(Labels::getLabel('LBL_UNABLE_TO_SET_SERVICE_UNAVILABLE_DATES', $this->siteLangId), true);
            }
        }

        return $selProdId;
    }

    public function saveInventoryRecord(array $post, int $productId, int $selProdId = 0, mixed $db = null)
    {
        $isDbObj = ($db instanceof Database);
        $recordObj = new SellerProduct($selProdId);
        if (!$selProdId) {
            $post['selprod_added_on'] = date("Y-m-d H:i:s");
        }
        $recordObj->assignValues($post);
        if (!$recordObj->save()) {
            if ($isDbObj) {
                $db->rollbackTransaction();
            }
            LibHelper::exitWithError($recordObj->getError(), true);
        }

        $selProdId = $recordObj->getMainTableRecordId();

        $langId = FatApp::getPostedData('lang_id', FatUtility::VAR_INT, CommonHelper::getDefaultFormLangId());
        $postData['selprod_comments'] = $post['selprod_comments'];
        $postData['selprod_features'] = $post['selprod_features'] ?? '';
        if (!FatApp::getConfig('CONF_WITHOUT_PROD_VARIANTS', FatUtility::VAR_INT, 0)) {
            $postData['selprod_title'] = $post['selprod_title'];
        } else {
            $postData['selprod_title'] = FatApp::getPostedData('product_name', FatUtility::VAR_STRING, '');
        }
        if (!$recordObj->updateLangData($langId, $postData)) {
            LibHelper::exitWithError($recordObj->getError(), true);
        }
        $useShopPolicy = $post['use_shop_policy'];
        $selProdSpecificsObj = new SellerProductSpecifics($selProdId);
        if (0 < $useShopPolicy) {
            if (!$selProdSpecificsObj->deleteRecord()) {
                LibHelper::exitWithError($selProdSpecificsObj->getError(), true);
            }
        } else {
            $post['sps_selprod_id'] = $selProdId;
            $selProdSpecificsObj->assignValues($post);
            $data = $selProdSpecificsObj->getFlds();
            if (!$selProdSpecificsObj->addNew(array(), $data)) {
                LibHelper::exitWithError($selProdSpecificsObj->getError(), true);
            }
        }

        /* Add Url rewriting  [  ---- */
        $recordObj->rewriteUrlProduct($post['selprod_url_keyword']);
        $recordObj->rewriteUrlReviews($post['selprod_url_keyword']);
        $recordObj->rewriteUrlMoreSellers($post['selprod_url_keyword']);
        /* --------  ] */

        $autoUpdateOtherLangsData = FatApp::getPostedData('auto_update_other_langs_data', FatUtility::VAR_INT, 0);
        if (0 < $autoUpdateOtherLangsData) {
            $updateLangDataobj = new TranslateLangData($recordObj::DB_TBL_LANG);
            if (false === $updateLangDataobj->updateTranslatedData($selProdId, CommonHelper::getDefaultFormLangId())) {
                LibHelper::exitWithError($updateLangDataobj->getError(), true);
            }
        }

        CalculativeDataRecord::updateThresholdSelprodRequestCount();
        $recordObj->updateShipBy();
        Product::updateMinPrices($productId);

        return $selProdId;
    }

    protected function setupServiceSlots($post, $selprod_id)
    {
        $slotDays = $post['tslot_day'] ?? [];
        $flatSlotDays = [];
        foreach ($slotDays as $item) {
            foreach ((array)$item as $val) {
                $flatSlotDays[] = (int) $val;
            }
        }
        $slotFromTime = $post['tslot_from_time'] ?? [];
        $slotToTime = $post['tslot_to_time'] ?? [];
        $availability = FatApp::getPostedData('tslot_availability', FatUtility::VAR_INT, 1);
        if ($availability == TimeSlot::DAY_ALL_DAYS && !isset($slotFromTime[TimeSlot::DAY_SUNDAY])) {
            return false;
        }

        if (!FatApp::getDb()->deleteRecords(TimeSlot::DB_TBL, array('smt' => 'tslot_type = ? and tslot_record_id = ?', 'vals' => array(Address::TYPE_PROD_AVAILABILITY, $selprod_id)))) {
            return false;
        }
        if (!empty($flatSlotDays) && $availability == TimeSlot::DAY_INDIVIDUAL_DAYS) {
            foreach ($flatSlotDays as $day) {
                foreach ($slotFromTime[$day] as $key => $fromTime) {
                    if (!empty($fromTime) && !empty($slotToTime[$day][$key])) {
                        $slotData['tslot_type'] = Address::TYPE_PROD_AVAILABILITY;
                        $slotData['tslot_availability'] = $availability;
                        $slotData['tslot_record_id'] = $selprod_id;
                        $slotData['tslot_day'] = $day;
                        $slotData['tslot_from_time'] = $fromTime;
                        $slotData['tslot_to_time'] = $post['tslot_to_time'][$day][$key];
                        $timeSlot = new TimeSlot();
                        $timeSlot->assignValues($slotData);
                        if (!$timeSlot->save()) {
                            return false;
                        }
                    }
                }
            }
        }

        if (!empty($slotDays) && $availability == TimeSlot::DAY_ALL_DAYS) {
            $daysArr = TimeSlot::getDaysArr($this->siteLangId);
            foreach ($daysArr as $day => $label) {
                foreach ($slotFromTime[TimeSlot::DAY_SUNDAY] as $key => $fromTime) {
                    if (!empty($fromTime) && !empty($slotToTime[TimeSlot::DAY_SUNDAY][$key])) {
                        $slotData['tslot_type'] = Address::TYPE_PROD_AVAILABILITY;
                        $slotData['tslot_availability'] = $availability;
                        $slotData['tslot_record_id'] = $selprod_id;
                        $slotData['tslot_day'] = $day;
                        $slotData['tslot_from_time'] = $fromTime;
                        $slotData['tslot_to_time'] = $post['tslot_to_time'][TimeSlot::DAY_SUNDAY][$key];
                        $timeSlot = new TimeSlot();
                        $timeSlot->assignValues($slotData);
                        if (!$timeSlot->save()) {
                            return false;
                        }
                    }
                }
            }
        }
        return true;
    }

    protected function setupUnavilableDates($dates, $selprod_id, $dateType)
    {
        if (!FatApp::getDb()->deleteRecords(TimeSlot::DB_TBL_RES_DATE, array('smt' => 'rdate_type = ? and rdate_record_id = ?', 'vals' => array(TimeSlot::DATES_UNAVAILABLE, $selprod_id)))) {
            return false;
        }
        if (!FatApp::getDb()->deleteRecords(TimeSlot::DB_TBL_RES_DATE, array('smt' => 'rdate_type = ? and rdate_record_id = ?', 'vals' => array(TimeSlot::DATES_AVAILABLE, $selprod_id)))) {
            return false;
        }
        if (!empty($dates)) {
            foreach ($dates as $date) {
                $dateData['rdate_type'] = $dateType;
                $dateData['rdate_record_id'] = $selprod_id;
                $dateData['rdate_date'] = $date;
                $record = new TableRecord(TimeSlot::DB_TBL_RES_DATE);
                $record->assignValues($dateData);
                if (!$record->addNew(array(), $dateData)) {
                    return false;
                }
            }
        }
        return true;
    }
}
