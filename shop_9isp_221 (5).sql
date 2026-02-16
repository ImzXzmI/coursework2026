-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 16 2026 г., 12:53
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `shop_9isp_221`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `amount` int NOT NULL DEFAULT '0',
  `total` decimal(10,0) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `amount`, `total`) VALUES
(1, 1, 26, '2900'),
(2, 3, 9, '37800'),
(3, 5, 1, '3000'),
(4, 6, 10, '36000'),
(5, 8, 5, '23300'),
(6, 9, 2, '7000'),
(7, 15, 2, '9100'),
(8, 16, 1, '4000'),
(9, 17, 2, '9100'),
(14, 18, 2, '9100'),
(18, 19, 0, '0');

-- --------------------------------------------------------

--
-- Структура таблицы `cart_item`
--

CREATE TABLE `cart_item` (
  `id` int UNSIGNED NOT NULL,
  `cart_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL DEFAULT '0',
  `price` decimal(10,0) NOT NULL DEFAULT '0',
  `total` decimal(10,0) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `cart_item`
--

INSERT INTO `cart_item` (`id`, `cart_id`, `product_id`, `amount`, `price`, `total`) VALUES
(36, 2, 17, 1, '3500', '3500'),
(37, 2, 18, 1, '3000', '3000'),
(38, 2, 19, 1, '4000', '4000'),
(39, 2, 16, 2, '5600', '11200'),
(40, 5, 16, 3, '5600', '16800'),
(41, 5, 17, 1, '3500', '3500'),
(42, 5, 18, 1, '3000', '3000'),
(43, 6, 18, 1, '3000', '3000'),
(44, 6, 19, 1, '4000', '4000'),
(48, 7, 16, 1, '5600', '5600'),
(49, 7, 17, 1, '3500', '3500'),
(52, 8, 19, 1, '4000', '4000'),
(54, 9, 17, 1, '3500', '3500'),
(86, 14, 16, 1, '5600', '5600'),
(87, 14, 17, 1, '3500', '3500');

-- --------------------------------------------------------

--
-- Структура таблицы `category`
--

CREATE TABLE `category` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `category`
--

INSERT INTO `category` (`id`, `title`) VALUES
(1, 'Продукты'),
(5, 'Украшения моноплетения'),
(6, 'Коллекция по сериалам'),
(7, 'Коллекция название потом придумаю');

-- --------------------------------------------------------

--
-- Структура таблицы `favourite`
--

CREATE TABLE `favourite` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `status` tinyint UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `favourite`
--

INSERT INTO `favourite` (`id`, `user_id`, `product_id`, `status`) VALUES
(8, 3, 17, 1),
(9, 3, 18, 1),
(10, 3, 19, 1),
(11, 3, 16, 0),
(12, 8, 19, 1),
(13, 9, 19, 1),
(14, 10, 17, 1),
(15, 12, 17, 1),
(16, 12, 16, 1),
(17, 15, 16, 1),
(18, 23, 18, 1),
(19, 23, 22, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `order`
--

CREATE TABLE `order` (
  `id` int UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL DEFAULT '0',
  `total` decimal(10,0) NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_id` int UNSIGNED NOT NULL,
  `pay_type_id` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order`
--

INSERT INTO `order` (`id`, `amount`, `total`, `user_id`, `created_at`, `status_id`, `pay_type_id`) VALUES
(17, 1, '5600', 15, '2026-02-07 14:14:14', 4, 1),
(18, 2, '8600', 18, '2026-02-09 11:47:17', 1, 2),
(19, 2, '8600', 18, '2026-02-09 11:57:28', 1, 1),
(20, 2, '8600', 18, '2026-02-09 12:01:26', 1, 1),
(21, 3, '12100', 18, '2026-02-10 09:07:22', 1, 1),
(22, 4, '16100', 18, '2026-02-10 10:03:47', 1, 2),
(23, 1, '3500', 18, '2026-02-10 10:05:23', 1, 1),
(25, 2, '9100', 19, '2026-02-13 22:54:25', 1, 1),
(26, 3, '12000', 19, '2026-02-13 23:22:27', 1, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `order_item`
--

CREATE TABLE `order_item` (
  `id` int UNSIGNED NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL DEFAULT '0',
  `price` decimal(10,0) NOT NULL DEFAULT '0',
  `total` decimal(10,0) UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_item`
--

INSERT INTO `order_item` (`id`, `order_id`, `product_id`, `amount`, `price`, `total`) VALUES
(28, 17, 16, 1, '5600', '5600'),
(29, 18, 16, 1, '5600', '5600'),
(30, 18, 18, 1, '3000', '3000'),
(31, 19, 16, 1, '5600', '5600'),
(32, 19, 18, 1, '3000', '3000'),
(33, 20, 16, 1, '5600', '5600'),
(34, 20, 18, 1, '3000', '3000'),
(35, 21, 16, 1, '5600', '5600'),
(36, 21, 17, 1, '3500', '3500'),
(37, 21, 18, 1, '3000', '3000'),
(38, 22, 16, 1, '5600', '5600'),
(39, 22, 17, 1, '3500', '3500'),
(40, 22, 18, 1, '3000', '3000'),
(41, 22, 19, 1, '4000', '4000'),
(42, 23, 17, 1, '3500', '3500'),
(44, 25, 16, 1, '5600', '5600'),
(45, 25, 17, 1, '3500', '3500'),
(46, 26, 16, 1, '5600', '5600'),
(47, 26, 17, 1, '3500', '3500'),
(48, 26, 21, 1, '2900', '2900');

-- --------------------------------------------------------

--
-- Структура таблицы `pay_type`
--

CREATE TABLE `pay_type` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `pay_type`
--

INSERT INTO `pay_type` (`id`, `title`) VALUES
(1, 'Qr-code'),
(2, 'Банковская карта');

-- --------------------------------------------------------

--
-- Структура таблицы `product`
--

CREATE TABLE `product` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `amount` int NOT NULL DEFAULT '0',
  `price` decimal(10,0) NOT NULL DEFAULT '0',
  `category_id` int UNSIGNED NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `like` int UNSIGNED NOT NULL DEFAULT '0',
  `dislike` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product`
--

INSERT INTO `product` (`id`, `title`, `amount`, `price`, `category_id`, `description`, `like`, `dislike`) VALUES
(16, 'Колье \"Русалочья погибель\"', 5, '5600', 7, 'Материал: нержавеющая сталь, лазурит', 0, 0),
(17, 'Колья \"Змея\"', 1, '3500', 7, 'Материал: нержавеющая сталь, авантюрин', 9, 2),
(18, 'Колье \"Дворцовое\"', 1, '3000', 7, 'Материал: Нержавеющая сталь', 4, 2),
(19, 'Колье \"Белокаменная\"', 1, '4000', 7, NULL, 1, 1),
(20, 'Чокер \"Первая любовь\"', 1, '1800', 7, NULL, 0, 0),
(21, 'Любовь одного сатаниста', 2, '2900', 7, '', 0, 0),
(22, 'Выранг', 1, '5500', 6, '', 0, 0),
(23, 'Куроми', 5, '4000', 7, '', 0, 0),
(24, 'Советская Москва', 3, '3500', 7, '', 0, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `product_image`
--

CREATE TABLE `product_image` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product_image`
--

INSERT INTO `product_image` (`id`, `product_id`, `photo`) VALUES
(11, 16, '2_1767725554_FdnI_WnMwCLIlZnmD8APdAcOIcnzdLfL.jpg'),
(12, 17, '2_1767723175_stP6W051b70ZqhLVDS3rsuqlUYUZLUq6.jpg'),
(13, 18, '2_1767725651_OUznMX2K335xrM2Exonse1zg_cG8I0kF.jpg'),
(14, 19, '2_1767725790_m-cVqpvYDKluI0L2tMHGkOq1lxcg9MRM.jpg'),
(15, 20, '2_1767725857_fOeF_tq37VhAKSeSOI_CPrmVghToEOh2.jpg'),
(16, 21, '2_1771005423_1vhFtDXicbf4WfoguEZrK39HHNahuYXK.jpg'),
(17, 22, '2_1771005448_HLYI0GSZUwDmcZ-J-J0o0yPrA4T-rtVS.jpg'),
(18, 23, '2_1771005478_ldJHGRz_DpEZ2nLnzjEjXUbZ3K5Vbpc8.jpg'),
(19, 24, '2_1771005510_BMADP0JuwGVY6LixORyjWfvl1D0CY5-6.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `status`
--

CREATE TABLE `status` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alias` varchar(255) CHARACTER SET armscii8 COLLATE armscii8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `status`
--

INSERT INTO `status` (`id`, `title`, `alias`) VALUES
(1, 'Новый', 'new'),
(2, 'Удаленный', 'delete'),
(3, 'Завершен', 'final'),
(4, 'В работе', 'in-working');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int UNSIGNED NOT NULL,
  `login` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `auth_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `login`, `password`, `name`, `email`, `auth_key`, `role`) VALUES
(1, 'q', '$2y$13$fS7XPX.mtRlXycP73PFxEe7EMtibjkTlDxcypGCO50oX1oHvdrrR2', 'й', 'q@q.q', 'HEWh3VhCBTHSsw6c0c1nmHk6yqtSvig2', 0),
(2, 'admin', '$2y$13$8e828x1DOl6.CaDGBxS7jOH2JZzg6gue3dpwdvOI1TEwEAOCCnsVS', 'admin', 'admin@admin', 'iim8rmcIYXWj7NDYFTpTSakcqyiKZnjM', 1),
(3, 'marina', '$2y$13$06rS6gE9uaCvpbhnEkBjw.86VV0pKvzYnJo1kBv5Ee2DU86Fxl1WO', 'Марина Иванова Дмитриевна', 'marina@inbox.ru', 'nnOEEWch0vnNvzGLiQ_R-hZzOO-DnwZd', 0),
(4, 'marina', '$2y$13$dpjtAX3abFhtoZUZplOue.nxyGXIm.tYvjIaKjXtsI7aRv.S8ffDO', 'Марина Дмитриевна Иванова', 'marfakrasa@inbox.ru', 'bOaOAZRrPgFNcpJIVowN8FQgV11EPzpD', 0),
(5, 'MarinaIvanova', '$2y$13$CDFiq9xvQD4akxNAFsH4M.HD06.zQQf1ZDDE3Sy4x1GHspzpAg/ru', 'Marina Ivanova', 'marfakrasa@inbox.ru', '2wNYt-I_16aoJv0UiC3wO0gjsOMekLl8', 0),
(6, 'MAR', '$2y$13$/cBU5KJPz8JOe3h.0lOwuOfeUfsrnFV9SxDlZ4HPctf0ZMOcjZeyi', 'marina', 'marfakrasa@inbox.ru', 'hrZViHSWkkRnbWs1aTWkogiJxTV_UW6e', 0),
(7, 'Marina666', '$2y$13$XYY84xCVa9Eq2zC37kAG2.p.OY/5IHbHnu.bZnind9XEht7MPiPCy', 'Marina666', 'marfakrasa@inbox.ru', 'Aai2fOkyiIFEkQcoHoW8ytnZADiRr6hO', 0),
(8, 'marina21', '$2y$13$6p6kBK6Jp80zJO6aW3r4CesKrrUh7wpNaLal00Wtp24Gq6sU.ClIS', 'marina21', 'marfakrasa@inbox.ru', 'ILxjT5Tsc3NzoO9REImHP17pZ1hHVbCa', 0),
(9, 'marina555', '$2y$13$HvDbwgq/NoxC/BFdDoDaLu9CNkViHex2Di2RJ.aaTf4ByUjxCg1E.', 'marina555', 'marina555', 'eerQdP-0OSnI_FEV8Q1Et_dOVnM4SG1a', 0),
(10, 'marina548', '$2y$13$b/5MsxCSFYjkFlkDATbwyuspt26W6/5oC8mY/bW6T0kpmA8sWVLEK', 'marina548', 'marfakrasa@inbox.ru', 'u1OhbUCLl02BfAiWu1oY8AJPO_GorQsy', 0),
(11, 'marina0603', '$2y$13$ECOSTVTKjxzFfkoPJK1O8.WTmgDZZxZLxgOEAPQqzKQkXYmXIhC.m', 'marina0603', 'marfakrasa@inbox.ru', 'D8MJ03s-kDMbAzJC2pwKM3hC2ynrgptW', 0),
(12, 'marina878', '$2y$13$WqQRU35P3WCKXT5ovvzLWuJcVkS3h/twOvps0k/hyEOSjrVil/c1a', 'marina878', 'marfakrasa@inbox.ru', 'okqeUNVmgDv3OluCwg06SpgzHRC6QuxJ', 0),
(13, 'PROVERKA', '$2y$13$3A4X5crS86PCamscmbZv2eHYs52PeuObkPDEG29PHK7o6dNJz3DSO', 'PROVERKA', 'PROVERKA', 'pz2tmXENv1TvWbYbkaNW1XujicdL4RQ_', 0),
(14, 'PROVERKA', '$2y$13$PzxkuJt8bYCvnRVjgUWHtufQXclog3h06NiALkfzAhXsK7m4Rr0Wy', 'PROVERKA', 'PROVERKA', 'LS9Z_ZmovpoB-v8fWnfkCDa-G3x4BNOv', 0),
(15, 'PROVERKA', '$2y$13$8hFYUzHv2lQyDn0ZTX2ndu32LwtVJQPAQZ0gnIVItGA9lBF74iWrS', 'PROVERKA', 'PROVERKA', 'dxjPbThn9o6-ye60i9RfKi6tGb6YuXP9', 0),
(16, 'marina878768798', '$2y$13$Y2QdlCrCmcJR0RClG43rwuoDc1APjsPSEWYdbJZHnHW25x/Ra/DhG', 'marina878768798', 'marfakrasa@inbox.ru', 'vbqeAQgXJi2bO63L99HjaZKD6f8_Hz5T', 0),
(17, 'marina19', '$2y$13$jRinlnfDPPOP594eC6zlOOpEbtVo8MViwAibghdmri1sXgGU4RcK.', 'marina19', 'marfakrasa@inbox.ru', 'BVwt6v8TA1qDbQ5pX0RJ4dW0OT8pL-yq', 0),
(18, 'marina23123', '$2y$13$sUQsoPfrpzhBQ0OHL7vZ4.2j3oHNQF21Xt5WZP7oK7VbdAlNLDLZu', 'marina23123', 'marina23123', 'YGqn7vNE03tfwtfDw8EQWFekUYTzrKOx', 0),
(19, 'marina897987', '$2y$13$X/DuaxtODLRXLg259Gq3S.NMer3If3HjK38EyXY6LG2CGeU1RKfvS', 'marina897987', 'marina897987', 'D4Da_vXcnXyP4jcWPAuBac77ujCokj_S', 0),
(20, 'marina897987241', '$2y$13$juuX7etM6JWkVfKGnSGeSeMdSd4sI2b7UmX/t/GMKTdH7MLmqR5p.', 'marina897987241', 'marfakrasa@inbox.ru', 'IRboXdF0CIGQrPYzTknFkTc7rTpLPYg5', 0),
(21, 'marina89798724199', '$2y$13$U609KdH0RzKThdY7b3cGY.96wu9DeQpHn6g2t4hQYqjstFVnlOmb.', 'marina8979878', 'marishkaspb2019@gmail.com', 'vHfAlLSUcN1g4p8-2VMmoSf0HBGeHw5S', 0),
(22, 'marina19', '$2y$13$tgIYtoKadMbZXw.x4zKAquFaWIZxrGbhTzSP1Ig40vtCdVr0neNYC', 'Марина Иванова Дмитриевна', 'marfakrasa@inbox.ru', 'mQgZut9gIQw8U4QOdt3nWcLCD9R0GHz_', 0),
(23, 'marina1987', '$2y$13$FciLd8Z/CkJyeMXBcIZ1R.T8Th/4be.berQ21MRrKntepJojf/7/.', 'Марина Иванова Дмитриевна', 'marfakrasa@inbox.ru', 'EyAQWLweE607xqrnZG8UZDFloa3aMCFK', 0),
(24, 'marina19244', '$2y$13$NscFWEGidEaxfWqLmXMAEe.lZQh6sq5BDP8Qs4zmOF8WNFDQUNxXy', 'Иванова', 'marfakrasa@inbox.ru', '5KtnwVbyNfP6-q07E1cqF6f0GKz_nYg1', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `user_product`
--

CREATE TABLE `user_product` (
  `user_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Структура таблицы `user_reaction`
--

CREATE TABLE `user_reaction` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `status` tinyint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `favourite`
--
ALTER TABLE `favourite`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pay_type_id` (`pay_type_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `pay_type`
--
ALTER TABLE `pay_type`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `product_image`
--
ALTER TABLE `product_image`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user_product`
--
ALTER TABLE `user_product`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `user_reaction`
--
ALTER TABLE `user_reaction`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT для таблицы `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT для таблицы `category`
--
ALTER TABLE `category`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `favourite`
--
ALTER TABLE `favourite`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `order`
--
ALTER TABLE `order`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `order_item`
--
ALTER TABLE `order_item`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT для таблицы `pay_type`
--
ALTER TABLE `pay_type`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `product`
--
ALTER TABLE `product`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `product_image`
--
ALTER TABLE `product_image`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `status`
--
ALTER TABLE `status`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `cart_item`
--
ALTER TABLE `cart_item`
  ADD CONSTRAINT `cart_item_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `cart_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `favourite`
--
ALTER TABLE `favourite`
  ADD CONSTRAINT `favourite_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `favourite_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `order_ibfk_2` FOREIGN KEY (`pay_type_id`) REFERENCES `pay_type` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `order_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `status` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `order_item_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `order_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `product_image`
--
ALTER TABLE `product_image`
  ADD CONSTRAINT `product_image_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `user_product`
--
ALTER TABLE `user_product`
  ADD CONSTRAINT `user_product_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `user_product_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `user_reaction`
--
ALTER TABLE `user_reaction`
  ADD CONSTRAINT `user_reaction_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `user_reaction_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
