DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `user_id` INT AUTO_INCREMENT,
  `user_name` VARCHAR(255) NOT NULL,
  `user_email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY(`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`user_name`, `user_email`, `password`) VALUES
  ('Toto',  'toto@toto.com',   '123456'),
  ('Tata',  'tata@tata.com',   '123456'),
  ('Titi',  'titi@titi.com',   '123456');
