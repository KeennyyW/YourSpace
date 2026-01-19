-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 19. Jan 2026 um 15:40
-- Server-Version: 10.4.32-MariaDB
-- PHP-Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `yourspace`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `friend`
--

CREATE TABLE `friend` (
  `user_id1` int(255) NOT NULL,
  `user_id2` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `friend`
--

INSERT INTO `friend` (`user_id1`, `user_id2`) VALUES
(1, 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `friend_request`
--

CREATE TABLE `friend_request` (
  `user1` int(255) NOT NULL,
  `user2` int(255) NOT NULL,
  `time` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `list_albums`
--

CREATE TABLE `list_albums` (
  `list_id` int(255) NOT NULL,
  `album_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `list_albums`
--

INSERT INTO `list_albums` (`list_id`, `album_id`) VALUES
(2, '1srLA4OraIHfQP6WhR3iol'),
(2, '6btV6MDYhXZ2F6ZKKUfvdh'),
(2, '3OoFKxuziLv3B3NxhEJwOW'),
(2, '27SjhSdADeHymQsXoWrhNq'),
(2, '6YUCc2RiXcEKS9ibuZxjt0'),
(2, '4PznnWq19AwatCG4lsyb5I'),
(2, '5KbCw6ZE8rW4RhoB0UibMZ'),
(3, '6lw4HFj2dgaG98jjSP5zOz'),
(3, '30GshgppFRvO0G5RNbleZn'),
(3, '3peMqhMZ1HT8N4lvSS3GPu'),
(3, '1uqfrYHoPydXpai679nPtt'),
(3, '5iYYQwB0oH9FVyVlaOXZdr'),
(3, '23O4F21GDWiGd33tFN3ZgI'),
(4, '2DZEwt8Lhz6PuqxsJWF7Ap'),
(4, '4LH4d3cOWNNsVw41Gqt2kv'),
(4, '3b4E89rxzZQ9zkhgKpj8N4'),
(4, '78tN6vBPHHyNk4sZYnS5X4'),
(4, '75ol9OP8bJaRqzGimpFHDm'),
(4, '65BIP4zEeKIPhIhtTHJAkO'),
(5, '19bQiwEKhXUBJWY6oV3KZk'),
(5, '1p12OAWwudgMqfMzjMvl2a'),
(5, '4TPi1tGDVXCdQOjn4NSRaB'),
(6, '2SZZihZiCsFo87NKxDfxlH'),
(6, '6Ug9IHC7kmelugY2t0MMQe'),
(6, '063f8Ej8rLVTz9KkjQKEMa'),
(6, '6cHPEbPryLpH5VX5Eb1Vvo');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `list_data`
--

CREATE TABLE `list_data` (
  `banner_image` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `list_id` int(255) NOT NULL,
  `likes` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `list_data`
--

INSERT INTO `list_data` (`banner_image`, `title`, `description`, `list_id`, `likes`) VALUES
('static/images/image_696e3a32653c91.77668591.jpg', 'Peters 1. Liste', 'My favourite Jazz-Funk albums!', 2, 0),
('static/images/image_696e3a9a1d8b99.89936554.jpg', 'Peters 2. Liste', 'My favourite Nose-Rock albums!', 3, 0),
('static/images/image_696e3c2dae4903.21854184.jpg', 'Josefs 1. Liste', 'My favourite Prog-Rock albums!', 4, 0),
('static/images/image_696e3d78da6bf6.95963765.jpeg', 'Annas 1. Liste', 'My favourite Hip Hop albums', 5, 0),
('static/images/image_696e3e513eb982.56827679.jpg', 'Annas 2. Liste', 'My favourite Ambient albums!', 6, 0);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `list_likes`
--

CREATE TABLE `list_likes` (
  `user_id` int(255) NOT NULL,
  `list_id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `username` varchar(15) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `profile_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`username`, `email`, `password`, `user_id`, `profile_img`) VALUES
('Anna', 'anna@gmail.com', '$2y$10$7OfiWotBtI2KQN3qSWqatO08hlz1M/GsOVCCiGhUQWFz.kAcR7AX6', 1, 'static/images/image_696e403f93fbe0.37082006.jpg'),
('Peter', 'peter@gmail.com', '$2y$10$3glwQ4prw/ygvXIsCTbfoe5ohLI2.5HENmtJudWQh76fzyAXBvvvm', 2, 'static/images/image_696e40cd7d0a17.02076520.jpg'),
('Josef', 'josef@gmail.com', '$2y$10$PSsQeluWtSFswjExGrLsQ.CdXoUBGHxcoQ8sdfCWaIQUrx.E43khW', 3, 'static/images/image_696e4010e8a255.18668405.jpg'),
('admin', 'admin@gmail.com', '$2y$10$6O30iH0NtIHWP8q3Yd7MIu2.xNiF7QcdBJIddTchjFjaBAnwCGCw6', 4, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user_to_lists`
--

CREATE TABLE `user_to_lists` (
  `user_id` int(255) NOT NULL,
  `list_id` int(255) NOT NULL,
  `likes` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `user_to_lists`
--

INSERT INTO `user_to_lists` (`user_id`, `list_id`, `likes`) VALUES
(2, 2, 0),
(2, 3, 0),
(3, 4, 0),
(1, 5, 0),
(1, 6, 0);

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `list_albums`
--
ALTER TABLE `list_albums`
  ADD KEY `fk_album_list` (`list_id`);

--
-- Indizes für die Tabelle `list_data`
--
ALTER TABLE `list_data`
  ADD KEY `fk_list_userid` (`list_id`);

--
-- Indizes für die Tabelle `list_likes`
--
ALTER TABLE `list_likes`
  ADD PRIMARY KEY (`user_id`,`list_id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indizes für die Tabelle `user_to_lists`
--
ALTER TABLE `user_to_lists`
  ADD PRIMARY KEY (`list_id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT für Tabelle `user_to_lists`
--
ALTER TABLE `user_to_lists`
  MODIFY `list_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `list_albums`
--
ALTER TABLE `list_albums`
  ADD CONSTRAINT `fk_album_list` FOREIGN KEY (`list_id`) REFERENCES `list_data` (`list_id`);

--
-- Constraints der Tabelle `list_data`
--
ALTER TABLE `list_data`
  ADD CONSTRAINT `fk_list_userid` FOREIGN KEY (`list_id`) REFERENCES `user_to_lists` (`list_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
