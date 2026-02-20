-- Distance based shipping
CREATE TABLE `tbl_shipping_users_fee` (
  `suserfee_id` int NOT NULL,
  `suserfee_shop_id` int NOT NULL,
  `suserfee_user_id` int NOT NULL,
  `suserfee_min_amount` int NOT NULL,
  `suserfee_percentage` int NOT NULL,
  `suserfee_added_on` datetime NOT NULL,
  `suserfee_updated_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `tbl_shipping_users_fee`
  ADD PRIMARY KEY (`suserfee_id`),
  ADD UNIQUE KEY `suserfee_shop_id` (`suserfee_shop_id`,`suserfee_user_id`);

ALTER TABLE `tbl_shipping_users_fee`
  MODIFY `suserfee_id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbl_shops` ADD `shop_delivery_radius` INT NOT NULL AFTER `shop_lng`;
ALTER TABLE `tbl_shop_specifics` ADD `shop_order_broadcasting` TINYINT(4) NOT NULL AFTER `shop_use_manual_shipping_rates`;
ALTER TABLE `tbl_shops` ADD `shop_instant_delivery` TINYINT(4) NOT NULL AFTER `shop_fulfillment_type`;
ALTER TABLE `tbl_seller_products` ADD `selprod_instant_delivery` TINYINT(4) NOT NULL AFTER `selprod_fulfillment_type`;

ALTER TABLE `tbl_users` ADD `user_lat` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL AFTER `user_city`, ADD `user_lng` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL AFTER `user_lat`;

INSERT INTO `tbl_shipping_users_fee` (`suserfee_id`, `suserfee_shop_id`, `suserfee_user_id`, `suserfee_min_amount`, `suserfee_percentage`, `suserfee_added_on`, `suserfee_updated_on`) VALUES (NULL, '0', '0', '0', '0', '2024-01-11 10:52:55.000000', '2024-01-11 10:52:55.000000');
ALTER TABLE `tbl_shops` ADD `shop_ship_by_me` TINYINT(4) NOT NULL AFTER `shop_instant_delivery`;

CREATE TABLE `tbl_order_shops` (
  `os_id` int(11) NOT NULL,
  `os_order_id` int(11) NOT NULL,
  `os_invoice_number` varchar(50) NOT NULL,
  `os_shop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `tbl_order_shops`
  ADD PRIMARY KEY (`os_id`),
  ADD UNIQUE KEY `os_invoice_number` (`os_invoice_number`);

ALTER TABLE `tbl_order_shops`
  MODIFY `os_id` int(11) NOT NULL AUTO_INCREMENT; 

ALTER TABLE `tbl_order_shops` ADD `os_user_id` BIGINT NOT NULL AFTER `os_shop_id`;

/*INSERT INTO `tbl_order_shops` (os_order_id,os_invoice_number,os_shop_id,os_user_id) SELECT * from( SELECT o.order_id,CONCAT(o.order_number,'-',temp.op_shop_id),temp.op_shop_id,temp.op_selprod_user_id FROM tbl_orders o inner join(select op_order_id,op_shop_id,row_number() over (partition by op_order_id order by op_shop_id) as row_no,op_selprod_user_id from tbl_order_products GROUP by op_order_id,op_shop_id) as temp on temp.op_order_id = o.order_id) as t;*/

SET @number := 0;
INSERT INTO `tbl_order_shops` (os_order_id,os_invoice_number,os_shop_id,os_user_id) SELECT * from( SELECT o.order_id,CONCAT(o.order_number,'-',temp.op_shop_id),temp.op_shop_id,temp.op_selprod_user_id FROM tbl_orders o inner join(select op_order_id,op_shop_id,@number := @number+1 as row_no,op_selprod_user_id from tbl_order_products GROUP by op_order_id,op_shop_id) as temp on temp.op_order_id = o.order_id) as t;

INSERT INTO `tbl_navigation_links` (`nlink_id`, `nlink_nav_id`, `nlink_cpage_id`, `nlink_category_id`, `nlink_identifier`, `nlink_target`, `nlink_type`, `nlink_parent_id`, `nlink_login_protected`, `nlink_deleted`, `nlink_url`, `nlink_display_order`) 
VALUES (NULL, '2', '0', '0', 'Register As Delivery Staff', '_self', '2', '0', '0', '0', '{SITEROOT}guest-user/delivery-staff-registration-form', '4');

ALTER TABLE `tbl_order_shops` ADD `os_delivery_fee` DECIMAL(10,2) NOT NULL AFTER `os_shop_id`;

/* 03-02-2024  */
UPDATE tbl_users set user_preferred_dashboard = 5, user_registered_initially_for = 5 where user_is_shipping_company = 1; 
/* added by default null */
ALTER TABLE `tbl_order_shops` ADD `os_shipping_user_fee` JSON NULL DEFAULT NULL AFTER `os_delivery_fee`;
/* 03-02-2024 */

CREATE TABLE `tbl_shipping_users_conf` (`suc_user_id` BIGINT NOT NULL , `suc_delivery_radius` INT NOT NULL , `suc_online` TINYINT NOT NULL , PRIMARY KEY (`suc_user_id`)) ENGINE = InnoDB;
ALTER TABLE `tbl_shipping_users_conf` ADD `suc_current_lat` VARCHAR(150) NOT NULL AFTER `suc_online`, ADD `suc_current_lng` VARCHAR(150) NOT NULL AFTER `suc_current_lat`;

ALTER TABLE `tbl_users` ADD `user_delivery_lat` VARCHAR(150) NOT NULL AFTER `user_lng`, ADD `user_delivery_lng` VARCHAR(150) NOT NULL AFTER `user_delivery_lat`;
INSERT IGNORE INTO tbl_products_shipped_by_seller (psbs_product_id,psbs_user_id) select * from (SELECT selprod_product_id,0 as selprod_user_id FROM tbl_seller_products AS sp INNER JOIN tbl_shops AS s on (s.shop_user_id = sp.selprod_user_id) group by selprod_product_id) as temp;

ALTER TABLE `tbl_order_user_address` ADD `oua_lat` VARCHAR(150) NOT NULL AFTER `oua_zip`, ADD `oua_lng` VARCHAR(150) NOT NULL AFTER `oua_lat`;

CREATE TABLE `tbl_delivery_zip_codes` (
    `dz_id` BIGINT NOT NULL AUTO_INCREMENT,
    `dz_zip_code` VARCHAR(15) NOT NULL,
    `dz_record_type` TINYINT NOT NULL,
    `dz_record_id` BIGINT NOT NULL,
    PRIMARY KEY (`dz_id`)
) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;;

ALTER TABLE `tbl_delivery_zip_codes` ADD UNIQUE(`dz_zip_code`, `dz_record_type`, `dz_record_id`);
UPDATE `tbl_orders_status` SET `orderstatus_priority` = `orderstatus_priority` +1 WHERE orderstatus_priority >= 7;
UPDATE `tbl_orders_status` SET `orderstatus_priority` = '7' WHERE `tbl_orders_status`.`orderstatus_id` = 4;
INSERT INTO tbl_cron_schedules(cron_name, cron_command, cron_duration, cron_active) VALUES ('Broadcast Orders','BroadCastOrder/notify', 5, 1);

INSERT IGNORE INTO `tbl_language_labels` ( `label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES 
('APP_EMAIL', 1, 'Email', 2),
('APP_COUNTRY', 1, 'Country', 2),
('APP_STATE', 1, 'State', 2),
('APP_CITY', 1, 'City', 2),
('APP_FOOTER_HOME', 1, 'Home', 2),
('APP_FOOTER_ORDER', 1, "Orders", 2),
('APP_FOOTER_MYCREDITS', 1, 'My Credits', 2),
('APP_FOOTER_DASHBOARD', 1, 'DashBoard', 2),
('APP_FOOTER_PROFILE', 1, 'Profile', 2),
('APP_MYCREDIT_WITHDRAWAL_MONEY', 1, 'WithDraw Money', 2),
('APP_MYCREDIT_APPLY_FILTER', 1, 'Apply Filter', 2),
('APP_MYCREDIT_SEARCH_ORDER_ACCORDING_TO_DELIVERY_DATE', 1, 'Search orders according to Delivery date', 2),
('APP_MYCREDIT_SEARCH_ORDER_ACCORDING_TO_DELIVERY_STATUS', 1, 'Search orders according to Delivery status', 2),
('APP_MYCREDIT_YOUR_BALANCE', 1, 'Your Balance', 2),
('APP_MYCREDIT_FROM_DATE', 1, 'From date', 2),
('APP_MYCREDIT_TO_DATE', 1, 'To date', 2),
('APP_MYCREDIT_APPLY', 1, 'Apply', 2),
('APP_MYCREDIT_CREDIT', 1, 'Credit', 2),
('APP_MYCREDIT_DEBIT', 1, 'Debit', 2),
('APP_MYCREDIT_BOTH_CREDIT_DEBIT', 1, 'Both -credit/debit', 2),
('APP_MYCREDIT_CANCEL', 1, 'Cancel', 2),
('APP_ORDER_ORDER_NUMBER', 1, 'Order Number', 2),
('APP_ORDER_STORE_NAME', 1, 'Store Name', 2),
('APP_ORDER_ORDER_ITEM', 1, 'Order Item', 2),
('APP_ORDER_PAYMENT_STATUS', 1, 'Payment Status', 2),
('APP_ORDER_DATE', 1, 'Date', 2),
('APP_ORDER_TIME', 1, 'Time', 2),
('APP_ORDER_AMOUNT', 1, 'Amount', 2),
('APP_ORDER_ADDRESS', 1, 'Address', 2),
('APP_DASHBOARD_TODAYS_EARNING', 1, 'Todays Earning', 2),
('APP_DASHBOARD_TOTAL_EARNING', 1, 'Total Earning', 2),
('APP_DASHBOARD_ADMIN_COMMISSON', 1, 'Admin Commissions', 2),
('APP_DASHBOARD_ADMIN_NET_EARNING', 1, 'Net Earning', 2),
('APP_HOME_NEW_ORDER', 1, 'New Orders', 2),
('APP_HOME_ACCEPTED', 1, 'Accepted', 2),
('APP_HOME_OUT_FOR_DELIVERY', 1, 'Out For Delivery', 2)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption);
-- ------------TV-10.0.0.20230327-----------------------------
ALTER TABLE `tbl_orders_status` CHANGE `orderstatus_color_class` `orderstatus_color_class` TINYINT NULL DEFAULT '0' COMMENT 'Defined in applicationConstant';
update `tbl_orders_status` set orderstatus_color_class = 0 WHERE orderstatus_color_class is null;
-- -------------TV-10.0.0.20230404------------------------------
UPDATE `tbl_configurations` SET `conf_val` = 'a:5:{i:0;s:1:\"5\";i:1;s:1:\"6\";i:2;s:1:\"7\";i:3;s:1:\"8\";i:4;s:1:\"9\";}' WHERE `tbl_configurations`.`conf_name` = 'CONF_DELIVERY_USER_ORDER_STATUS';
/* ALTER TABLE `tbl_shops` ADD `shop_type` TINYINT(4) NOT NULL AFTER `shop_featured`; */

-- -----------------TV-10.0.0.20230423-------------------------
UPDATE `tbl_configurations` SET `conf_val` = '2' WHERE `tbl_configurations`.`conf_name` = 'CONF_DELIVERY_HANDLING_TYPE';
-- ------------------TV-10.0.0.20240426-----------------------

-- ------------Live tracking -------------
CREATE TABLE `tbl_delivery_coordinates` (
  `dcord_id` int NOT NULL,
  `dcord_os_id` int NOT NULL,
  `dcord_lat` decimal(10,8) NOT NULL,
  `dcord_lng` decimal(11,8) NOT NULL,
  `dcord_updated_on` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `tbl_delivery_coordinates`
  ADD PRIMARY KEY (`dcord_id`),
  ADD UNIQUE KEY `dcord_os_id` (`dcord_os_id`,`dcord_lat`,`dcord_lng`);

ALTER TABLE `tbl_delivery_coordinates`
  MODIFY `dcord_id` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbl_order_shops` CHANGE `os_user_id` `os_user_id` BIGINT NOT NULL COMMENT 'Seller Id';
ALTER TABLE `tbl_order_shops`  ADD `os_delivery_user_id` INT NOT NULL  AFTER `os_user_id`;

UPDATE `tbl_order_shops` 
INNER JOIN tbl_order_products as op ON os_order_id = op_order_id AND os_shop_id = op_shop_id
INNER JOIN `tbl_order_product_to_shipping_users` as optsu ON optsu_op_id = op_id
SET `os_delivery_user_id`= optsu_user_id 
WHERE `os_delivery_user_id`= 0;

INSERT INTO `tbl_sms_templates` (`stpl_code`, `stpl_lang_id`, `stpl_name`, `stpl_body`, `stpl_replacements`, `stpl_status`)
VALUES ('DELIVERY_OTP',1,'Delivery OTP','Hello {USER_NAME},\r\n{OTP} is the OTP for delivered Order.\r\n\r\n{SITE_NAME} Team','[{\"title\":\"Name\", \"variable\":\"{USER_NAME}\"},{\"title\":\"OTP\", \"variable\":\"{OTP}\"},{\"title\":\"Site Name\", \"variable\":\"{SITE_NAME}\"}]',1)
ON DUPLICATE KEY UPDATE stpl_body = VALUES(stpl_body), stpl_replacements = VALUES(stpl_replacements), stpl_status = VALUES(stpl_status);

ALTER TABLE `tbl_user_phone_verification`  ADD `upv_added_on` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP  AFTER `upv_expired_on`;


ALTER TABLE `tbl_attached_files` ADD `afile_url` VARCHAR(255) NOT NULL AFTER `afile_aspect_ratio`, ADD `afile_url_type` TINYINT(4) NOT NULL AFTER `afile_url`;
ALTER TABLE `tbl_attached_files_temp` ADD `afile_url` VARCHAR(255) NOT NULL AFTER `afile_aspect_ratio`, ADD `afile_url_type` TINYINT(4) NOT NULL AFTER `afile_url`;
ALTER TABLE `tbl_attached_files_temp` ADD `afile_attachment_thumbnail` VARCHAR(255) NOT NULL AFTER `afile_screen`;
ALTER TABLE `tbl_attached_files` ADD `afile_attachment_thumbnail` VARCHAR(255) NOT NULL AFTER `afile_screen`;

INSERT INTO `tbl_pages_language_data` (`plang_id`, `plang_key`, `plang_lang_id`, `plang_title`, `plang_summary`, `plang_warring_msg`, `plang_recommendations`, `plang_replacements`, `plang_helping_text`) VALUES (NULL, 'MANAGE_DELIVERY_SLOTS', '-1', 'Delivery Slots', 'Setup delivery slots for customers. ', 'Add slots of available time', '', '', '\r\n')
ON DUPLICATE KEY UPDATE plang_key = VALUES(plang_key), plang_lang_id = VALUES(plang_lang_id), plang_title = VALUES(plang_title);

-- -----------------Custom Fields----------------------
ALTER TABLE `tbl_attribute_groups` CHANGE `attrgrp_name` `attrgrp_identifier` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;

CREATE TABLE `tbl_attribute_groups_lang` (
  `attrgrplang_attrgrp_id` int(10) NOT NULL,
  `attrgrplang_lang_id` int(10) NOT NULL,
  `attrgrp_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

ALTER TABLE `tbl_attribute_groups_lang`
  ADD PRIMARY KEY (`attrgrplang_attrgrp_id`,`attrgrplang_lang_id`);

ALTER TABLE `tbl_attribute_group_attributes` ADD `attr_prodcat_id` INT(11) NOT NULL AFTER `attr_id`, ADD `attr_active` INT NOT NULL DEFAULT '1' AFTER `attr_fld_name`, ADD `attr_display_in_filter` INT NOT NULL DEFAULT '0' AFTER `attr_active`, ADD `attr_display_in_listing` TINYINT(4) NOT NULL AFTER `attr_display_in_filter`;


ALTER TABLE `tbl_product_numeric_attributes` ADD `prodnumattr_attrgrp_id` INT(11) NOT NULL AFTER `prodnumattr_product_id`;
ALTER TABLE `tbl_product_text_attributes` ADD `prodtxtattr_attrgrp_id` INT(11) NOT NULL AFTER `prodtxtattr_product_id`;

ALTER TABLE `tbl_product_numeric_attributes` DROP PRIMARY KEY, ADD PRIMARY KEY(`prodnumattr_product_id`, `prodnumattr_attrgrp_id`);

ALTER TABLE `tbl_product_text_attributes` DROP PRIMARY KEY, ADD PRIMARY KEY(`prodtxtattr_product_id`, `prodtxtattr_attrgrp_id`, `prodtxtattr_lang_id`);

ALTER TABLE `tbl_product_numeric_attributes` CHANGE `prodnumattr_num_1` `prodnumattr_num_1` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_2` `prodnumattr_num_2` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_3` `prodnumattr_num_3` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_4` `prodnumattr_num_4` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_5` `prodnumattr_num_5` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_6` `prodnumattr_num_6` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_7` `prodnumattr_num_7` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_8` `prodnumattr_num_8` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_9` `prodnumattr_num_9` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_10` `prodnumattr_num_10` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_11` `prodnumattr_num_11` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_12` `prodnumattr_num_12` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_13` `prodnumattr_num_13` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_14` `prodnumattr_num_14` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_15` `prodnumattr_num_15` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_16` `prodnumattr_num_16` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_17` `prodnumattr_num_17` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_18` `prodnumattr_num_18` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_19` `prodnumattr_num_19` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_20` `prodnumattr_num_20` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_21` `prodnumattr_num_21` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_22` `prodnumattr_num_22` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_23` `prodnumattr_num_23` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_24` `prodnumattr_num_24` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_25` `prodnumattr_num_25` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_26` `prodnumattr_num_26` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_27` `prodnumattr_num_27` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_28` `prodnumattr_num_28` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_29` `prodnumattr_num_29` VARCHAR(255) NOT NULL, CHANGE `prodnumattr_num_30` `prodnumattr_num_30` VARCHAR(255) NOT NULL;
INSERT INTO `tbl_language_labels` ( `label_key`, `label_lang_id`, `label_caption`, `label_type`) VALUES 
('LBL_GENERATE_IMAGE', 1, 'Generate Image (AI)', 1),
('LBL_GENERATE_META_DATA', 1, 'Generate Meta Tags (AI)', 1),
('MSG_GENERATE_IMAGE_USING_AI', 1, 'Generate an image using AI', 1),
('MSG_GENERATE_META_TAGS_USING_AI', 1, 'Generate meta tags using AI', 1)
ON DUPLICATE KEY UPDATE label_caption = VALUES(label_caption);

-- -----------------End Custom Fields----------------------

INSERT INTO `tbl_tax_categories` (`taxcat_id`, `taxcat_identifier`, `taxcat_code`, `taxcat_parent`, `taxcat_plugin_id`, `taxcat_active`, `taxcat_deleted`) VALUES ('-1', 'Default', '-1', '0', '', '1', '0') ON DUPLICATE KEY UPDATE taxcat_id = VALUES(taxcat_id), taxcat_identifier = VALUES(taxcat_identifier), taxcat_code = VALUES(taxcat_code), taxcat_parent = VALUES(taxcat_parent), taxcat_plugin_id = VALUES(taxcat_plugin_id), taxcat_active = VALUES(taxcat_active), taxcat_deleted = VALUES(taxcat_deleted);
ALTER TABLE `tbl_order_seller_subscriptions` ADD `ossubs_addon_plan_id` int NOT NULL AFTER `ossubs_price`;
ALTER TABLE `tbl_seller_packages` ADD `spackage_listing_priority` int NOT NULL AFTER `spackage_rfq_offers_allowed`;
ALTER TABLE `tbl_shops` ADD `shop_listing_priority` int NOT NULL AFTER `shop_rfq_enabled`;
ALTER TABLE `tbl_shops` ADD INDEX(`shop_listing_priority`);
ALTER TABLE `tbl_order_seller_subscriptions` ADD `ossubs_listing_priority` int NOT NULL AFTER `ossubs_rfq_offers_allowed`;
ALTER TABLE `tbl_seller_packages` ADD `spackage_override` TINYINT NOT NULL AFTER `spackage_listing_priority`;

-- --------------------task-134029----------------- --
CREATE TABLE `tbl_reserved_dates`(
    `rdate_id` INT NOT NULL AUTO_INCREMENT,
    `rdate_type` INT NOT NULL,
    `rdate_record_id` BIGINT NOT NULL,
    `rdate_date` DATE NOT NULL,
    PRIMARY KEY(`rdate_id`),
    UNIQUE(
        `rdate_type`,
        `rdate_date`,
        `rdate_record_id`
    )
) ENGINE = InnoDB;

CREATE TABLE `tbl_order_product_booked_slots`(
    `opbs_id` INT NOT NULL AUTO_INCREMENT,
    `opbs_op_id` BIGINT(20) NOT NULL,
    `opbs_selprod_id` INT(10) NOT NULL,
    `opbs_date` DATE NOT NULL,
    `opbs_time_from` TIME NOT NULL,
    `opbs_time_to` TIME NOT NULL,
    PRIMARY KEY(`opbs_id`)
) ENGINE = InnoDB;

ALTER TABLE `tbl_order_product_specifics` ADD `ops_booked_slots` JSON NOT NULL AFTER `op_special_price`;
ALTER TABLE `tbl_attribute_group_attributes` ADD `attr_options_identifier` MEDIUMTEXT NOT NULL AFTER `attr_type`;
ALTER TABLE `tbl_attribute_group_attributes` DROP `attr_display_in_listing`;
INSERT INTO `tbl_extra_pages` (`epage_id`, `epage_identifier`, `epage_type`, `epage_content_for`, `epage_active`, `epage_default`, `epage_default_content`, `epage_extra_info`, `epage_updated_on`) VALUES (NULL, 'Import Custom Fields', '50', '1', '1', '', 'Import Custom Fields', '', now());

INSERT INTO `tbl_email_templates` (`etpl_code`, `etpl_lang_id`, `etpl_name`, `etpl_subject`, `etpl_body`, `etpl_replacements`, `etpl_priority`, `etpl_status`) VALUES ('NEW_ORDER_ASSIGNED', '1', 'New Order Assigned', 'New Order Assigned - {order_number}', '<table width=\"600px\" cellspacing=\"0\" cellpadding=\"0\" style=\"margin: 0 auto; table-layout: fixed; background: #ffffff; border-radius: 4px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.04)\">\r\n    <tbody>\r\n        <tr>\r\n            <td style=\"background:#fff;padding:20px 0 10px; text-align:center;\">\r\n                <h4\r\n                    style=\"font-weight:normal; text-transform:uppercase; color:#999;margin:0; padding:10px 0; font-size:18px;\">\r\n                </h4>\r\n                <h2 style=\"margin:0; font-size:34px; padding:0;\">New Order Assigned</h2>\r\n            </td>\r\n        </tr>\r\n        <tr>\r\n            <td style=\"background:#fff;padding:0 30px; text-align:center; color:#999;vertical-align:top;\">\r\n                <table width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                    <tbody>\r\n                        <tr>\r\n                            <td style=\"padding:20px 0 30px;\"><strong style=\"font-size:18px;color:#333;\">Dear {delivery_user_name}\r\n                                </strong><br />\r\n                                A new Order has been assigned to you with Order Number - {order_number}</td>\r\n                        </tr>\r\n                    </tbody>\r\n                </table>\r\n            </td>\r\n        </tr>\r\n    </tbody>\r\n</table>', '{delivery_user_name} delivery user name<br>\r\n{order_number} order number<br>\r\n{social_media_icons} <br>\r\n{contact_us_url} <br>\r\n', '5', '1')
ON DUPLICATE KEY UPDATE etpl_subject = VALUES(etpl_subject), etpl_body = VALUES(etpl_body);

INSERT INTO `tbl_sms_templates` (`stpl_code`, `stpl_lang_id`, `stpl_name`, `stpl_body`, `stpl_replacements`, `stpl_status`) VALUES ('NEW_ORDER_ASSIGNED', '1', 'New Order Assigned', 'Hello {delivery_user_name},\r\nA new Order is assigned for Order {order_number}.\r\n\r\n{SITE_NAME} Team', '[{\"title\":\"Delivery User name\", \"variable\":\"{delivery_user_name}\"}, {\"title\":\"Order Number\", \"variable\":\"{order_number}\"}, {\"title\":\"Website Name\", \"variable\":\"{SITE_NAME}\"}]', '1')
ON DUPLICATE KEY UPDATE stpl_body = VALUES(stpl_body), stpl_replacements = VALUES(stpl_replacements);

INSERT INTO `tbl_email_templates` (`etpl_code`, `etpl_lang_id`, `etpl_name`, `etpl_subject`, `etpl_body`, `etpl_replacements`, `etpl_priority`, `etpl_status`) VALUES ('ORDER_REASSIGNED', '1', 'Order Re-Assigned', 'Update Regarding Order Assignment - {order_number}', '\r\n<table width=\"600px\" cellspacing=\"0\" cellpadding=\"0\" style=\"margin: 0 auto; table-layout: fixed; background: #ffffff; border-radius: 4px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.04)\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:20px 0 10px; text-align:center;\">                \r\n				<h4 style=\"font-weight:normal; text-transform:uppercase; color:#999;margin:0; padding:10px 0; font-size:18px;\">                </h4>                \r\n				<h2 style=\"margin:0; font-size:34px; padding:0;\">Order Re-Assigned</h2>            </td>        \r\n		</tr>        \r\n		<tr>            \r\n			<td style=\"background:#fff;padding:0 30px; text-align:center; color:#999;vertical-align:top;\">                \r\n				<table width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">                    \r\n					<tbody>                        \r\n						<tr>                            \r\n							<td style=\"padding:20px 0 30px;\"><strong style=\"font-size:18px;color:#333;\">Dear {delivery_user_name}\r\n                                </strong><br />\r\n								We wanted to inform you that the assignment for Order {order_number}, which was previously allocated to you, has now been reassigned to another delivery partner.</br></br>\r\n								Thank you for your understanding and continued support.\r\n							</td>                        \r\n						</tr>\r\n					</tbody>                \r\n				</table>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table> ', '{delivery_user_name} delivery user name<br>\r\n{order_number} order number<br>\r\n{social_media_icons} <br>\r\n{contact_us_url} <br>\r\n', '5', '1')
ON DUPLICATE KEY UPDATE etpl_subject = VALUES(etpl_subject), etpl_body = VALUES(etpl_body);

INSERT INTO `tbl_sms_templates` (`stpl_code`, `stpl_lang_id`, `stpl_name`, `stpl_body`, `stpl_replacements`, `stpl_status`) VALUES ('ORDER_REASSIGNED', '1', 'Order Re-Assigned', 'Hello {delivery_user_name},\r\n\r\nWe wanted to inform you that the assignment for Order {order_number}, which was previously allocated to you, has now been reassigned to another delivery partner.\r\n\r\n{SITE_NAME} Team', '[{\"title\":\"Delivery User name\", \"variable\":\"{delivery_user_name}\"}, {\"title\":\"Order Number\", \"variable\":\"{order_number}\"}, {\"title\":\"Website Name\", \"variable\":\"{SITE_NAME}\"}]', '1')
ON DUPLICATE KEY UPDATE stpl_body = VALUES(stpl_body), stpl_replacements = VALUES(stpl_replacements);
ALTER TABLE `tbl_attribute_group_attributes` ADD UNIQUE(`attr_prodcat_id`, `attr_identifier`);
update `tbl_shop_specifics` set `shop_pickup_interval` = `shop_pickup_interval`*60 where `shop_pickup_interval` > 0;
ALTER TABLE `tbl_shop_specifics` CHANGE `shop_pickup_interval` `shop_pickup_interval` TINYINT(4) NOT NULL COMMENT 'In Mins';

ALTER TABLE `tbl_attribute_groups` ADD `attrgrp_prodcat_id` INT NOT NULL AFTER `attrgrp_identifier`;
ALTER TABLE `tbl_attribute_groups` ADD UNIQUE(`attrgrp_identifier`, `attrgrp_prodcat_id`);

ALTER TABLE `tbl_user_reward_points` CHANGE `urp_id` `urp_id` BIGINT NOT NULL AUTO_INCREMENT;
ALTER TABLE `tbl_user_reward_point_breakup` CHANGE `urpbreakup_id` `urpbreakup_id` BIGINT NOT NULL AUTO_INCREMENT;
ALTER TABLE `tbl_user_reward_point_breakup` CHANGE `urpbreakup_urp_id` `urpbreakup_urp_id` BIGINT NOT NULL;
ALTER TABLE `tbl_user_reward_points` ADD INDEX(`urp_user_id`);
ALTER TABLE `tbl_user_reward_point_breakup` ADD INDEX(`urpbreakup_used`);

ALTER TABLE tbl_order_product_specifics CHANGE ops_booked_slots ops_booked_slots LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL;

-- ----------to update selprod_instant_delivery to SellerProduct::DELIVERY_TYPE_INSTANT_AND_STANDARD i.e. 2 for digital products---
UPDATE
    tbl_seller_products sp
JOIN tbl_products p ON
    p.product_id = sp.selprod_product_id
SET
    sp.selprod_instant_delivery = 2
WHERE
    p.product_type = 2;

UPDATE `tbl_sms_templates` SET `stpl_body` = 'Hello {user_full_name},\r\nThis is to notify you about your request to change your email address to {new_email} on {SITE_NAME}.\r\n\r\n{SITE_NAME} Team' WHERE `tbl_sms_templates`.`stpl_code` = 'user_change_email_request_notification' AND `tbl_sms_templates`.`stpl_lang_id` = 1;

UPDATE `tbl_sms_templates` SET `stpl_body` = 'Hello {user_full_name},\r\nThis is to notify you about your request to change your email address to {new_email} on {SITE_NAME}.\r\n\r\n{SITE_NAME} Team' WHERE `tbl_sms_templates`.`stpl_code` = 'user_change_email_request_notification' AND `tbl_sms_templates`.`stpl_lang_id` = 1;
-- -------------------------task-137155------------------------- --
ALTER TABLE `tbl_collections` ADD `collection_heading_color` VARCHAR(150) NOT NULL AFTER `collection_display_media_only`, ADD `collection_background_color` VARCHAR(150) NOT NULL AFTER `collection_heading_color`;
ALTER TABLE `tbl_collections` ADD `collection_show_heading` INT NOT NULL AFTER `collection_background_color`;
ALTER TABLE `tbl_orders` ADD `order_fulfillment_type` INT NOT NULL AFTER `order_rounding_off`;

INSERT INTO `tbl_email_templates`(
    `etpl_code`,
    `etpl_lang_id`,
    `etpl_name`,
    `etpl_subject`,
    `etpl_body`,
    `etpl_replacements`,
    `etpl_priority`,
    `etpl_status`
)
VALUES(
    'ORDER_READY_TO_PICKUP',
    '1',
    'order ready to pickup (delivery partner)',
    'Order is Ready to Pickup - {order_number}',
    '<table width=\"600px\" cellspacing=\"0\" cellpadding=\"0\" style=\"margin: 0 auto; table-layout: fixed; background: #ffffff; border-radius: 4px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.04)\">\r\n    <tbody>\r\n        <tr>\r\n            <td style=\"background:#fff;padding:20px 0 10px; text-align:center;\">\r\n                <h4\r\n                    style=\"font-weight:normal; text-transform:uppercase; color:#999;margin:0; padding:10px 0; font-size:18px;\">\r\n                </h4>\r\n                <h2 style=\"margin:0; font-size:34px; padding:0;\">Order is Ready to pickup</h2>\r\n            </td>\r\n        </tr>\r\n        <tr>\r\n            <td style=\"background:#fff;padding:0 30px; text-align:center; color:#999;vertical-align:top;\">\r\n                <table width=\"100%\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">\r\n                    <tbody>\r\n                        <tr>\r\n                            <td style=\"padding:20px 0 30px;\"><strong style=\"font-size:18px;color:#333;\">Dear {delivery_user_name}\r\n                                </strong><br />\r\n                                The Order with Order Number - {order_number} is ready to Pickup</td>\r\n                        </tr>\r\n                    </tbody>\r\n                </table>\r\n            </td>\r\n        </tr>\r\n    </tbody>\r\n</table>',
    '{delivery_user_name} delivery user name<br>\r\n{order_number} order number<br>\r\n{social_media_icons} <br>\r\n{contact_us_url} <br>',
    '5',
    '1'
);
INSERT INTO `tbl_sms_templates`(
    `stpl_code`,
    `stpl_lang_id`,
    `stpl_name`,
    `stpl_body`,
    `stpl_replacements`,
    `stpl_status`
)
VALUES(
    'ORDER_READY_TO_PICKUP',
    '1',
    'order ready to pickup (delivery partner)',
    'Hello {delivery_user_name},\r\nOrder {order_number} is Ready to Pickup.\r\n\r\n{SITE_NAME} Team',
    '[{\"title\":\"Delivery User name\", \"variable\":\"{delivery_user_name}\"}, {\"title\":\"Order Number\", \"variable\":\"{order_number}\"}, {\"title\":\"Website Name\", \"variable\":\"{SITE_NAME}\"}]',
    '1'
);

UPDATE tbl_orders o
JOIN (
    SELECT 
        op.op_order_id,
        COALESCE(ops.opshipping_fulfillment_type, 2) AS fulfillment_type
    FROM tbl_order_products op
    LEFT JOIN tbl_order_product_shipping ops
        ON ops.opshipping_op_id = op.op_id
    GROUP BY op.op_order_id
) AS derived
    ON o.order_id = derived.op_order_id
SET o.order_fulfillment_type = derived.fulfillment_type;

INSERT INTO `tbl_language_labels`(
    `label_key`,
    `label_lang_id`,
    `label_caption`,
    `label_type`
)
VALUES(
    'LBL_TIMELINE_ORDER_STATUS_INSTANT_PICKUP',
    '1',
    'Our delivery partner will pick up your order from the store.',
    '1'
),(
    'LBL_TIMELINE_ORDER_STATUS_PICKUP',
    '1',
    'You can now visit the store to collect your order.',
    '1'
),(
    'APP_SLOTS_SUCCESS_MSG', 
    '1',
    'Slot added successfully',
    '2'
),(
    'APP_SLOTS_REMOVED_SUCCESS_MSG',
    '1', 'Slot Removed Successfully', 
    '2'
),(
    'APP_CART_INSTANT_PICKUP_ERROR_MSG',
    '1', 'Some Items Not Available For instant Shipping.', 
    '2'
)
ON DUPLICATE KEY UPDATE 
label_key = VALUES(label_key), 
label_lang_id = VALUES(label_lang_id), 
label_caption = VALUES(label_caption), 
label_type = VALUES(label_type);

ALTER TABLE `tbl_products` ADD `product_show_contact` TINYINT(4) NOT NULL AFTER `product_featured`;    

INSERT INTO `tbl_plugins`(
    `plugin_identifier`,
    `plugin_type`,
    `plugin_code`,
    `plugin_active`,
    `plugin_display_order`
)
VALUES(
    'Meta Pixel Conversion',
    '19',
    'MetaPixelConversion',
    '0',
    '1'
);

INSERT INTO `tbl_language_labels`(
    `label_key`,
    `label_lang_id`,
    `label_caption`,
    `label_type`
)
VALUES
(
    'APP_MESSAGES_SUGGESTIONS',
    '1',
    'Messages and Suggestions',
    '2'
),
(
    'APP_PICKUP_DATE_AND_TIME',
    '1',
    'Pickup Date & Time',
    '2'
)
ON DUPLICATE KEY UPDATE 
    label_key = VALUES(label_key), 
    label_lang_id = VALUES(label_lang_id), 
    label_caption = VALUES(label_caption), 
    label_type = VALUES(label_type);

INSERT INTO `tbl_language_labels`(
    `label_key`,
    `label_lang_id`,
    `label_caption`,
    `label_type`
)
VALUES
('APP_INQUIRY_FORM', 1, 'Inquiry Form', 2),
('APP_ADD_SLOTS', 1, 'Add Slots', 2),
('APP_EDIT_SLOTS', 1, 'Edit Slots', 2),
('APP_BOOKED_SLOTS', 1, 'Booked Slots', 2),
('APP_BOOK_SLOTS', 1, 'Book Slots', 2),
('APP_SELECT_AVAILABLE_SLOTS', 1, 'Select available slots', 2),
('APP_SLOTS_SUCCESS_MSG', 1, 'Slots added successfully', 2),
('APP_PLEASE_BOOK_SLOTS', 1, 'Please Book Slots', 2),
('APP_PER_SLOT', 1, 'per slot', 2),
('APP_PRODUCT_INQUIRY', 1, 'Product inquiry', 2),
('APP_CONTACT_SELLER', 1, 'Contact the seller directly about this product', 2),
('APP_FROM_NEW', 1, 'From', 2),
('APP_TO_NEW', 1, 'To', 2),
('APP_MANAGE_SLOTS', 1, 'Manage slots', 2),
('APP_INQUIRY', 1, 'Inquiry', 2),
('APP_MESSAGE_PRODUCT', 1, 'Message Product', 2),
('APP_ORDER_MESSAGE_SHOP', 1, 'Order Message Shop', 2),
('APP_MESSAGE_ORDER', 1, 'Message Order', 2),
('APP_START_DATE', 1, 'Start Date', 2),
('APP_END_DATE', 1, 'End Date', 2),
('APP_SLOT', 1, 'Slot', 2),
('APP_INSTANT_DELIVERY_SLOT_DETAILS', 1, 'Instant Delivery Slot Details', 2),
('APP_CLASSIFIED', 1, 'Classified', 2)
ON DUPLICATE KEY UPDATE 
    label_key = VALUES(label_key), 
    label_lang_id = VALUES(label_lang_id), 
    label_caption = VALUES(label_caption), 
    label_type = VALUES(label_type);


INSERT INTO `tbl_plugins`(
    `plugin_identifier`,
    `plugin_type`,
    `plugin_code`,
    `plugin_active`,
    `plugin_display_order`
)
VALUES(
    'Woocommerce',
    '16',
    'Woocommerce',
    '0',
    '1'
)
ON DUPLICATE KEY
UPDATE
    plugin_identifier =
VALUES(plugin_identifier), plugin_code =
VALUES(plugin_code), plugin_active =
VALUES(plugin_active);

INSERT INTO `tbl_email_templates`(
    `etpl_code`,
    `etpl_lang_id`,
    `etpl_name`,
    `etpl_subject`,
    `etpl_body`,
    `etpl_replacements`,
    `etpl_priority`,
    `etpl_status`
)
VALUES(
    'unable_to_renew_subscription_email',
    '1',
    'Unable to Renew Subscriptions (sellers)',
    'Unable to Renew Subscription.',
    '<table id=\"body\" width=\"100%\">    \r\n	<tbody>        \r\n		<tr>            \r\n			<td style=\"padding: 30px 40px 50px 40px; text-align: center\">                \r\n				<h1 style=\"font-size: 40px; letter-spacing: -0.4px; margin: 0 0 30px 0; font-weight: 700; color: #212529\">                    Unable To Renew Subscription\r\n                </h1>                \r\n				<p style=\"font-size: 16px; line-height: 1.5; letter-spacing: -0.32px; color: #212529; margin: 0 0 10px 0\">                    Hello {user_name},\r\n                </p>                \r\n				<p style=\"opacity: 0.6; font-size: 14px; letter-spacing: -0.28px; color: #212529; line-height: 1.71; margin: 0 0 20px 0\">                    We are Unable to Renew your subscription. <br/> The reason is mentioned below. </p>    \r\n                {error_message}\r\n                <br/>\r\n                \r\n				<p style=\"opacity: 0.6; font-size: 14px; letter-spacing: -0.28px; color: #212529; line-height: 1.71; margin: 0 0 20px 0\">                    If you require any assistance in using our site, or have any feedback or suggestions, please email us at\r\n                    {CONTACT-EMAIL}\r\n                </p>                \r\n				<p style=\"font-size: 14px; line-height: 1.71; letter-spacing: -0.28px; color: #212529; margin: 0\"> Thank\r\n                    You<br />\r\n					                    Team {website_name}\r\n                </p>            </td>        \r\n		</tr>    \r\n	</tbody>\r\n</table>',
    '{user_name} Name of the email receiver<br>\r\n{website_name} Name of our website<br>\r\n{website_url} URL of our website<br>\r\n{reset_url} URL to reset the password<br>\r\n{social_media_icons} <br>\r\n{contact_us_url} <br>\r\n{error_message} Error Message HTML',
    '5',
    '1'
);

INSERT INTO `tbl_sms_templates`(
    `stpl_code`,
    `stpl_lang_id`,
    `stpl_name`,
    `stpl_body`,
    `stpl_replacements`,
    `stpl_status`
)
VALUES(
    'unable_to_renew_subscription_email',
    '1',
    'Unable to Renew Subscriptions (sellers)',
    'Hello {user_full_name},\r\nWe are Unable to Auto Renew your subscription.\r\nPlease try manually.\r\n\r\n{SITE_NAME} Team',
    '[{\"title\":\"User Full Name\", \"variable\":\"{user_full_name}\"}, {\"title\":\"Website Name\", \"variable\":\"{SITE_NAME}\"}]',
    '1'
);
ALTER TABLE `tbl_shops` DROP INDEX `shop_supplier_display_status`;
ALTER TABLE `tbl_shops` ADD INDEX(`shop_active`, `shop_supplier_display_status`);
ALTER TABLE `tbl_shops` DROP INDEX `shop_country_id`;
ALTER TABLE `tbl_shops` DROP INDEX `shop_state_id`;
ALTER TABLE `tbl_shops` ADD INDEX(`shop_country_id`, `shop_state_id`);
ALTER TABLE `tbl_shops` ADD INDEX(`shop_lat`, `shop_lng`);
ALTER TABLE `tbl_products` DROP INDEX `product_active`;
ALTER TABLE `tbl_products` ADD INDEX(`product_active`, `product_approved`, `product_deleted`);
ALTER TABLE `tbl_seller_products` DROP INDEX `selprod_user_id`;
ALTER TABLE `tbl_seller_products` DROP INDEX IF EXISTS `selprod_user_id_2`;
ALTER TABLE `tbl_seller_products` ADD INDEX(`selprod_user_id`, `selprod_code`);
ALTER TABLE `tbl_seller_products` DROP INDEX `selprod_product_id`;
ALTER TABLE `tbl_seller_products` ADD INDEX(`selprod_product_id`, `selprod_available_from`);
ALTER TABLE `tbl_tax_categories` ADD INDEX(`taxcat_active`, `taxcat_deleted`);
ALTER TABLE `tbl_tax_rules` ADD INDEX(`taxrule_taxcat_id`, `taxrule_taxstr_id`);
ALTER TABLE `tbl_tax_rule_locations` ADD INDEX(`taxruleloc_taxrule_id`);
ALTER TABLE `tbl_tax_structure` ADD INDEX(`taxstr_parent`, `taxstr_is_combined`);
ALTER TABLE `tbl_user_auth_token` ADD INDEX(`uauth_fcm_id`);
ALTER TABLE `tbl_user_auth_token` ADD INDEX(`uauth_device_os`);
ALTER TABLE `tbl_admin_auth_token` DROP INDEX IF EXISTS `admrm_admin_id`;
ALTER TABLE `tbl_admin_auth_token` ADD INDEX(`admauth_admin_id`, `admauth_expiry`);
ALTER TABLE `tbl_navigation_links` ADD INDEX(`nlink_nav_id`, `nlink_deleted`);
ALTER TABLE `tbl_notifications` ADD INDEX(`notification_user_id`);
ALTER TABLE `tbl_user_reward_point_breakup` ADD INDEX(`urpbreakup_urp_id`, `urpbreakup_expiry`);
ALTER TABLE `tbl_user_credentials` ADD INDEX(`credential_active`, `credential_verified`);
ALTER TABLE `tbl_user_credentials` ADD INDEX(`credential_username`);
ALTER TABLE `tbl_product_categories` ADD INDEX(`prodcat_active`, `prodcat_deleted`);
ALTER TABLE `tbl_shop_collections` ADD INDEX(`scollection_shop_id`, `scollection_active`);
ALTER TABLE `tbl_ads_batch_products` ADD INDEX(`abprod_cat_id`);
ALTER TABLE `tbl_order_product_booked_slots` ADD INDEX(`opbs_selprod_id`, `opbs_date`);
ALTER TABLE `tbl_order_product_booked_slots` ADD INDEX(`opbs_op_id`);
ALTER TABLE `tbl_order_product_shipment` ADD INDEX(`opship_tracking_plugin_id`);
ALTER TABLE `tbl_order_product_shipping` ADD INDEX(`opshipping_fulfillment_type`);
ALTER TABLE `tbl_order_product_shipping` ADD INDEX(`opshipping_by_seller_user_id`);
ALTER TABLE `tbl_order_product_shipping` ADD INDEX(`opshipping_pickup_addr_id`);
ALTER TABLE `tbl_order_prod_charges_logs_lang` ADD INDEX(`opchargeloglang_opchargelog_id`, `opchargeloglang_op_id`);
ALTER TABLE `tbl_products_browsing_history` ADD INDEX(`pbhistory_user_id`, `pbhistory_product_id`);
ALTER TABLE `tbl_products_min_price` ADD INDEX(`pmp_selprod_id`, `pmp_splprice_id`);
ALTER TABLE `tbl_product_digital_links` ADD INDEX(`pdl_record_id`);
ALTER TABLE `tbl_product_groups` ADD INDEX(`prodgroup_user_id`, `prodgroup_active`);
ALTER TABLE `tbl_product_product_recommendation` ADD INDEX(`ppr_weightage`);
ALTER TABLE `tbl_product_requests` ADD INDEX(`preq_status`, `preq_deleted`);
ALTER TABLE `tbl_product_requests` ADD INDEX(`preq_user_id`);
ALTER TABLE `tbl_product_saved_search` ADD INDEX(`pssearch_user_id`, `pssearch_record_id`);
ALTER TABLE `tbl_product_special_prices` ADD INDEX(`splprice_start_date`, `splprice_end_date`);
ALTER TABLE `tbl_admin_password_reset_requests` ADD INDEX(`aprr_admin_id`, `aprr_token`, `aprr_expiry`);
ALTER TABLE `tbl_badge_links` ADD INDEX(`badgelink_breq_id`);
ALTER TABLE `tbl_badge_link_conditions` ADD INDEX(`blinkcond_badge_id`);
ALTER TABLE `tbl_badge_requests` ADD INDEX(`breq_blinkcond_id`, `breq_status`);
ALTER TABLE `tbl_banners` ADD INDEX(`banner_active`, `banner_deleted`);
ALTER TABLE `tbl_banners` ADD INDEX(`banner_type`, `banner_record_id`);
ALTER TABLE `tbl_banners` ADD INDEX(`banner_blocation_id`);
ALTER TABLE `tbl_banner_locations` ADD INDEX(`blocation_collection_id`, `blocation_active`);
ALTER TABLE `tbl_blog_contributions` ADD INDEX(`bcontributions_status`, `bcontributions_user_id`);
ALTER TABLE `tbl_blog_post` DROP INDEX IF EXISTS `post_deleted`;
ALTER TABLE `tbl_blog_post` ADD INDEX(`post_published`, `post_deleted`);
ALTER TABLE `tbl_blog_post_categories` ADD INDEX(`bpcategory_active`, `bpcategory_deleted`);
ALTER TABLE `tbl_blog_post_comments` ADD INDEX(`bpcomment_approved`, `bpcomment_deleted`);
ALTER TABLE `tbl_blog_post_comments` ADD INDEX(`bpcomment_post_id`);
ALTER TABLE `tbl_brands` DROP INDEX IF EXISTS `brand_deleted`;
ALTER TABLE `tbl_brands` DROP INDEX IF EXISTS `brand_active`;
ALTER TABLE `tbl_brands` ADD INDEX(`brand_active`, `brand_deleted`);
ALTER TABLE `tbl_brands` ADD INDEX(`brand_status`);
ALTER TABLE `tbl_calculative_data` ADD INDEX(`cd_type`);
ALTER TABLE `tbl_catalog_request_messages` ADD INDEX(`scatrequestmsg_scatrequest_id`);
ALTER TABLE `tbl_collections` ADD INDEX(`collection_display_order`);
ALTER TABLE `tbl_configurations` ADD INDEX(`conf_common`);

ALTER TABLE
    `tbl_seller_products` ADD `selprod_has_location` TINYINT NOT NULL AFTER `selprod_sold_count`,
    ADD `selprod_lng` VARCHAR(255) NULL AFTER `selprod_has_location`,
    ADD `selprod_lat` VARCHAR(255) NULL AFTER `selprod_lng`;

INSERT INTO `tbl_plugins` (`plugin_id`, `plugin_identifier`, `plugin_type`, `plugin_code`, `plugin_active`, `plugin_display_order`) VALUES (NULL, 'DeepSeek', '18', 'DeepSeek', '0', '1')
ON DUPLICATE KEY UPDATE plugin_identifier = VALUES(plugin_identifier), plugin_code = VALUES(plugin_code), plugin_active = VALUES(plugin_active);
INSERT INTO `tbl_plugins` (`plugin_id`, `plugin_identifier`, `plugin_type`, `plugin_code`, `plugin_active`, `plugin_display_order`) VALUES (NULL, 'DeepAI', '17', 'DeepAI', '0', '1')
ON DUPLICATE KEY UPDATE plugin_identifier = VALUES(plugin_identifier), plugin_code = VALUES(plugin_code), plugin_active = VALUES(plugin_active);

INSERT INTO `tbl_cron_schedules` (`cron_name`, `cron_command`, `cron_duration`, `cron_active`) VALUES ('clearCache', 'Cronjob/clearCache', '10080', '1');

UPDATE `tbl_states` SET `state_code` = 'UK' WHERE `tbl_states`.`state_id` = 1493;
INSERT INTO `tbl_plugins` (`plugin_id`, `plugin_identifier`, `plugin_type`, `plugin_code`, `plugin_active`, `plugin_display_order`) VALUES (NULL, 'AuthorizeAim', '13', 'AuthorizeAim', '', '');

UPDATE tbl_email_templates t
SET etpl_priority = (
    SELECT max_priority
    FROM (
        SELECT etpl_code, MAX(etpl_priority) AS max_priority
        FROM tbl_email_templates
        GROUP BY etpl_code
    ) AS temp
    WHERE temp.etpl_code = t.etpl_code
);