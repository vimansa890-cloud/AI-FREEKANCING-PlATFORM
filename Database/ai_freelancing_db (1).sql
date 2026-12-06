-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 05:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ai_freelancing_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `aiservice`
--

CREATE TABLE `aiservice` (
  `ServiceID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `DeliveryDays` int(11) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL,
  `Status` varchar(30) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `aiservice`
--

INSERT INTO `aiservice` (`ServiceID`, `Title`, `Description`, `Price`, `DeliveryDays`, `ImageURL`, `Status`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 'AI Chatbot Development', 'Custom AI chatbot development', 15000.00, 5, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(2, 'Machine Learning Model', 'Custom machine learning model creation', 25000.00, 10, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(3, 'Data Analysis Service', 'Professional data analysis', 10000.00, 3, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(4, 'Image Recognition System', 'AI image recognition solution', 30000.00, 12, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(5, 'NLP Solution', 'Natural language processing solution', 20000.00, 7, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(6, 'AI Content Generation', 'AI-powered content generation', 8000.00, 4, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(7, 'Predictive Analytics', 'Business prediction and analytics', 18000.00, 6, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(8, 'Python Automation', 'Python task automation service', 12000.00, 5, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(9, 'AI Recommendation System', 'Personalized recommendation system', 22000.00, 9, NULL, 'Active', '2026-12-05 14:57:25', NULL),
(10, 'Computer Vision Project', 'Computer vision development service', 35000.00, 14, NULL, 'Active', '2026-12-05 14:57:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `aiskill`
--

CREATE TABLE `aiskill` (
  `SkillID` int(11) NOT NULL,
  `SkillName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `IsActive` tinyint(1) NOT NULL,
  `CreatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aiskill`
--

INSERT INTO `aiskill` (`SkillID`, `SkillName`, `Description`, `IsActive`, `CreatedAt`) VALUES
(1, 'Machine Learning', 'Building machine learning models', 1, '2026-12-05 14:56:44'),
(2, 'Deep Learning', 'Deep neural network development', 1, '2026-12-05 14:56:44'),
(3, 'Natural Language Processing', 'Processing human language', 1, '2026-12-05 14:56:44'),
(4, 'Computer Vision', 'Image and video analysis', 1, '2026-12-05 14:56:44'),
(5, 'Data Analysis', 'Analyzing business data', 1, '2026-12-05 14:56:44'),
(6, 'Python Programming', 'Python software development', 1, '2026-12-05 14:56:44'),
(7, 'Chatbot Development', 'Creating AI chatbots', 1, '2026-12-05 14:56:44'),
(8, 'Generative AI', 'Developing generative AI solutions', 1, '2026-12-05 14:56:44'),
(9, 'Predictive Analytics', 'Predicting future trends', 1, '2026-12-05 14:56:44'),
(10, 'Robotics', 'AI-based robotics development', 1, '2026-12-05 14:56:44');

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `AssignmentID` int(11) NOT NULL,
  `ProposalID` int(11) NOT NULL,
  `AgreedAmount` decimal(10,2) NOT NULL,
  `AssignedAt` datetime NOT NULL,
  `DueAt` datetime NOT NULL,
  `CompletedAt` datetime DEFAULT NULL,
  `Status` varchar(30) NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`AssignmentID`, `ProposalID`, `AgreedAmount`, `AssignedAt`, `DueAt`, `CompletedAt`, `Status`, `UpdatedAt`) VALUES
(1, 1, 15000.00, '2026-12-05 15:01:51', '2026-12-12 15:01:51', NULL, 'In Progress', NULL),
(2, 2, 25000.00, '2026-12-05 15:01:51', '2026-12-15 15:01:51', NULL, 'In Progress', NULL),
(3, 3, 10000.00, '2026-12-05 15:01:51', '2026-12-10 15:01:51', NULL, 'In Progress', NULL),
(4, 4, 30000.00, '2026-12-05 15:01:51', '2026-12-19 15:01:51', NULL, 'In Progress', NULL),
(5, 5, 20000.00, '2026-12-05 15:01:51', '2026-12-17 15:01:51', NULL, 'In Progress', NULL),
(6, 6, 8000.00, '2026-12-05 15:01:51', '2026-12-09 15:01:51', NULL, 'In Progress', NULL),
(7, 7, 18000.00, '2026-12-05 15:01:51', '2026-12-14 15:01:51', NULL, 'In Progress', NULL),
(8, 8, 12000.00, '2026-12-05 15:01:51', '2026-12-11 15:01:51', NULL, 'In Progress', NULL),
(9, 9, 22000.00, '2026-12-05 15:01:51', '2026-12-16 15:01:51', NULL, 'In Progress', NULL),
(10, 10, 35000.00, '2026-12-05 15:01:51', '2026-12-20 15:01:51', NULL, 'In Progress', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `ClientID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `ClientType` varchar(50) NOT NULL,
  `OrganizationName` varchar(150) DEFAULT NULL,
  `Industry` varchar(100) DEFAULT NULL,
  `WebsiteURL` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`ClientID`, `UserID`, `ClientType`, `OrganizationName`, `Industry`, `WebsiteURL`, `Description`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 1, 'Individual', NULL, 'Technology', NULL, 'Individual client', '2026-12-05 14:56:01', NULL),
(2, 2, 'Company', 'Tech Solutions', 'IT', 'https://techsolutions.com', 'IT company', '2026-12-05 14:56:01', NULL),
(3, 3, 'Individual', NULL, 'Education', NULL, 'Education client', '2026-12-05 14:56:01', NULL),
(4, 4, 'Company', 'Creative Studio', 'Design', 'https://creativestudio.com', 'Design company', '2026-12-05 14:56:01', NULL),
(5, 5, 'Company', 'Data Systems', 'Technology', NULL, 'Data solutions company', '2026-12-05 14:56:01', NULL),
(6, 6, 'Individual', NULL, 'Marketing', NULL, 'Marketing client', '2026-12-05 14:56:01', NULL),
(7, 7, 'Company', 'Smart Business', 'Business', NULL, 'Business organization', '2026-12-05 14:56:01', NULL),
(8, 8, 'Individual', NULL, 'Finance', NULL, 'Finance client', '2026-12-05 14:56:01', NULL),
(9, 9, 'Company', 'Digital World', 'IT', 'https://digitalworld.com', 'Digital services company', '2026-12-05 14:56:01', NULL),
(10, 10, 'Individual', NULL, 'Healthcare', NULL, 'Healthcare client', '2026-12-05 14:56:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `freelancer`
--

CREATE TABLE `freelancer` (
  `FreelancerID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `ProfessionalTitle` varchar(100) NOT NULL,
  `Biography` text DEFAULT NULL,
  `YearsOfExperience` int(11) NOT NULL,
  `PortfolioURL` varchar(255) DEFAULT NULL,
  `IsAvailable` tinyint(1) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `freelancer`
--

INSERT INTO `freelancer` (`FreelancerID`, `UserID`, `ProfessionalTitle`, `Biography`, `YearsOfExperience`, `PortfolioURL`, `IsAvailable`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 1, 'AI Developer', 'Experienced AI developer', 3, 'https://portfolio1.com', 1, '2026-12-05 14:54:40', NULL),
(2, 2, 'Web Developer', 'Website development expert', 2, 'https://portfolio2.com', 1, '2026-12-05 14:54:40', NULL),
(3, 3, 'Data Analyst', 'Data analysis specialist', 4, 'https://portfolio3.com', 1, '2026-12-05 14:54:40', NULL),
(4, 4, 'Machine Learning Engineer', 'Machine learning expert', 5, NULL, 1, '2026-12-05 14:54:40', NULL),
(5, 5, 'Graphic Designer', 'Creative designer', 2, NULL, 1, '2026-12-05 14:54:40', NULL),
(6, 6, 'Python Developer', 'Python programming expert', 3, NULL, 1, '2026-12-05 14:54:40', NULL),
(7, 7, 'UI UX Designer', 'User interface designer', 1, NULL, 1, '2026-12-05 14:54:40', NULL),
(8, 8, 'PHP Developer', 'PHP development expert', 4, NULL, 1, '2026-12-05 14:54:40', NULL),
(9, 9, 'Software Developer', 'Software development specialist', 6, NULL, 1, '2026-12-05 14:54:40', NULL),
(10, 10, 'AI Consultant', 'AI solutions consultant', 3, NULL, 1, '2026-12-05 14:54:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `freelancerservice`
--

CREATE TABLE `freelancerservice` (
  `FreelancerID` int(11) NOT NULL,
  `ServiceID` int(11) NOT NULL,
  `AddedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `freelancerservice`
--

INSERT INTO `freelancerservice` (`FreelancerID`, `ServiceID`, `AddedAt`) VALUES
(1, 1, '2026-12-05 14:59:01'),
(2, 2, '2026-12-05 14:59:01'),
(3, 3, '2026-12-05 14:59:01'),
(4, 4, '2026-12-05 14:59:01'),
(5, 5, '2026-12-05 14:59:01'),
(6, 6, '2026-12-05 14:59:01'),
(7, 7, '2026-12-05 14:59:01'),
(8, 8, '2026-12-05 14:59:01'),
(9, 9, '2026-12-05 14:59:01'),
(10, 10, '2026-12-05 14:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `freelancerskill`
--

CREATE TABLE `freelancerskill` (
  `FreelancerID` int(11) NOT NULL,
  `SkillID` int(11) NOT NULL,
  `ProficiencyLevel` varchar(50) NOT NULL,
  `YearsOfExperience` int(11) NOT NULL,
  `AddedAt` datetime NOT NULL
) ;

--
-- Dumping data for table `freelancerskill`
--

INSERT INTO `freelancerskill` (`FreelancerID`, `SkillID`, `ProficiencyLevel`, `YearsOfExperience`, `AddedAt`) VALUES
(1, 1, 'Expert', 3, '2026-12-05 14:58:27'),
(2, 6, 'Advanced', 2, '2026-12-05 14:58:27'),
(3, 5, 'Expert', 4, '2026-12-05 14:58:27'),
(4, 2, 'Advanced', 5, '2026-12-05 14:58:27'),
(5, 4, 'Intermediate', 2, '2026-12-05 14:58:27'),
(6, 6, 'Expert', 3, '2026-12-05 14:58:27'),
(7, 3, 'Intermediate', 1, '2026-12-05 14:58:27'),
(8, 7, 'Advanced', 4, '2026-12-05 14:58:27'),
(9, 8, 'Expert', 6, '2026-12-05 14:58:27'),
(10, 9, 'Advanced', 3, '2026-12-05 14:58:27');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `AssignmentID` int(11) NOT NULL,
  `TransactionReference` varchar(100) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `Status` varchar(30) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `PaidAt` datetime DEFAULT NULL,
  `RefundedAt` datetime DEFAULT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`PaymentID`, `AssignmentID`, `TransactionReference`, `Amount`, `PaymentMethod`, `Status`, `CreatedAt`, `PaidAt`, `RefundedAt`, `UpdatedAt`) VALUES
(1, 1, 'TXN001', 15000.00, 'Bank Transfer', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(2, 2, 'TXN002', 25000.00, 'Credit Card', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(3, 3, 'TXN003', 10000.00, 'PayPal', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(4, 4, 'TXN004', 30000.00, 'Bank Transfer', 'Pending', '2026-12-05 15:02:16', NULL, NULL, NULL),
(5, 5, 'TXN005', 20000.00, 'Credit Card', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(6, 6, 'TXN006', 8000.00, 'PayPal', 'Pending', '2026-12-05 15:02:16', NULL, NULL, NULL),
(7, 7, 'TXN007', 18000.00, 'Bank Transfer', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(8, 8, 'TXN008', 12000.00, 'Credit Card', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL),
(9, 9, 'TXN009', 22000.00, 'PayPal', 'Pending', '2026-12-05 15:02:16', NULL, NULL, NULL),
(10, 10, 'TXN010', 35000.00, 'Bank Transfer', 'Completed', '2026-12-05 15:02:16', '2026-12-05 15:02:16', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `ProjectID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `ProjectType` varchar(100) NOT NULL,
  `Budget` decimal(10,2) NOT NULL,
  `Deadline` date NOT NULL,
  `Status` varchar(30) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`ProjectID`, `ClientID`, `Title`, `Description`, `ProjectType`, `Budget`, `Deadline`, `Status`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 1, 'AI Chatbot Project', 'Develop an AI chatbot', 'AI Development', 50000.00, '2027-01-15', 'Open', '2026-12-05 14:57:58', NULL),
(2, 2, 'Website Development', 'Create a business website', 'Web Development', 40000.00, '2027-01-20', 'Open', '2026-12-05 14:57:58', NULL),
(3, 3, 'Data Analysis Project', 'Analyze customer data', 'Data Analysis', 30000.00, '2027-02-01', 'Open', '2026-12-05 14:57:58', NULL),
(4, 4, 'Image Recognition', 'Build an image recognition system', 'Machine Learning', 60000.00, '2027-02-10', 'Open', '2026-12-05 14:57:58', NULL),
(5, 5, 'NLP Application', 'Develop an NLP application', 'AI Development', 45000.00, '2027-02-15', 'Open', '2026-12-05 14:57:58', NULL),
(6, 6, 'Python Automation', 'Automate business tasks', 'Programming', 25000.00, '2027-02-20', 'Open', '2026-12-05 14:57:58', NULL),
(7, 7, 'Prediction System', 'Build a prediction system', 'AI Development', 55000.00, '2027-03-01', 'Open', '2026-12-05 14:57:58', NULL),
(8, 8, 'Mobile App Design', 'Design a mobile application', 'UI UX Design', 35000.00, '2027-03-05', 'Open', '2026-12-05 14:57:58', NULL),
(9, 9, 'Recommendation System', 'Develop a recommendation system', 'Machine Learning', 70000.00, '2027-03-15', 'Open', '2026-12-05 14:57:58', NULL),
(10, 10, 'Computer Vision App', 'Create a computer vision application', 'AI Development', 80000.00, '2027-03-20', 'Open', '2026-12-05 14:57:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projectrequirement`
--

CREATE TABLE `projectrequirement` (
  `RequirementID` int(11) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `RequirementTitle` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `IsMandatory` tinyint(1) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projectrequirement`
--

INSERT INTO `projectrequirement` (`RequirementID`, `ProjectID`, `RequirementTitle`, `Description`, `IsMandatory`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 1, 'Chatbot Interface', 'Create a user-friendly chatbot interface', 1, '2026-12-05 15:00:34', NULL),
(2, 2, 'Responsive Design', 'Website must support mobile devices', 1, '2026-12-05 15:00:34', NULL),
(3, 3, 'Data Cleaning', 'Clean the provided dataset', 1, '2026-12-05 15:00:34', NULL),
(4, 4, 'Image Dataset', 'Prepare an image dataset', 1, '2026-12-05 15:00:34', NULL),
(5, 5, 'Language Support', 'Support English language processing', 1, '2026-12-05 15:00:34', NULL),
(6, 6, 'Automation Script', 'Create Python automation scripts', 1, '2026-12-05 15:00:34', NULL),
(7, 7, 'Prediction Accuracy', 'Provide accurate predictions', 1, '2026-12-05 15:00:34', NULL),
(8, 8, 'Modern Interface', 'Design a modern application interface', 1, '2026-12-05 15:00:34', NULL),
(9, 9, 'Recommendation Engine', 'Develop a recommendation algorithm', 1, '2026-12-05 15:00:34', NULL),
(10, 10, 'Image Processing', 'Implement image processing features', 1, '2026-12-05 15:00:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projectservice`
--

CREATE TABLE `projectservice` (
  `ProjectID` int(11) NOT NULL,
  `ServiceID` int(11) NOT NULL,
  `AgreedPrice` decimal(10,2) NOT NULL,
  `ServiceStatus` varchar(30) NOT NULL,
  `AddedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `projectservice`
--

INSERT INTO `projectservice` (`ProjectID`, `ServiceID`, `AgreedPrice`, `ServiceStatus`, `AddedAt`, `UpdatedAt`) VALUES
(1, 1, 15000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(2, 2, 25000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(3, 3, 10000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(4, 4, 30000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(5, 5, 20000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(6, 6, 8000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(7, 7, 18000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(8, 8, 12000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(9, 9, 22000.00, 'Pending', '2026-12-05 15:00:05', NULL),
(10, 10, 35000.00, 'Pending', '2026-12-05 15:00:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `projectskill`
--

CREATE TABLE `projectskill` (
  `ProjectID` int(11) NOT NULL,
  `SkillID` int(11) NOT NULL,
  `MinimumProficiency` varchar(50) DEFAULT NULL,
  `IsMandatory` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projectskill`
--

INSERT INTO `projectskill` (`ProjectID`, `SkillID`, `MinimumProficiency`, `IsMandatory`) VALUES
(1, 1, 'Advanced', 1),
(2, 6, 'Intermediate', 1),
(3, 5, 'Advanced', 1),
(4, 2, 'Expert', 1),
(5, 3, 'Advanced', 1),
(6, 6, 'Intermediate', 1),
(7, 9, 'Advanced', 1),
(8, 4, 'Intermediate', 0),
(9, 8, 'Expert', 1),
(10, 10, 'Advanced', 1);

-- --------------------------------------------------------

--
-- Table structure for table `proposal`
--

CREATE TABLE `proposal` (
  `ProposalID` int(11) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `FreelancerID` int(11) NOT NULL,
  `CoverLetter` text NOT NULL,
  `ProposedAmount` decimal(10,2) NOT NULL,
  `EstimatedDeliveryDays` int(11) NOT NULL,
  `Status` varchar(30) NOT NULL,
  `SubmittedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL,
  `DecisionAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `proposal`
--

INSERT INTO `proposal` (`ProposalID`, `ProjectID`, `FreelancerID`, `CoverLetter`, `ProposedAmount`, `EstimatedDeliveryDays`, `Status`, `SubmittedAt`, `UpdatedAt`, `DecisionAt`) VALUES
(1, 1, 1, 'I can develop a professional AI chatbot.', 15000.00, 7, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(2, 2, 2, 'I can create a responsive website.', 25000.00, 10, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(3, 3, 3, 'I can analyze and clean your dataset.', 10000.00, 5, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(4, 4, 4, 'I can build an image recognition system.', 30000.00, 14, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(5, 5, 5, 'I can develop an NLP application.', 20000.00, 12, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(6, 6, 6, 'I can automate tasks using Python.', 8000.00, 4, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(7, 7, 7, 'I can develop a prediction model.', 18000.00, 9, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(8, 8, 8, 'I can design a modern mobile interface.', 12000.00, 6, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(9, 9, 9, 'I can build an AI recommendation system.', 22000.00, 11, 'Pending', '2026-12-05 15:01:08', NULL, NULL),
(10, 10, 10, 'I can develop a computer vision application.', 35000.00, 15, 'Pending', '2026-12-05 15:01:08', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `ReviewID` int(11) NOT NULL,
  `AssignmentID` int(11) NOT NULL,
  `ReviewerUserID` int(11) NOT NULL,
  `Rating` int(11) NOT NULL,
  `Comment` text DEFAULT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`ReviewID`, `AssignmentID`, `ReviewerUserID`, `Rating`, `Comment`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 1, 1, 5, 'Excellent work and professional service.', '2026-12-05 15:02:59', NULL),
(2, 2, 2, 4, 'Very good website development.', '2026-12-05 15:02:59', NULL),
(3, 3, 3, 5, 'Great data analysis service.', '2026-12-05 15:02:59', NULL),
(4, 4, 4, 4, 'Good image recognition system.', '2026-12-05 15:02:59', NULL),
(5, 5, 5, 5, 'Excellent NLP application.', '2026-12-05 15:02:59', NULL),
(6, 6, 6, 4, 'Good Python automation work.', '2026-12-05 15:02:59', NULL),
(7, 7, 7, 5, 'Very accurate prediction model.', '2026-12-05 15:02:59', NULL),
(8, 8, 8, 4, 'Creative and modern design.', '2026-12-05 15:02:59', NULL),
(9, 9, 9, 5, 'Excellent recommendation system.', '2026-12-05 15:02:59', NULL),
(10, 10, 10, 4, 'Good computer vision application.', '2026-12-05 15:02:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `useraccount`
--

CREATE TABLE `useraccount` (
  `UserID` int(11) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `FirstName` varchar(100) NOT NULL,
  `LastName` varchar(100) NOT NULL,
  `PhoneNumber` varchar(20) DEFAULT NULL,
  `AccountStatus` varchar(30) NOT NULL,
  `EmailVerified` tinyint(1) NOT NULL,
  `CreatedAt` datetime NOT NULL,
  `UpdatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `useraccount`
--

INSERT INTO `useraccount` (`UserID`, `Email`, `PasswordHash`, `FirstName`, `LastName`, `PhoneNumber`, `AccountStatus`, `EmailVerified`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 'john@gmail.com', 'hash001', 'John', 'Perera', '0711111111', 'Active', 1, '2026-12-05 14:47:44', NULL),
(2, 'sara@gmail.com', 'hash002', 'Sara', 'Fernando', '0722222222', 'Active', 1, '2026-12-05 14:47:44', NULL),
(3, 'david@gmail.com', 'hash003', 'David', 'Silva', '0733333333', 'Active', 1, '2026-12-05 14:47:44', NULL),
(4, 'nimal@gmail.com', 'hash004', 'Nimal', 'Perera', '0744444444', 'Active', 1, '2026-12-05 14:47:44', NULL),
(5, 'kamal@gmail.com', 'hash005', 'Kamal', 'Jayasinghe', '0755555555', 'Active', 1, '2026-12-05 14:47:44', NULL),
(6, 'amanda@gmail.com', 'hash006', 'Amanda', 'Dias', '0766666666', 'Active', 1, '2026-12-05 14:47:44', NULL),
(7, 'ravi@gmail.com', 'hash007', 'Ravi', 'Kumar', '0777777777', 'Active', 1, '2026-12-05 14:47:44', NULL),
(8, 'tharushi@gmail.com', 'hash008', 'Tharushi', 'Silva', '0788888888', 'Active', 1, '2026-12-05 14:47:44', NULL),
(9, 'kasun@gmail.com', 'hash009', 'Kasun', 'Perera', '0700000000', 'Active', 1, '2026-12-05 14:47:44', NULL),
(10, 'maya@gmail.com', 'hash010', 'Maya', 'Fernando', '0712345678', 'Active', 1, '2026-12-05 14:47:44', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aiservice`
--
ALTER TABLE `aiservice`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `aiskill`
--
ALTER TABLE `aiskill`
  ADD PRIMARY KEY (`SkillID`),
  ADD UNIQUE KEY `SkillName` (`SkillName`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`AssignmentID`),
  ADD UNIQUE KEY `ProposalID` (`ProposalID`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`ClientID`),
  ADD UNIQUE KEY `UserID` (`UserID`);

--
-- Indexes for table `freelancer`
--
ALTER TABLE `freelancer`
  ADD PRIMARY KEY (`FreelancerID`),
  ADD UNIQUE KEY `UserID` (`UserID`);

--
-- Indexes for table `freelancerservice`
--
ALTER TABLE `freelancerservice`
  ADD PRIMARY KEY (`FreelancerID`,`ServiceID`),
  ADD KEY `fk_fserv_service` (`ServiceID`);

--
-- Indexes for table `freelancerskill`
--
ALTER TABLE `freelancerskill`
  ADD PRIMARY KEY (`FreelancerID`,`SkillID`),
  ADD KEY `fk_fs_skill` (`SkillID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`),
  ADD UNIQUE KEY `TransactionReference` (`TransactionReference`),
  ADD KEY `fk_payment_assignment` (`AssignmentID`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`ProjectID`),
  ADD KEY `fk_project_client` (`ClientID`);

--
-- Indexes for table `projectrequirement`
--
ALTER TABLE `projectrequirement`
  ADD PRIMARY KEY (`RequirementID`),
  ADD KEY `fk_requirement_project` (`ProjectID`);

--
-- Indexes for table `projectservice`
--
ALTER TABLE `projectservice`
  ADD PRIMARY KEY (`ProjectID`,`ServiceID`),
  ADD KEY `fk_pserv_service` (`ServiceID`);

--
-- Indexes for table `projectskill`
--
ALTER TABLE `projectskill`
  ADD PRIMARY KEY (`ProjectID`,`SkillID`),
  ADD KEY `fk_ps_skill` (`SkillID`);

--
-- Indexes for table `proposal`
--
ALTER TABLE `proposal`
  ADD PRIMARY KEY (`ProposalID`),
  ADD KEY `fk_proposal_project` (`ProjectID`),
  ADD KEY `fk_proposal_freelancer` (`FreelancerID`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`ReviewID`),
  ADD KEY `fk_review_assignment` (`AssignmentID`),
  ADD KEY `fk_review_user` (`ReviewerUserID`);

--
-- Indexes for table `useraccount`
--
ALTER TABLE `useraccount`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aiservice`
--
ALTER TABLE `aiservice`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `aiskill`
--
ALTER TABLE `aiskill`
  MODIFY `SkillID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `AssignmentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `ClientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `freelancer`
--
ALTER TABLE `freelancer`
  MODIFY `FreelancerID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `ProjectID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projectrequirement`
--
ALTER TABLE `projectrequirement`
  MODIFY `RequirementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `proposal`
--
ALTER TABLE `proposal`
  MODIFY `ProposalID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `useraccount`
--
ALTER TABLE `useraccount`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignment`
--
ALTER TABLE `assignment`
  ADD CONSTRAINT `fk_assignment_proposal` FOREIGN KEY (`ProposalID`) REFERENCES `proposal` (`ProposalID`);

--
-- Constraints for table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `fk_client_user` FOREIGN KEY (`UserID`) REFERENCES `useraccount` (`UserID`);

--
-- Constraints for table `freelancer`
--
ALTER TABLE `freelancer`
  ADD CONSTRAINT `fk_freelancer_user` FOREIGN KEY (`UserID`) REFERENCES `useraccount` (`UserID`);

--
-- Constraints for table `freelancerservice`
--
ALTER TABLE `freelancerservice`
  ADD CONSTRAINT `fk_fserv_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`),
  ADD CONSTRAINT `fk_fserv_service` FOREIGN KEY (`ServiceID`) REFERENCES `aiservice` (`ServiceID`);

--
-- Constraints for table `freelancerskill`
--
ALTER TABLE `freelancerskill`
  ADD CONSTRAINT `fk_fs_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`),
  ADD CONSTRAINT `fk_fs_skill` FOREIGN KEY (`SkillID`) REFERENCES `aiskill` (`SkillID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_assignment` FOREIGN KEY (`AssignmentID`) REFERENCES `assignment` (`AssignmentID`);

--
-- Constraints for table `project`
--
ALTER TABLE `project`
  ADD CONSTRAINT `fk_project_client` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`);

--
-- Constraints for table `projectrequirement`
--
ALTER TABLE `projectrequirement`
  ADD CONSTRAINT `fk_requirement_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`);

--
-- Constraints for table `projectservice`
--
ALTER TABLE `projectservice`
  ADD CONSTRAINT `fk_pserv_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`),
  ADD CONSTRAINT `fk_pserv_service` FOREIGN KEY (`ServiceID`) REFERENCES `aiservice` (`ServiceID`);

--
-- Constraints for table `projectskill`
--
ALTER TABLE `projectskill`
  ADD CONSTRAINT `fk_ps_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`),
  ADD CONSTRAINT `fk_ps_skill` FOREIGN KEY (`SkillID`) REFERENCES `aiskill` (`SkillID`);

--
-- Constraints for table `proposal`
--
ALTER TABLE `proposal`
  ADD CONSTRAINT `fk_proposal_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`),
  ADD CONSTRAINT `fk_proposal_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_assignment` FOREIGN KEY (`AssignmentID`) REFERENCES `assignment` (`AssignmentID`),
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`ReviewerUserID`) REFERENCES `useraccount` (`UserID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
