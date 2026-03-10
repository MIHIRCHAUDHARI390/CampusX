-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 08:28 PM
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
-- Database: `campus_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `aggregatedstats`
--

CREATE TABLE `aggregatedstats` (
  `UserId` int(11) NOT NULL,
  `TotalContests` int(11) DEFAULT 0,
  `TotalProblemsSolved` int(11) DEFAULT 0,
  `HighestPlatform` varchar(100) DEFAULT NULL,
  `LastUpdated` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aggregatedstats`
--

INSERT INTO `aggregatedstats` (`UserId`, `TotalContests`, `TotalProblemsSolved`, `HighestPlatform`, `LastUpdated`) VALUES
(1, 0, 0, NULL, '2025-12-01 00:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `AnnouncementId` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `UserId` int(11) DEFAULT NULL,
  `ClubName` varchar(100) DEFAULT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contestperformance`
--

CREATE TABLE `contestperformance` (
  `PerformanceId` int(11) NOT NULL,
  `ContestId` varchar(100) DEFAULT NULL,
  `ProfileId` varchar(100) DEFAULT NULL,
  `ContestRank` int(11) DEFAULT NULL,
  `RatingChange` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eventrsvps`
--

CREATE TABLE `eventrsvps` (
  `RSVPId` int(11) NOT NULL,
  `EventId` int(11) DEFAULT NULL,
  `UserId` int(11) DEFAULT NULL,
  `RSVPDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `EventId` int(11) NOT NULL,
  `EventName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `EventDate` date NOT NULL,
  `EventTime` time NOT NULL,
  `Venue` varchar(255) NOT NULL,
  `OrganizedBy` int(11) DEFAULT NULL,
  `MaxParticipants` int(11) DEFAULT 100,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lendborrowitems`
--

CREATE TABLE `lendborrowitems` (
  `ItemId` int(11) NOT NULL,
  `ItemName` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `ItemType` enum('lend','borrow') NOT NULL,
  `UserId` int(11) DEFAULT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `Status` enum('available','taken') DEFAULT 'available',
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lendborrowitems`
--

INSERT INTO `lendborrowitems` (`ItemId`, `ItemName`, `Description`, `ItemType`, `UserId`, `Photo`, `Status`, `CreatedAt`) VALUES
(1, 'bag', 'agbjh', 'lend', 1, 'lendborrow_1764530784_692c9a605c356.png', 'available', '2025-12-01 00:56:24');

-- --------------------------------------------------------

--
-- Table structure for table `lostfounditems`
--

CREATE TABLE `lostfounditems` (
  `ItemId` int(11) NOT NULL,
  `ItemName` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `ItemType` enum('lost','found') NOT NULL,
  `Location` varchar(255) NOT NULL,
  `ReportedBy` int(11) DEFAULT NULL,
  `Photo` varchar(255) DEFAULT NULL,
  `Status` enum('active','resolved') DEFAULT 'active',
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platforms`
--

CREATE TABLE `platforms` (
  `PlatformId` int(11) NOT NULL,
  `BaseUrl` varchar(255) DEFAULT NULL,
  `PlatformName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platforms`
--

INSERT INTO `platforms` (`PlatformId`, `BaseUrl`, `PlatformName`) VALUES
(1, 'sports.iiitdmj.ac.in', 'Sports Club'),
(2, 'saaz.iiitdmj.ac.in', 'SAAZ Music Club'),
(3, 'jagriti.iiitdmj.ac.in', 'Jagriti Social Initiative'),
(4, 'avartan.iiitdmj.ac.in', 'Avartan Dance Club'),
(5, 'abhivyakti.iiitdmj.ac.in', 'Abhivyakti Drama Club'),
(6, 'codechef.com', 'CodeChef IIITDMJ'),
(7, 'codeforces.com', 'Codeforces');

-- --------------------------------------------------------

--
-- Table structure for table `problems`
--

CREATE TABLE `problems` (
  `ProblemId` int(11) NOT NULL,
  `ProblemCode` varchar(100) DEFAULT NULL,
  `Title` varchar(255) NOT NULL,
  `Topic` varchar(100) DEFAULT NULL,
  `DifficultyLevel` enum('Easy','Medium','Hard') DEFAULT 'Medium'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `problems`
--

INSERT INTO `problems` (`ProblemId`, `ProblemCode`, `Title`, `Topic`, `DifficultyLevel`) VALUES
(1, 'LOST001', 'Lost Laptop Charger', 'Electronics', 'Medium'),
(2, 'FOUND001', 'Found Mobile Phone', 'Electronics', 'Easy'),
(3, 'EVENT001', 'Annual Tech Fest', 'Events', 'Hard'),
(4, 'BORROW001', 'Need Calculator', 'Academics', 'Easy');

-- --------------------------------------------------------

--
-- Table structure for table `userplatformprofiles`
--

CREATE TABLE `userplatformprofiles` (
  `UserId` int(11) NOT NULL,
  `PlatformId` int(11) NOT NULL,
  `RankTitle` varchar(50) DEFAULT NULL,
  `CurrentRating` int(11) DEFAULT NULL,
  `MaxRating` int(11) DEFAULT NULL,
  `ProfileId` varchar(100) DEFAULT NULL,
  `LastSyncDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserId` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('student','club','admin') DEFAULT 'student',
  `JoinDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserId`, `Name`, `Email`, `Password`, `Role`, `JoinDate`) VALUES
(1, 'Basant', '24bcs051@iiitdmj.ac.in', '$2y$10$APw6EcLDzSTgO49BUTRFrepTprxUI/2W9yWk4F5TUq83vdY5c.cWu', 'student', '2025-12-01 00:39:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aggregatedstats`
--
ALTER TABLE `aggregatedstats`
  ADD PRIMARY KEY (`UserId`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`AnnouncementId`),
  ADD KEY `UserId` (`UserId`);

--
-- Indexes for table `contestperformance`
--
ALTER TABLE `contestperformance`
  ADD PRIMARY KEY (`PerformanceId`);

--
-- Indexes for table `eventrsvps`
--
ALTER TABLE `eventrsvps`
  ADD PRIMARY KEY (`RSVPId`),
  ADD UNIQUE KEY `unique_rsvp` (`EventId`,`UserId`),
  ADD KEY `UserId` (`UserId`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`EventId`),
  ADD KEY `OrganizedBy` (`OrganizedBy`);

--
-- Indexes for table `lendborrowitems`
--
ALTER TABLE `lendborrowitems`
  ADD PRIMARY KEY (`ItemId`),
  ADD KEY `UserId` (`UserId`);

--
-- Indexes for table `lostfounditems`
--
ALTER TABLE `lostfounditems`
  ADD PRIMARY KEY (`ItemId`),
  ADD KEY `ReportedBy` (`ReportedBy`);

--
-- Indexes for table `platforms`
--
ALTER TABLE `platforms`
  ADD PRIMARY KEY (`PlatformId`);

--
-- Indexes for table `problems`
--
ALTER TABLE `problems`
  ADD PRIMARY KEY (`ProblemId`),
  ADD UNIQUE KEY `ProblemCode` (`ProblemCode`);

--
-- Indexes for table `userplatformprofiles`
--
ALTER TABLE `userplatformprofiles`
  ADD PRIMARY KEY (`UserId`,`PlatformId`),
  ADD KEY `PlatformId` (`PlatformId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserId`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `AnnouncementId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contestperformance`
--
ALTER TABLE `contestperformance`
  MODIFY `PerformanceId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eventrsvps`
--
ALTER TABLE `eventrsvps`
  MODIFY `RSVPId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `EventId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lendborrowitems`
--
ALTER TABLE `lendborrowitems`
  MODIFY `ItemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lostfounditems`
--
ALTER TABLE `lostfounditems`
  MODIFY `ItemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `platforms`
--
ALTER TABLE `platforms`
  MODIFY `PlatformId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `problems`
--
ALTER TABLE `problems`
  MODIFY `ProblemId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aggregatedstats`
--
ALTER TABLE `aggregatedstats`
  ADD CONSTRAINT `aggregatedstats_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `eventrsvps`
--
ALTER TABLE `eventrsvps`
  ADD CONSTRAINT `eventrsvps_ibfk_1` FOREIGN KEY (`EventId`) REFERENCES `events` (`EventId`) ON DELETE CASCADE,
  ADD CONSTRAINT `eventrsvps_ibfk_2` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`OrganizedBy`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `lendborrowitems`
--
ALTER TABLE `lendborrowitems`
  ADD CONSTRAINT `lendborrowitems_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `lostfounditems`
--
ALTER TABLE `lostfounditems`
  ADD CONSTRAINT `lostfounditems_ibfk_1` FOREIGN KEY (`ReportedBy`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `userplatformprofiles`
--
ALTER TABLE `userplatformprofiles`
  ADD CONSTRAINT `userplatformprofiles_ibfk_1` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE,
  ADD CONSTRAINT `userplatformprofiles_ibfk_2` FOREIGN KEY (`PlatformId`) REFERENCES `platforms` (`PlatformId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
