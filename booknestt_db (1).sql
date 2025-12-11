-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 05:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `booknestt_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(6, 'testuser', '$2y$10$7pHmNI6v4Dn7wchPZ1055ueQ61.taXqRn3j/.WLlAiuait5GntOqW');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `genre_id` int(11) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `buy_link` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `genre_id`, `summary`, `buy_link`, `cover_image`, `created_at`) VALUES
(12, 'Book Lovers', 'Emily Henry', 4, 'It is a witty romance about two bookish rivals who discover love, family secrets, and themselves while navigating the worlds of publishing and small-town life.', 'https://www.goodreads.com/book/show/58690308-book-lovers', 'uploads/cover_693353b1d9715.jpeg', '2025-12-05 21:50:41'),
(13, 'The Dragon\'s Heir', 'A. F. Stewart', 4, 'Epic tale of dragons, magic, and destiny.', 'https://www.amazon.com/Dragon-Heir-Cinda-Williams-Chima/dp/1423110714', 'uploads/cover_693354626ee47.jpg', '2025-12-05 21:53:38'),
(16, 'Mystic-Realms', 'C. L. Andrews', 4, 'Adventures across mystical lands...', 'https://boardgamegeek.com/boardgame/454724/mystic-lands', 'uploads/cover_6933562cd3893.jpeg', '2025-12-05 22:01:16'),
(17, 'The frogetten prophecy', 'G. K. Allen', 4, 'A prophecy lost in time resurfaces to change destinies.', 'https://www.barnesandnoble.com/w/prophecy-of-the-forgotten-fae-tessonja-odette/114', 'uploads/cover_6937981fef2df_cover_5.jpg', '2025-12-05 22:03:42'),
(22, 'The silent Forest', 'Ava Morgan', 1, 'A mysterious tale of survival and secrets hidden in the darkest woods.', 'https://www.rottentomatoes.com/m/the_silent_forest_2022', 'uploads/cover_693621d1d3345.jpg', '2025-12-08 00:54:41'),
(23, 'Stars beneath the Riveer', 'Daniel Hark', 1, 'A poetic love story between two dreamers separated by fate.', 'https://www.amazon.com/Beneath-Stars-Sugarlake-Emily-McIntire/dp/1464229716', 'uploads/cover_6936224c6727e.jpg', '2025-12-08 00:56:44'),
(24, 'The lost kingdom', 'Eleanor Gray', 1, 'An epic fantasy about a forgotten realm and a young hero destined to restore it.', 'https://archive.org/details/LostKingdomsOST', 'uploads/cover_693622c5712cd.jpg', '2025-12-08 00:58:45'),
(25, 'Harry Potter and the Sorcerer Stone', 'J.K. Rowling', 1, 'Harry discovers he is a wizard and begins his magical journey at Hogwarts.', 'https://www.amazon.com/Harry-Potter-Sorcerers-Stone-Rowling-ebook/dp/B0192CTMYG', 'uploads/cover_69362465f297f.jpg', '2025-12-08 01:05:41'),
(26, 'The Ember Crown', 'Liora Vale', 4, 'A young warrior discovers an ancient crown that grants immense power but awakens a forgotten enemy.', 'https://www.amazon.com/Ember-Crown-Chronicles-Ilvarra-Book-ebook/dp/B0FCXRB68J', 'uploads/cover_6936250f12b31.jpg', '2025-12-08 01:08:31'),
(27, 'Shattered Dreams', 'Natasa Madison', 1, 'A heartbreaking drama about love, loss, and redemption.', 'https://www.amazon.com/Shattered-Dreams-enemies-forbidden-romance/dp/B0DDDQ5XD2', 'uploads/cover_693626122b7ec.jpg', '2025-12-08 01:12:50'),
(28, 'MAstering Python', 'Chloe Annable', 2, 'A complete introduction to Python for beginners and experts.', 'https://www.bing.com/images/search?view=detailV2&ccid=wXxzHEq2&id=B75010D2E7EB5224C2D6C68322491431FECD2C23&thid=OIP.wXxzHEq24u4FaaMAn3xl1QHaKk&mediaurl=https%3A%2F%2Fmedia.s-bol.com%2FgNknE3p9L2Z3%2FlK75A6%2F550x785.jpg&exph=785&expw=550&q=Mastering+pytho', 'uploads/cover_6936271fd5f70.jpg', '2025-12-08 01:17:19'),
(29, 'Javascript Essentials', 'Paul McFedries', 2, 'Learn JavaScript the easy way with hands-on examples.', 'https://www.bing.com/images/search?view=detailV2&ccid=dF0bm01Z&id=436FC8943ADE67870711C80C005FD5F0F0399235&thid=OIP.dF0bm01ZwR7XVrE1JtaXsAHaLg&mediaurl=https%3A%2F%2Fm.media-amazon.com%2Fimages%2FI%2F710Z5ZSEFiL._SL1500_.jpg&exph=1500&expw=966&q=javascrip', 'uploads/cover_69379a2e12488_java.jpg', '2025-12-08 01:19:56'),
(30, 'Clean-Code Principles', 'Robert C. Martin', 2, 'Clean Code teaches that good software prioritizes readability, simplicity, and maintainability above all else. It encourages developers to write clear, well-structured code that minimizes complexity and makes future changes easy and safe.', 'https://www.oreilly.com/library/view/clean-code-a/9780135398586/', 'uploads/cover_6937a8aadd306.jpeg', '2025-12-08 01:22:19');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(4, 'Fantasy'),
(1, 'Fiction'),
(2, 'Programming'),
(5, 'Science'),
(3, 'Self-help');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
