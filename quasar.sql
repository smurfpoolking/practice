-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июл 17 2026 г., 19:45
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
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `ID_Category` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`ID_Category`, `Name`) VALUES
(1, 'English'),
(2, 'Spanish'),
(3, 'German'),
(4, 'French'),
(5, 'Korean'),
(6, 'Portuguese'),
(7, 'Chinese'),
(8, 'Japanese');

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
-- Структура таблицы `courses`
--

CREATE TABLE `courses` (
  `ID_Course` int(11) NOT NULL,
  `ID_Language` int(11) NOT NULL,
  `Language` varchar(50) DEFAULT NULL,
  `Level` varchar(10) DEFAULT NULL,
  `CourseType` varchar(100) DEFAULT NULL,
  `Name` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Duration` varchar(50) DEFAULT NULL,
  `Lessons` varchar(100) DEFAULT NULL,
  `Price` decimal(8,2) NOT NULL,
  `Image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `courses`
--

INSERT INTO `courses` (`ID_Course`, `ID_Language`, `Language`, `Level`, `CourseType`, `Name`, `Description`, `Duration`, `Lessons`, `Price`, `Image`) VALUES
(1, 1, NULL, NULL, NULL, 'English Starter', 'Grammar, speaking practice and exam preparation.', '8 weeks', NULL, 49.00, ''),
(2, 1, NULL, NULL, NULL, 'English Speaking', 'Conversation practice and fluency.', '10 weeks', NULL, 69.00, ''),
(3, 2, NULL, NULL, NULL, 'Español Básico', 'Basic vocabulary and dialogues.', '8 weeks', NULL, 69.00, ''),
(4, 2, NULL, NULL, NULL, 'Español Conversación', 'Speaking practice with native expressions.', '10 weeks', NULL, 89.00, ''),
(5, 3, NULL, NULL, NULL, 'Deutsch Start', 'German language basics.', '8 weeks', NULL, 99.00, ''),
(6, 3, NULL, NULL, NULL, 'Deutsch Pro', 'Advanced German course.', '12 weeks', NULL, 119.00, ''),
(7, 4, NULL, NULL, NULL, 'Français Débutant', 'French for beginners.', '8 weeks', NULL, 79.00, ''),
(8, 4, NULL, NULL, NULL, 'Français Conversation', 'Conversational French.', '10 weeks', NULL, 99.00, ''),
(9, 5, NULL, NULL, NULL, '한국어 기초', 'Basic Korean language course.', '14 weeks', NULL, 99.00, ''),
(10, 5, NULL, NULL, NULL, '한국어 회화', 'Conversational Korean.', '16 weeks', NULL, 119.00, ''),
(11, 6, NULL, NULL, NULL, 'Português Iniciante', 'Portuguese for beginners.', '8 weeks', NULL, 79.00, ''),
(12, 6, NULL, NULL, NULL, 'Português Conversação', 'Advanced Portuguese speaking.', '12 weeks', NULL, 99.00, ''),
(13, 7, NULL, NULL, NULL, '中文基础课程', 'Chinese language basics.', '20 weeks', NULL, 99.00, ''),
(14, 7, NULL, NULL, NULL, '中文会话课程', 'Chinese conversation practice.', '26 weeks', NULL, 119.00, ''),
(15, 8, NULL, NULL, NULL, '日本語入門', 'Japanese language introduction.', '18 weeks', NULL, 99.00, ''),
(16, 8, NULL, NULL, NULL, '日本語会話', 'Japanese conversation practice.', '24 weeks', NULL, 119.00, '');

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
(1, 2, 1, '2026-06-20', 'Confirmed'),
(2, 2, 4, '2026-06-22', 'Completed'),
(3, 3, 6, '2026-06-23', 'Pending'),
(4, 3, 9, '2026-06-24', 'Confirmed'),
(5, 4, 12, '2026-06-25', 'Pending'),
(6, 4, 15, '2026-06-26', 'Confirmed');

-- --------------------------------------------------------

--
-- Структура таблицы `languages`
--

CREATE TABLE `languages` (
  `ID_Language` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Level` varchar(20) NOT NULL,
  `Description` text NOT NULL,
  `Image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `vw_courses`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `vw_courses` (
);

-- --------------------------------------------------------

--
-- Структура для представления `vw_courses`
--
DROP TABLE IF EXISTS `vw_courses`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_courses`  AS SELECT `courses`.`Name` AS `Course_Name`, `categories`.`Name` AS `Category`, `courses`.`Duration` AS `Duration`, `courses`.`Price` AS `Price` FROM (`courses` join `categories` on(`courses`.`ID_Category` = `categories`.`ID_Category`)) ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`ID_Access_rights`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`ID_Category`);

--
-- Индексы таблицы `coursecards`
--
ALTER TABLE `coursecards`
  ADD PRIMARY KEY (`ID`);

--
-- Индексы таблицы `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`ID_Course`),
  ADD KEY `FK_Courses_Category` (`ID_Language`);

--
-- Индексы таблицы `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`ID_Enrollment`),
  ADD KEY `FK_Enrollments_User` (`ID_Users`),
  ADD KEY `FK_Enrollments_Course` (`ID_Course`);

--
-- Индексы таблицы `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`ID_Language`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID_Users`),
  ADD KEY `FK_Users_AccessRights` (`ID_Access_rights`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `access_rights`
--
ALTER TABLE `access_rights`
  MODIFY `ID_Access_rights` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `ID_Category` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `coursecards`
--
ALTER TABLE `coursecards`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT для таблицы `courses`
--
ALTER TABLE `courses`
  MODIFY `ID_Course` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `ID_Enrollment` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `languages`
--
ALTER TABLE `languages`
  MODIFY `ID_Language` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `ID_Users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `FK_Courses_Category` FOREIGN KEY (`ID_Language`) REFERENCES `categories` (`ID_Category`);

--
-- Ограничения внешнего ключа таблицы `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `FK_Enrollments_Course` FOREIGN KEY (`ID_Course`) REFERENCES `courses` (`ID_Course`),
  ADD CONSTRAINT `FK_Enrollments_User` FOREIGN KEY (`ID_Users`) REFERENCES `users` (`ID_Users`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `FK_Users_AccessRights` FOREIGN KEY (`ID_Access_rights`) REFERENCES `access_rights` (`ID_Access_rights`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
