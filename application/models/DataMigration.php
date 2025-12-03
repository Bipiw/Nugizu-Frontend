<?php

class DataMigration
{

    public const TYPE_CATEGORY = 1;
    public const TYPE_PRODUCT = 2;
    public const TYPE_USER = 3;
    public const TYPE_SELLER = 4;
    public const TYPE_PRODUCT_TAG = 5;
    public const TYPE_ORDER = 6;
    public const SINGLE_VENDOR = 1;
    public const MULTIVENDOR_VENDOR = 2;
    public const TYPE_BRAND = 7;
    public const TYPE_INVENTORY_LEVEL = 8;

    private $langId;
    private $pluginObj;
    protected $error;
    protected $countryIdArrByCode;
    protected $countryIdArrByName;
    protected $stateIdArrByCode;
    protected $stateIdArrByName;
    protected $productCatArr;
    protected $optionArr;
    protected $optionValArr;
    protected $userIdByUserMetaArr;
    protected $tagArr;

    public function __construct(int $langId = 0)
    {
        $this->langId = (0 < $langId ? $langId : CommonHelper::getLangId());
    }

    public static function sync()
    {
        if ($response = (new self)->adminSideSync() !== false) {
            return $response;
        }
        if ($response = (new self)->sellerSideSync() !== false) {
            return $response;
        }
    }

    protected function adminSideSync()
    {
        $pluginObj = new Plugin();
        $pluginData = $pluginObj->getDefaultPluginData(Plugin::TYPE_DATA_MIGRATION, ['plugin_code', 'plugin_id', 'plugin_type']);
        if (empty($pluginData)) {
            return false;
        }

        $this->pluginObj = LibHelper::callPlugin($pluginData['plugin_code'], [$this->langId], $error, $this->langId);
        $this->pluginObj->setVendorType(self::MULTIVENDOR_VENDOR);
        if (false === $this->pluginObj) {
            $this->error = $error;
            return false;
        }
        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            return false;
        }

        try {
            $results = [];
            if ($this->syncUsers()) {
                echo 'Admin Side Users Synced';
                $results[] = 'Admin Side Users Synced';
            }


            if ($this->syncSellers()) {
                echo 'Admin Side Sellers Synced';
                $results[] = 'Admin Side Sellers Synced';
            }

            if ($this->syncCategories()) {
                echo 'Categories Synced';
                $results[] = 'Categories Synced';
            }

            if ($this->syncBrands()) {
                echo 'Brands Synced';
                $results[] = 'Brands Synced';
            }

            if ($this->syncProducts()) {
                echo 'Admin Side Products Synced';
                $results[] = 'Admin Side Products Synced';
            }

            if ($this->syncOrders()) {
                echo 'Admin Side Orders Synced';
                $results[] = 'Admin Side Orders Synced';
            }

            $str = empty($results) ? 'No operations were successful.' : implode(', ', $results);
            // Plugin::updateStatus($pluginData['plugin_type'], Plugin::INACTIVE, $pluginData['plugin_id']);
            return $str;
        } catch (Exception $e) {
            /* deactive  plugin is exception comes so that it doesnt hamper other users */
            Plugin::updateStatus($pluginData['plugin_type'], Plugin::INACTIVE, $pluginData['plugin_id']);
            echo 'Message: ' . $e->getMessage();
            return false;
        }
        /* deactive  plugin after sync completed  */
    }

    protected function sellerSideSync()
    {
        $srch = Plugin::getSearchObject(0, false, false);
        $srch->joinTable(
            Plugin::DB_TBL_PLUGIN_TO_USER,
            'INNER JOIN',
            'plgu.' . Plugin::DB_TBL_PLUGIN_TO_USER_PREFIX . Plugin::tblFld('id') . ' = plg.' . Plugin::tblFld('id') . ' and plg.' . Plugin::tblFld('type') . '=' . Plugin::TYPE_DATA_MIGRATION,
            'plgu'
        );
        $srch->joinTable(User::DB_TBL, 'INNER JOIN', 'seller_user.user_id = plgu.pu_user_id AND seller_user.user_deleted = ' . applicationConstants::NO, 'seller_user');
        $srch->joinTable(User::DB_TBL_META, 'LEFT JOIN', 'seller_user_meta.usermeta_user_id = plgu.pu_user_id AND seller_user_meta.usermeta_key =  CONCAT("DATA_MIGRATION_", plugin_code)', 'seller_user_meta');
        $srch->joinTable(User::DB_TBL_CRED, 'INNER JOIN', 'credential_user_id = seller_user.user_id and credential_active = ' . applicationConstants::ACTIVE . ' and credential_verified = ' . applicationConstants::YES, 'seller_user_cred');
        $srch->addOrder(Plugin::DB_TBL_PLUGIN_TO_USER_PREFIX . 'created_at', 'ASC');
        $srch->addFld('pu_user_id');
        $srch->addCondition('pu_active', '=', 1);
        $cdn = $srch->addCondition('seller_user_meta.usermeta_value', '!=', '{"productPaginationParam":[]}');
        $cdn->attachCondition('seller_user_meta.usermeta_value', 'is', 'mysql_func_NULL', 'OR', true);
        $srch->doNotCalculateRecords();
        $srch->setPageSize(1);
        $rs = $srch->getResultSet();
        $result = FatApp::getDb()->fetch($rs);
        if (empty($result)) {
            return false;
        }

        $userId = $result['pu_user_id'];
        $sellerPluginObj = new SellerPlugin(0, $userId);
        $pluginData = $sellerPluginObj->getDefaultPluginData(Plugin::TYPE_DATA_MIGRATION, ['plugin_code', 'plugin_id', 'plugin_type']);
        if (empty($pluginData)) {
            return;
        }
        $this->pluginObj = LibHelper::callPlugin($pluginData['plugin_code'], [$this->langId, self::SINGLE_VENDOR], $error, $this->langId, false);
        $this->pluginObj->setVendorType(self::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId); /* to fetch setting by record id */
        if (false === $this->pluginObj) {
            $this->error = $error;
            SystemLog::system($this->error, 'Data migration plugin issue.');
            $sellerPluginObj = new SellerPlugin($pluginData['plugin_id'], $userId);
            $sellerPluginObj->updateStatus(Plugin::INACTIVE);
            return false;
        }

        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            SystemLog::system($this->error, 'Data migration issue.');
            $sellerPluginObj = new SellerPlugin($pluginData['plugin_id'], $userId);
            $sellerPluginObj->updateStatus(Plugin::INACTIVE);
            return false;
        }

        try {
            if ($this->syncProducts()) {
                echo 'Products Synced';
                return 'Products Synced';
            }
        } catch (Exception $e) {
            /* deactive  plugin is exception comes so that it doesnt hamper other users */
            $sellerPluginObj = new SellerPlugin($pluginData['plugin_id'], $userId);
            // $sellerPluginObj->updateStatus(Plugin::INACTIVE);
            echo 'Message: ' . $e->getMessage();
            return false;
        }

        /* deactive user plugin after sync completed  */
    }

    public function getError()
    {
        return $this->error;
    }

    private function syncUsers()
    {
        $users = $this->pluginObj->getUsers();
        if (0 < count($users)) {
            if (!$this->saveUsersData($users)) {
                $this->logError();
                return true;
            }
        }

        $this->pluginObj->savePaginationData(DataMigration::TYPE_USER);

        return (0 < count($users));
    }

    private function saveUsersData($users)
    {
        $pluginCode = strtolower($this->pluginObj->settings['plugin_code']);

        $db = FatApp::getDb();
        $db->startTransaction();
        foreach ($users as $userkey => &$user) {
            if (empty($user['credential_username'])) {
                if (!empty($user['credential_email'])) {
                    $user['credential_username'] = $user['credential_email'];
                } elseif (!empty($user['user_phone'])) {
                    $user['credential_username'] = $user['user_phone'];
                } else {
                    $user['credential_username'] = preg_replace('/[^A-Za-z0-9-\/]+/', '_', ltrim($user['user_name'], '/')) . "_" . $user['id'];
                }
            }

            $userObj = new User();
            if (!empty($user['credential_email'])) {
                $userArr = $userObj->checkUserByEmailOrUserName($user['credential_username'], $user['credential_email']);
            } else {
                $userArr = $userObj->checkUserByPhoneOrUserName($user['credential_username'], $user['user_phone']);
            }

            if (empty($userArr)) {
                $userObj->assignValues($user);
                if (!$userObj->save()) {
                    $this->error = $userObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }

                $userId = $userObj->getMainTableRecordId();

                if (!isset($user['user_password']) || empty($user['user_password'])) {
                    $user['user_password'] = CommonHelper::getRandomPassword(8);
                }

                if (!$userObj->setLoginCredentials($user['credential_username'], $user['credential_email'], $user['user_password'], $user['user_active'], $user['user_verify'])) {
                    $this->error = $userObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }
                foreach ($user['addresses'] as $address) {
                    $countryCode = $address['country_code'];
                    $countryName = $address['country_name'];

                    $stateCode = $address['state_code'];
                    $stateName = $address['state_name'];

                    $countryId = $this->getCountryIdByNameOrCode($countryCode, $countryName, $this->langId);
                    $stateId = $this->getStateIdByNameOrCode($countryId, $stateCode, $stateName, $this->langId);

                    $addressObj = new Address();
                    $addrDataToSave = $address;
                    $addrDataToSave['addr_country_id'] = $countryId;
                    $addrDataToSave['addr_state_id'] = $stateId;
                    $addrDataToSave['addr_record_id'] = $userId;
                    $addrDataToSave['addr_type'] = Address::TYPE_USER;
                    $addrDataToSave['addr_lang_id'] = $this->langId;
                    $addressObj->assignValues($addrDataToSave, true);
                    if (!$addressObj->save()) {
                        $this->error = $addressObj->getError();
                        $db->rollbackTransaction();
                        return false;
                    }
                }
            } else {
                $userId = $userArr['user_id'];
                $userObj = new User($userId);
            }

            if (!$userObj->updateUserMeta($pluginCode . "_id", $user['id'])) {
                $this->error = $userObj->getError();
                $db->rollbackTransaction();
                return false;
            }
        }

        $db->commitTransaction();

        return true;
    }

    private function syncSellers()
    {
        $sellers = $this->pluginObj->getSellers();

        if (0 < count($sellers)) {
            if (!$this->saveSellerData($sellers)) {
                $this->logError();
                return true;
            }
        }
        $this->pluginObj->savePaginationData(DataMigration::TYPE_SELLER);

        return (0 < count($sellers));
    }

    private function saveSellerData($sellers)
    {
        $pluginCode = strtolower($this->pluginObj->settings['plugin_code']);

        $db = FatApp::getDb();
        $db->startTransaction();
        foreach ($sellers as &$user) {
            $isNewUser = 1;
            $userObj = new User();
            if (!empty($user['credential_email'])) {
                $userArr = $userObj->checkUserByEmailOrUserName($user['credential_username'], $user['credential_email']);
            } else {
                $userArr = $userObj->checkUserByPhoneOrUserName($user['credential_username'], $user['user_phone']);
            }

            if (!empty($userArr)) {
                $userObj = new User($userArr['user_id']);
                $isNewUser = 0;
            }
            /* not adding/updating data with empty values */
            $userObj->assignValues(array_filter($user));
            if (!$userObj->save()) {
                $this->error = $userObj->getError();
                $db->rollbackTransaction();
                return false;
            }

            $userId = $userObj->getMainTableRecordId();

            if (empty($user['credential_username'])) {
                if (!empty($user['credential_email'])) {
                    $user['credential_username'] = $user['credential_email'];
                } elseif (!empty($user['user_phone'])) {
                    $user['credential_username'] = $user['user_phone'];
                } else {
                    $user['credential_username'] = preg_replace('/[^A-Za-z0-9-\/]+/', '_', ltrim($user['user_name'], '/')) . "_" . $user['id'];
                }
            }

            if (1 > $this->getUserIdFromUserMeta($this->pluginObj->settings['plugin_code'], $user['id'], User::USER_TYPE_SELLER)) {
                if (!isset($user['user_password']) || empty($user['user_password'])) {
                    $user['user_password'] = CommonHelper::getRandomPassword(8);
                }

                if (!$userObj->setLoginCredentials($user['credential_username'], $user['credential_email'], $user['user_password'], $user['user_active'], $user['user_verify'])) {
                    $db->rollbackTransaction();
                    return false;
                }

                if (!$this->createSellerApprovalRequest($userId)) {
                    $db->rollbackTransaction();
                    return false;
                }

                /* [----------------profile photo------------- */
                if (!empty($user['profile_photo'])) {
                    $fileAttr = array(
                        'afile_type' => AttachedFile::FILETYPE_USER_PROFILE_CROPED_IMAGE,
                        'afile_record_id' => $userId,
                        'afile_record_subid' => 0,
                        'afile_lang_id' => 0,
                        'afile_screen' => 0,
                        'afile_display_order' => -1,
                        'afile_unique' => 1
                    );
                    AttachedFile::getImageName($user['profile_photo'], $fileAttr);
                }
                /* ----------------profile photo-]------------] */
            }


            if (!empty($user['id'])) {
                if (!$userObj->updateUserMeta($pluginCode . "_seller_id", $user['id'])) {
                    $this->error = $userObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }
            }

            $shop = $user['shop'];

            $countryCode = $shop['shop_country_code'];
            $countryName = $shop['shop_country_name'];

            $stateCode = $shop['shop_state_code'];
            $stateName = $shop['shop_state_name'];

            $countryId = $this->getCountryIdByNameOrCode($countryCode, $countryName, $this->langId);
            $stateId = $this->getStateIdByNameOrCode($countryId, $stateCode, $stateName, $this->langId);

            $shop['shop_country_id'] = $countryId;
            $shop['shop_state_id'] = $stateId;
            $shop['shop_user_id'] = $userId;

            $isNewShop = 1;

            $shopObj = new Shop(0, $userId);
            if (0 < $shopObj->getMainTableRecordId()) {
                $isNewShop = 0;
            }

            $shopObj->assignValues($shop);
            if (!$shopObj->save()) {
                $this->error = $shopObj->getError();
                $db->rollbackTransaction();
                return false;
            }

            $shopId = $shopObj->getMainTableRecordId();

            $shopLangData = array(
                'shop_name' => $shop['shop_name'],
                'shop_contact_person' => $shop['shop_contact_person'],
                'shop_city' => $shop['shop_city'],
                'shop_seller_info' => $shop['shop_seller_info'],
                'shop_description' => $shop['shop_description'],
                'shop_payment_policy' => $shop['shop_payment_policy']
            );

            if (!$shopObj->updateLangData($this->langId, $shopLangData)) {
                $this->error = $shopObj->getError();
                $db->rollbackTransaction();
                return false;
            }

            if ($shop['urlrewrite_custom'] == '') {
                $shopOriginalUrl = Shop::SHOP_TOP_PRODUCTS_ORGINAL_URL . $shopId;
                FatApp::getDb()->deleteRecords(UrlRewrite::DB_TBL, array('smt' => 'urlrewrite_original = ?', 'vals' => array($shopOriginalUrl)));
            } else {
                $shopObj->rewriteUrlShop($shop['urlrewrite_custom']);
                $shopObj->rewriteUrlReviews($shop['urlrewrite_custom']);
                $shopObj->rewriteUrlTopProducts($shop['urlrewrite_custom']);
                $shopObj->rewriteUrlContact($shop['urlrewrite_custom']);
                $shopObj->rewriteUrlpolicy($shop['urlrewrite_custom']);
            }

            $shopSpecificsObj = new ShopSpecifics($shopId);
            $shopSpecificsObj->assignValues($shop);
            $data = $shopSpecificsObj->getFlds();
            if (!$shopSpecificsObj->addNew(array(), $data)) {
                $this->error = $userObj->getError();
                $db->rollbackTransaction();
            }


            if ($isNewShop) {

                if (!empty($shop['shop_logo'])) {
                    $fileAttr = array(
                        'afile_type' => AttachedFile::FILETYPE_SHOP_LOGO,
                        'afile_record_id' => $shopId,
                        'afile_record_subid' => 0,
                        'afile_lang_id' => $this->langId,
                        'afile_screen' => 0,
                        'afile_display_order' => -1,
                        'afile_unique' => 1
                    );
                    AttachedFile::getImageName($shop['shop_logo'], $fileAttr);
                }

                if (!empty($shop['shop_banner'])) {
                    $fileAttr = array(
                        'afile_type' => AttachedFile::FILETYPE_SHOP_BANNER,
                        'afile_record_id' => $shopId,
                        'afile_record_subid' => 0,
                        'afile_lang_id' => $this->langId,
                        'afile_screen' => applicationConstants::SCREEN_DESKTOP,
                        'afile_display_order' => -1,
                        'afile_unique' => 1
                    );
                    AttachedFile::getImageName($shop['shop_banner'], $fileAttr);
                }
            }
        }
        $db->commitTransaction();

        return true;
    }

    private function syncCategories()
    {
        if (!method_exists($this->pluginObj, 'getCategories')) {
            return true;
        }

        $categories = $this->pluginObj->getCategories();
        if (0 < count($categories)) {
            if (!$this->saveCategoriesData($categories)) {
                $this->logError();
                return true;
            }
        }
        $this->pluginObj->savePaginationData(DataMigration::TYPE_CATEGORY);

        return (0 < count($categories));
    }

    private function syncBrands()
    {
        if (!method_exists($this->pluginObj, 'getBrands')) {
            return true;
        }

        $brands = $this->pluginObj->getBrands();
        if (0 < count($brands)) {
            if (!$this->saveBrandsData($brands)) {
                $this->logError();
                return true;
            }
        }
        $this->pluginObj->savePaginationData(DataMigration::TYPE_CATEGORY);

        return (0 < count($brands));
    }

    private function saveCategoriesData($categories)
    {
        if (!is_array($categories) || empty($categories) || !is_array($categories[0])) {
            $this->error = Labels::getLabel('LBL_CATEGORY_ARRAY_SHOULD_BE_MULTI_DIMENSIONAL.');
            return false;
        }

        $db = FatApp::getDb();
        $db->startTransaction();
        foreach ($categories as $cat) {
            $catId = ProductCategory::getAttributesById($cat['prodcat_id'], 'prodcat_id');
            $identifier = html_entity_decode($cat['prodcat_identifier']) . '_' . $cat['prodcat_id'];
            $productCatObj = new ProductCategory();
            if (0 < (int)$catId) {
                $where = array('smt' => 'prodcat_id = ?', 'vals' => [$catId]);
                if (!$db->updateFromArray(ProductCategory::DB_TBL, ['prodcat_identifier' => $identifier], $where)) {
                    $this->error = $db->getError();
                    $db->rollbackTransaction();
                    continue;
                }
            } else {
                $prodDataToSave = array_merge($cat, [
                    'prodcat_active' => 1,
                    'prodcat_status' => 1
                ]);
                $prodDataToSave['prodcat_identifier'] = $identifier;
                $productCatObj->assignValues($prodDataToSave);
                if (!$productCatObj->save()) {
                    $this->error = $productCatObj->getError();
                    $db->rollbackTransaction();
                    continue;
                }
                $catId = $productCatObj->getMainTableRecordId();
            }

            $catLangDatatoSave = [
                'prodcat_name' => html_entity_decode($cat['prodcat_identifier']),
                'prodcat_content_block' => $cat['prodcat_content_block'],
            ];
            if (!$productCatObj->updateLangData($this->langId, $catLangDatatoSave)) {
                $this->error = $productCatObj->getError();
                $db->rollbackTransaction();
                continue;
            }
            if (isset($cat['prodcat_url']) && !empty($cat['prodcat_url'])) {
                $productCatObj->rewriteUrl($cat['prodcat_url'], false, $catId);
            }
        }

        $db->commitTransaction();
        return true;
    }

    private function saveBrandsData($brands)
    {
        if (!is_array($brands) || empty($brands) || !is_array($brands[0])) {
            $this->error = Labels::getLabel('LBL_BRAND_ARRAY_SHOULD_BE_MULTI_DIMENSIONAL.');
            return false;
        }

        $db = FatApp::getDb();
        $db->startTransaction();
        foreach ($brands as $brand) {
            $brandId = Brand::getAttributesByIdentifier($brand['brand_identifier'], 'brand_id');
            $identifier = html_entity_decode($brand['brand_identifier']);
            $brandObj = new Brand();
            if (!$brandId) {
                $brandDataToSave = array_merge($brand, [
                    'brand_active' => 1,
                    'brand_status' => 1
                ]);
                $brandDataToSave['brand_identifier'] = $identifier;
                $brandObj->assignValues($brandDataToSave);
                if (!$brandObj->save()) {
                    $this->error = $brandObj->getError();
                    $db->rollbackTransaction();
                    continue;
                }
                $brandId = $brandObj->getMainTableRecordId();


                $brandLangDatatoSave = [
                    'brand_name' => html_entity_decode($brand['brand_identifier']),
                ];
                if (!$brandObj->updateLangData($this->langId, $brandLangDatatoSave)) {
                    $this->error = $brandObj->getError();
                    $db->rollbackTransaction();
                    continue;
                }
                if (isset($brand['brand_url']) && !empty($brand['brand_url'])) {
                    $brandObj->rewriteUrl($brand['brand_url'], false, $brandId);
                }
                if (!empty($brand['brand_src'])) {
                    $this->saveBrandImage($brandId, $brand['brand_src']);
                }
            }
        }

        $db->commitTransaction();
        return true;
    }

    public function createSellerWebhooks(int $pluginId, int $userId)
    {
        $sellerPlugin = new SellerPlugin($pluginId, $userId);
        $pluginData = $sellerPlugin->getDefaultPluginData(Plugin::TYPE_DATA_MIGRATION, ['plugin_code', 'plugin_id', 'plugin_type'], $this->langId, false);
        $this->pluginObj = LibHelper::callPlugin($pluginData['plugin_code'], [$this->langId, self::SINGLE_VENDOR], $error, $this->langId, false);
        $this->pluginObj->setVendorType(self::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId);
        if (false === $this->pluginObj) {
            $this->error = $error;
            return false;
        }
        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            return false;
        }
        if (!$this->pluginObj->createWebhooks()) {
            $this->error =  Labels::getLabel('ERR_UNABLE_TO_CREATE_WEBHOOK', $this->langId);;
            return false;
        }
        return true;
    }

    public function removeSellerWebhooks(int $pluginId, int $userId)
    {
        $sellerPlugin = new SellerPlugin($pluginId, $userId);
        $pluginData = $sellerPlugin->getDefaultPluginData(Plugin::TYPE_DATA_MIGRATION, ['plugin_code', 'plugin_id', 'plugin_type']);
        $this->pluginObj = LibHelper::callPlugin($pluginData['plugin_code'], [$this->langId, self::SINGLE_VENDOR], $error, $this->langId, false);
        $this->pluginObj->setVendorType(self::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId);
        if (false === $this->pluginObj) {
            $this->error = $error;
            return false;
        }
        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            return false;
        }
        $this->pluginObj->removeWebhooks();
        return true;
    }

    private function syncProducts()
    {
        $products = $this->pluginObj->getProducts();
        if (0 < count($products)) {
            if (!$this->saveProductsData($products)) {
                $this->logError();
                return true;
            }
        }
        $this->pluginObj->savePaginationData(DataMigration::TYPE_PRODUCT);

        return (0 < count($products));
    }

    private function saveProductsData($products)
    {
        $db = FatApp::getDb();
        $db->startTransaction();

        foreach ($products as $product) {
            $catalog = $product['catalog'];
            $isNewProduct = 1;
            $productId = Product::getProdIdByPlugin($this->pluginObj->settings['plugin_id'], $catalog['id']);
            if (0 < $productId) {
                $isNewProduct = 0;
            }

            if ($isNewProduct) {
                $catalog['product_identifier'] = $this->getUniqueProductIdentifier($catalog['product_identifier']);
                //$catalog['product_cod_enabled'] = 1; // cod enabled for fresh products.
            } else {
                unset($catalog['product_identifier']);
            }

            $catalog['deleted'] = applicationConstants::NO;
            $catalog['product_added_by_admin_id'] = 1;
            $userId = 0;
            if (!empty($catalog['user_id'])) {
                if ($this->pluginObj->getVendorType() == self::SINGLE_VENDOR) {
                    $userId = $catalog['user_id'];
                } else {
                    $userId = $this->getUserIdFromUserMeta($this->pluginObj->settings['plugin_code'], $catalog['user_id'], User::USER_TYPE_SELLER);
                }
            }

            if (0 < $userId) {
                $catalog['product_seller_id'] = $userId;
                $catalog['product_added_by_admin_id'] = 0;
            }

            if (!empty($catalog['brand_name'])) {
                $brandId = Brand::getAttributesByIdentifier($catalog['brand_name'], 'brand_id');
                if (0 < $brandId) {
                    $catalog['product_brand_id'] = $brandId;
                } else {
                    $brand[0] = [
                        'brand_identifier' => $catalog['brand_name'],
                        'brand_slug' => $catalog['brand_slug'],
                    ];
                    $this->saveBrandsData($brand);
                    $brandId = Brand::getAttributesByIdentifier($catalog['brand_name'], 'brand_id');
                    $catalog['product_brand_id'] = $brandId;
                }
            }
            //set box to large 
            $catalog['product_ship_package'] = 3;

            if (isset($catalog['product_dimensions']) && !empty($catalog['product_dimensions'])) {
                $dimensions = $catalog['product_dimensions'];
                $spackageId = 1;
                if (!empty($dimensions['length']) && !empty($dimensions['width']) && !empty($dimensions['height'])) {
                    $unit = $dimensions['unit'] ?? 0;
                    if (ShippingPackage::UNIT_TYPE_CM != $unit && ShippingPackage::UNIT_TYPE_METER != $unit && ShippingPackage::UNIT_TYPE_INCH != $unit) {
                        $unit = ShippingPackage::UNIT_TYPE_INCH;
                    }
                    $spsrch = ShippingPackage::getSearchObject();
                    $spsrch->addCondition('shippack_length', '=', $dimensions['length']);
                    $spsrch->addCondition('shippack_width', '=', $dimensions['width']);
                    $spsrch->addCondition('shippack_height', '=', $dimensions['height']);
                    $spsrch->addCondition('shippack_units', '=', $unit);
                    $spsrch->addFld('shippack_id');
                    $spsrch->doNotCalculateRecords();
                    $spsrch->setPageSize(1);
                    $pack = FatApp::getDb()->fetch($spsrch->getResultSet());
                    if (is_array($pack)) {
                        $spackageId = $pack['shippack_id'];
                    } else {
                        $data = [
                            'shippack_length' => $dimensions['length'],
                            'shippack_width' => $dimensions['width'],
                            'shippack_height' => $dimensions['height'],
                        ];
                        $spObj = new ShippingPackage();
                        $spObj->assignValues($data);
                        if (!$spObj->save()) {
                            LibHelper::exitWithError($spObj->getError(), true);
                        }
                        $spackageId = $spObj->getMainTableRecordId();
                    }
                }
                $catalog['product_ship_package'] = $spackageId;
            }

            $productObj = new Product($productId);
            // CommonHelper::printArray($catalog);
            if (!$productObj->saveProductData($catalog)) {
                $this->error = $productObj->getError();
                $db->rollbackTransaction();
                return false;
            }
            $productId = $productObj->getMainTableRecordId();


            if ($isNewProduct) {
                /* Bind Common Tax category. */
                $productObj->saveProductTax(1);
                $record = new TableRecord(Product::DB_PRODUCT_TO_PLUGIN_PRODUCT);
                $pluginToProductArr = array(
                    'ptpp_product_id' => $productId,
                    'ptpp_plugin_id' => $this->pluginObj->settings['plugin_id'],
                    'ptpp_plugin_product_id' => $catalog['id']
                );
                $record->assignValues($pluginToProductArr);
                if (!$record->addNew(array(), $pluginToProductArr)) {
                    $this->error = $record->getError();
                    return false;
                }
            }

            $productLangData = array(
                'product_name' => $catalog['product_name'],
                'product_description' => $catalog['product_description'],
                'product_youtube_video' => $catalog['product_youtube_video'],
            );

            if (!$productObj->updateLangData($this->langId, $productLangData)) {
                $this->error = $productObj->getError();
                $db->rollbackTransaction();
                return false;
            }

            if (isset($catalog['product_warranty']) &&  $catalog['product_warranty_unit']) {

                $productSpecifics = new ProductSpecifics($productId);
                $productSpecifics->assignValues(array('product_warranty' => $catalog['product_warranty'], 'product_warranty_unit' => $catalog['product_warranty_unit'], 'ps_product_id' => $productId));
                $data = $productSpecifics->getFlds();
                if (!$productSpecifics->addNew(array(), $data)) {
                    $db->rollbackTransaction();
                    return false;
                }
            }

            Product::updateMinPrices($productId);
            if (isset($catalog['upc_code']) && !empty($catalog['upc_code'])) {
                if (!$isNewProduct) {
                    UpcCode::remove($productId);
                }
                $dataToSave = array(
                    'upc_code' => $catalog['upc_code'],
                    'upc_product_id' => $productId,
                    'upc_options' => 0,
                );
                if (!$db->insertFromArray(UpcCode::DB_TBL, $dataToSave, false, [], $dataToSave)) {
                    $db->rollbackTransaction();
                    LibHelper::exitWithError($db->getError(), true);
                }
            }

            $productCategoriesArr = $catalog['product_categories_arr'] ?? [];
            if (!empty($productCategoriesArr)) {
                foreach ($productCategoriesArr as $index => $catRecord) {
                    $catId = $this->getCategoryIdByNameOrId($catRecord->name, $catRecord->id, $this->langId, $catRecord->slug);
                    if (0 < $catId) {
                        if (!$productObj->saveProductCategory($catId, (0 == $index))) {
                            $this->error = $productObj->getError();
                            $db->rollbackTransaction();
                            return false;
                        }
                    }
                }
            } else if (isset($catalog['product_category'])) {
                $categoryId = $catalog['product_category'] ?? 0;
                $slug = $catalog['category_slug'] ?? '';
                $catId = $this->getCategoryIdByNameOrId($catalog['category_name'], $categoryId, $this->langId, $slug);
                if (0 < $catId) {
                    if (!$productObj->saveProductCategory($catId)) {
                        $this->error = $productObj->getError();
                        $db->rollbackTransaction();
                        return false;
                    }
                }
            }
            foreach ($product['options'] as &$option) {
                $optionValIds = [];
                $option['option_identifier'] = $option['option_name'] . "_" . $catId;
                $optionId = $this->getOptionId($option['option_identifier'], $option['option_name'], $option['option_is_color'], $option['option_is_separate_images'], $option['option_display_in_filter'], $catalog['user_id'], $this->langId);
                if (0 > $optionId) {
                    $this->error = Labels::getLabel('ERR_UNABLE_TO_CREATE_OR_GET_OPTION', $this->langId);
                    $db->rollbackTransaction();
                    return false;
                }

                foreach ($option['values'] as $opValName) {
                    $optionValId = $this->getOptionValId($optionId, $opValName, $this->langId);
                    $optionValIds[] = $optionValId;
                }

                $data = implode(",", $optionValIds);
                if (!$productObj->addUpdateProductOption($optionId, $data)) {
                    $this->error = $productObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }
            }
            if (isset($product['specifications']) && !empty($product['specifications'])) {
                if (!$isNewProduct) {
                    if (!$db->query('DELETE ps, psl FROM `' . ProdSpecification::DB_TBL . '` AS ps INNER JOIN `' . ProdSpecification::DB_TBL_LANG . '` AS psl ON ps.prodspec_id = psl. prodspeclang_prodspec_id WHERE ps.prodspec_product_id = ' . (int) $productId)) {
                        $db->rollbackTransaction();
                    }
                }
                foreach ($product['specifications'] as $specifications) {
                    if (!$productObj->saveProductSpecifications(0, $this->langId, $specifications['name'], $specifications['value'], '')) {
                        $this->error = $productObj->getError();
                        $db->rollbackTransaction();
                        return false;
                    }
                }
            }

            $shipProProdData = array(
                'shippro_shipprofile_id' => ShippingProfile::getDefaultProfileId($userId),
                'shippro_product_id' => $productId,
                'shippro_user_id' => FatApp::getConfig('CONF_SHIPPED_BY_ADMIN_ONLY', FatUtility::VAR_INT, 0) ? 0 : $userId,
            );
            $spObj = new ShippingProfileProduct();
            if (!$spObj->addProduct($shipProProdData)) {
                $db->rollbackTransaction();
                return false;
            }

            foreach ($product['tags'] as $tag) {
                $tagId = $this->getTagIdByName($tag, $this->langId);
                $productObj->addUpdateProductTag($tagId);
            }

            foreach ($product['sellerProducts'] as &$sellerProduct) {
                $isNewSelProd = 1;
                $selprodId = SellerProduct::getProdIdByPlugin($this->pluginObj->settings['plugin_id'], $sellerProduct['id']);

                if (0 < $selprodId) {
                    $isNewSelProd = 0;
                }
                $sellerProduct['selprod_product_id'] = $productId;

                if (!empty($sellerProduct['user_id'])) {
                    if ($this->pluginObj->getVendorType() == self::SINGLE_VENDOR) {
                        $sellUserId = $sellerProduct['user_id'];
                    } else if (($this->pluginObj->getVendorType() != self::SINGLE_VENDOR) && (isset($sellerProduct['static_seller_id']) && 0 < $sellerProduct['static_seller_id'])) {
                        $sellUserId = $sellerProduct['user_id'];
                    } else {
                        $sellUserId = $this->getUserIdFromUserMeta($this->pluginObj->settings['plugin_code'], $sellerProduct['user_id'], User::USER_TYPE_SELLER);
                    }
                }

                if (0 < $sellUserId) {
                    $sellerProduct['selprod_user_id'] = $sellUserId;
                }

                if (isset($catalog['product_seller_id'])) {
                    $sellerProduct['selprod_user_id'] = $catalog['product_seller_id'];
                }

                $selProdOptions = [];
                foreach ($sellerProduct['combination'] as $option => $optionVal) {
                    $optionId = 0;
                    $optionValId = 0;
                    if (!empty($option) && !empty($optionVal)) {
                        $optionId = $this->optionArr[$option . "_" . $catId] ?? 0;
                        if (0 < $optionId) {
                            $optionValId = $this->optionValArr[$optionId . "_" . $optionVal] ?? 0;
                        }
                    }
                    $selProdOptions[$optionId] = $optionValId;
                }


                $selProdCode = $sellerProduct['selprod_product_id'] . '_' . implode('_', $selProdOptions);
                $sellerProduct['selprod_code'] = $selProdCode;
                $sellerProduct['selprod_deleted'] = applicationConstants::NO;

                $selProdObj = new SellerProduct($selprodId);
                $selProdObj->assignValues($sellerProduct);
                if (!$selProdObj->save()) {
                    $this->error = $selProdObj->getError();
                    $db->rollbackTransaction();
                    continue;
                }
                $selprodId = $selProdObj->getMainTableRecordId();

                if (isset($catalog['product_meta_data'])) {
                    $metaData = $catalog['product_meta_data'];
                    $metaSrch = MetaTag::getSearchObject();
                    $metaTabArr = MetaTag::getTabsArr($this->langId);
                    $data = array(
                        'meta_controller' => $metaTabArr[MetaTag::META_GROUP_PRODUCT_DETAIL]['controller'],
                        'meta_action' => $metaTabArr[MetaTag::META_GROUP_PRODUCT_DETAIL]['action'],
                        'meta_record_id' => $selprodId,
                    );
                    $metaSrch->addCondition('meta_controller', '=', $metaTabArr[MetaTag::META_GROUP_PRODUCT_DETAIL]['controller']);
                    $metaSrch->addCondition('meta_action', '=', $metaTabArr[MetaTag::META_GROUP_PRODUCT_DETAIL]['action']);
                    $metaSrch->addCondition('meta_record_id', '=', $selprodId);
                    $metaSrch->addMultipleFields(array('meta_id', 'meta_record_id'));
                    $metaSrch->doNotCalculateRecords();
                    $metaSrch->setPageSize(1);
                    $row = $db->fetch($metaSrch->getResultSet());
                    if (!is_array($row)) {
                        if ($db->insertFromArray(MetaTag::DB_TBL, $data)) {
                            $langData = array(
                                'metalang_meta_id' => $db->getInsertId(),
                                'metalang_lang_id' => $this->langId,
                                'meta_title' => $metaData['meta_title'],
                                'meta_description' => $metaData['meta_description'],
                                'meta_keywords' => $metaData['meta_keywords'],
                            );
                            $db->insertFromArray(MetaTag::DB_TBL_LANG, $langData, false, array(), $langData);
                        }
                    }
                }

                if ($isNewSelProd) {
                    $record = new TableRecord(SellerProduct::DB_SELLER_PROD_TO_PLUGIN_SELLER_PROD);
                    $pluginToSelProdArr = array(
                        'spps_selprod_id' => $selprodId,
                        'spps_plugin_id' => $this->pluginObj->settings['plugin_id'],
                        'spps_plugin_selprod_id' => $sellerProduct['id']
                    );
                    $record->assignValues($pluginToSelProdArr);
                    if (!$record->addNew(array(), $pluginToSelProdArr)) {
                        $this->error = $record->getError();
                        $db->rollbackTransaction();
                        return false;
                    }
                }

                if (!$selProdObj->addUpdateSellerProductOptions($selprodId, $selProdOptions)) {
                    $this->error = $selProdObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }

                /* Add Url rewriting  [  ---- */
                $selProdObj->rewriteUrlProduct($sellerProduct['selprod_url_keyword']);
                $selProdObj->rewriteUrlReviews($sellerProduct['selprod_url_keyword']);
                $selProdObj->rewriteUrlMoreSellers($sellerProduct['selprod_url_keyword']);
                /* --------  ] */

                $selProdLangData = array(
                    'selprod_title' => $sellerProduct['selprod_title'],
                    'selprod_comments' => $sellerProduct['selprod_comments'],
                );
                if (!$selProdObj->updateLangData($this->langId, $selProdLangData)) {
                    $this->error = $selProdObj->getError();
                    $db->rollbackTransaction();
                    return false;
                }
            }
            $totalimages = 0;

            if (!$isNewProduct) {
                $srch = new SearchBase(AttachedFile::DB_TBL);
                $srch->addCondition('afile_type', '=', AttachedFile::FILETYPE_PRODUCT_IMAGE);
                $srch->addCondition('afile_record_id', '=', $productId);
                $srch->addFld('count(*) as total');
                $srch->doNotLimitRecords();
                $srch->doNotCalculateRecords();
                $rs = $srch->getResultSet();
                $productImages = FatApp::getDb()->fetch($rs);
                $totalimages = $productImages['total'];
            }

            /* [ delete old product images */
            if (0 < count($product['images']) && $totalimages != count($product['images'])) {
                $db->deleteRecords(
                    AttachedFile::DB_TBL,
                    array(
                        'smt' => 'afile_type = ? AND afile_record_id = ?',
                        'vals' => array(AttachedFile::FILETYPE_PRODUCT_IMAGE, $productId)
                    )
                );

                /*  delete old product images ] */

                foreach ($product['images'] as $prodImage) {
                    $optionId = 0;
                    $optionValId = 0;
                    if (!empty($prodImage['option']) && !empty($prodImage['optionValue'])) {
                        $optionId = $this->optionArr[$prodImage['option'] . "_" . $catId] ?? 0;
                        if (0 < $optionId) {
                            $optionValId = $this->optionValArr[$optionId . "_" . $prodImage['optionValue']] ?? 0;
                        }
                    }
                    $this->saveProductImage($productId, $optionValId, $prodImage['url']);
                }
            }
        }
        $db->commitTransaction();
        return true;
    }


    private function syncOrders()
    {
        $orders = $this->pluginObj->getOrders();
        if (0 < count($orders)) {
            if (!$this->saveOrdersData($orders)) {
                $this->logError();
                return true;
            }
        }
        $this->pluginObj->savePaginationData(DataMigration::TYPE_ORDER);

        return (0 < count($orders));
    }

    private function saveOrdersData($orders)
    {
        $currencyRow = Currency::getAttributesById($this->langId);
        $weightUnitsArr = applicationConstants::getWeightUnitsArr($this->langId);
        $lengthUnitsArr = applicationConstants::getLengthUnitsArr($this->langId);

        foreach ($orders as $order) {
            $orderData = [];
            $isNewOrder = 1;
            $orderId = Orders::getOrderIdByPlugin($this->pluginObj->settings['plugin_id'], $order['id']);
            if (0 < $orderId) {
                $isNewOrder = 0;
            }
            $orderData['order_id'] = $orderId;
            $orderData['order_user_id'] = $this->getUserIdFromUserMeta($this->pluginObj->settings['plugin_code'], $order['buyer_id']);
            $orderData['order_payment_status'] = $order['payment_status'];
            $orderData['order_date_added'] = $order['created_at'];
            $orderData['order_currency_id'] = $currencyRow['currency_id'];
            $orderData['order_currency_code'] = $currencyRow['currency_code'];
            $orderData['order_currency_value'] = $currencyRow['currency_value'];
            $languageRow = Language::getAttributesById(CommonHelper::getLangId());
            $orderData['order_language_id'] = $languageRow['language_id'];
            $orderData['order_language_code'] = $languageRow['language_code'];

            $userAddresses = [];

            if (0 < count($order['billingAddress'])) {
                $userAddresses[] = array(
                    'oua_order_id' => $orderId,
                    'oua_type' => Orders::BILLING_ADDRESS_TYPE,
                    'oua_name' => $order['billingAddress']['name'],
                    'oua_address1' => $order['billingAddress']['address1'],
                    'oua_address2' => $order['billingAddress']['address2'],
                    'oua_city' => $order['billingAddress']['city'],
                    'oua_state' => $order['billingAddress']['state'],
                    'oua_country' => $order['billingAddress']['country'],
                    'oua_country_code' => $order['billingAddress']['country_code'],
                    'oua_country_code_alpha3' => "",
                    'oua_state_code' => $order['billingAddress']['state_code'],
                    'oua_phone' => $order['billingAddress']['phone'],
                    'oua_zip' => $order['billingAddress']['zip'],
                );
            }

            if (0 < count($order['shippingAddress'])) {
                $userAddresses[] = array(
                    'oua_order_id' => $orderId,
                    'oua_type' => Orders::SHIPPING_ADDRESS_TYPE,
                    'oua_name' => $order['shippingAddress']['name'],
                    'oua_address1' => $order['shippingAddress']['address1'],
                    'oua_address2' => $order['shippingAddress']['address2'],
                    'oua_city' => $order['shippingAddress']['city'],
                    'oua_state' => $order['shippingAddress']['state'],
                    'oua_country' => $order['shippingAddress']['country'],
                    'oua_country_code' => $order['shippingAddress']['country_code'],
                    'oua_country_code_alpha3' => "",
                    'oua_state_code' => $order['shippingAddress']['state_code'],
                    'oua_phone' => $order['shippingAddress']['phone'],
                    'oua_zip' => $order['shippingAddress']['zip'],
                );
            }

            $orderData['userAddresses'] = $userAddresses;

            $orderData['order_discount_coupon_code'] = $order['discount_coupon_code'];
            $orderData['order_discount_type'] = DiscountCoupons::TYPE_SELLER_PACKAGE;
            $orderData['order_discount_value'] = $order['discount_value'];
            $orderData['order_discount_total'] = $order['discount_total'];
            //$orderData['order_discount_info'] = "";
            // need to check again
            $orderData['order_reward_point_used'] = 0;
            $orderData['order_reward_point_value'] = 0;

            $orderData['order_tax_charged'] = $order['total_tax'];
            $orderData['order_site_commission'] = 0;
            $orderData['order_volume_discount_total'] = 0;
            $orderData['order_net_amount'] = $order['total_price'];
            $orderData['order_is_wallet_selected'] = 0;
            $orderData['order_wallet_amount_charge'] = 0;
            $orderData['order_type'] = Orders::ORDER_PRODUCT;

            $orderData['orderLangData'] = []; /* no use only using in  newOrderBuyerAdmin email */

            $productCount = 0;
            foreach ($order['products'] as $product) {
                $selprodId = SellerProduct::getProdIdByPlugin($this->pluginObj->settings['plugin_id'], $product['id']);
                $productInfo = $this->getSelProdDataById($selprodId, $this->langId);
                if (empty($productInfo)) {
                    continue;
                    /*
                      $this->error = Labels::getLabel('ERR_SELLER_PRODUCT_NOT_FOUND', $this->langId);
                      return false;
                     *
                     */
                }

                $productCount += 1;
                $productShippingData = array();
                $productTaxChargesData = array();

                $shippingDurationTitle = '';
                $shippingDurationRow = array();

                $productPickUpData = array();
                $productPickupAddress = array();

                $productTaxOption = array();
                $op_product_tax_options = array();

                foreach ($product['tax_lines'] as $taxLineId => $taxLine) {
                    $productTaxChargesData[$taxLineId] = array(
                        'opchargelog_type' => OrderProduct::CHARGE_TYPE_TAX,
                        'opchargelog_identifier' => $taxLine['title'],
                        'opchargelog_value' => $taxLine['price'],
                        'opchargelog_is_percent' => 1,
                        'opchargelog_percentvalue' => $taxLine['rate']
                    );
                    $productTaxChargesData[$taxLineId]['langData'][$this->langId] = array(
                        'opchargeloglang_lang_id' => $this->langId,
                        'opchargelog_name' => $taxLine['title']
                    );
                    $op_product_tax_options[$taxLine['title']]['name'] = $taxLine['title'];
                    $op_product_tax_options[$taxLine['title']]['value'] = $taxLine['price'];
                    $op_product_tax_options[$taxLine['title']]['percentageValue'] = $taxLine['rate'];
                    $op_product_tax_options[$taxLine['title']]['inPercentage'] = 1;
                }

                $productsLangData = array();
                $productShippingLangData = array();

                /* stamping/locking of product options language based [ */
                $op_selprod_options = '';
                $productOptionsRows = SellerProduct::getSellerProductOptions($selprodId, true, $this->langId);
                if (!empty($productOptionsRows)) {
                    $optionCounter = 1;
                    foreach ($productOptionsRows as $poLang) {
                        $op_selprod_options .= $poLang['option_name'] . ': ' . $poLang['optionvalue_name'];
                        if ($optionCounter != count($productOptionsRows)) {
                            $op_selprod_options .= ' | ';
                        }
                        $optionCounter++;
                    }
                }
                /* ] */

                $op_products_dimension_unit_name = ($productInfo['product_dimension_unit']) ? $lengthUnitsArr[$productInfo['product_dimension_unit']] : '';
                $op_product_weight_unit_name = ($productInfo['product_weight_unit']) ? $weightUnitsArr[$productInfo['product_weight_unit']] : '';


                $productsLangData[$this->langId] = array(
                    'oplang_lang_id' => $this->langId,
                    'op_product_name' => $productInfo['product_name'],
                    'op_selprod_title' => $productInfo['selprod_title'],
                    'op_selprod_options' => $op_selprod_options,
                    'op_brand_name' => !empty($productInfo['brand_name']) ? $productInfo['brand_name'] : '',
                    'op_shop_name' => $productInfo['shop_name'],
                    'op_shipping_duration_name' => "",
                    'op_shipping_durations' => $shippingDurationTitle,
                    'op_products_dimension_unit_name' => $op_products_dimension_unit_name,
                    'op_product_weight_unit_name' => $op_product_weight_unit_name,
                    'op_product_tax_options' => json_encode($op_product_tax_options),
                );


                $orderData['products'][$selprodId] = array(
                    'op_selprod_id' => $selprodId,
                    'op_is_batch' => 0,
                    'op_selprod_user_id' => $productInfo['selprod_user_id'],
                    'op_selprod_code' => $productInfo['selprod_code'],
                    'op_qty' => $product['quantity'],
                    'op_unit_price' => $product['price'],
                    'op_unit_cost' => $productInfo['selprod_cost'],
                    'op_selprod_sku' => $productInfo['selprod_sku'],
                    'op_selprod_condition' => $productInfo['selprod_condition'],
                    'op_product_model' => $productInfo['product_model'],
                    'op_product_type' => $productInfo['product_type'],
                    'op_product_length' => $productInfo['product_length'],
                    'op_product_width' => $productInfo['product_width'],
                    'op_product_height' => $productInfo['product_height'],
                    'op_product_dimension_unit' => $productInfo['product_dimension_unit'],
                    'op_product_weight' => $productInfo['product_weight'],
                    'op_product_weight_unit' => $productInfo['product_weight_unit'],
                    'op_shop_id' => $productInfo['shop_id'],
                    'op_shop_owner_username' => $productInfo['shop_owner_username'],
                    'op_shop_owner_name' => $productInfo['shop_onwer_name'],
                    'op_shop_owner_email' => $productInfo['shop_owner_email'],
                    'op_shop_owner_phone' => isset($productInfo['shop_owner_phone']) && !empty($productInfo['shop_owner_phone']) ? $productInfo['shop_owner_phone'] : '',
                    'op_selprod_max_download_times' => ($productInfo['selprod_max_download_times'] != '-1') ? $product['quantity'] * $productInfo['selprod_max_download_times'] : $productInfo['selprod_max_download_times'],
                    'op_selprod_download_validity_in_days' => $productInfo['selprod_download_validity_in_days'],
                    'opshipping_rate_id' => 0, //need to check
                    'op_commission_charged' => 0,
                    'op_commission_percentage' => 0,
                    'op_affiliate_commission_percentage' => 0,
                    'op_affiliate_commission_charged' => 0,
                    'op_status_id' => $product['status'],
                    'productsLangData' => $productsLangData,
                    'productShippingData' => $productShippingData,
                    'productPickUpData' => $productPickUpData,
                    'productPickupAddress' => $productPickupAddress,
                    'productShippingLangData' => $productShippingLangData,
                    'productChargesLogData' => $productTaxChargesData,
                    'op_actual_shipping_charges' => $product['shipping_cost'],
                    'op_refund_qty' => $product['refund_quantity'],
                    'op_refund_amount' => $product['refund_amount'],
                    'op_refund_shipping' => $product['refund_shipping'],
                    'op_tax_code' => "",
                    'productSpecifics' => [
                        'op_selprod_return_age' => $productInfo['return_age'],
                        'op_selprod_cancellation_age' => $productInfo['cancellation_age'],
                        'op_product_warranty' => $productInfo['product_warranty'],
                        'op_prodcat_id' => $productInfo['prodcat_id']
                    ],
                    'op_rounding_off' => 0,
                );


                $discount = $product['total_discount'];
                $rewardPoints = 0;
                $usedRewardPoint = 0;
                $volumeDiscount = $product['volume_discount'];

                $orderData['prodCharges'][$selprodId] = array(
                    OrderProduct::CHARGE_TYPE_SHIPPING => array(
                        'amount' => $product['shipping_cost']
                    ),
                    OrderProduct::CHARGE_TYPE_TAX => array(
                        'amount' => 0 < count($product['tax_lines']) ? array_sum(array_column($product['tax_lines'], 'price')) : 0,
                    ),
                    OrderProduct::CHARGE_TYPE_DISCOUNT => array(
                        'amount' => -$discount /* [Should be negative value] */
                    ),
                    OrderProduct::CHARGE_TYPE_REWARD_POINT_DISCOUNT => array(
                        'amount' => -$usedRewardPoint
                    ),
                    OrderProduct::CHARGE_TYPE_VOLUME_DISCOUNT => array(
                        'amount' => -$volumeDiscount
                    ),
                );
            }

            if (1 > $productCount) {
                /* in shopify some product are not present in multivendor=> do not create order */
                continue;
            }
            $orderData['order_affiliate_user_id'] = 0;
            $orderData['order_affiliate_total_commission'] = 0;

            $orderObj = new Orders();
            if (!$orderObj->addUpdateOrder($orderData, $this->langId)) {
                $this->error = $orderObj->getError();
                return false;
            }

            $orderId = $orderObj->getOrderId();

            if ($isNewOrder) {
                $record = new TableRecord(Orders::DB_ORDER_TO_PLUGIN_ORDER);
                $pluginToOrderArr = array(
                    'opo_order_id' => $orderId,
                    'opo_plugin_id' => $this->pluginObj->settings['plugin_id'],
                    'opo_plugin_order_id' => $order['id']
                );
                $record->assignValues($pluginToOrderArr);
                if (!$record->addNew(array(), $pluginToOrderArr)) {
                    $this->error = $orderObj->getError();
                    return false;
                }
            }
        }

        return true;
    }

    private function getCountryIdByNameOrCode($countryCode, $countryName, $langId)
    {
        $countryId = 0;
        if (!empty($countryCode) || !empty($countryName)) {
            if (!empty($countryCode)) {
                if (!isset($thiscountryIdArrByCode[$countryCode])) {
                    $countryId = Countries::getCountryByCode($countryCode, 'country_id');
                    $this->countryIdArrByCode[$countryCode] = $countryId;
                } else {
                    $countryId = $this->countryIdArrByCode[$countryCode];
                }
            }

            if (empty($countryId) && !empty($countryName)) {
                if (!isset($this->countryIdArrByName[$countryName])) {
                    $countryId = Countries::getCountryAttributeByName($countryName, $langId, 'country_id');
                    $this->countryIdArrByName[$countryName] = $countryId;
                } else {
                    $countryId = $this->countryIdArrByName[$countryName];
                }
            }

            if (empty($countryId)) {
                $countryId = $this->createCountry($countryCode, $countryName, $langId);
                if (empty($countryId)) {
                    return false;
                }
                $this->countryIdArrByCode[$countryCode] = $countryId;
                $this->countryIdArrByName[$countryName] = $countryId;
            }
        }

        return $countryId;
    }

    private function getStateIdByNameOrCode($countryId, $stateCode, $stateName, $landId)
    {
        $stateId = 0;
        if (!empty($stateCode) || !empty($stateName)) {
            if (!empty($stateCode)) {
                $stateCodekey = $countryId . "_" . $stateCode;
                if (!isset($this->stateIdArrByCode[$stateCodekey])) {
                    $stateArr = States::getStateByCountryAndCode($countryId, $stateCode);
                    if (!empty($stateArr)) {
                        $stateId = $stateArr['state_id'];
                        $this->stateIdArrByCode[$stateCodekey] = $stateId;
                    }
                } else {
                    $stateId = $this->stateIdArrByCode[$stateCodekey];
                }
            }

            if (empty($stateId) && !empty($stateName)) {
                $stateNamekey = $countryId . "_" . $stateName;
                if (!isset($this->stateIdArrByName[$stateNamekey])) {
                    $stateId = States::getStateAttrByCountryIdAndName($countryId, $stateName, $landId, 'state_id');
                    $this->stateIdArrByName[$stateNamekey] = $stateId;
                } else {
                    $stateId = $this->stateIdArrByName[$stateNamekey];
                }
            }

            if (empty($stateId)) {
                $stateId = $this->createState($countryId, $stateCode, $stateName, $landId);
                if (empty($stateId)) {
                    return false;
                }

                if (!empty($stateCode)) {
                    $this->stateIdArrByCode[$stateCodekey] = $stateId;
                }

                if (!empty($stateName)) {
                    $this->stateIdArrByName[$stateNamekey] = $stateId;
                }
            }
        }

        return $stateId;
    }

    private function getCategoryIdByNameOrId($categoryName, $categoryId, int $langId, string $slug = ''): int
    {
        if (empty($categoryName) && empty($categoryId)) {
            return 0;
        }
        $categoryNameSmall = strtolower($categoryName);
        if (isset($this->productCatArr[$categoryName])) {
            return $this->productCatArr[$categoryName];
        }
        $srch = ProductCategory::getSearchObject(false, $langId, false, -1);
        $srch->doNotCalculateRecords();
        $srch->addFld('prodcat_id');
        $srch->setPageSize(1);
        $cnd = $srch->addCondition('prodcat_id', "=", $categoryId);
        $cnd->attachCondition('prodcat_identifier', "=", $categoryName);
        $cnd->attachCondition('prodcat_name', '=', $categoryName);
        $cnd->attachCondition('prodcat_name', '=', $categoryNameSmall);
        if (!empty($slug)) {

            $cnd->attachCondition('prodcat_identifier', "=", $slug);
        }
        $rs = $srch->getResultSet();
        $row = FatApp::getDb()->fetch($rs);
        $productCatObj = new ProductCategory();
        if (empty($row)) {
            $prodDataToSave = [
                'prodcat_identifier' => $categoryName,
                'prodcat_active' => 1,
                'prodcat_status' => 1
            ];
            $productCatObj->assignValues($prodDataToSave);
            if (!$productCatObj->save()) {
                $this->error = $productCatObj->getError();
                return false;
            }
            $catLangDatatoSave = [
                'prodcat_name' => $categoryName,
            ];
            if (!$productCatObj->updateLangData($langId, $catLangDatatoSave)) {
                $this->error = $productCatObj->getError();
                return false;
            }
            $catId = $productCatObj->getMainTableRecordId();
        } else {
            $catId = $row['prodcat_id'];
        }

        if (!empty($slug)) {
            $productCatObj->rewriteUrl($slug, false, $catId);
        }

        $this->productCatArr[$categoryName] = $catId;
        return $catId;
    }

    private function createSellerApprovalRequest(int $userId)
    {
        $record = new TableRecord(User::DB_TBL_USR_SUPP_REQ);
        $assign_fields = array();
        $assign_fields['usuprequest_user_id'] = $userId;
        $assign_fields['usuprequest_date'] = date('Y-m-d H:i:s');
        $assign_fields['usuprequest_attempts'] = 1;
        $assign_fields['usuprequest_status'] = 1;
        $record->assignValues($assign_fields);
        $data = $record->getFlds();
        if (!$record->addNew(array(), $data)) {
            $this->error = $record->getError();
            return false;
        }
        return true;
    }

    private function createCountry($countryCode, $countryName, $langId)
    {
        $countryObj = new Countries();
        $countryDatatoSave = array(
            'country_code' => $countryCode,
            'country_active' => 1
        );
        $countryObj->assignValues($countryDatatoSave);
        if (!$countryObj->save()) {
            return false;
        }

        $countryId = $countryObj->getMainTableRecordId();

        $countryLangDatatoSave = array(
            'country_name' => $countryName
        );
        if (!$countryObj->updateLangData($langId, $countryLangDatatoSave)) {
            $this->error = $countryObj->getError();
            return false;
        }
        return $countryId;
    }

    private function createState($countryId, $stateCode, $stateName, $langId)
    {
        $statesObj = new States();
        $stateDatatoSave = array(
            'state_code' => $stateCode,
            'state_identifier' => $stateName,
            'state_country_id' => $stateName,
        );
        $statesObj->assignValues($stateDatatoSave);
        if (!$statesObj->save()) {
            $this->error = $statesObj->getError();
            return false;
        }

        $stateId = $statesObj->getMainTableRecordId();

        $stateLangDatatoSave = array(
            'state_name' => $stateName
        );

        if (!$statesObj->updateLangData($langId, $stateLangDatatoSave)) {
            $this->error = $statesObj->getError();
            return false;
        }
        return $stateId;
    }

    private function getUniqueProductIdentifier(string $identifier): string
    {
        $srchObj = Product::getSearchObject(0, false, false);
        $srchObj->addCondition('product_identifier', "LIKE", $identifier . '%');
        $srchObj->doNotCalculateRecords();
        $rs = $srchObj->getResultSet();
        $identifiers = FatApp::getDb()->fetchAllAssoc($rs);

        if (0 < count($identifiers)) {
            do {
                $uniqueIdentifer = $identifier . "_" . rand(1, 10000);
            } while (in_array($uniqueIdentifer, $identifiers));

            return $uniqueIdentifer;
        }

        return $identifier;
    }

    private function getOptionId(string $identifier, string $name, int $isColor, int $hasSeparateImages, int $displayInFilter, int $user_id, int $langId)
    {
        if (isset($this->optionArr[$identifier])) {
            return $this->optionArr[$identifier];
        }

        $srch = Option::getSearchObject();
        $srch->addFld('option_id');
        $cnd = $srch->addCondition('option_identifier', "=", $identifier);
        $rs = $srch->getResultSet();
        $row = FatApp::getDb()->fetch($rs);
        if ($row && !empty($row['option_id'])) {
            $optionId = (int)$row['option_id'];
            if ($optionId > 0) {
                $dataToUpdate = [
                    'option_is_color' => (int)$isColor,
                    'option_is_separate_images' => (int)$hasSeparateImages,
                    'option_display_in_filter' => (int)$displayInFilter,
                ];
                $db = FatApp::getDb();
                $db->updateFromArray(
                    Option::DB_TBL,
                    $dataToUpdate,
                    ['smt' => 'option_id = ?', 'vals' => [$optionId]]
                );
            }

            return $this->optionArr[$identifier] = $optionId;
        }
        if (empty($row)) {
            $optionData = array(
                'option_identifier' => $identifier,
                'option_is_color' => $isColor,
                'option_is_separate_images' => $hasSeparateImages,
                'option_display_in_filter' => $displayInFilter,
                'option_seller_id' => $user_id,
                'option_type' => Option::OPTION_TYPE_SELECT,
            );
            $optionObj = new Option();
            $optionObj->assignValues($optionData);
            if (!$optionObj->save()) {
                $this->error = $optionObj->getError();
                return false;
            }

            if (!$optionObj->updateLangData($this->langId, ['option_name' => $name])) {
                $this->error = $optionObj->getError();
                return false;
            }
            return $this->optionArr[$identifier] = $optionObj->getMainTableRecordId();
        }
        return $this->optionArr[$identifier] = $row['option_id'];
    }

    private function getOptionValId($optionId, $name, $langId)
    {
        if (isset($this->optionValArr[$optionId . "_" . $name])) {
            return $this->optionValArr[$optionId . "_" . $name];
        }

        $srch = OptionValue::getSearchObject();
        $srch->addFld('optionvalue_id');
        $srch->addCondition('optionvalue_identifier', "=", $name);
        $srch->addCondition('optionvalue_option_id', "=", $optionId);
        $rs = $srch->getResultSet();
        $row = FatApp::getDb()->fetch($rs);
        if (empty($row)) {
            $recordObj = new TableRecord(OptionValue::DB_TBL);
            $opSaveData = array(
                'optionvalue_option_id' => $optionId,
                'optionvalue_identifier' => $name,
            );

            $recordObj->assignValues($opSaveData);
            $data = $recordObj->getFlds();
            if (!$recordObj->addNew(array(), $data)) {
                $this->error = $recordObj->getError();
                return false;
            }

            $optionValueObj = new OptionValue($recordObj->getId());
            if (!$optionValueObj->updateLangData($langId, ['optionvalue_name' => $name])) {
                $this->error = $optionValueObj->getError();
                return false;
            }
            return $this->optionValArr[$optionId . "_" . $name] = $recordObj->getId();
        }
        return $this->optionValArr[$optionId . "_" . $name] = $row['optionvalue_id'];
    }

    private function getTagIdByName($name, $langId)
    {
        if (isset($this->tagArr[$name])) {
            return $this->tagArr[$name];
        }

        $srch = Tag::getSearchObject();
        $srch->addFld('tag_id');
        $cnd = $srch->addCondition('tag_name', "=", $name);
        $rs = $srch->getResultSet();
        $row = FatApp::getDb()->fetch($rs);
        if (empty($row)) {
            $recordObj =  new TableRecord(Tag::DB_TBL);
            $tagSaveData = array(
                'tag_name' => $name,
                'tag_lang_id' =>  $langId
            );
            $recordObj->assignValues($tagSaveData);
            $data = $recordObj->getFlds();
            if (!$recordObj->addNew(array(), $data)) {
                $this->error = $recordObj->getError();
                return false;
            }

            return $this->tagArr[$name] = $recordObj->getId();
        }
        return $this->tagArr[$name] = $row['tag_id'];
    }

    private function saveProductImage($productId, $optionValId, $url)
    {
        $fileAttr = array(
            'afile_type' => AttachedFile::FILETYPE_PRODUCT_IMAGE,
            'afile_record_id' => $productId,
            'afile_record_subid' => $optionValId,
            'afile_lang_id' => $this->langId,
            'afile_screen' => 0,
            'afile_display_order' => -1,
            'afile_unique' => 0
        );
        AttachedFile::getImageName($url, $fileAttr);
    }

    private function saveBrandImage($brandId, $url)
    {
        $fileAttr = array(
            'afile_type' => AttachedFile::FILETYPE_BRAND_LOGO,
            'afile_record_id' => $brandId,
            'afile_record_subid' => 0,
            'afile_lang_id' => $this->langId,
            'afile_screen' => 0,
            'afile_display_order' => -1,
            'afile_unique' => 0
        );
        AttachedFile::getImageName($url, $fileAttr);
    }

    public function deleteProductViaWebhook($userId, $pluginCode, $product)
    {
        $this->pluginObj = LibHelper::callPlugin($pluginCode, [$this->langId, DataMigration::SINGLE_VENDOR], $error, $this->langId, false);
        $this->pluginObj->setVendorType(DataMigration::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId);
        if (false === $this->pluginObj) {
            $this->error = $error;
            return false;
        }
        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            return false;
        }
        $productId = Product::getProdIdByPlugin($this->pluginObj->settings['plugin_id'], $product->id);
        $product = new Product($productId);
        $product->assignValues(
            [
                $product::tblFld('deleted') => applicationConstants::YES,
                $product::tblFld('identifier') => 'mysql_func_CONCAT(' . $product::tblFld('identifier') . ',"{deleted}",' . $product::tblFld('id') . ')'
            ],
            false,
            '',
            '',
            true
        );
        if (!$product->save()) {
            $this->error = $product->getError();
            return false;
        }
        return true;
    }

    public function saveProductViaWebhook($userId, $pluginCode, $product)
    {
        $this->pluginObj = LibHelper::callPlugin($pluginCode, [$this->langId, DataMigration::SINGLE_VENDOR], $error, $this->langId, false);
        $this->pluginObj->setVendorType(DataMigration::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId);
        if (false === $this->pluginObj) {
            $this->error = $error;
            return false;
        }
        if (false === $this->pluginObj->init()) {
            $this->error = $this->pluginObj->getError();
            return false;
        }
        if (!$this->deleteSellerProducts($this->pluginObj->settings['plugin_id'], $product->id)) {
            return false;
        }
        $products = $this->pluginObj->getMappedProduct($product);
        if (0 < count($products)) {
            if (!$this->saveProductsData($products)) {
                return false;
            }
        }
        return (0 < count($products));
    }

    private function deleteSellerProducts($pluginId, $productId)
    {
        $productId = Product::getProdIdByPlugin($pluginId, $productId);
        $db = FatApp::getDb();
        $dataToSave = array(
            'selprod_deleted' => applicationConstants::YES,
            'selprod_code' => 'mysql_func_CONCAT(selprod_code,"{deleted}",selprod_id)'
        );
        $where = array('smt' => 'selprod_product_id = ? and selprod_deleted = ?', 'vals' => array($productId, applicationConstants::NO));
        if (!$db->updateFromArray(SellerProduct::DB_TBL, $dataToSave, $where, true)) {
            $this->error = $db->getError();
            return false;
        }
        return true;
    }


    protected function getUserIdFromUserMeta($pluginCode, $pluginUserId, $type = User::USER_TYPE_BUYER): int
    {
        $key = $pluginCode . "_" . $type . "_" . $pluginUserId;
        if (isset($this->userIdByUserMetaArr[$key])) {
            return $this->userIdByUserMetaArr[$key];
        }

        $srch = new SearchBase(User::DB_TBL_META);
        $srch->addFld('usermeta_user_id');
        $metaKey = $pluginCode . "_id";
        if ($type == User::USER_TYPE_SELLER) {
            $metaKey = $pluginCode . "_seller_id";
        }
        $srch->addCondition(User::DB_TBL_META_PREFIX . 'key', '=', $metaKey);
        $srch->addCondition(User::DB_TBL_META_PREFIX . 'value', '=', $pluginUserId);
        $rs = $srch->getResultSet();
        $row = FatApp::getDb()->fetch($rs);
        if (empty($row)) {
            return 0;
        }
        return $this->userIdByUserMetaArr[$key] = $row['usermeta_user_id'];
    }

    public static function UpdateStock(int $selProdId, int $stock, int $langId)
    {
        $data = SellerProduct::getPluginDetailsByProdId($selProdId);
        if (!$data) {
            return true;
        }

        if ($response = (new self)->UpdateLiveStock($selProdId, $stock, $langId) !== false) {

            return $response;
        }
    }

    protected function UpdateLiveStock(int $selProdId, int $stock, int $langId)
    {
        $data = SellerProduct::getPluginDetailsByProdId($selProdId);
        $userId = SellerProduct::getAttributesById($selProdId, 'selprod_user_id');
        $plugin = Plugin::getAttributesById($data['spps_plugin_id']);
        $row = SellerPlugin::getAttributesByCode($userId, $plugin['plugin_code']);
        if (!$row) {
            return true;
        }

        $pluginObj = new Plugin();
        $this->pluginObj = LibHelper::callPlugin($plugin['plugin_code'], [$langId, DataMigration::SINGLE_VENDOR], $error, $langId, false);
        $this->pluginObj->setVendorType(DataMigration::SINGLE_VENDOR);
        $this->pluginObj->setUserId($userId);
        $this->pluginObj->setRecordId($userId);
        if (false === $this->pluginObj) {
            return false;
        }
        if (false === $this->pluginObj->init()) {
            return false;
        }

        if (!$this->pluginObj->updateLiveStock($selProdId, $stock)) {
            return false;
        }
        return true;
    }

    private function getSelProdDataById($selProdId, $langId)
    {
        $srch = new ProductSearch($langId, null, null, false, false, false);
        $srch->joinSellerProducts(0, '', ['doNotJoinSpecialPrice' => true], false);
        $srch->joinSellers(['joinCredentials' => true]);
        $srch->joinShops($langId, false, false);
        $srch->joinBrands($langId, false, false, false);
        $srch->joinShopSpecifics();
        $srch->joinSellerProductSpecifics();
        $srch->joinProductSpecifics();

        $srch->joinProductToCategory();
        $srch->doNotCalculateRecords();
        $srch->doNotLimitRecords();
        $srch->addCondition('selprod_id', '=', $selProdId);
        $fields = array(
            'IFNULL(product_name, product_identifier) as product_name',
            'IFNULL(selprod_title  ,IFNULL(product_name, product_identifier)) as selprod_title',
            'IFNULL(brand_name, brand_identifier) as brand_name',
            'IFNULL(shop_name, shop_identifier) as shop_name',
            'product_dimension_unit',
            'product_id',
            'product_type',
            'product_length',
            'product_width',
            'product_height',
            'product_dimension_unit',
            'product_weight',
            'product_weight_unit',
            'product_model',
            'selprod_user_id',
            'selprod_code',
            'selprod_sku',
            'selprod_cost',
            'selprod_condition',
            'shop_id',
            'selprod_max_download_times',
            'selprod_download_validity_in_days',
            'seller_user_cred.credential_email as shop_owner_email',
            'seller_user_cred.credential_username as shop_owner_username',
            'seller_user.user_name as shop_onwer_name',
            'ps.product_warranty',
            'COALESCE(sps.selprod_return_age, ss.shop_return_age) as return_age',
            'COALESCE(sps.selprod_cancellation_age, ss.shop_cancellation_age) as cancellation_age',
            'prodcat_id'
        );

        $srch->addMultipleFields($fields);
        $rs = $srch->getResultSet();
        return FatApp::getDb()->fetch($rs);
    }

    private function logError()
    {
        CommonHelper::logData("Error_" . $this->pluginObj->settings['plugin_code'] . ":" . $this->getError());
        if (CONF_DEVELOPMENT_MODE) {
            print_r($this->getError());
        }
    }
}
