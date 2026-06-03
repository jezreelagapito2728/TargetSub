-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2023 at 12:19 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `subscriptionplans`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id` int(25) NOT NULL,
  `firstname` varchar(225) NOT NULL,
  `lastname` varchar(225) NOT NULL,
  `address` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `Cpassword` varchar(225) NOT NULL,
  `CardNumber` int(225) NOT NULL,
  `CVC` int(225) NOT NULL,
  `Balance` int(225) NOT NULL,
  `image1` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id`, `firstname`, `lastname`, `address`, `username`, `password`, `Cpassword`, `CardNumber`, `CVC`, `Balance`, `image1`) VALUES
(12, 'Jezreel', 'Agapito', 'blk 24 lot 39 Sorrento Village', 'yii', 'yii', 'yii', 123456, 1234, 6636, 'images1/a84d6eca1f3c7e9e5d29395e60925cebDSC_0018.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` int(25) NOT NULL,
  `RootName` varchar(225) NOT NULL,
  `Name` varchar(225) NOT NULL,
  `Plan` varchar(225) NOT NULL,
  `Price` int(25) NOT NULL,
  `Per` varchar(225) NOT NULL,
  `Desc1` varchar(225) NOT NULL,
  `Desc2` varchar(225) NOT NULL,
  `Desc3` varchar(225) NOT NULL,
  `Desc4` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `RootName`, `Name`, `Plan`, `Price`, `Per`, `Desc1`, `Desc2`, `Desc3`, `Desc4`) VALUES
(1, 'Netflix', 'Netflix', 'Christmas Discount', 150, '2 Months', 'Watch on your laptop and TV', 'Watch on your mobile phone and tablet', 'Unlimited movies and TV shows', 'Screens you can watch at the same time(1) </'),
(2, 'HBO ', 'HBO GO', 'Christmas Sale', 90, '2 months', 'All of HBO', 'Stream on Phone, TV, Tablet and Laptop', 'Stream Live Episodes', 'TV Package'),
(3, 'Disney ', 'Disney Plus', 'Christmas Sale', 55, '2 months', 'Watch all our episodes/movies', 'Download and watch offline', 'Concurrent streaming (4 screens)', 'Up to 4k Ultra HD');

-- --------------------------------------------------------

--
-- Table structure for table `pay`
--

CREATE TABLE `pay` (
  `id` int(25) NOT NULL,
  `CardNumber` int(25) NOT NULL,
  `CardHolder` int(25) NOT NULL,
  `Expires` date NOT NULL,
  `CVC` int(25) NOT NULL,
  `username` varchar(225) NOT NULL,
  `rootname` varchar(225) NOT NULL,
  `name` varchar(225) NOT NULL,
  `plan_name` varchar(225) NOT NULL,
  `price` int(25) NOT NULL,
  `per` varchar(225) NOT NULL,
  `desc1` varchar(225) NOT NULL,
  `desc2` varchar(225) NOT NULL,
  `desc3` varchar(225) NOT NULL,
  `desc4` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pay`
--

INSERT INTO `pay` (`id`, `CardNumber`, `CardHolder`, `Expires`, `CVC`, `username`, `rootname`, `name`, `plan_name`, `price`, `per`, `desc1`, `desc2`, `desc3`, `desc4`) VALUES
(14, 123456, 8645, '2023-12-07', 1234, 'yii', 'HBO', 'HBO Go', '3 Months Plan', 399, 'Monthly', 'Download Videos from go', 'Multi Language Subtitle', '6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO', 'Etc.'),
(15, 123456, 895, '2023-12-08', 1234, 'yii', 'Scribd', 'Scribd', 'Scribd Monthly', 450, 'Monthly', 'Offline Access', 'Mobile Apps', 'Magazines and Periodicals', 'Sheet Music and Documents');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(25) NOT NULL,
  `RootName` varchar(225) NOT NULL,
  `Name` varchar(225) NOT NULL,
  `Plan` varchar(225) NOT NULL,
  `Price` int(25) NOT NULL,
  `Per` varchar(225) NOT NULL,
  `Desc1` varchar(225) NOT NULL,
  `Desc2` varchar(225) NOT NULL,
  `Desc3` varchar(225) NOT NULL,
  `Desc4` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `RootName`, `Name`, `Plan`, `Price`, `Per`, `Desc1`, `Desc2`, `Desc3`, `Desc4`) VALUES
(1, 'Netflix', 'Netflix', 'Basic', 99, 'Monthly', 'Unlimited movies, TV shows, and mobile games.', 'Ad-free TV shows and movies.', 'Download on 1 supported device at a time', 'Watch on 1 supported device at a time'),
(2, 'Netflix', 'Netflix', 'Standard', 129, 'Monthly', 'Watch in Full HD', 'Unlimited movies, TV shows, and mobile games', 'Ad-free TV shows and movies', 'Download on 2 supported devices at a time'),
(3, 'Netflix', 'Netflix', 'Premium', 159, 'Monthly', 'Watch in Ultra HD', 'Unlimited movies, TV shows, and mobile games', 'Ad-free TV shows and movies', 'Download on 4 supported devices at a time'),
(4, 'HBO', 'HBO Go', 'Monthly Plan', 199, 'Monthly', 'Download Videos from go', 'Multi Language Subtitle', '6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO', 'Etc.'),
(5, 'HBO', 'HBO Go', '3 Months Plan', 399, 'Monthly', 'Download Videos from go', 'Multi Language Subtitle', '6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO', 'Etc.'),
(6, 'HBO', 'HBO Go', '12 Months', 999, 'Year', 'Download Videos from go', 'Multi Language Subtitle', '6 Live TV channels: HBO, HBO Hits, HBO Family, HBO Signature, Cinemax, Red by HBO', 'Etc.'),
(7, 'Disney Plus', 'Disney Plus', 'Mobile', 150, 'Monthly', 'Watch across devices: Phone and Tablet', 'Maximum video quality: Up to 720p HD', 'Concurrent streaming: 1 screen', 'Download and watch select content offline'),
(8, 'Disney Plus', 'Disney Plus', 'Premium', 359, 'Monthly', 'Watch across devices: Phone, Tablet, Laptop, and TV', 'Maximum video quality: Up to 2160p Ultra HD', 'Concurrent streaming: 4 screens', 'Download and watch select content offline'),
(9, 'Disney', 'Disney Plus', 'Premium', 400, 'Month', 'Watch in Ultra HD', 'Unlimited movies, TV shows, and mobile games', 'Ad-free TV shows and movies', ' Download on 4 supported devices at a time'),
(10, 'Spotify', 'Spotify Premium', 'Mini', 7, 'Day', 'Ad-free music listening on mobile', 'Group Session', 'Download 30 songs on 1 mobile device.', 'Etc.'),
(11, 'Spotify', 'Spotify Premium', 'Individual', 100, 'Monthly', 'Ad-free music listening', 'Play songs in any order', 'Play anywhere - even offline', 'Etc.'),
(12, 'Spotify', 'Spotify Premium', 'Family', 259, 'Monthly', '6 Premium accounts for family members living under one roof', 'Block explicit music.', 'Play songs in any order', 'Etc.'),
(13, 'Crunchyroll', 'Crunchyroll Premium', 'Fan', 79, 'Monthly', 'Unlimited access to the Crunchyroll library', 'Access to digital manga (manga is only available in English)', 'New episodes one hour after Japan', 'No Ads'),
(14, 'Crunchyroll', 'Crunchyroll Premium', 'Mega Fan 1', 99, 'Month', 'No Ads and Unlimited access to the Crunchyroll library', 'Offline Viewing', 'Access to digital manga (manga is only available in English)', 'New episodes one hour after Japan'),
(15, 'Crunchyroll', 'Crunchyroll Premium', 'Mega Fan 2', 899, 'Year', 'No Ads and Unlimited access to the Crunchyroll library', 'Offline Viewing and New episodes one hour after Japan', 'Access to digital manga (manga is only available in English)', '16% discount on Monthly Plan (billed every 12-months)'),
(16, 'Amazon', 'Amazon Prime', 'Prime Monthly', 599, 'Monthly', 'Free and Fast Delivery', 'Popular Movies and Shows', 'All the music + top Podcast ads free', 'Etc'),
(17, 'Amazon', 'Amazon Prime', 'Prime Annual', 1999, 'Year', 'Free and Fast Delivery', 'Popular Movies and Shows', 'All the music + top Podcast ads free', 'Etc'),
(18, 'Amazon', 'Amazon Prime', 'Prime Student', 427, 'Monthly', 'Free and Fast Delivery', 'Popular Movies and Shows', 'try on clothes at home before you buy', 'Grab unlimited photo storage'),
(19, 'Quillbot', 'Quillbot Premium', 'Semi Annual', 20, 'Week', 'Unlimited Words in Paraphraser', 'Unlimited Custom 8 predefined modes', 'Full use of Synonym Slider', 'Unlimited Freeze Words'),
(20, 'Quillbot', 'Quillbot Premium', 'Annual', 100, '2 Weeks', '6,000 words in Summarizer', 'Faster processing speed', 'Recommended Rewrites', 'Compare Modes'),
(21, 'Quillbot', 'Quillbot Premium', 'Monthly', 150, 'Month', 'Paraphrase more text at once to finish writing faster', 'Tailor your text and rewrite with unlimited Custom', 'Use Tone insights', 'Paraphraser History'),
(22, 'Grammarly', 'Grammarly Premium', 'Per Day', 10, 'Day', 'Generative AI assistance', 'Writing suggestions', 'Security', 'Unlimited Freeze Words'),
(23, 'Grammarly', 'Grammarly Premium', 'Weekly', 60, 'Week', 'Paraphrase more text at once to finish writing faster', 'Tailor your text and rewrite with unlimited Custom', 'Use Tone insights', 'Paraphraser History'),
(24, 'Grammarly', 'Grammarly Premium', 'Business', 150, 'Month', 'Style guide', 'Snippets', 'Brand Tone', 'Analytics dashboard'),
(25, 'Canva', 'Canva Pro', 'Weekly', 70, 'Week', 'Unlimited Access to Premium Template', '1 Million Premium Videos, Audio, Graphics and more', 'Remove image and video Background', 'Cloud Storage (1TB)'),
(26, 'Canva', 'Canva Pro', 'Canva Pro', 399, 'Month', 'Unlimited Access to Premium Template', '100+ Million Premium Videos, Audio, Graphics and more', 'Remove image and video Background', 'Cloud Storage (3TB)'),
(27, 'Canva', 'Canva Pro', 'Canva Per Year', 1599, 'Year', 'Unlimited Access to Premium Template', '100+ Million Premium Videos, Audio, Graphics and more', 'Remove image and video Background', 'Cloud Storage'),
(28, 'Microsoft', 'Microsoft Premium', 'Annual', 150, '2 Weeks', '50 GB storage for email, contacts and calendars', 'Microsoft 365 Online: get popular web apps like Excel, Word, and PowerPoint', 'Meet, chat and collaborate with your team, customers or suppliers with Microsoft Teams', 'Professional email using your domain name'),
(29, 'Microsoft', 'Microsoft Premium', '350 Pro', 450, 'Month', '50 GB storage for email, contacts and calendars', 'Microsoft 365 Online: get popular web apps like Excel, Word, and PowerPoint', 'Meet, chat and collaborate with your team, customers or suppliers with Microsoft Teams', 'Professional email using your domain name'),
(30, 'Microsoft', 'Microsoft Premium', 'Microsoft 360', 3490, 'Year', '50 GB storage for email, contacts and calendars', 'Microsoft 365 Online: get popular web apps like Excel, Word, and PowerPoint', 'Meet, chat and collaborate with your team, customers or suppliers with Microsoft Teams', 'Professional email using your domain name'),
(31, 'Scribd', 'Scribd', 'One-Day', 50, 'Day', 'Extensive Content Library', 'Unlimited Access', 'Audiobooks and Ebooks', 'Personalized Recommendations'),
(32, 'Scribd', 'Scribd', 'Scribd Monthly', 450, 'Monthly', 'Offline Access', 'Mobile Apps', 'Magazines and Periodicals', 'Sheet Music and Documents'),
(33, 'Scribd', 'Scribd', 'Scribd Yearly', 5490, 'Year', 'Offline Access', 'Mobile Apps', 'Extensive Content Library', 'Unlimited Access'),
(34, 'Quizlet', 'Quizlet Premium', 'Quizlet 4 Days', 50, '4 Days', 'Millions of textbook solutions', 'Unlimited access to the Q&A library', 'Ad-free studying', 'Quizlet app'),
(35, 'Quizlet', 'Quizlet Premium', 'Quizlet Monthly', 450, 'Monthly', 'Millions of flashcard sets', 'Learn and Test adaptive study modes', 'Advanced creation tools', 'Memory Score with scheduled review'),
(36, 'Quizlet', 'Quizlet Premium', 'Quizlet Yearly', 2490, 'Year', 'Homework solutions created and verified by experts', 'Go beyond answers with comprehensive breakdowns', 'Enjoy 100% ad-free studying when you upgrade to Quizlet Plus', 'Study anytime, anywhere with the Quizlet app');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pay`
--
ALTER TABLE `pay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pay`
--
ALTER TABLE `pay`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1002;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
