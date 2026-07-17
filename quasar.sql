-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июл 17 2026 г., 21:56
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `quasar`
--

-- --------------------------------------------------------

--
-- Структура таблицы `access_rights`
--

CREATE TABLE `access_rights` (
  `ID_Access_rights` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `access_rights`
--

INSERT INTO `access_rights` (`ID_Access_rights`, `Name`) VALUES
(1, 'Administrator'),
(2, 'User');

-- --------------------------------------------------------

--
-- Структура таблицы `coursecards`
--

CREATE TABLE `coursecards` (
  `ID` int(11) NOT NULL,
  `Language` varchar(100) NOT NULL,
  `Level` varchar(30) NOT NULL,
  `Description` text NOT NULL,
  `Course1Name` varchar(150) NOT NULL,
  `Course1Duration` varchar(100) NOT NULL,
  `Course1Type` varchar(100) NOT NULL,
  `Course1Price` decimal(8,2) NOT NULL,
  `Course2Name` varchar(150) NOT NULL,
  `Course2Duration` varchar(100) NOT NULL,
  `Course2Type` varchar(100) NOT NULL,
  `Course2Price` decimal(8,2) NOT NULL,
  `Image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `coursecards`
--

INSERT INTO `coursecards` (`ID`, `Language`, `Level`, `Description`, `Course1Name`, `Course1Duration`, `Course1Type`, `Course1Price`, `Course2Name`, `Course2Duration`, `Course2Type`, `Course2Price`, `Image`) VALUES
(12, 'German', 'A2-C2', 'A precise and powerful language: learn grammar, build vocabulary step by step, speak with confidence.', 'Deutsch Start', '8 weeks', 'perfect start', 69.00, 'Deutsch Pro', '10 weeks', 'advanced course', 89.00, '1784068960_german-course.jpg'),
(13, 'French', 'A1-C1', 'An one of elegant and cultured language - learn it now: grammar, vocabulary, and conversation.', 'Français Débutant', '10 weeks', 'from start', 69.00, 'Français Conversation', '14 weeks', 'conversational french', 99.00, '1784069106_french-course.jpg'),
(16, 'Russian', 'A1-C1', 'You\'ll easily reach the highest level of grammar - real, conversational - even if you\'re starting from scratch.', 'Русский Начальный', '16 weeks', 'for start', 99.00, 'Русский Продвинутый', '22 weeks', 'for experts', 119.00, '1784069510_1782561095_russian-language-3098137964.png'),
(18, 'English', 'A1-C1', 'From scratch to the highest standard: grammar, spoken English and general vocabulary.', 'English Starter', '8 weeks', 'perfect for beggin', 49.00, 'English Expert', '10 weeks', 'native speaker', 69.00, '1784069745_english-course.jpg'),
(23, 'Japanese', 'A2-C2', 'Beatiful, soft language, that you can learn easily - real dialogue experience, grammar, vocabulary.', '日本語入門', '10 weeks', 'basic period', 79.00, '日本語会話', '14 weeks', 'expert level learning', 99.00, '1784125530_japanese-course.jpg'),
(24, 'Chinese', 'A3-C1', 'One of the most hard language nowadays, but with our materials you will able learn just in months.', '中文基础课程', '12 weeks', 'just for start', 99.00, '中文会话课程', '16 weeks', 'native owner', 119.00, '1784125606_chinese-course2.jpg'),
(25, 'Spanish', 'A1-C1', 'One of the most popular: grammar, useful vocabulary, and conversation that helps you progress quickly.', 'Español Básico', '8 weeks', 'easy for begin', 69.00, 'Español Conversación', '10 weeks', 'advanced level', 89.00, '1784125759_spanish-course.jpg'),
(26, 'Portuguese', 'A1-C1', 'A melodious language that’s easy to learn – grammar and real-life communication experience are all you need.', 'Português Iniciante', '10 weeks', 'basic aspects', 69.00, 'Português Conversação', '14 weeks', 'portuguese native', 89.00, '1784126051_portuguese-course.jpg'),
(27, 'Korean', 'B1-C1', 'Learn Korean from scratch: simple grammar, everyday vocabulary, and dialogues practice.', '한국어 기초', '10 weeks', 'basic language course', 79.00, '한국어 회화', '14 weeks', 'high level', 99.00, '1784133596_korean-course.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `enrollments`
--

CREATE TABLE `enrollments` (
  `ID_Enrollment` int(11) NOT NULL,
  `ID_Users` int(11) NOT NULL,
  `ID_Course` int(11) NOT NULL,
  `Enrollment_date` date DEFAULT NULL,
  `Status` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `enrollments`
--

INSERT INTO `enrollments` (`ID_Enrollment`, `ID_Users`, `ID_Course`, `Enrollment_date`, `Status`) VALUES
(1, 2, 12, '2026-06-20', 'Confirmed'),
(2, 2, 13, '2026-06-22', 'Completed'),
(3, 3, 16, '2026-06-23', 'Pending'),
(4, 3, 18, '2026-06-24', 'Confirmed'),
(5, 4, 23, '2026-06-25', 'Pending'),
(6, 4, 24, '2026-06-26', 'Confirmed');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `ID_Users` int(11) NOT NULL,
  `ID_Access_rights` int(11) NOT NULL,
  `Full_name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`ID_Users`, `ID_Access_rights`, `Full_name`, `Email`, `Phone`, `Password`) VALUES
(1, 1, 'Administrator', 'admin@quasar.com', '+749500000000', 'admin123'),
(2, 2, 'Volkov Andrei', 'volkov@mail.com', '+7495111111111', '123456'),
(3, 2, 'Igor Zelenov', 'igor@mail.com', '+749522222222', 'password'),
(4, 2, 'Vlad Savelievew', 'vlad@mail.com', '+749533333333', 'qwerty'),
(11, 2, '1231321', '1321231@fafaf', '+749533333333', '$2y$10$sQy4cUGC7Ij3nsJL6qo1gO.gHWBJBhywSz7Cf8TFXSM7fjdHf0Ho.');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`ID_Access_rights`);

--
-- Индексы таблицы `coursecards`
--
ALTER TABLE `coursecards`
  ADD PRIMARY KEY (`ID`);

--
-- Индексы таблицы `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`ID_Enrollment`),
  ADD KEY `fk_enrollments_users` (`ID_Users`),
  ADD KEY `fk_enrollments_course` (`ID_Course`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID_Users`),
  ADD KEY `fk_users_access` (`ID_Access_rights`);

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enrollments_course` FOREIGN KEY (`ID_Course`) REFERENCES `coursecards` (`ID`),
  ADD CONSTRAINT `fk_enrollments_users` FOREIGN KEY (`ID_Users`) REFERENCES `users` (`ID_Users`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_access` FOREIGN KEY (`ID_Access_rights`) REFERENCES `access_rights` (`ID_Access_rights`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
