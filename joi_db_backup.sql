-- --------------------------------------------------------
-- Хост:                         127.0.0.1
-- Версия сервера:               9.4.0 - MySQL Community Server - GPL
-- Операционная система:         Win64
-- HeidiSQL Версия:              12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Дамп структуры для таблица joy_db.appointments
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `guest_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','assigned') COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `appointment_time` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.appointments: ~4 rows (приблизительно)
INSERT INTO `appointments` (`id`, `user_id`, `guest_name`, `guest_phone`, `topic`, `age`, `request_text`, `contact_method`, `status`, `appointment_time`, `created_at`) VALUES
	(1, 2, 'света запольская', '+375 (29) 923-46-32', 'Тревожность', '18-25', 'пфкпфупк', 'telegram', 'assigned', '2026-02-04 15:14:00', '2026-02-27 12:05:57'),
	(2, 2, 'Svetta Zap', '+375 (29) 923-46-32', 'Тревожность', '18-25', 'авпвыпм', 'telegram', 'new', NULL, '2026-03-02 14:59:12'),
	(3, 4, 'Svetta Zap', '+375 (29) 923-46-32', 'Тревожность', '18-25', 'авыапп', 'telegram', 'assigned', '2026-03-12 20:11:00', '2026-03-02 15:09:30'),
	(4, 5, 'Света Запольская', '+375 (29) 923-46-32', 'Тревожность', '18-25', 'фукаука', 'telegram', 'assigned', '2026-02-27 18:42:00', '2026-03-03 13:37:01');

-- Дамп структуры для таблица joy_db.comments
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `article_id` int NOT NULL,
  `user_id` int NOT NULL,
  `parent_id` int DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `article_id` (`article_id`),
  KEY `user_id` (`user_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.comments: ~0 rows (приблизительно)
INSERT INTO `comments` (`id`, `article_id`, `user_id`, `parent_id`, `text`, `created_at`) VALUES
	(1, 1, 4, NULL, 'вавпава', '2026-03-02 14:49:01');

-- Дамп структуры для таблица joy_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total_price` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.orders: ~1 rows (приблизительно)
INSERT INTO `orders` (`id`, `user_id`, `total_price`, `created_at`) VALUES
	(1, 4, 10990, '2026-03-02 14:46:33'),
	(2, 5, 5001, '2026-03-03 13:38:00');

-- Дамп структуры для таблица joy_db.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.order_items: ~5 rows (приблизительно)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_title`, `price`) VALUES
	(1, 1, 6, 'Курс "Женская Энергия"', 8500),
	(2, 1, 1, 'Медитация "Денежный Поток"', 1500),
	(3, 1, 4, 'Медитация "Здоровое Сердце"', 990),
	(4, 2, 10, 'Пакет "Перерождение"', 4501),
	(5, 2, 9, 'Медитация "Утренняя Настройка"', 500);

-- Дамп структуры для таблица joy_db.posts
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_desc` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'img/Frame.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.posts: ~4 rows (приблизительно)
INSERT INTO `posts` (`id`, `title`, `short_desc`, `content`, `image`, `created_at`) VALUES
	(1, 'Как найти внутреннюю опору', 'Практические советы по поиску себя в трудные времена и восстановлению жизненной энергии.', '<p>Внутренняя опора — это то, что позволяет нам оставаться устойчивыми, когда внешний мир штормит. В этой статье мы разберем основные шаги по обретению баланса.</p><p>Каждый человек обладает уникальным набором талантов, но часто они скрыты под слоем страхов, навязанных установок и прошлого негативного опыта. Мой метод работы направлен на то, чтобы помочь вам раскрыть свой потенциал, разжечь искру внутри и решить все вопросы в сфере карьеры, личной жизни и финансов.</p><p>Жизнь – это непрерывное исследование, развитие и радость. Правило двух "Р" - развитие и радость - уже сделало сотни людей осознаннее и счастливее.</p>', 'img/publication1.png', '2026-02-27 11:44:17'),
	(2, 'Почему медитации работают?', 'Научный и духовный взгляд на практику расслабления и работу с подсознанием.', '<p>Многие думают, что медитация — это просто сидение с закрытыми глазами. На самом деле, в этот момент наш мозг меняет частоту волн, переходя в альфа- или тета-состояние.</p><p>Это позволяет снять напряжение с нервной системы, снизить уровень кортизола (гормона стресса) и услышать свои истинные желания. В этом состоянии мозг замедляется, а подсознание бодрствует и выдает истинные ответы, прежние и наилучшие решения для вашей ситуации.</p><p>Вы не успеваете что-то обдумать или придумать и начинаете находить ответы, соответствующие вашей истинной сути.</p>', 'img/publication2.png', '2026-02-27 11:44:17'),
	(3, 'Встречаемся здесь и сейчас', 'Очные сессии и глубинная проработка ваших запросов в комфортной атмосфере.', '<p>Все очные сессии проходят в центре Москвы, в стильном и уютном офисе в 5 минутах от м. Полянка. Во дворе есть удобная парковка. Мы создали идеальную атмосферу для того, чтобы вам было максимально комфортно.</p><p>На моих сессиях мы решаем проблему раз и навсегда за счет глубинной работы над проблемой, исцеления психотравм, поиска ваших точек опоры и внутренних ресурсов. Я объясняю, что вам нужно делать, чтобы разрешить вашу ситуацию быстро и так, как нужно вашему внутреннему я.</p><p>После сессии вы находите решение вашей ситуации, приходите к пониманию настоящего себя.</p>', 'img/publication3.png', '2026-02-27 11:44:17'),
	(4, 'Публикация', 'уекекув', 'нукнкн', '', '2026-03-02 14:49:49');

-- Дамп структуры для таблица joy_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'img/Frame.png',
  `category` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.products: ~10 rows (приблизительно)
INSERT INTO `products` (`id`, `title`, `price`, `description`, `image`, `category`, `created_at`) VALUES
	(1, 'Медитация "Денежный Поток"', 1500, 'Раскрытие финансового потенциала и снятие блоков.', 'img/денежный поток.png', 'meditation', '2026-02-27 11:44:17'),
	(2, 'Медитация "Исполнение Желаний"', 1500, 'Техника материализации мыслей и целей.', 'img/желания.png', 'meditation', '2026-02-27 11:44:17'),
	(3, 'Курс "Сила Рода"', 12000, 'Глубинная проработка родовых сценариев. 4 недели.', 'img/сила рода.png', 'course', '2026-02-27 11:44:17'),
	(4, 'Медитация "Здоровое Сердце"', 990, 'Исцеление обид и открытие сердечной чакры.', 'img/активация сердца.png', 'meditation', '2026-02-27 11:44:17'),
	(5, 'Личная консультация (Online)', 5000, 'Разбор вашей ситуации по видеосвязи. 60 мин.', 'img/личная консультация.png', 'consultation', '2026-02-27 11:44:17'),
	(6, 'Курс "Женская Энергия"', 8500, 'Возвращение к своей природе и ресурсному состоянию.', 'img/женская энергия.png', 'course', '2026-02-27 11:44:17'),
	(7, 'Медитация "Антистресс"', 700, 'Быстрое снятие напряжения после рабочего дня.', 'img/антистресс.png', 'meditation', '2026-02-27 11:44:17'),
	(8, 'Доступ в Закрытый Клуб (1 мес)', 3000, 'Еженедельные эфиры, разборы и окружение.', 'img/club.png', 'club', '2026-02-27 11:44:17'),
	(9, 'Медитация "Утренняя Настройка"', 500, 'Заряд бодрости и позитива на весь день.', 'img/утренняя настройка.png', 'meditation', '2026-02-27 11:44:17'),
	(10, 'Пакет "Перерождение"', 4501, 'Комплекс из 5 медитаций и чек-листов.', 'img/перерождение.png', 'course', '2026-02-27 11:44:17');

-- Дамп структуры для таблица joy_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `surname` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patronymic` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('client','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'client',
  `dob` date DEFAULT NULL,
  `place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hobby` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы joy_db.users: ~3 rows (приблизительно)
INSERT INTO `users` (`id`, `surname`, `name`, `patronymic`, `email`, `password`, `role`, `dob`, `place`, `hobby`, `created_at`) VALUES
	(2, NULL, 'Admin', NULL, 'admin@joy.com', '$2y$10$KRTUXzwjFRIE3B1QaKHjGOuIOH/f50lS0VAwzDfDw3i3XNx8fw/YS', 'admin', NULL, NULL, NULL, '2026-02-27 12:01:45'),
	(4, 'Zapolskaya', 'Svetta', 'Sergeevna', 'svettazap@gmail.com', '$2y$10$UdlQvzK4Ul9DRt8DRro9P.Jl/eUaoizMc2qTMd8Jue.M/OHx.6c4C', 'client', '2026-03-06', 'берёзовка', 'спать', '2026-03-02 14:45:40'),
	(5, 'Запольская', 'Света', 'Сергеевна', 'zapolskaasveta66@gmail.com', '$2y$10$q5WIR119KLtTYjeXXkczneZk/mNsvn7h956kB4G2j9DgZkGdp3GgC', 'client', '2026-03-05', 'Место', 'купукеп', '2026-03-03 13:35:30');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
