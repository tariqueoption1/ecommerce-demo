-- Store chatbot + live chat (replaces the tawk.to widget)
-- Import once:  mysql -u root -p ecommerce < chatbot.sql

CREATE TABLE IF NOT EXISTS `chat_settings` (
  `name`  varchar(64) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chat_faqs` (
  `id`         int NOT NULL AUTO_INCREMENT,
  `question`   varchar(255) NOT NULL,
  `keywords`   varchar(500) NOT NULL DEFAULT '',
  `answer`     text NOT NULL,
  `sort_order` int NOT NULL DEFAULT 0,
  `is_active`  tinyint(1) NOT NULL DEFAULT 1,
  `hits`       int NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chat_conversations` (
  `id`              int NOT NULL AUTO_INCREMENT,
  `token`           char(48) NOT NULL,
  `user_id`         int DEFAULT NULL,
  `visitor_name`    varchar(120) NOT NULL DEFAULT '',
  `visitor_email`   varchar(190) NOT NULL DEFAULT '',
  `status`          varchar(10) NOT NULL DEFAULT 'open',   -- open | closed
  `mode`            varchar(10) NOT NULL DEFAULT 'bot',    -- bot | human
  `needs_human`     tinyint(1) NOT NULL DEFAULT 0,
  `admin_unread`    int NOT NULL DEFAULT 0,
  `visitor_unread`  int NOT NULL DEFAULT 0,
  `page_url`        varchar(255) NOT NULL DEFAULT '',
  `ip_address`      varchar(45) NOT NULL DEFAULT '',
  `last_message`    varchar(255) NOT NULL DEFAULT '',
  `last_message_at` datetime NOT NULL,
  `created_at`      datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `last_message_at` (`last_message_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id`              int NOT NULL AUTO_INCREMENT,
  `conversation_id` int NOT NULL,
  `sender`          varchar(10) NOT NULL,                  -- visitor | bot | admin
  `body`            text NOT NULL,
  `meta`            text NULL,                             -- JSON: product cards, contact form, ...
  `created_at`      datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `conversation` (`conversation_id`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Starter answers (edit them in Admin > Chatbot)
INSERT INTO `chat_faqs` (`question`, `keywords`, `answer`, `sort_order`, `is_active`, `hits`, `created_at`, `updated_at`)
SELECT * FROM (
  SELECT 'Track my order' AS q, 'track, tracking, order status, where is my order, my order, order id' AS k,
         'Please send me your order ID (it starts with "OM", you can find it in your order confirmation email) and I will check its status for you.' AS a,
         1 AS s, 1 AS act, 0 AS h, NOW() AS c, NOW() AS u
  UNION ALL SELECT 'Delivery charges', 'delivery, shipping, deliver, courier, shipping charge, delivery charge, delivery fee',
         'We charge a flat shipping fee of Rs 100 per order, added at checkout.', 2, 1, 0, NOW(), NOW()
  UNION ALL SELECT 'Payment options', 'payment, pay, cod, cash on delivery, bank transfer, cheque, upi, card, emi',
         'You can pay by Cash on Delivery, Direct Bank Transfer or Cheque. Choose your option at checkout.', 3, 1, 0, NOW(), NOW()
  UNION ALL SELECT 'Store address & phone', 'address, location, shop, store, visit, phone, call, contact, number, whatsapp',
         'You can visit us at Shop No-17, Bartand, Dhanbad, Jharkhand (India) or call +91 7979773914.', 4, 1, 0, NOW(), NOW()
  UNION ALL SELECT 'Create an account', 'account, sign up, signup, register, login, log in, sign in, password',
         'You can create an account or sign in from the "Sign in" link at the top of the page. With an account you can save a wishlist and check out faster.', 5, 1, 0, NOW(), NOW()
) seed
WHERE NOT EXISTS (SELECT 1 FROM `chat_faqs`);
