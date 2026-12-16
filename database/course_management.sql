-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 16. Dez 2026 um 09:15
-- Server-Version: 10.11.19-MariaDB
-- PHP-Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `course_management`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `companies`
--

INSERT INTO `companies` (`id`, `name`, `state`, `contact_person`, `contact_email`) VALUES
(1, 'Muster GmbH', 1, 'Max Mustermann', 'kontakt@muster-gmbh.de'),
(2, 'Technik AG', 1, 'Anna Meier', 'info@technik-ag.de'),
(3, 'Alte Firma KG', 1, 'Peter Schmidt', 'p.schmidt@alte-firma.de'),
(4, 'Deaktivierte Firma', 0, 'deaktiviert', 'deaktiviert@deaktiviert'),
(5, 'Erstellte Firma', 1, 'test test', 'test@test.de'),
(7, '14.12 duzrchlauf', 1, 'duzrchlauf', 'duzrchlauf@test');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `courses`
--

INSERT INTO `courses` (`id`, `state`, `title`, `description`) VALUES
(1, 1, 'Erste Hilfe Grundkurs', 'Grundlagen der Ersten Hilfe am Arbeitsplatz inkl. praktischer Übungen.'),
(2, 1, 'Datenschutz & IT-Sicherheit', 'Pflichtschulung zur DSGVO und sicheren Passwortnutzung.'),
(3, 1, 'Brandschutzhelfer', 'Verhalten im Brandfall und Umgang mit Feuerlöschern.'),
(4, 0, 'Deaktivierter Kurs', 'Test um zu prüfen ob deaktivierte Kurse angezeigt werden.'),
(5, 1, 'Kurs Erstellung', 'Änderungstest'),
(9, 1, 'löschen', 'löschen'),
(10, 1, 'Ergonomie am Arbeitsplatz', 'Tipps und Übungen für gesundes Arbeiten am Bildschirm.'),
(11, 1, 'Zeit- und Selbstmanagement', 'Methoden zur effektiven Arbeitsorganisation und Priorisierung.'),
(12, 1, '14.12  Durchtesten', '14.12  Durchtesten');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `course_sessions`
--

CREATE TABLE `course_sessions` (
  `id` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `course_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `course_sessions`
--

INSERT INTO `course_sessions` (`id`, `state`, `start_time`, `end_time`, `course_id`, `location_id`, `trainer_id`) VALUES
(1, 1, '2026-12-10 09:00:00', '2026-12-10 16:00:00', 1, 1, 11),
(2, 1, '2026-12-15 10:00:00', '2026-12-15 12:30:00', 2, 3, 2),
(3, 1, '2027-01-12 13:00:00', '2027-01-12 17:00:00', 3, 2, 2),
(4, 1, '2026-12-15 15:00:00', '2026-12-15 19:00:00', 1, 1, 2),
(5, 0, '2026-12-10 10:30:00', '2026-12-10 12:30:00', 5, 3, 2),
(6, 1, '2026-12-18 13:45:00', '2026-12-18 14:45:00', 9, 1, 2),
(10, 1, '2026-12-14 09:00:00', '2026-12-14 12:30:00', 1, 1, 11),
(11, 1, '2026-12-16 13:00:00', '2026-12-16 16:00:00', 2, 2, 11),
(12, 1, '2026-12-11 08:30:00', '2026-12-11 12:00:00', 3, 2, 11),
(13, 1, '2026-12-17 14:00:00', '2026-12-17 17:30:00', 10, 1, 11),
(14, 1, '2026-12-22 09:00:00', '2026-12-22 15:00:00', 1, 3, 11),
(15, 1, '2027-01-07 10:00:00', '2027-01-07 13:30:00', 2, 1, 11),
(16, 1, '2027-01-14 13:00:00', '2027-01-14 16:30:00', 11, 2, 11),
(17, 0, '2027-01-20 09:00:00', '2027-01-20 12:00:00', 5, 3, 11),
(18, 0, '2026-12-24 11:36:00', '2026-12-24 14:36:00', 1, 1, 2),
(19, 0, '2026-12-25 11:39:00', '2026-12-25 15:39:00', 1, 2, 11),
(20, 1, '2026-12-08 09:15:00', '2026-12-08 11:15:00', 1, 1, 11),
(21, 1, '2026-12-15 10:15:00', '2026-12-15 11:15:00', 12, 2, 11);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `name` varchar(255) NOT NULL,
  `street` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `room` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `locations`
--

INSERT INTO `locations` (`id`, `state`, `name`, `street`, `city`, `room`, `capacity`) VALUES
(1, 1, 'Hauptsitz Hof', 'Schaumbergstraße 1', 'Hof', 'Raum 01', 20),
(2, 1, 'Schulungszentrum', 'Bahnhofstraße 12', 'Hof', 'Konferenzraum A', 15),
(3, 1, 'Online / Remote', 'Digital', 'Online', 'MS Teams', 50),
(4, 1, 'Erstellter Ort', 'Mühlstraße 2', 'Hof', 'Zimmer', 2),
(5, 0, 'Deaktivierter Ort', 'deaktiviert', 'deaktiviert', 'deaktiviert', 1),
(7, 1, '14.12 druchlauf', '14.12 druchlauf', 'druchlauf', '14.12 druchlauf', 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `registration_state` enum('registered','cancelled','attended') NOT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancellation_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `registrations`
--

INSERT INTO `registrations` (`id`, `user_id`, `session_id`, `registration_state`, `cancelled_at`, `cancellation_reason`) VALUES
(9, 6, 20, 'attended', NULL, NULL),
(12, 6, 11, 'registered', NULL, NULL),
(13, 6, 3, 'registered', NULL, NULL);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'employee'),
(3, 'trainer');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `state` tinyint(1) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`id`, `state`, `firstname`, `lastname`, `email`, `password_hash`, `role_id`, `company_id`, `reset_token`, `reset_token_expires_at`) VALUES
(1, 1, 'Admin', 'System', 'admin@kurs.local', '$2y$10$DqOvLVyRpW6rSR2srFYZWeIPT5zdg5zV4pJu83ThGGAt0uRyvTzx6', 1, 1, '8d2ea0bb51ab31d65b13e75d4e1a496a909b001bec1f51a06d788891aae6a19b', '2026-12-17 08:49:48'),
(2, 1, 'Thomas', 'Trainer', 'trainer@kurs.local', '$2y$12$IWGn5QTyt4VkhF9qvBEGguzpn1kkznJtA2V.EgryU6Dl6vqsaizNG', 3, 1, NULL, NULL),
(3, 1, 'Lisa', 'Müller', 'lisa.mueller@muster-gmbh.de', '$2y$10$DqOvLVyRpW6rSR2srFYZWeIPT5zdg5zV4pJu83ThGGAt0uRyvTzx6', 2, 1, NULL, NULL),
(4, 1, 'Lukas', 'Weber', 'lukas.weber@technik-ag.de', '$2y$10$DqOvLVyRpW6rSR2srFYZWeIPT5zdg5zV4pJu83ThGGAt0uRyvTzx6', 2, 2, NULL, NULL),
(5, 1, 'admin (test)', 'admin', 'admin@admin.de', '$2y$12$IWGn5QTyt4VkhF9qvBEGguzpn1kkznJtA2V.EgryU6Dl6vqsaizNG', 1, 1, NULL, NULL),
(6, 1, 'employee', 'employee', 'employee@email.de', '$2y$12$IWGn5QTyt4VkhF9qvBEGguzpn1kkznJtA2V.EgryU6Dl6vqsaizNG', 2, 1, NULL, NULL),
(7, 0, 'Deaktivierter Nutzer', 'D', 'dn@email.de', '', 3, 3, NULL, NULL),
(11, 1, 'TRAINER', 'TRAINER', 'trainer@trainer.de', '$2y$12$IWGn5QTyt4VkhF9qvBEGguzpn1kkznJtA2V.EgryU6Dl6vqsaizNG', 3, 2, NULL, NULL);

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `course_sessions`
--
ALTER TABLE `course_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fs_course_sessions_course` (`course_id`),
  ADD KEY `fs_course_session_location` (`location_id`),
  ADD KEY `fs_course_session_trainer` (`trainer_id`);

--
-- Indizes für die Tabelle `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fs_registration_users` (`user_id`),
  ADD KEY `fs_registration_sessions` (`session_id`);

--
-- Indizes für die Tabelle `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fs_users_role` (`role_id`),
  ADD KEY `fs_users_company` (`company_id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT für Tabelle `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT für Tabelle `course_sessions`
--
ALTER TABLE `course_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT für Tabelle `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT für Tabelle `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT für Tabelle `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `course_sessions`
--
ALTER TABLE `course_sessions`
  ADD CONSTRAINT `fs_course_session_location` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  ADD CONSTRAINT `fs_course_session_trainer` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fs_course_sessions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints der Tabelle `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fs_registration_sessions` FOREIGN KEY (`session_id`) REFERENCES `course_sessions` (`id`),
  ADD CONSTRAINT `fs_registration_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints der Tabelle `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fs_users_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`),
  ADD CONSTRAINT `fs_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
