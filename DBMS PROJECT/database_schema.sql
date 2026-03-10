-- Campus Portal Database Schema
-- Run this in phpMyAdmin to create the database and tables

CREATE DATABASE IF NOT EXISTS campus_portal;
USE campus_portal;

-- Users table
CREATE TABLE Users (
    UserId INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL,
    Role ENUM('student', 'club', 'admin') DEFAULT 'student',
    JoinDate DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Platforms table (for clubs and organizations)
CREATE TABLE Platforms (
    PlatformId INT PRIMARY KEY AUTO_INCREMENT,
    BaseUrl VARCHAR(255),
    PlatformName VARCHAR(100) NOT NULL
);

-- UserPlatformProfiles table (linking users to platforms/clubs)
CREATE TABLE UserPlatformProfiles (
    UserId INT,
    PlatformId INT,
    RankTitle VARCHAR(50),
    CurrentRating INT,
    MaxRating INT,
    ProfileId VARCHAR(100),
    LastSyncDate DATETIME,
    PRIMARY KEY (UserId, PlatformId),
    FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE,
    FOREIGN KEY (PlatformId) REFERENCES Platforms(PlatformId) ON DELETE CASCADE
);

-- AggregatedStats table (for tracking user activities)
CREATE TABLE AggregatedStats (
    UserId INT PRIMARY KEY,
    TotalContests INT DEFAULT 0,
    TotalProblemsSolved INT DEFAULT 0,
    HighestPlatform VARCHAR(100),
    LastUpdated DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE
);

-- Problems table (for contest problems and general issues)
CREATE TABLE Problems (
    ProblemId INT PRIMARY KEY AUTO_INCREMENT,
    ProblemCode VARCHAR(100) UNIQUE,
    Title VARCHAR(255) NOT NULL,
    Topic VARCHAR(100),
    DifficultyLevel ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Medium'
);

-- ContestPerformance table (for tracking contest participation)
CREATE TABLE ContestPerformance (
    PerformanceId INT PRIMARY KEY AUTO_INCREMENT,
    ContestId VARCHAR(100),
    ProfileId VARCHAR(100),
    ContestRank INT,
    RatingChange INT
);

-- Campus Announcements table
CREATE TABLE Announcements (
    AnnouncementId INT PRIMARY KEY AUTO_INCREMENT,
    Title VARCHAR(255) NOT NULL,
    Description TEXT NOT NULL,
    UserId INT,
    ClubName VARCHAR(100),
    Photo VARCHAR(255),
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE
);

-- Lost and Found Items table
CREATE TABLE LostFoundItems (
    ItemId INT PRIMARY KEY AUTO_INCREMENT,
    ItemName VARCHAR(255) NOT NULL,
    Description TEXT NOT NULL,
    ItemType ENUM('lost', 'found') NOT NULL,
    Location VARCHAR(255) NOT NULL,
    ReportedBy INT,
    Photo VARCHAR(255),
    Status ENUM('active', 'resolved') DEFAULT 'active',
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ReportedBy) REFERENCES Users(UserId) ON DELETE CASCADE
);

-- Lend and Borrow Items table
CREATE TABLE LendBorrowItems (
    ItemId INT PRIMARY KEY AUTO_INCREMENT,
    ItemName VARCHAR(255) NOT NULL,
    Description TEXT NOT NULL,
    ItemType ENUM('lend', 'borrow') NOT NULL,
    UserId INT,
    Photo VARCHAR(255),
    Status ENUM('available', 'taken') DEFAULT 'available',
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE
);

-- Events table (for RSVP functionality)
CREATE TABLE Events (
    EventId INT PRIMARY KEY AUTO_INCREMENT,
    EventName VARCHAR(255) NOT NULL,
    Description TEXT,
    EventDate DATE NOT NULL,
    EventTime TIME NOT NULL,
    Venue VARCHAR(255) NOT NULL,
    OrganizedBy INT,
    MaxParticipants INT DEFAULT 100,
    CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (OrganizedBy) REFERENCES Users(UserId) ON DELETE CASCADE
);

-- Event RSVPs table
CREATE TABLE EventRSVPs (
    RSVPId INT PRIMARY KEY AUTO_INCREMENT,
    EventId INT,
    UserId INT,
    RSVPDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (EventId) REFERENCES Events(EventId) ON DELETE CASCADE,
    FOREIGN KEY (UserId) REFERENCES Users(UserId) ON DELETE CASCADE,
    UNIQUE KEY unique_rsvp (EventId, UserId)
);

-- Insert some default platforms/clubs
INSERT INTO Platforms (PlatformName, BaseUrl) VALUES 
('Sports Club', 'sports.iiitdmj.ac.in'),
('SAAZ Music Club', 'saaz.iiitdmj.ac.in'),
('Jagriti Social Initiative', 'jagriti.iiitdmj.ac.in'),
('Avartan Dance Club', 'avartan.iiitdmj.ac.in'),
('Abhivyakti Drama Club', 'abhivyakti.iiitdmj.ac.in'),
('CodeChef IIITDMJ', 'codechef.com'),
('Codeforces', 'codeforces.com');

-- Insert some sample problems/topics
INSERT INTO Problems (ProblemCode, Title, Topic, DifficultyLevel) VALUES 
('LOST001', 'Lost Laptop Charger', 'Electronics', 'Medium'),
('FOUND001', 'Found Mobile Phone', 'Electronics', 'Easy'),
('EVENT001', 'Annual Tech Fest', 'Events', 'Hard'),
('BORROW001', 'Need Calculator', 'Academics', 'Easy');