-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2026 at 07:22 AM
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
-- Database: `lv4_filmovi`
--

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` int(11) NOT NULL,
  `naslov` varchar(180) NOT NULL,
  `zanr` varchar(120) NOT NULL,
  `godina` int(11) NOT NULL,
  `trajanje_min` int(11) NOT NULL,
  `ocjena` decimal(3,1) NOT NULL,
  `reziser` varchar(140) NOT NULL,
  `zemlja` varchar(100) NOT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `naslov`, `zanr`, `godina`, `trajanje_min`, `ocjena`, `reziser`, `zemlja`, `poster`, `created_at`) VALUES
(1, 'The Shawshank Redemption', 'Drama', 1994, 142, 9.3, 'Frank Darabont', 'USA', 'posteri/the-shawshank-redemption.jpg', '2026-05-12 03:46:32'),
(2, 'The Godfather', 'Crime, Drama', 1972, 175, 9.2, 'Francis Ford Coppola', 'USA', 'posteri/the-godfather.jpg', '2026-05-12 03:46:32'),
(3, 'The Dark Knight', 'Action, Crime', 2008, 152, 9.0, 'Christopher Nolan', 'UK/USA', 'posteri/the-dark-knight.jpg', '2026-05-12 03:46:32'),
(4, 'Schindler\'s List', 'Biography, Drama', 1993, 195, 9.0, 'Steven Spielberg', 'USA', 'posteri/schindlers-list.jpg', '2026-05-12 03:46:32'),
(5, '12 Angry Men', 'Crime, Drama', 1957, 96, 9.0, 'Sidney Lumet', 'USA', 'posteri/12-angry-men.jpg', '2026-05-12 03:46:32'),
(6, 'Pulp Fiction', 'Crime, Drama', 1994, 154, 8.9, 'Quentin Tarantino', 'USA', 'posteri/pulp-fiction.jpg', '2026-05-12 03:46:32'),
(7, 'The Lord of the Rings: The Return of the King', 'Action, Adventure', 2003, 201, 9.0, 'Peter Jackson', 'NZ/USA', 'posteri/lord-of-the-rings-return-of-the-king.jpg', '2026-05-12 03:46:32'),
(8, 'Il Buono, il Brutto, il Cattivo', 'Western', 1966, 161, 8.8, 'Sergio Leone', 'Italy', 'posteri/il-buono-il-brutto-il-cattivo.jpg', '2026-05-12 03:46:32'),
(9, 'Fight Club', 'Drama', 1999, 139, 8.8, 'David Fincher', 'USA', 'posteri/fight-club.jpg', '2026-05-12 03:46:32'),
(10, 'Inception', 'Action, Adventure', 2010, 148, 8.8, 'Christopher Nolan', 'USA/UK', 'posteri/inception.jpg', '2026-05-12 03:46:32'),
(11, 'The Matrix', 'Action, Sci-Fi', 1999, 136, 8.7, 'Lana Wachowski', 'USA', 'posteri/the-matrix.jpg', '2026-05-12 03:46:32'),
(12, 'Goodfellas', 'Biography, Crime', 1990, 145, 8.7, 'Martin Scorsese', 'USA', 'posteri/goodfellas.jpg', '2026-05-12 03:46:32'),
(13, 'One Flew Over the Cuckoo\'s Nest', 'Drama', 1975, 133, 8.7, 'Milos Forman', 'USA', 'posteri/one-flew-over-the-cuckoos-nest.jpg', '2026-05-12 03:46:32'),
(14, 'Seven Samurai', 'Action, Drama', 1954, 207, 8.6, 'Akira Kurosawa', 'Japan', 'posteri/seven-samurai.jpg', '2026-05-12 03:46:32'),
(15, 'Se7en', 'Crime, Drama', 1995, 127, 8.6, 'David Fincher', 'USA', 'posteri/se7en.jpg', '2026-05-12 03:46:32'),
(16, 'The Silence of the Lambs', 'Crime, Drama', 1991, 118, 8.6, 'Jonathan Demme', 'USA', 'posteri/the-silence-of-the-lambs.jpg', '2026-05-12 03:46:32'),
(17, 'City of God', 'Crime, Drama', 2002, 130, 8.6, 'Fernando Meirelles', 'Brazil', 'posteri/city-of-god.jpg', '2026-05-12 03:46:32'),
(18, 'Life Is Beautiful', 'Comedy, Drama', 1997, 116, 8.6, 'Roberto Benigni', 'Italy', 'posteri/life-is-beautiful.jpg', '2026-05-12 03:46:32'),
(19, 'Interstellar', 'Adventure, Drama', 2014, 169, 8.7, 'Christopher Nolan', 'USA/UK', 'posteri/interstellar.jpg', '2026-05-12 03:46:32'),
(20, 'Saving Private Ryan', 'Drama, War', 1998, 169, 8.6, 'Steven Spielberg', 'USA', 'posteri/saving-private-ryan.jpg', '2026-05-12 03:46:32'),
(21, 'Parasite', 'Drama, Thriller', 2019, 132, 8.5, 'Bong Joon Ho', 'South Korea', 'posteri/parasite.jpg', '2026-05-12 03:46:32'),
(22, 'The Green Mile', 'Crime, Drama', 1999, 189, 8.6, 'Frank Darabont', 'USA', 'posteri/the-green-mile.jpg', '2026-05-12 03:46:32'),
(23, 'Star Wars: Episode IV - A New Hope', 'Action, Adventure', 1977, 121, 8.6, 'George Lucas', 'USA', 'posteri/star-wars-a-new-hope.jpg', '2026-05-12 03:46:32'),
(24, 'Terminator 2: Judgment Day', 'Action, Sci-Fi', 1991, 137, 8.6, 'James Cameron', 'USA', 'posteri/terminator-2-judgment-day.jpg', '2026-05-12 03:46:32'),
(25, 'Back to the Future', 'Adventure, Comedy', 1985, 116, 8.5, 'Robert Zemeckis', 'USA', 'posteri/back-to-the-future.jpg', '2026-05-12 03:46:32'),
(26, 'The Pianist', 'Biography, Drama', 2002, 150, 8.5, 'Roman Polanski', 'France/Poland', 'posteri/the-pianist.jpg', '2026-05-12 03:46:32'),
(27, 'Psycho', 'Horror, Mystery', 1960, 109, 8.5, 'Alfred Hitchcock', 'USA', 'posteri/psycho.jpg', '2026-05-12 03:46:32'),
(28, 'Gladiator', 'Action, Adventure', 2000, 155, 8.5, 'Ridley Scott', 'USA/UK', 'posteri/gladiator.jpg', '2026-05-12 03:46:32'),
(29, 'The Lion King', 'Animation, Adventure', 1994, 88, 8.5, 'Roger Allers', 'USA', 'posteri/the-lion-king.jpg', '2026-05-12 03:46:32'),
(30, 'The Departed', 'Crime, Drama', 2006, 151, 8.5, 'Martin Scorsese', 'USA', 'posteri/the-departed.jpg', '2026-05-12 03:46:32');

-- --------------------------------------------------------

--
-- Table structure for table `ocjene_slika`
--

CREATE TABLE `ocjene_slika` (
  `id` int(11) NOT NULL,
  `id_korisnik` int(11) NOT NULL,
  `id_slika` int(11) NOT NULL,
  `ocjena` int(11) NOT NULL CHECK (`ocjena` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `vrijeme_ocjene` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ocjene_slika`
--

INSERT INTO `ocjene_slika` (`id`, `id_korisnik`, `id_slika`, `ocjena`, `komentar`, `vrijeme_ocjene`) VALUES
(1, 1, 3, 5, '', '2026-05-12 03:48:26'),
(3, 2, 2, 5, '', '2026-05-12 04:17:43'),
(4, 3, 2, 5, '', '2026-05-12 05:02:46');

-- --------------------------------------------------------

--
-- Table structure for table `slike`
--

CREATE TABLE `slike` (
  `id` int(11) NOT NULL,
  `naziv_datoteke` varchar(255) NOT NULL,
  `opis` varchar(255) DEFAULT NULL,
  `putanja` varchar(255) NOT NULL,
  `izvor` varchar(40) NOT NULL DEFAULT 'lokalno'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slike`
--

INSERT INTO `slike` (`id`, `naziv_datoteke`, `opis`, `putanja`, `izvor`) VALUES
(1, '12-angry-men.jpg', 'Poster filma 12 Angry Men', 'posteri/12-angry-men.jpg', 'lokalno'),
(2, 'back-to-the-future.jpg', 'Poster filma Back To The Future', 'posteri/back-to-the-future.jpg', 'lokalno'),
(3, 'city-of-god.jpg', 'Poster filma City Of God', 'posteri/city-of-god.jpg', 'lokalno'),
(4, 'fight-club.jpg', 'Poster filma Fight Club', 'posteri/fight-club.jpg', 'lokalno'),
(5, 'gladiator.jpg', 'Poster filma Gladiator', 'posteri/gladiator.jpg', 'lokalno'),
(6, 'goodfellas.jpg', 'Poster filma Goodfellas', 'posteri/goodfellas.jpg', 'lokalno'),
(7, 'il-buono-il-brutto-il-cattivo.jpg', 'Poster filma Il Buono Il Brutto Il Cattivo', 'posteri/il-buono-il-brutto-il-cattivo.jpg', 'lokalno'),
(8, 'inception.jpg', 'Poster filma Inception', 'posteri/inception.jpg', 'lokalno'),
(9, 'interstellar.jpg', 'Poster filma Interstellar', 'posteri/interstellar.jpg', 'lokalno'),
(10, 'life-is-beautiful.jpg', 'Poster filma Life Is Beautiful', 'posteri/life-is-beautiful.jpg', 'lokalno'),
(11, 'lord-of-the-rings-return-of-the-king.jpg', 'Poster filma Lord Of The Rings Return Of The King', 'posteri/lord-of-the-rings-return-of-the-king.jpg', 'lokalno'),
(12, 'one-flew-over-the-cuckoos-nest.jpg', 'Poster filma One Flew Over The Cuckoos Nest', 'posteri/one-flew-over-the-cuckoos-nest.jpg', 'lokalno'),
(13, 'parasite.jpg', 'Poster filma Parasite', 'posteri/parasite.jpg', 'lokalno'),
(14, 'psycho.jpg', 'Poster filma Psycho', 'posteri/psycho.jpg', 'lokalno'),
(15, 'pulp-fiction.jpg', 'Poster filma Pulp Fiction', 'posteri/pulp-fiction.jpg', 'lokalno'),
(16, 'saving-private-ryan.jpg', 'Poster filma Saving Private Ryan', 'posteri/saving-private-ryan.jpg', 'lokalno'),
(17, 'schindlers-list.jpg', 'Poster filma Schindlers List', 'posteri/schindlers-list.jpg', 'lokalno'),
(18, 'se7en.jpg', 'Poster filma Se7en', 'posteri/se7en.jpg', 'lokalno'),
(19, 'seven-samurai.jpg', 'Poster filma Seven Samurai', 'posteri/seven-samurai.jpg', 'lokalno'),
(20, 'star-wars-a-new-hope.jpg', 'Poster filma Star Wars A New Hope', 'posteri/star-wars-a-new-hope.jpg', 'lokalno'),
(21, 'terminator-2-judgment-day.jpg', 'Poster filma Terminator 2 Judgment Day', 'posteri/terminator-2-judgment-day.jpg', 'lokalno'),
(22, 'the-dark-knight.jpg', 'Poster filma The Dark Knight', 'posteri/the-dark-knight.jpg', 'lokalno'),
(23, 'the-departed.jpg', 'Poster filma The Departed', 'posteri/the-departed.jpg', 'lokalno'),
(24, 'the-godfather.jpg', 'Poster filma The Godfather', 'posteri/the-godfather.jpg', 'lokalno'),
(25, 'the-green-mile.jpg', 'Poster filma The Green Mile', 'posteri/the-green-mile.jpg', 'lokalno'),
(26, 'the-lion-king.jpg', 'Poster filma The Lion King', 'posteri/the-lion-king.jpg', 'lokalno'),
(27, 'the-matrix.jpg', 'Poster filma The Matrix', 'posteri/the-matrix.jpg', 'lokalno'),
(28, 'the-pianist.jpg', 'Poster filma The Pianist', 'posteri/the-pianist.jpg', 'lokalno'),
(29, 'the-shawshank-redemption.jpg', 'Poster filma The Shawshank Redemption', 'posteri/the-shawshank-redemption.jpg', 'lokalno'),
(30, 'the-silence-of-the-lambs.jpg', 'Poster filma The Silence Of The Lambs', 'posteri/the-silence-of-the-lambs.jpg', 'lokalno');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('korisnik','admin') NOT NULL DEFAULT 'korisnik',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@lv4.test', '$2y$10$AM4yBRDsVfVoSHtSHt9fsuDTsvfzoMYqiK/x/Ku.oRXUI5NRIMWKe', 'admin', '2026-05-12 03:46:32'),
(2, 'korisnik', 'korisnik@lv4.test', '$2y$10$roHdZSx6WN/H.Wq1DCjI6u1q5czWVRc2dIM8oO1xMlGVXqk68oBRe', 'korisnik', '2026-05-12 03:46:32'),
(3, 'DaniBanani', 'danibanani@gmail.com', '$2y$10$5QkRaoRzP0kIS.QSBrWg7OZd3Nco8pKIpvN5ZqfAPTmNWifbemtPq', 'korisnik', '2026-05-12 04:50:29');

-- --------------------------------------------------------

--
-- Table structure for table `zeljeni_filmovi`
--

CREATE TABLE `zeljeni_filmovi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zeljeni_filmovi`
--

INSERT INTO `zeljeni_filmovi` (`id`, `user_id`, `film_id`, `created_at`) VALUES
(1, 1, 1, '2026-05-12 03:48:01'),
(2, 1, 6, '2026-05-12 03:48:06'),
(3, 2, 1, '2026-05-12 03:49:00'),
(4, 2, 6, '2026-05-12 03:49:01'),
(7, 3, 1, '2026-05-12 04:51:26'),
(8, 3, 3, '2026-05-12 04:51:28'),
(9, 3, 4, '2026-05-12 04:54:00'),
(10, 3, 5, '2026-05-12 04:54:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_image` (`id_korisnik`,`id_slika`),
  ADD KEY `id_slika` (`id_slika`);

--
-- Indexes for table `slike`
--
ALTER TABLE `slike`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_film` (`user_id`,`film_id`),
  ADD KEY `film_id` (`film_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `slike`
--
ALTER TABLE `slike`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ocjene_slika`
--
ALTER TABLE `ocjene_slika`
  ADD CONSTRAINT `ocjene_slika_ibfk_1` FOREIGN KEY (`id_korisnik`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ocjene_slika_ibfk_2` FOREIGN KEY (`id_slika`) REFERENCES `slike` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `zeljeni_filmovi`
--
ALTER TABLE `zeljeni_filmovi`
  ADD CONSTRAINT `zeljeni_filmovi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `zeljeni_filmovi_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
