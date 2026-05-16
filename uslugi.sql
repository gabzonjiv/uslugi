CREATE DATABASE IF NOT EXISTS `uslugi` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `uslugi`;

DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `login`      VARCHAR(50) NOT NULL,
  `password`   VARCHAR(250) NOT NULL,
  `full_name`  VARCHAR(100) NOT NULL,
  `phone`      VARCHAR(20) NOT NULL,
  `email`      VARCHAR(250) NOT NULL,
  `role`       ENUM('user','admin') DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQUE` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `orders` (
  `id`           INT(11) NOT NULL AUTO_INCREMENT,
  `user_id`      INT(11) NOT NULL,
  `service_name` VARCHAR(300) NOT NULL,
  `service_date` DATE NOT NULL,
  `pay_method`   ENUM('online','terminal') NOT NULL,
  `status`       ENUM('new','in_progress','completed') NOT NULL DEFAULT 'new',
  `created_at`   TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  `updated_at`   TIMESTAMP NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Админ: логин admin, пароль City2026 (md5)
INSERT INTO `users` (`login`, `password`, `full_name`, `phone`, `email`, `role`) VALUES
('admin', MD5('City2026'), 'Администратор', '89999999999', 'admin@uslugi.ru', 'admin');
