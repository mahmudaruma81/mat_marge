ALTER TABLE `shops` CHANGE `business_document` `passport_document` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;

ALTER TABLE `shops` ADD `company_name` VARCHAR(255) NULL DEFAULT NULL AFTER `name`,
                    ADD `country_id` INT(11) NULL AFTER `bi_number`,
                    ADD `passport` VARCHAR(255) NULL DEFAULT NULL AFTER `country_id`,
                    ADD `address_document` VARCHAR(255) NULL DEFAULT NULL AFTER `passport_document`;

INSERT INTO `permissions` (`id`, `name`, `section`, `guard_name`, `created_at`, `updated_at`)
    VALUES (null, 'seller_affiliation_configuration', 'affiliate_system', 'web', current_timestamp(), current_timestamp());

ALTER TABLE `shops` ADD `affiliate_amount` DOUBLE(20,2) NOT NULL DEFAULT '0.00' AFTER `autoban`,
                    ADD `affiliate_balance` DOUBLE(20,2) NOT NULL DEFAULT '0.00' AFTER `affiliate_amount`,
                    ADD `paypal_email` VARCHAR(255) NULL DEFAULT NULL AFTER `affiliate_balance`,
                    ADD `bank_information` TEXT NULL DEFAULT NULL AFTER `paypal_email`;

INSERT INTO `pages` (`id`, `type`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `keywords`, `meta_image`, `created_at`, `updated_at`)
            VALUES (NULL, 'become_a_vendor_page', 'Become a Seller', 'become-a-vendor', NULL, NULL, NULL, NULL, NULL, '2025-04-15 014315', '2025-04-15 014315');

CREATE TABLE `help_center_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `help_centers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `help_center_category_id` bigint(20) NOT NULL,
  `is_top` tinyint(4) NOT NULL,
  `title` varchar(191) NOT NULL,
  `details` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `help_center_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) NOT NULL,
  `subtitle` varchar(191) NOT NULL,
  `icon` varchar(191) NOT NULL,
  `url` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `help_center_links` (`id`, `title`, `subtitle`, `icon`, `url`, `created_at`, `updated_at`) VALUES
(null, 'Account', 'Manage your account', 'las la-user-alt', '#', '2025-05-10 05:57:59', '2025-05-10 05:57:59'),
(null, 'Track Order', 'Track Your Shipping', 'las la-route', '#', '2025-05-10 05:57:59', '2025-05-10 05:57:59'),
(null, 'Password Reset', 'Reset Your Password', 'las la-lock', '#', '2025-05-10 05:57:59', '2025-05-10 05:57:59'),
(null, 'Orders', 'Check Your Order History', 'las la-clipboard-list', '#', '2025-05-10 05:57:59', '2025-05-10 05:57:59'),
(null, 'Affiliate', 'Be an affiliate partner', 'las la-handshake', '#', '2025-05-10 05:57:59', '2025-05-10 05:57:59');

ALTER TABLE `help_centers`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `help_center_categories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `help_centers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `help_center_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `help_center_links`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `help_center_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

CREATE TABLE `ads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` varchar(191) DEFAULT NULL,
  `seller_id` int(11) NOT NULL,
  `type` enum('CPM','CPC') NOT NULL,
  `bid_amount` decimal(10,2) NOT NULL,
  `total_spent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `banner_size` enum('970x250','320x580') DEFAULT NULL,
  `banner` varchar(191) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ad_product` (
  `ad_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ad_category` (
  `ad_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--================================================
-- add new column to order table ad_id  product_id
--
ALTER TABLE order_details
ADD COLUMN ad_id INT(11) NULL DEFAULT NULL
AFTER product_id;

ALTER TABLE ads
ADD COLUMN total_clicks INT(11) NOT NULL DEFAULT 0 AFTER bid_amount,
ADD COLUMN total_impressions INT(11) NOT NULL DEFAULT 0 AFTER total_clicks;

ALTER TABLE `faqs` CHANGE `status` `status` TINYINT(1) NOT NULL DEFAULT '0';

ALTER TABLE `contacts` ADD `topic` VARCHAR(191) NULL DEFAULT NULL AFTER `phone`;

COMMIT;
