CREATE TABLE `preorder_product_translations` (
  `id` bigint(20) NOT NULL,
  `preorder_product_id` bigint(20) NOT NULL,
  `product_name` varchar(200) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `lang` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

ALTER TABLE `preorder_product_translations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `preorder_product_translations`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--  preorder table 
CREATE TABLE `preorders` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `address_id` INT NULL,
    `order_code` VARCHAR(255) NOT NULL,
    `subtotal` FLOAT NOT NULL,
    `tax` FLOAT NOT NULL,
    `shipping_cost` FLOAT NULL,
    `shipping_discount` FLOAT NULL,
    `prepayment` FLOAT NULL,
    `quantity` INT NULL,
    `status` VARCHAR(255) NULL,
    `refund_note` LONGTEXT NULL,
    `request_note` LONGTEXT NULL,
    `delivery_note` LONGTEXT NULL,
    `confirm_note` LONGTEXT NULL,
    `payment_proof` VARCHAR(255) NULL,
    `reference_no` VARCHAR(255) NULL,
    `delivery_type` VARCHAR(255) NULL,
    `request_preorder` BOOLEAN NOT NULL DEFAULT 0,
    `request_preorder_time` TIMESTAMP NULL DEFAULT NULL,
    `request_preorder_accepted` BOOLEAN NOT NULL DEFAULT 0,
    `request_preorder_accepted_time` TIMESTAMP NULL DEFAULT NULL,
    `prepayment_confirmation` BOOLEAN NOT NULL DEFAULT 0,
    `prepayment_confirmation_time` TIMESTAMP NULL DEFAULT NULL,
    `prepayment_confirmation_accepted` BOOLEAN NOT NULL DEFAULT 0,
    `prepayment_confirmation_accepted_time` TIMESTAMP NULL DEFAULT NULL,
    `final_order` BOOLEAN NOT NULL DEFAULT 0,
    `in_shipping` BOOLEAN NOT NULL DEFAULT 0,
    `is_delivered` BOOLEAN NOT NULL DEFAULT 0,
    `is_refund` BOOLEAN NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- FAQ
CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` longtext NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- FAQ Translations
CREATE TABLE `faq_translations` (
  `id` int(11) NOT NULL,
  `faq_id` bigint(20) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` longtext NOT NULL,
  `lang` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

ALTER TABLE `faq_translations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `faq_translations`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

-- Preorder Product Queries
CREATE TABLE `preorder_product_queries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `preorder_product_id` int(11) NOT NULL,
  `question` longtext NOT NULL,
  `reply` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `preorder_product_queries`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `preorder_product_queries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

-- Preorder Product Reviews
CREATE TABLE `preorder_product_reviews` (
  `id` int(11) NOT NULL,
  `type` varchar(10) NOT NULL DEFAULT 'real',
  `preorder_product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `custom_reviewer_name` varchar(100) DEFAULT NULL,
  `custom_reviewer_image` varchar(100) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 0,
  `comment` mediumtext NOT NULL,
  `photos` varchar(191) DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT 1,
  `viewed` int(1) NOT NULL DEFAULT 0,
  `created_at_is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

ALTER TABLE `preorder_product_reviews`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `preorder_product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
  
  
ALTER TABLE `shops` ADD `preorder_product_upload_limit` INT NOT NULL DEFAULT '0' AFTER `product_upload_limit`;

ALTER TABLE `preorder_products` ADD `availability_start_date` INT(11) NULL AFTER `discount_end_date`;
ALTER TABLE `preorder_products` ADD `availability_end_date` INT(11) NULL AFTER `availability_start_date`;
ALTER TABLE `preorder_products` ADD `rating` DOUBLE(8,2) NOT NULL AFTER `is_stock_visibility`;

INSERT INTO `business_settings` (`id`, `type`, `value`, `lang`, `created_at`, `updated_at`) VALUES
(null, 'image_for_faq_advertisement', null, NULL, '2024-10-30 05:18:28', '2024-10-30 05:18:28'),
(null, 'pre_payment_instruction', '', NULL, '2024-10-30 05:18:28', '2024-10-30 05:21:43');


ALTER TABLE `preorders` ADD `product_owner_id` INT NULL AFTER `user_id`;
ALTER TABLE `preorders` ADD `product_owner` VARCHAR(100) NULL AFTER `product_owner_id`;

ALTER TABLE `preorders` ADD `final_payment_proof` VARCHAR(255) NULL AFTER `reference_no`;
ALTER TABLE `preorders` ADD `final_payment_reference_no` VARCHAR(255) NULL AFTER `final_payment_proof`;
ALTER TABLE `preorders` ADD `final_payment_confirm_note` VARCHAR(255) NULL AFTER `final_payment_reference_no`;
ALTER TABLE `preorders` ADD `shipping_proof` VARCHAR(255) NULL AFTER `final_payment_confirm_note`;
ALTER TABLE `preorders` ADD `shipping_note` VARCHAR(255) NULL AFTER `shipping_proof`;
ALTER TABLE `preorders` ADD `coupon_discount` FLOAT NULL AFTER `shipping_discount`;
ALTER TABLE `preorders` ADD `grand_total` FLOAT NULL AFTER `subtotal`;
ALTER TABLE `users` ADD `is_suspicious` TINYINT NULL DEFAULT '0' AFTER `banned`;


ALTER TABLE `preorders` ADD `refund_proof` VARCHAR(255) NULL AFTER `shipping_note`;
ALTER TABLE `preorder_products` ADD `is_available` TINYINT NULL AFTER `is_featured`;
ALTER TABLE `preorder_products` CHANGE `availability_start_date` `available_date` DATE NULL DEFAULT NULL;

ALTER TABLE `preorder_shippings` ADD `min_shipping_days` INT NULL AFTER `shipping_time`;
ALTER TABLE `preorder_shippings` ADD `max_shipping_days` INT NULL AFTER `min_shipping_days`;


ALTER TABLE `preorders` CHANGE `request_preorder` `request_preorder_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';
ALTER TABLE `preorders` CHANGE `prepayment_confirmation` `prepayment_confirm_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';
ALTER TABLE `preorders` CHANGE `final_order` `final_order_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';
ALTER TABLE `preorders` CHANGE `in_shipping` `shipping_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';
ALTER TABLE `preorders` CHANGE `is_delivered` `delivery_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';
ALTER TABLE `preorders` CHANGE `is_refund` `refund_status` INT(1) NOT NULL DEFAULT '0' COMMENT '1=request\r\n2=accepted\r\n3=rejected';

CREATE TABLE `preorder_product_categories` (
  `preorder_product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `preorder_shippings` ADD `is_free_shipping` TINYINT NULL DEFAULT '0' AFTER `show_shipping_time`;
ALTER TABLE `preorder_shippings` ADD `is_flat_rate` TINYINT NULL DEFAULT '0' AFTER `is_free_shipping`;

-- Preorder notification Template
INSERT INTO `notification_types` (`id`, `user_type`, `type`, `name`, `image`, `default_text`, `status`, `addon`, `created_at`, `updated_at`) VALUES
(null, 'admin', 'preorder_request_admin', 'Preorder Request', NULL, 'A new preorder [[order_code]] request has been received.\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_request_seller', 'Preorder Request', NULL, 'A new preorder [[order_code]] request has been received.\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_request_customer', 'Preorder Request', NULL, 'Your preorder [[order_code]] request has been placed.', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_request_accepted_admin', 'Preorder Request Accept', NULL, 'Preorder [[order_code]] request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_request_accepted_seller', 'Preorder Request Accept', NULL, 'Preorder [[order_code]] request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_request_accepted_customer', 'Preorder Request Accept', NULL, 'Your preorder [[order_code]] request has been accepted\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_request_denied_admin', 'Preorder Request Denied', NULL, 'Preorder [[order_code]] request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_request_denied_seller', 'Preorder Request Denied', NULL, 'Preorder [[order_code]] request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_request_denied_customer', 'Preorder Request Denied', NULL, 'Your Preorder [[order_code]] request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_prepayment_request_admin', 'Preorder Prepayment Request', NULL, 'Preorder [[order_code]] prepayment request has been received.\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_prepayment_request_seller', 'Preorder Prepayment Request', NULL, 'Preorder [[order_code]] prepayment request has been received\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_prepayment_request_customer', 'Preorder Prepayment Request', NULL, 'Your preorder [[order_code]] prepayment request has been sent.', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_prepayment_request_accepted_admin', 'Preorder Prepayment Request Accept\r\n', NULL, 'Preorder [[order_code]] prepayment request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_prepayment_request_accepted_seller', 'Preorder Prepayment Request Accept\r\n', NULL, 'Preorder [[order_code]] prepayment request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_prepayment_request_accepted_customer', 'Preorder Prepayment Request Accept\r\n', NULL, 'Your preorder [[order_code]] prepayment request has been accepted.\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_prepayment_request_denied_admin', 'Preorder Prepayment Request Denied', NULL, 'Preorder [[order_code]] prepayment request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_prepayment_request_denied_seller', 'Preorder Prepayment Request Denied', NULL, 'Preorder [[order_code]] prepayment request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_prepayment_request_denied_customer', 'Preorder Prepayment Request Denied', NULL, 'Your preorder [[order_code]] prepayment request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_prepayment_reminder_customer', 'Preorder Reminder for Prepayment', NULL, 'Prepayment for your preorder [[order_code]] is still not paid for. Kindly complete your payment\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_final_request_admin', 'Preorder Final Request', NULL, 'Preorder [[order_code]] final request request has been received\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_final_request_seller', 'Preorder Final Request', NULL, 'Preorder [[order_code]] final request request has been received\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_final_request_customer', 'Preorder Final Request', NULL, 'Preorder [[order_code]] final request request has been placed', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_final_request_accepted_admin', 'Final Preorder Accepted', NULL, 'Preorder [[order_code]] final request request has been accepted\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_final_request_accepted_seller', 'Final Preorder Accepted', NULL, 'Preorder [[order_code]] final request request has been accepted\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_final_request_accepted_customer', 'Final Preorder Accepted', NULL, 'Your preorder [[order_code]] final request request has been accepted\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_final_request_denied_admin', 'Final Preorder Denied', NULL, 'Preorder [[order_code]] final request request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_final_request_denied_seller', 'Final Preorder Denied', NULL, 'Preorder [[order_code]] final request request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_final_request_denied_customer', 'Final Preorder Denied', NULL, 'Your preorder [[order_code]] final request request has been denied\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_final_order_reminder_customer', 'Reminder for Final Preorder \r\n', NULL, 'The final order for your preorder [[order_code]] has not yet been completed. Please complete your final order at your earliest convenience.\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_in_shipping_admin', 'Preorder mark as shipping', NULL, 'Preorder [[order_code]] product is in shipping.\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_in_shipping_seller', 'Preorder mark as shipping', NULL, 'Preorder [[order_code]] product is in shipping.\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_in_shipping_customer', 'Preorder mark as shipping', NULL, 'Your preorder [[order_code]] product is in shipping.', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_shipping_cancelled_admin', 'Preorder Product shipping cancelled\r\n', NULL, 'Preorder [[order_code]] shipping has been cancelled', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_shipping_cancelled_seller', 'Preorder Product shipping cancelled\r\n', NULL, 'Preorder [[order_code]] shipping has been cancelled', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_shipping_cancelled_customer', 'Preorder Product shipping cancelled\r\n', NULL, 'Your preorder [[order_code]] shipping has been cancelled', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_delivered_admin', 'Preorder Product mark as Delivered\r\n', NULL, 'Preorder [[order_code]] has been delivered\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_delivered_seller', 'Preorder Product mark as Delivered\r\n', NULL, 'Preorder [[order_code]] has been delivered\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_delivered_customer', 'Preorder Product mark as Delivered\r\n', NULL, 'Your preorder [[order_code]] has been delivered', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_delivery_cancelled_admin', 'Preorder Product Delivery Cancelled', NULL, 'Preorder [[order_code]] delivery has been cancelled', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_delivery_cancelled_seller', 'Preorder Product Delivery Cancelled', NULL, 'Preorder [[order_code]] delivery has been cancelled', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_delivery_cancelled_customer', 'Preorder Product Delivery Cancelled', NULL, 'Your preorder [[order_code]] delivery has been cancelled\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_refund_request_admin', 'Preorder Product Refund Request', NULL, 'A preorder [[order_code]] refund request has been received\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_refund_request_seller', 'Preorder Product Refund Request', NULL, 'A preorder [[order_code]] refund request has been received\r\n', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_refund_request_customer', 'Preorder Product Refund Request', NULL, 'Your preorder [[order_code]] refund request has been placed', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_refund_accepted_admin', 'Preorder Product Refund Request Accept', NULL, 'Preorder [[order_code]] refund request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_refund_accepted_seller', 'Preorder Product Refund Request Accept', NULL, 'Preorder [[order_code]] refund request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_refund_accepted_customer', 'Preorder Product Refund Request Accept', NULL, 'Your Preorder [[order_code]] refund request has been accepted', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'admin', 'preorder_product_refund_denied_admin', 'Preorder Product Refund Request Denied', NULL, 'Preorder [[order_code]] refund request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'seller', 'preorder_product_refund_denied_seller', 'Preorder Product Refund Request Denied', NULL, 'Preorder [[order_code]] refund request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15'),
(null, 'customer', 'preorder_product_refund_denied_customer', 'Preorder Product Refund Request Denied', NULL, 'Your preorder [[order_code]] refund request has been denied', 0, 'preorder', '2024-11-07 11:53:15', '2024-11-07 11:53:15');

-- Conversation Threads
CREATE TABLE `preorder_conversation_threads` (
  `id` int(11) NOT NULL,
  `preorder_product_id` bigint(20) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `title` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_unicode_ci;

ALTER TABLE `preorder_conversation_threads`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `preorder_conversation_threads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Conversation messages
CREATE TABLE `preorder_conversation_messages` (
  `id` int(11) NOT NULL,
  `preorder_conversation_thread_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `receiver_viewed` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_unicode_ci;

ALTER TABLE `preorder_conversation_messages`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `preorder_conversation_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `preorders` 
  ADD `final_order_time` TIMESTAMP NULL AFTER `final_order_status`,
  ADD `shipping_time` TIMESTAMP NULL AFTER `shipping_status`,
  ADD `delivery_time` TIMESTAMP NULL AFTER `delivery_status`,
  ADD `refund_time` TIMESTAMP NULL AFTER `refund_status`,
  ADD `pickup_point_id` INT NOT NULL DEFAULT '0' AFTER `prepayment`,
  ADD `is_approved` TINYINT NOT NULL DEFAULT '1' AFTER `is_published`,
  ADD `is_coupon_applied` TINYINT NOT NULL DEFAULT '0' AFTER `shipping_discount`;

  ALTER TABLE `preorders` ADD `final_oder_note` TEXT NULL AFTER `confirm_note`;


INSERT INTO `permissions` (`id`, `name`, `section`, `guard_name`, `created_at`, `updated_at`) 
VALUES
(NULL, 'preorder_dashboard', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorder_products', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'add_preorder_product', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'edit_preorder_product', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'delete_preorder_product', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'update_preorder_product_status', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorders', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_inhouse_preorders', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_seller_preorders', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_delayed_prepayment_preorders', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'delayed_prepayment_preorder_notification_send', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_final_preorders', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'final_preorder_notification_send', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_preorder_details', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'update_preorder_status', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'delete_preorder', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'download_preorder_invoice', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_customer_preorder_history', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'preorder_settings', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_preorder_seller_commission_history', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorder_product_conversations', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_detail_preorder_product_conversation', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'reply_preorder_product_conversation', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'delete_preorder_product_conversation', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorder_product_queries', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'reply_preorder_product_queries', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorder_product_reviews', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'update_preorder_product_review_status', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_faqs', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'add_faq', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'edit_faq', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'delete_faq', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'update_faq_status', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'view_all_preorder_notification_types', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'edit_preorder_notification_type', 'preorder', 'web', current_timestamp(), current_timestamp()),
(NULL, 'update_preorder_notification_status', 'preorder', 'web', current_timestamp(), current_timestamp());

 
ALTER TABLE `preorders` ADD `prepayment_note` LONGTEXT NULL AFTER `confirm_note`;
ALTER TABLE `preorders` ADD `is_viewed` TINYINT NULL DEFAULT '0' AFTER `refund_status`;
ALTER TABLE `preorders` ADD `product_discount` FLOAT NULL AFTER `coupon_discount`;
ALTER TABLE `preorders` ADD `unit_price` FLOAT NULL DEFAULT '0' AFTER `quantity`;



ALTER TABLE `preorders` ADD `seller_refund_note` LONGTEXT NULL AFTER `refund_note`;

INSERT INTO `brands` (`id`, `name`, `logo`, `top`, `slug`, `meta_title`, `meta_description`, `created_at`, `updated_at`) VALUES (NULL, '[No Brand]', NULL, '0', 'no_brand', NULL, NULL, current_timestamp(), current_timestamp());

ALTER TABLE `preorders` ADD `cod_for_final_order` TINYINT NULL DEFAULT '0' AFTER `final_payment_confirm_note`;
ALTER TABLE `preorders` ADD `cod_for_prepayment` TINYINT NULL DEFAULT '0' AFTER `prepayment_note`;
ALTER TABLE `preorder_products` CHANGE `is_available` `is_available` TINYINT(4) NULL DEFAULT '0';