-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 01, 2026 at 06:11 PM
-- Server version: 5.7.44
-- PHP Version: 8.1.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vegavruddhi_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'Admin', 'admin@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b');

-- --------------------------------------------------------

--
-- Table structure for table `businessenquiry`
--

CREATE TABLE `businessenquiry` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` text,
  `phone` text,
  `email` text,
  `companyname` text,
  `message` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `businessenquiry`
--

INSERT INTO `businessenquiry` (`id`, `status`, `slug`, `created_at`, `name`, `phone`, `email`, `companyname`, `message`) VALUES
(1, 1, NULL, '2025-12-26 17:43:53', 'Rahul Sinha', '7481018701', 'rs2074@gmail.com', 'Netambit', 'I need urgent job with good salary'),
(2, 1, NULL, '2025-12-27 09:09:26', '', '', '', '', ''),
(3, 1, NULL, '2025-12-28 04:26:53', '', '', '', '', ''),
(4, 1, NULL, '2026-01-03 14:53:57', '', '', '', '', ''),
(5, 1, NULL, '2026-01-04 00:16:27', '', '', '', '', ''),
(6, 1, NULL, '2026-01-10 15:22:53', '', '', '', '', ''),
(7, 1, NULL, '2026-01-11 00:14:48', '', '', '', '', ''),
(8, 1, NULL, '2026-01-17 05:02:45', '', '', '', '', ''),
(9, 1, NULL, '2026-01-18 03:42:20', '', '', '', '', ''),
(10, 1, NULL, '2026-01-24 14:34:59', '', '', '', '', ''),
(11, 1, NULL, '2026-01-24 23:14:36', '', '', '', '', ''),
(12, 1, NULL, '2026-01-29 21:18:08', '', '', '', '', ''),
(13, 1, NULL, '2026-01-29 21:18:11', '', '', '', '', ''),
(14, 1, NULL, '2026-01-29 21:18:13', '', '', '', '', ''),
(15, 1, NULL, '2026-01-29 21:18:16', '', '', '', '', ''),
(16, 1, NULL, '2026-01-29 21:18:18', '', '', '', '', ''),
(17, 1, NULL, '2026-01-29 21:18:21', '', '', '', '', ''),
(18, 1, NULL, '2026-01-30 01:12:19', '', '', '', '', ''),
(19, 1, NULL, '2026-01-30 02:03:21', '', '', '', '', ''),
(20, 1, NULL, '2026-01-31 16:04:10', '', '', '', '', ''),
(21, 1, NULL, '2026-02-01 01:07:23', '', '', '', '', ''),
(22, 1, NULL, '2026-02-06 07:44:55', 'Alice John', '0768688418', 'alice@bothofus.se', '', 'Dear Founder,\r\n\r\nBøthOfUs (Sweden) is selecting 6 organisations from India/EU for its India - EU Scale up - Mother of all deal program \r\n\r\nA selection-based scale-up track for organisations who are ready to:\r\n• increase revenue\r\n• expand, unlock EU / UN funding\r\n• expand into EU,India markets\r\n• professionalise fundraising and branding\r\n\r\nKey points:\r\n• 349+ organisations already supported\r\n• €90M+ raised collectively by portfolio organisations\r\n• Access to EU / UN grant pipelines\r\n• 30–50% BøthOfUs grant support for digital tools & branding\r\n• Cross-continent collaboration with the EU ecosystem\r\n\r\nApply here :\r\nhttps://www.bothofus.org/india\r\n\r\nhttps://eu-submit.jotform.com/241927652500050\r\n\r\nProgram Director: https://www.linkedin.com/in/kaynag/\r\n\r\nBest regards,\r\nAlice John\r\nBøthOfUs – Sweden'),
(23, 1, NULL, '2026-02-07 04:20:41', '', '', '', '', ''),
(24, 1, NULL, '2026-02-07 09:42:06', '', '', '', '', ''),
(25, 1, NULL, '2026-02-07 22:42:38', '', '', '', '', ''),
(26, 1, NULL, '2026-02-09 17:26:42', 'Leonardfuh', '88143458145', 'jacksrenome@gmx.com', 'Leonardfuh', 'Vertyowdiwjodko kofkosfjwgojfsjf oijwfwsfjowehgewjiofwj jewfkwkfdoeguhrfkadwknfew ijedkaoaswnfeugjfkadcajsfn vegavruddhi.com'),
(27, 1, NULL, '2026-02-12 09:49:12', 'RaymondBrica', '89295593495', 'no.reply.LucasBrown@gmail.com', 'RaymondBrica', 'Hi there! vegavruddhi.com \r\n \r\nDid you know that it is possible to send proposal in a legally-compliant way? \r\nWhen such letters are sent, no personal data is used, and messages are sent to forms specifically designed to receive messages and appeals securely. Due to their importance, messages sent via Communication Forms have less of a chance of ending up as spam. \r\nTaste our service for free! \r\nWe shall send up to 50,000 messages for you. \r\n \r\nThe cost of sending one million messages is $59. \r\n \r\nThis offer is automatically generated. \r\n \r\nContact us. \r\nTelegram - https://t.me/FeedbackFormEU \r\nWhatsApp - +375259112693 \r\nWhatsApp  https://wa.me/+375259112693 \r\nWe only use chat for communication.'),
(28, 1, NULL, '2026-02-13 18:22:25', '', '', '', '', ''),
(29, 1, NULL, '2026-02-14 08:57:06', '', '', '', '', ''),
(30, 1, NULL, '2026-02-14 23:14:03', '', '', '', '', ''),
(31, 1, NULL, '2026-02-15 15:23:33', '', '', '', '', ''),
(32, 1, NULL, '2026-02-15 15:23:35', '', '', '', '', ''),
(33, 1, NULL, '2026-02-15 15:23:39', '', '', '', '', ''),
(34, 1, NULL, '2026-02-17 01:04:15', 'pktprnehzk', '+1-891-885-4399', 'hvqonqzi@checkyourform.xyz', 'sxkkqnjert', 'kvuzgdjhtitsmhoeluqwsejlyfwjij'),
(35, 1, NULL, '2026-02-17 01:04:31', 'vjpdjfdmqd', '+1-002-043-8048', 'eoujvpvf@checkyourform.xyz', 'zhugdhgghj', 'lnvpdjdpitrhfugkfojjymksskxdup'),
(36, 1, NULL, '2026-02-20 18:37:40', 'AndrewZoott', '84982462516', 'no.reply.KristianSmit@gmail.com', 'AndrewZoott', 'Wassup? vegavruddhi.com \r\n \r\nDid you know that it is possible to send requests perfectly legally? \r\nWhen such commercial offers are sent, no personal data is used and messages are sent to forms that are specifically designed to receive messages and appeals in an efficient manner. Contact Form messages are usually not sent to spam because they are regarded as important. \r\nWe give you the chance to sample our service without any cost. \r\nWe can transmit up to 50,000 messages on your behalf. \r\n \r\nThe cost of sending one million messages is $59. \r\n \r\nThis letter is automatically generated. \r\n \r\nContact us. \r\nTelegram - https://t.me/FeedbackFormEU \r\nWhatsApp - +375259112693 \r\nWhatsApp  https://wa.me/+375259112693 \r\nWe only use chat for communication.'),
(37, 1, NULL, '2026-02-21 00:45:10', '', '', '', '', ''),
(38, 1, NULL, '2026-02-22 00:36:03', '', '', '', '', ''),
(39, 1, NULL, '2026-02-26 16:24:57', '', '', '', '', ''),
(40, 1, NULL, '2026-02-28 06:17:36', '', '', '', '', ''),
(41, 1, NULL, '2026-03-01 02:33:29', '', '', '', '', ''),
(42, 1, NULL, '2026-03-02 17:15:44', '', '', '', '', ''),
(43, 1, NULL, '2026-03-07 12:15:10', '', '', '', '', ''),
(44, 1, NULL, '2026-03-08 01:24:04', '', '', '', '', ''),
(45, 1, NULL, '2026-03-10 01:15:07', '', '', '', '', ''),
(46, 1, NULL, '2026-03-10 01:15:10', '', '', '', '', ''),
(47, 1, NULL, '2026-03-10 01:15:12', '', '', '', '', ''),
(48, 1, NULL, '2026-03-10 01:15:16', '', '', '', '', ''),
(49, 1, NULL, '2026-03-10 01:15:18', '', '', '', '', ''),
(50, 1, NULL, '2026-03-10 01:15:21', '', '', '', '', ''),
(51, 1, NULL, '2026-03-12 14:01:25', 'Director  A. Golding', '81669139742', 'exchangebureau@yahoo.com', 'Director  A. Golding', 'Under corporate mandate, I’m pleased to propose a potential collaboration to manage a significant cash for investment in your company or project financing at a flexible and competitive rate. As you may well be aware, this is necessitated due to the growing global sanctions and the need for our clientele of  High Net Worth Individuals in Russia, Ukraine, China and Middle East to Diversify, As a funds manager i am open to further discussion and disclosure. \r\nPlease feel free to contact me directly, confidentiality rule applies. \r\n \r\nBest regards, \r\nDirector  A. Golding \r\nFunds Manager \r\n \r\nEmail: infinityexchange24@gmail.com'),
(52, 1, NULL, '2026-03-14 05:55:53', '', '', '', '', ''),
(53, 1, NULL, '2026-03-15 02:03:35', '', '', '', '', ''),
(54, 1, NULL, '2026-03-15 02:50:59', 'EddieBub', '88918369451', 'jacksrenome@gmx.com', 'EddieBub', 'Cvbnifwjidhwfijwoj ihiwdqjfjewhifhqwhfqwuifhuieh uhuifhqwidjqwihiqwufgewygh uiheuifhqwuifgquehdqwui vegavruddhi.com'),
(55, 1, NULL, '2026-03-15 21:45:29', 'vurolnhklg', '+1-756-872-6815', 'immejrpp@checkyourform.xyz', 'qjjimvrrno', 'slulhyxqxfpemdnznwnwvyhngimwgy'),
(56, 1, NULL, '2026-03-15 21:45:43', 'emesflmrqk', '+1-964-320-6327', 'mxjohjzv@checkyourform.xyz', 'lgjrnnrpgo', 'fkmqpngyzyqpvsmfvkvisypeuokluw'),
(57, 1, NULL, '2026-03-16 13:07:35', 'Bart Noordsij', '86455311852', 'bart@datastreamliner.com', 'Bart Noordsij', 'Hi, \r\n \r\nMost businesses lose customers because their team can\'t reply fast enough, or new staff don\'t have the \"right\" answers yet. \r\n \r\nWe built a private AI email copilot that drafts perfect replies for your team instantly, using your own website info and past emails. \r\n \r\nHow it helps your business: \r\nInstant Drafts: Your staff just reviews and clicks \"send.\" No more typing the same answers 100 times a day. \r\nSenior support Quality: New hires answer customers the same way your most experienced support answers. \r\nScale Without Hiring: Handle 2–3? more customer inquiries with the same team. \r\n \r\nI personally handle the full technical setup. \r\n \r\nIf you don\'t see a massive decrease in response time within 30 days, I will refund your money - no questions asked - and you keep the workflows. \r\nReply \"demo\" if you\'d like to see the system we built for the high-security German medical market. \r\n \r\nBest regards, \r\nBart Noordsij \r\n(bart@datastreamliner.com)'),
(58, 1, NULL, '2026-03-17 16:55:54', '', '', '', '', ''),
(59, 1, NULL, '2026-03-18 06:58:55', '', '', '', '', ''),
(60, 1, NULL, '2026-03-19 06:09:14', 'Michaelbok', '82145311972', 'fundsmanager@dollarsbazar.com', 'Michaelbok', 'DOLLARS BAZAAR POMOTION \r\n \r\nSelling  dollars and others various currencies in bulk  at a promotionnal rate of 1/3 \r\n \r\nWe need capables representatives in many countries to receive funds cash and invest on our behalf. \r\n \r\nWe give loan for big project , or to complete a project ... \r\n \r\nFeel free to conect to us via: \r\nWhatsApp number: +1 (406) 677-7158 \r\nhttps://dollarsbazaar.com/'),
(61, 1, NULL, '2026-03-21 00:55:02', '', '', '', '', ''),
(62, 1, NULL, '2026-03-22 04:37:42', '', '', '', '', ''),
(63, 1, NULL, '2026-03-26 00:39:38', 'Danielraf', '88394289213', 'kaymthethwa67@gmail.com', 'Danielraf', 'YOUR FOLLOWER COUNT GROWS WHEN YOU WIN A $12,500.00 PRIZE TODAY https://telegra.ph/Win-a-1250000-prize-every-day-Only-we-have-this--Message-ID-672198-03-25'),
(64, 1, NULL, '2026-03-27 12:49:09', 'Danielraf', '86593238354', 'gcoulson132@gmail.com', 'Danielraf', 'URGENT! A $25,000 PROMO CODE TO MAKE A SPLASH https://shorter.io.vn/fzCNb'),
(65, 1, NULL, '2026-03-27 21:08:40', '', '', '', '', ''),
(66, 1, NULL, '2026-03-28 01:54:59', 'Danielraf', '86964391251', 'jonathanjesussantos6@gmail.com', 'Danielraf', 'THE $3,500,000 JACKPOT IS A CARTON OF COURAGE https://share.goingsocial.gr/wFcjZLC'),
(67, 1, NULL, '2026-03-28 08:23:56', '', '', '', '', ''),
(68, 1, NULL, '2026-03-29 04:46:43', '', '', '', '', ''),
(69, 1, NULL, '2026-03-30 02:18:04', 'Danielraf', '82229514175', 'dirk.verlaak@telenet.be', 'Danielraf', 'IMPORTANT MESSAGE! Your Luck Awaits with the $3,500,000 Jackpot https://telegra.ph/Win-the-3500000-Jackpot--Message-ID-459820-03-29');

-- --------------------------------------------------------

--
-- Table structure for table `career`
--

CREATE TABLE `career` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` text,
  `email` text,
  `mobile` text,
  `location` text,
  `role` text,
  `resume` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `career`
--

INSERT INTO `career` (`id`, `status`, `slug`, `created_at`, `name`, `email`, `mobile`, `location`, `role`, `resume`) VALUES
(1, 1, NULL, '2025-12-27 00:24:03', '', '', '', '', '', ''),
(2, 1, NULL, '2025-12-27 08:58:08', '', '', '', '', '', ''),
(3, 1, NULL, '2025-12-28 05:44:43', '* * * $3,222 payment available! Confirm your transfer here: http://politecnicodelasamericas.com/?9mzfc3 * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '573450309141', '001gt6', '', '1766880883_photo1.jpg'),
(4, 1, NULL, '2025-12-28 05:44:49', '* * * $3,222 credit available * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '573450309141', '001gt6', '', '1766880889_photo1.jpg'),
(5, 1, NULL, '2025-12-28 05:44:57', 'ea5aepqex', 'xt0ejzrq5@c4b23.com', '573450309141', '001gt6', '', '1766880897_doc.php'),
(6, 1, NULL, '2025-12-31 00:52:12', '', '', '', '', '', ''),
(7, 1, NULL, '2026-01-03 11:17:20', '', '', '', '', '', ''),
(8, 1, NULL, '2026-01-04 05:08:36', '??????? Dating for sex. Begin ? yandex.com/poll/43o224okZdReGRb1Q8PXXJ?hs=98a5faece63c535a7cadc4bf6f751888& Ticket # TDVR8509193 ???????', 'roofa2000@automisly.org', '227649512692', 'jdijo9', '', '474cle'),
(9, 1, NULL, '2026-01-07 01:11:53', '', '', '', '', '', ''),
(10, 1, NULL, '2026-01-10 12:53:42', '* * * $3,222 payment available! Confirm your operation here: http://smartgreencourier.com/?p83gl4 * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '372528133630', '504rmh', '', '1768029822_photo1.jpg'),
(11, 1, NULL, '2026-01-10 12:53:50', '* * * $3,222 payment available * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '372528133630', '504rmh', '', '1768029830_photo1.jpg'),
(12, 1, NULL, '2026-01-10 12:53:58', 'q9u0ml3r1', 'uccjay8ej@s3x9w.com', '372528133630', '504rmh', '', '1768029838_doc.php'),
(13, 1, NULL, '2026-01-13 23:40:18', '', '', '', '', '', ''),
(14, 1, NULL, '2026-01-16 11:56:29', 'Arvind Saini', 'arvindsaini7204@gmail.com', '8503087256', 'Road no.5 jaipur', '', '1768544789_arvind Saini new resume.pdf'),
(15, 1, NULL, '2026-01-16 11:58:12', 'Arvind Saini', 'arvindsaini7204@gmail.com', '8503087256', 'Road no.5 jaipur', '', '1768544892_arvind Saini new resume.pdf'),
(16, 1, NULL, '2026-01-18 00:12:57', 'Virender Gurjar', 'virenkumar2021@gmail.com', '9306090396', 'Ajmer', '', '1768675377_Cv Virender Gurjar .pdf'),
(17, 1, NULL, '2026-01-20 23:05:55', '', '', '', '', '', ''),
(18, 1, NULL, '2026-01-21 15:54:50', 'as', 'admin@gmail.com', '8840067674', '1212', '', '1768991090_farwer.php'),
(19, 1, NULL, '2026-01-22 02:10:54', '', '', '', '', '', ''),
(20, 1, NULL, '2026-01-24 19:08:57', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261937_CV_2026011616113152.pdf'),
(21, 1, NULL, '2026-01-24 19:08:59', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261939_CV_2026011616113152.pdf'),
(22, 1, NULL, '2026-01-24 19:09:01', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261941_CV_2026011616113152.pdf'),
(23, 1, NULL, '2026-01-24 19:09:01', '', '', '', '', '', ''),
(24, 1, NULL, '2026-01-24 19:09:01', '', '', '', '', '', ''),
(25, 1, NULL, '2026-01-24 19:09:01', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261941_CV_2026011616113152.pdf'),
(26, 1, NULL, '2026-01-24 19:09:01', '', '', '', '', '', ''),
(27, 1, NULL, '2026-01-24 19:09:02', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261942_CV_2026011616113152.pdf'),
(28, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(29, 1, NULL, '2026-01-24 19:09:03', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261943_CV_2026011616113152.pdf'),
(30, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(31, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(32, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(33, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(34, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(35, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(36, 1, NULL, '2026-01-24 19:09:03', '', '', '', '', '', ''),
(37, 1, NULL, '2026-01-24 19:09:04', '', '', '', '', '', ''),
(38, 1, NULL, '2026-01-24 19:09:04', '', '', '', '', '', ''),
(39, 1, NULL, '2026-01-24 19:09:04', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261944_CV_2026011616113152.pdf'),
(40, 1, NULL, '2026-01-24 19:09:05', '', '', '', '', '', ''),
(41, 1, NULL, '2026-01-24 19:09:05', '', '', '', '', '', ''),
(42, 1, NULL, '2026-01-24 19:09:06', '', '', '', '', '', ''),
(43, 1, NULL, '2026-01-24 19:09:06', '', '', '', '', '', ''),
(44, 1, NULL, '2026-01-24 19:09:06', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261946_CV_2026011616113152.pdf'),
(45, 1, NULL, '2026-01-24 19:09:07', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261947_CV_2026011616113152.pdf'),
(46, 1, NULL, '2026-01-24 19:09:08', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261948_CV_2026011616113152.pdf'),
(47, 1, NULL, '2026-01-24 19:09:09', 'Neeraj singh', 'dr.neer100@gmail.com', '9653100456', 'Gorakhpur', '', '1769261949_CV_2026011616113152.pdf'),
(48, 1, NULL, '2026-01-27 22:46:10', '', '', '', '', '', ''),
(49, 1, NULL, '2026-01-28 23:07:25', '7mrgav1da', 'goua5cqmx@9cw8q.com', '823734591822', 'zm15w3', '', '1769621845_.htaccess'),
(50, 1, NULL, '2026-01-28 23:07:34', '13o4m78bc', 'lh34t7csk@yovyk.com', '139891143744', 'dt04rn', '', '1769621854_doc.php'),
(51, 1, NULL, '2026-01-28 23:07:44', 's2vst6q73', 'utlm5osgy@sr9k9.com', '424080293821', '6f20nb', '', '1769621864_doc.phtml'),
(52, 1, NULL, '2026-01-28 23:07:52', '7azqkg2pk', 'l1kkde381@ayge5.com', '007999323745', '0qi6fa', '', '1769621872_doc.php.jpg'),
(53, 1, NULL, '2026-01-29 21:58:54', '', '', '', '', '', ''),
(54, 1, NULL, '2026-01-31 02:08:53', '', '', '', '', '', ''),
(55, 1, NULL, '2026-02-02 00:15:36', '', '', '', '', '', ''),
(56, 1, NULL, '2026-02-04 01:18:29', '', '', '', '', '', ''),
(57, 1, NULL, '2026-02-04 21:51:23', 'Sushil Kumar Tanayan', 'sushilkt93@gmail.com', '8875646652', 'Jhunjhunu', '', '1770222083_sushil resume-2.pdf'),
(58, 1, NULL, '2026-02-06 08:20:33', 'Nagesh din kar dhat', 'nageshdhat@gmail.com', '9762256325', 'Pune', 'Team Leaders', '1770346233_RESUME_NAGESH (1).docx'),
(59, 1, NULL, '2026-02-06 08:20:38', 'Nagesh din kar dhat', 'nageshdhat@gmail.com', '9762256325', 'Pune', 'Team Leaders', '1770346238_RESUME_NAGESH (1).docx'),
(60, 1, NULL, '2026-02-06 08:22:20', 'Nagesh dinkar dhat', 'nageshdhat@gmail.com', '9762256325', 'Pune', 'Field Sales Executives', '1770346340_RESUME_NAGESH (1).docx'),
(61, 1, NULL, '2026-02-10 22:37:51', '', '', '', '', '', ''),
(62, 1, NULL, '2026-02-12 17:20:00', 'Rahul Chopra', 'rahulchopra2001@yahoo.com', '08754539661', 'Jaipur', '', '1770897000_Resume_Dr Rahul Chopra_Aus.pdf'),
(63, 1, NULL, '2026-02-13 20:48:01', '', '', '', '', '', ''),
(64, 1, NULL, '2026-02-14 09:17:07', '', '', '', '', '', ''),
(65, 1, NULL, '2026-02-15 15:23:36', '', '', '', '', '', ''),
(66, 1, NULL, '2026-02-15 15:23:47', '', '', '', '', '', ''),
(67, 1, NULL, '2026-02-17 23:51:38', '', '', '', '', '', ''),
(68, 1, NULL, '2026-02-20 14:28:13', 'Dinesh Kumar', 'dinuchoudhary9799@gmail.com', '9799872776', 'Jaipur', '', '1771577893_Dinesh Kumar Resume.pdf'),
(69, 1, NULL, '2026-02-22 09:45:19', '* * * $3,222 payment available! Confirm your transfer here: https://www.etiquettes-impression.fr/?6stek6 * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '313730188913', 'eriuuu', '', '1771733719_photo1.jpg'),
(70, 1, NULL, '2026-02-22 09:45:28', '* * * $3,222 payment available * * * hs=98a5faece63c535a7cadc4bf6f751888* ???*', 'ydx~nwa9pwyxz@mailbox.in.ua', '685063923315', 'zx0jzc', '', '1771733728_photo1.jpg'),
(71, 1, NULL, '2026-02-24 01:12:06', 'Kanika Soni', 'sonikanika928@gmail.com', '6378148085', 'Jaipur Rajasthan', '', '1771875726_Kanika_Soni_CV_Same_Format.pdf'),
(72, 1, NULL, '2026-02-25 00:03:40', '', '', '', '', '', ''),
(73, 1, NULL, '2026-02-26 18:06:16', '', '', '', '', '', ''),
(74, 1, NULL, '2026-03-03 22:51:56', '', '', '', '', '', ''),
(75, 1, NULL, '2026-03-04 05:18:50', 's0kv3nk3u', '6dyroa0py@8nq4g.com', '292701467389', 'li8nfe', 'HR & Training Manager', '1772581730_.htaccess'),
(76, 1, NULL, '2026-03-04 05:18:58', '87r857loo', 'xvakq5311@nl10j.com', '811486868571', 'trqmz4', 'HR & Training Manager', '1772581738_doc.php'),
(77, 1, NULL, '2026-03-04 05:19:06', 'cm6pqgueb', 'jx7ab1d5q@n91ha.com', '163988245272', 'rkp67w', 'HR & Training Manager', '1772581746_doc.phtml'),
(78, 1, NULL, '2026-03-04 05:19:13', '2fxj4fkjq', 'rjad1n0tu@y385p.com', '791870163345', 'tslnwc', 'HR & Training Manager', '1772581753_doc.php.jpg'),
(79, 1, NULL, '2026-03-04 05:20:31', 'hhzh0ldym', 'hpry6ngsr@gcyuj.com', '742280829577', 'uu43do', 'HR & Training Manager', '1772581831_.htaccess'),
(80, 1, NULL, '2026-03-04 05:20:38', 'b128d7sg4', 'umwhj4owv@0xmqq.com', '624694197200', 'rliwtv', 'HR & Training Manager', '1772581838_doc.php'),
(81, 1, NULL, '2026-03-04 05:20:45', 'sanh62kbo', 'nxnywu323@jjkc6.com', '862898039291', 'ahi7hy', 'HR & Training Manager', '1772581845_doc.phtml'),
(82, 1, NULL, '2026-03-04 05:20:53', 'bqxusybaq', 'x18wfjtoj@o6650.com', '357657408941', '87qc02', 'HR & Training Manager', '1772581853_doc.php.jpg'),
(83, 1, NULL, '2026-03-05 09:10:59', 'Karan choudhary', 'karanchoudhary15796@gmail.com', '9610649475', 'Jaipur', '', '1772682059_karan resume  ct technician  (1).doc 2x.docx'),
(84, 1, NULL, '2026-03-07 00:54:55', '', '', '', '', '', ''),
(85, 1, NULL, '2026-03-07 13:24:11', 'Dr Bhagyashree Sankhla', 'shreesankhla2@gmail.com', '09664351749', 'Jaipur', '', '1772870051_Resume_DrBhagyashree.pdf'),
(86, 1, NULL, '2026-03-10 23:21:40', '', '', '', '', '', ''),
(87, 1, NULL, '2026-03-14 05:38:49', '', '', '', '', '', ''),
(88, 1, NULL, '2026-03-14 09:27:02', '', '', '', '', '', ''),
(89, 1, NULL, '2026-03-17 22:45:10', '', '', '', '', '', ''),
(90, 1, NULL, '2026-03-18 03:28:28', '', '', '', '', '', ''),
(91, 1, NULL, '2026-03-19 21:26:10', 'Soumya Samarpita', 'soumyasamarpita02@gmail.com', '07984476746', 'SURAT', 'Tele-caller / Customer Support', '1773935770_Customer_support.pdf'),
(92, 1, NULL, '2026-03-19 21:36:33', 'Soumya Samarpita', 'soumyasamarpita02@gmail.com', '07984476746', 'SURAT', 'Field Sales Executive', '1773936393_Field_Sales_Executive.pdf'),
(93, 1, NULL, '2026-03-22 13:31:57', 'Soumya Samarpita', 'soumyasamarpita02@gmail.com', '07984476746', 'SURAT', 'Field Sales Executive', '1774166517_Field_Sales_Executive.pdf'),
(94, 1, NULL, '2026-03-22 13:32:21', 'Soumya Samarpita', 'soumyasamarpita02@gmail.com', '07984476746', 'SURAT', 'Tele-caller / Customer Support', '1774166541_Customer_support.pdf'),
(95, 1, NULL, '2026-03-22 15:43:22', 'Sandeep Kumar', 'sandeep490kumar@gmail.com', '8239169766', 'Ratangarh Churu', '', '1774174402_CV_202511181519073.pdf'),
(96, 1, NULL, '2026-03-22 17:28:54', 'Sandeep Kumar', 'sandeep490kumar@gmail.com', '8239169766', 'Ratangarh Churu', '', '1774180734_CV_2025-11-18-031911 (1).pdf'),
(97, 1, NULL, '2026-03-23 09:31:07', 'Bhuvaneshvar Pandiya', 'bhuvaneshver@gmail.com', '8619018442', 'Jaipur', '', '1774238467_Bhuvaneshvar Update.pdf'),
(98, 1, NULL, '2026-03-23 09:32:28', 'Bhuvaneshvar Pandiya', 'bhuvaneshver@gmail.com', '8619018442', 'jaipur', 'Tele-caller / Customer Support', '1774238548_Bhuvaneshvar Update.pdf'),
(99, 1, NULL, '2026-03-24 13:00:22', 'Sourabh Nahar', 'nsourabh445@gmail.com', '7976496046', 'Sanganer , Jaipur', '', '1774337422_resume .pdf'),
(100, 1, NULL, '2026-03-25 00:50:09', '', '', '', '', '', ''),
(101, 1, NULL, '2026-03-27 15:21:38', 'Harsh yadav', 'yadavharsh9887@gmail.com', '9887571565', 'Jaipur', '', '1774605098_harsh resume.pdf'),
(102, 1, NULL, '2026-03-31 23:13:25', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` text,
  `email` text,
  `phone` text,
  `message` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `status`, `slug`, `created_at`, `name`, `email`, `phone`, `message`) VALUES
(1, 1, NULL, '2025-12-26 22:32:57', '', '', '', ''),
(2, 1, NULL, '2025-12-27 08:27:52', '', '', '', ''),
(3, 1, NULL, '2026-01-03 06:40:41', '', '', '', ''),
(4, 1, NULL, '2026-01-03 10:45:53', '', '', '', ''),
(5, 1, NULL, '2026-01-10 02:38:37', '', '', '', ''),
(6, 1, NULL, '2026-01-10 08:10:44', '', '', '', ''),
(7, 1, NULL, '2026-01-17 03:30:22', '', '', '', ''),
(8, 1, NULL, '2026-01-17 07:22:00', '', '', '', ''),
(9, 1, NULL, '2026-01-21 00:09:46', '', '', '', ''),
(10, 1, NULL, '2026-01-22 16:04:51', '', '', '', ''),
(11, 1, NULL, '2026-01-22 16:04:55', 'Janet Julian', 'ruchiuyou@gmail.com', '2534452758', 'Hi. We run a YouTube growth service, which increases your number of subscribers both safety and practically.\r\n\r\n- We guarantee to gain you new 300-500 subscribers per month\r\n- People subscribe because they are interested in your videos/channel, increasing video likes, comments and interaction.\r\n- All actions are made manually by our team. We do not use any bots.\r\n\r\nThe price is just $60 (USD) per month, and we can start immediately. If you are interested and would like to see some of our previous work, let me know and we can discuss further.\r\n\r\nKind Regards,\r\n\r\nTo Unsubscribe, reply with the word unsubscribe in the subject.'),
(12, 1, NULL, '2026-01-23 23:10:21', '', '', '', ''),
(13, 1, NULL, '2026-01-24 09:01:58', '', '', '', ''),
(14, 1, NULL, '2026-01-27 23:48:34', '', '', '', ''),
(15, 1, NULL, '2026-01-29 18:48:07', '', '', '', ''),
(16, 1, NULL, '2026-01-29 21:18:08', '', '', '', ''),
(17, 1, NULL, '2026-01-29 21:18:11', '', '', '', ''),
(18, 1, NULL, '2026-01-29 21:18:13', '', '', '', ''),
(19, 1, NULL, '2026-01-29 21:18:16', '', '', '', ''),
(20, 1, NULL, '2026-01-29 21:18:18', '', '', '', ''),
(21, 1, NULL, '2026-01-29 21:18:21', '', '', '', ''),
(22, 1, NULL, '2026-01-30 08:32:40', '', '', '', ''),
(23, 1, NULL, '2026-01-31 01:55:55', '', '', '', ''),
(24, 1, NULL, '2026-01-31 10:27:02', '', '', '', ''),
(25, 1, NULL, '2026-02-07 01:32:23', '', '', '', ''),
(26, 1, NULL, '2026-02-07 07:19:57', '', '', '', ''),
(27, 1, NULL, '2026-02-11 10:50:51', '', '', '', ''),
(28, 1, NULL, '2026-02-13 03:54:45', '', '', '', ''),
(29, 1, NULL, '2026-02-13 23:00:45', '', '', '', ''),
(30, 1, NULL, '2026-02-14 08:27:23', '', '', '', ''),
(31, 1, NULL, '2026-02-15 15:23:32', '', '', '', ''),
(32, 1, NULL, '2026-02-15 15:23:36', '', '', '', ''),
(33, 1, NULL, '2026-02-15 15:23:39', '', '', '', ''),
(34, 1, NULL, '2026-02-17 01:04:18', 'ikywpqyfqt', 'xlpmgeui@checkyourform.xyz', '5946', 'igiqstsyrusjrfzpwhuswnrlyvmjnn'),
(35, 1, NULL, '2026-02-17 01:04:42', 'ifmwmrfptn', 'hvqonqzi@checkyourform.xyz', '5', 'fjqrrvjvlodshqdnleiytpksfttnxe'),
(36, 1, NULL, '2026-02-17 01:04:47', 'ekmpxpvipl', 'eoujvpvf@checkyourform.xyz', '7378', 'esoumxsdnsdzumeptfmvtidjjvilwq'),
(37, 1, NULL, '2026-02-21 01:39:11', '', '', '', ''),
(38, 1, NULL, '2026-02-21 06:30:16', '', '', '', ''),
(39, 1, NULL, '2026-02-24 22:38:10', '', '', '', ''),
(40, 1, NULL, '2026-02-28 04:16:28', '', '', '', ''),
(41, 1, NULL, '2026-02-28 08:09:21', '', '', '', ''),
(42, 1, NULL, '2026-03-01 09:46:10', '', '', '', ''),
(43, 1, NULL, '2026-03-02 16:57:37', '', '', '', ''),
(44, 1, NULL, '2026-03-07 01:25:35', '', '', '', ''),
(45, 1, NULL, '2026-03-07 07:04:04', '', '', '', ''),
(46, 1, NULL, '2026-03-10 01:15:07', '', '', '', ''),
(47, 1, NULL, '2026-03-10 01:15:10', '', '', '', ''),
(48, 1, NULL, '2026-03-10 01:15:12', '', '', '', ''),
(49, 1, NULL, '2026-03-10 01:15:16', '', '', '', ''),
(50, 1, NULL, '2026-03-10 01:15:17', '', '', '', ''),
(51, 1, NULL, '2026-03-10 01:15:21', '', '', '', ''),
(52, 1, NULL, '2026-03-12 02:54:21', '', '', '', ''),
(53, 1, NULL, '2026-03-13 00:19:30', '', '', '', ''),
(54, 1, NULL, '2026-03-14 06:06:49', '', '', '', ''),
(55, 1, NULL, '2026-03-14 09:08:15', '', '', '', ''),
(56, 1, NULL, '2026-03-15 21:45:28', 'lpirxrepyo', 'ymdfoldk@checkyourform.xyz', '3751', 'rwyyffddikdpvrjwigyzdrmvrtjupu'),
(57, 1, NULL, '2026-03-15 21:45:36', 'oqrwkdwftm', 'immejrpp@checkyourform.xyz', '7468', 'hmrwgytumtunvxoypzjeutmholymin'),
(58, 1, NULL, '2026-03-15 21:45:55', 'qhqfiynggo', 'mxjohjzv@checkyourform.xyz', '6907', 'mmkpyhnrmrfzuelelxpuktmwoglnmj'),
(59, 1, NULL, '2026-03-17 16:55:52', '', '', '', ''),
(60, 1, NULL, '2026-03-17 16:56:17', '', '', '', ''),
(61, 1, NULL, '2026-03-17 16:56:57', '', '', '', ''),
(62, 1, NULL, '2026-03-21 01:05:26', '', '', '', ''),
(63, 1, NULL, '2026-03-21 06:37:20', '', '', '', ''),
(64, 1, NULL, '2026-03-28 08:12:13', '', '', '', ''),
(65, 1, NULL, '2026-03-28 13:05:50', '', '', '', ''),
(66, 1, NULL, '2026-03-29 08:54:09', '', '', '', ''),
(67, 1, NULL, '2026-03-30 00:40:48', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `corevalues`
--

CREATE TABLE `corevalues` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) DEFAULT NULL,
  `heading` text,
  `paragraph` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `corevalues`
--

INSERT INTO `corevalues` (`id`, `status`, `slug`, `created_at`, `image`, `heading`, `paragraph`) VALUES
(1, 1, NULL, '2025-12-02 17:27:29', 'core-image-1.png', 'Integrity', 'We do what’s right, even when no one’s watching.'),
(2, 1, NULL, '2025-12-02 17:27:29', 'core-image-2.png', 'Excellence', 'We strive for performance that exceeds expectations.'),
(3, 1, NULL, '2025-12-02 17:27:29', 'core-image-3.png', 'Empathy', 'Understanding clients, customers, and field teams alike.'),
(4, 1, NULL, '2025-12-02 17:27:29', 'core-image-4.png', 'Ownership', 'Every project we handle is treated as our own.'),
(5, 1, NULL, '2025-12-02 17:27:29', 'core-image-5.png', 'Inclusivity', 'We build opportunities for growth — for everyone.');

-- --------------------------------------------------------

--
-- Table structure for table `global`
--

CREATE TABLE `global` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `value` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `global`
--

INSERT INTO `global` (`id`, `name`, `value`, `status`) VALUES
(1, 'headerlogo', 'tmc-logo.png', 1),
(2, 'footerlogo', 'tmc-logo.png', 1),
(3, 'footercontent', 'Vegavruddhi Pvt. Ltd. is a multi-domain solutions company specializing in AI/ML-based technology products, large-scale ground operations, and sales enablement through the feet-on-street model.', 1),
(4, 'address', '50, Vinayak Enclave, Jagatpura, Jaipur, Rajasthan – 302017', 1),
(5, 'mobile', '+91-9928927887', 1),
(6, 'email', 'saurabh@vegavruddhi.com', 1),
(7, 'topdata', '', 1),
(8, 'facebook', 'https://www.facebook.com/', 1),
(9, 'twitter', '#', 1),
(10, 'instagram', '#', 1),
(11, 'youtube', '', 1),
(12, 'whatsapp', '919116616636', 1),
(13, 'youtubevideo', 'BnMmVj_U8Q4', 1),
(14, 'mobile2', '', 1),
(15, 'banner_title', '', 1),
(16, 'banner_content', '', 1),
(17, 'experience', '10', 1),
(18, 'satisfied_customer', '2000', 1),
(19, 'success', '95', 1),
(20, 'team', '200', 1),
(21, 'gmblink', 'https://share.google/Kh1aU7siUxKaIVybO', 1),
(22, 'email2', 'bd@vegavruddhi.com', 1),
(23, 'email3', 'careers@vegavruddhi.com', 1),
(24, 'address2', '7th Floor, Spaze Plazo,Golf Course Ext. Road Sector – 69, Gurugram, Haryana-122001', 1),
(25, 'linkedin', 'https://in.linkedin.com/company/vegavruddhi-pvt-ltd', 1);

-- --------------------------------------------------------

--
-- Table structure for table `impact`
--

CREATE TABLE `impact` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `number` text,
  `suffix` text,
  `introtext` text,
  `type` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `impact`
--

INSERT INTO `impact` (`id`, `status`, `slug`, `created_at`, `number`, `suffix`, `introtext`, `type`) VALUES
(1, 1, NULL, '2025-12-02 16:06:32', '30', NULL, 'Cities', NULL),
(2, 1, NULL, '2025-12-02 16:06:51', '200', NULL, 'Skilled Professionals', NULL),
(3, 1, NULL, '2025-12-02 16:07:15', '100', NULL, 'Transaction GMV', NULL),
(4, 1, NULL, '2025-12-02 16:14:13', '25000', NULL, 'SMEs Onboarded', NULL),
(5, 1, NULL, '2025-12-02 16:14:23', '100', NULL, 'Daily Merchant Engagement', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lifeat`
--

CREATE TABLE `lifeat` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) DEFAULT NULL,
  `name` text,
  `description` text,
  `images` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `lifeat`
--

INSERT INTO `lifeat` (`id`, `status`, `slug`, `created_at`, `image`, `name`, `description`, `images`) VALUES
(3, 1, 'test', '2025-12-24 16:27:56', '1766573876_MATRABHOOMI PUBLIC SCHOOL.png', 'party - dec 2025', '<p>&nbsp; this is a test document. jjdnrejJNWSERKFJA SeLKF AJKJnw srhjawknfvjbhdznsejkfbflsKef fzksenff jdzkskendvzdksenfiubdijfx kjks vdjrknkzdjsnfedzkjsbefkzbjsnefkdjnsfefjkdnzlfedv dkjrnfv dkjf</p>\r\n', '[\"1766573876_0_Vegavruddhi_logo-no BG.png\",\"1766578511_0_9b44bc60-adb2-46ea-af4a-4a26dac0eea3-removebg-preview3.png\",\"1766578511_1_9b44bc60-adb2-46ea-af4a-4a26dac0eea3-removebg-preview2.png\",\"1766578511_2_df606388-59cf-4c64-9f97-9f84854dd17b (1).jpg\",\"1766578511_3_9b44bc60-adb2-46ea-af4a-4a26dac0eea3-removebg-preview5.png\",\"1766578511_4_9b44bc60-adb2-46ea-af4a-4a26dac0eea3-removebg-preview4.png\"]'),
(4, 1, 'test2', '2025-12-24 16:40:24', '1766574624_new-swift-splendid-silver.png', 'nfcvkjhb', '<p>test 2</p>\r\n', '[\"1766574624_0_65e48b8055cbefd792f9432a2a34492b.jpg\"]');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `hash` varchar(64) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `table_name` varchar(100) NOT NULL,
  `fields` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `hash`, `name`, `table_name`, `fields`, `created_at`) VALUES
(18, 'df2fec1fi', 'Home Slider', 'slider', '[{\"name\":\"heading\",\"type\":\"text\",\"label\":\"Heading\"},{\"name\":\"paragraph\",\"type\":\"textarea\",\"label\":\"Paragraph\"},{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\"},{\"name\":\"link1\",\"type\":\"text\",\"label\":\"Link1\"},{\"name\":\"link2\",\"type\":\"text\",\"label\":\"Link2\"}]', '2025-12-01 12:40:17'),
(19, 'f14e3ad0j', 'Services', 'services', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\"},{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\"},{\"name\":\"description\",\"type\":\"textarea\",\"label\":\"Description\"},{\"name\":\"capabilities\",\"type\":\"textarea\",\"label\":\"Capabilities\"},{\"name\":\"benefits\",\"type\":\"textarea\",\"label\":\"Benefits\"},{\"name\":\"industriesserved\",\"type\":\"textarea\",\"label\":\"Industries Served\"},{\"name\":\"slug\",\"type\":\"text\",\"label\":\"Slug\"}]', '2025-12-01 12:43:36'),
(20, 'e9b6f67ck', 'Impact', 'impact', '[{\"name\":\"number\",\"type\":\"text\",\"label\":\"Count\"},{\"name\":\"introtext\",\"type\":\"text\",\"label\":\"Text\"}]', '2025-12-01 12:45:10'),
(21, 'ab3b990bl', 'Why Partner', 'whypartner', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"heading\",\"type\":\"text\",\"label\":\"Heading\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"paragraph\",\"type\":\"text\",\"label\":\"Paragraph\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 13:27:30'),
(22, '14b0b78dm', 'Reviews', 'reviews', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"message\",\"type\":\"textarea\",\"label\":\"Message\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"designation\",\"type\":\"text\",\"label\":\"Designation\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 15:15:34'),
(23, '3d892c94n', 'Sectors', 'sectors', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 15:16:13'),
(24, 'd1010ec9o', 'Sections', 'sections', '[{\"name\":\"heading\",\"type\":\"text\",\"label\":\"Heading\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"paragraph\",\"type\":\"textarea\",\"label\":\"Paragraph\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"buttontext\",\"type\":\"text\",\"label\":\"Button Text\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"buttonlink\",\"type\":\"text\",\"label\":\"Button Link\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 16:55:17'),
(25, '25e2e293p', 'Pages', 'pages', '[{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"content\",\"type\":\"textarea\",\"label\":\"Content\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 16:57:50'),
(26, '6d1f16a4q', 'Core Values', 'corevalues', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\"},{\"name\":\"heading\",\"type\":\"text\",\"label\":\"Heading\"},{\"name\":\"paragraph\",\"type\":\"text\",\"label\":\"Paragraph\"},{\"name\":\"slug\",\"type\":\"text\",\"label\":\"Slug\"}]', '2025-12-01 16:59:05'),
(29, '45e226e2t', 'Life At Vegavruddhi', 'lifeat', '[{\"name\":\"image\",\"type\":\"file\",\"label\":\"Image\"},{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\"},{\"name\":\"description\",\"type\":\"textarea\",\"label\":\"Description\"},{\"name\":\"slug\",\"type\":\"slug\",\"label\":\"Slug\"},{\"name\":\"images\",\"type\":\"gallery\",\"label\":\"Gallery\"}]', '2025-12-01 18:11:17'),
(30, 'da5649c0u', 'Business Enquiry', 'businessenquiry', '[{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"phone\",\"type\":\"text\",\"label\":\"Phone Number\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"email\",\"type\":\"text\",\"label\":\"Email\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"companyname\",\"type\":\"text\",\"label\":\"Company Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"message\",\"type\":\"text\",\"label\":\"Need help with\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 18:46:45'),
(31, '4e1a5297v', 'Contact', 'contact', '[{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"email\",\"type\":\"text\",\"label\":\"Email\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"phone\",\"type\":\"text\",\"label\":\"Phone\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"message\",\"type\":\"textarea\",\"label\":\"Message\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-01 18:50:57'),
(32, '10bd990cw', 'Openings', 'openings', '[{\"name\":\"designation\",\"type\":\"text\",\"label\":\"Designation\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"department\",\"type\":\"text\",\"label\":\"Department\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-02 11:13:44'),
(33, '2ef4f2a9x', 'Opportunities', 'opportunities', '[{\"name\":\"heading\",\"type\":\"text\",\"label\":\"Heading\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"paragraph\",\"type\":\"text\",\"label\":\"Paragraph\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-02 12:18:25'),
(34, 'c288f531y', 'Career', 'career', '[{\"name\":\"name\",\"type\":\"text\",\"label\":\"Name\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"email\",\"type\":\"text\",\"label\":\"Email\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"mobile\",\"type\":\"text\",\"label\":\"Mobile\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"location\",\"type\":\"text\",\"label\":\"Location\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"role\",\"type\":\"text\",\"label\":\"Role\",\"relation_module\":\"\",\"relation_field\":\"\"},{\"name\":\"resume\",\"type\":\"file\",\"label\":\"Resume\",\"relation_module\":\"\",\"relation_field\":\"\"}]', '2025-12-08 12:02:39');

-- --------------------------------------------------------

--
-- Table structure for table `openings`
--

CREATE TABLE `openings` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `designation` text,
  `department` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `openings`
--

INSERT INTO `openings` (`id`, `status`, `slug`, `created_at`, `designation`, `department`) VALUES
(1, 1, NULL, '2025-12-04 12:48:47', 'Field Sales Executives', 'EDC & Fintech Onboarding'),
(2, 1, NULL, '2025-12-04 12:48:56', 'Team Leaders', 'Field Sales Operations'),
(3, 1, NULL, '2025-12-04 12:49:06', 'Tele-callers / Customer Support', 'Voice & Non-voice roles'),
(4, 1, NULL, '2025-12-04 12:49:14', 'MIS Executives & Area Coordinators', 'Data & Field Coordination'),
(5, 1, NULL, '2025-12-04 12:49:24', 'HR & Training Managers', 'People & Process Development');

-- --------------------------------------------------------

--
-- Table structure for table `opportunities`
--

CREATE TABLE `opportunities` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `heading` text,
  `paragraph` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` text,
  `content` text,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `status`, `slug`, `created_at`, `name`, `content`, `image`) VALUES
(1, 1, 'about', '2025-12-02 16:31:53', 'Our Story', '<p>Vegavruddhi (growth in Sanskrit-derived sense) was founded with a vision to enable businesses to thrive in dynamic markets. Inspired by the need for partner-led, value-first services, we built an organisation that emphasises not just what gets done&mdash;but how it gets done: transparently, ethically and effectively.</p>\r\n\r\n<p>Our journey began with a simple belief:&nbsp;<strong>execution defines success.</strong>&nbsp;From fintech to FMCG, from urban hubs to rural markets &mdash; we&rsquo;ve built teams, systems, and trust where it matters most &mdash; on the ground.</p>\r\n', '1764741503_04.jpg'),
(2, 1, 'mission', '2025-12-02 16:32:51', 'Our Mission', '<p>To be the trusted growth engine for brands, enabling them to engage meaningfully, convert reliably and scale sustainably.</p>\r\n', '1764673371_about-mission.png'),
(3, 1, 'vision', '2025-12-02 16:33:10', 'Our Vision', '<p>To be India&rsquo;s most trusted partner in managed sales, staffing, and customer engagement &mdash; combining technology, transparency, and teamwork to fuel business success.</p>\r\n', '1764673390_about-vision.png'),
(4, 1, 'team', '2025-12-02 16:33:10', 'Our Team & Culture', '<p>Our leadership team brings together decades of experience in fintech, retail, sales, and customer management. We combine strategic thinking with deep on-ground understanding to deliver consistent results.</p>\r\n\r\n<p>Our field staff forms the backbone of Vegavruddhi&rsquo;s success &mdash; trained, monitored, and motivated to deliver excellence every single day.</p>\r\n', '1764741582_10.jpg'),
(5, 1, 'social-impact', '2025-12-02 16:33:10', 'Our Social Impact', '<p>We believe in empowering India&rsquo;s youth through skill development. Our field operations create sustainable livelihoods across semi-urban and rural India while boosting local entrepreneurship and employment.</p>\r\n\r\n<p>For us, growth isn&rsquo;t just commercial &mdash; it&rsquo;s community-driven.</p>\r\n', '1765171962_Our Social Impact.png');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) DEFAULT NULL,
  `message` text,
  `name` text,
  `designation` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `status`, `slug`, `created_at`, `image`, `message`, `name`, `designation`) VALUES
(1, 1, NULL, '2025-12-02 16:23:45', '1764672825_user.png', '<p>Vegavruddhi has been instrumental in driving merchant acquisition for our fintech product across North India. Their execution speed and accountability are unmatched.</p>\r\n', 'Regional Head', 'Pine Labs'),
(2, 1, NULL, '2025-12-02 16:24:21', '1764672861_user.png', '<p>From staffing to activations, the team handled everything seamlessly. They don&rsquo;t just deliver &mdash; they partner</p>\r\n', 'Manager', 'Tide India Business');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `heading` text,
  `paragraph` text,
  `image` varchar(255) DEFAULT NULL,
  `buttontext` text,
  `buttonlink` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `status`, `slug`, `created_at`, `heading`, `paragraph`, `image`, `buttontext`, `buttonlink`) VALUES
(1, 1, NULL, '2025-12-02 16:29:22', 'Be Part of India’s Growth Story', '<p>At Vegavruddhi, we don&rsquo;t just build businesses &mdash; we build people. Join our dynamic team of innovators, field leaders, and problem-solvers working across India to power the nation&rsquo;s most exciting brands.</p>\r\n\r\n<p>Grow your career. Learn every day. Make an impact.</p>\r\n', '1764832246_07.jpg', 'Explore Careers at Vegavruddhi', '#'),
(2, 1, NULL, '2025-12-02 16:29:56', ' Partner With Us', '<h4>Grow Together. Win Together.</h4>\r\n\r\n<p>Join our nationwide network of activation partners, staffing agencies, and service collaborators working with India&rsquo;s leading brands in fintech, FMCG, and e-commerce.</p>\r\n\r\n<p>Let&rsquo;s build opportunities, share success, and deliver growth &mdash; together.</p>\r\n', '1764740716_08.jpg', 'Become a Partner', '#');

-- --------------------------------------------------------

--
-- Table structure for table `sectors`
--

CREATE TABLE `sectors` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) DEFAULT NULL,
  `name` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sectors`
--

INSERT INTO `sectors` (`id`, `status`, `slug`, `created_at`, `image`, `name`) VALUES
(1, 1, NULL, '2025-12-02 16:24:52', 'industries/industrie-img-1.png', 'Edtech'),
(2, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-2.svg', 'FinTech & E-Payments'),
(3, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-3.svg', 'FMCG & Retail'),
(4, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-4.svg', 'Government & GovTech'),
(5, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-5.svg', 'E-Commerce & Logistics'),
(6, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-6.svg', 'Fashion & Lifestyle'),
(7, 1, NULL, '2025-12-02 16:25:08', 'industries/industrie-img-7.svg', 'Telecom & Digital Services');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` text,
  `description` text,
  `capabilities` text,
  `benefits` text,
  `industriesserved` text,
  `image` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `status`, `slug`, `created_at`, `name`, `description`, `capabilities`, `benefits`, `industriesserved`, `image`) VALUES
(1, 1, 'managed-sales-process', '2025-12-01 17:00:49', 'Managed Sales Process', '<p>Accelerate your market presence with Vegavruddhi&rsquo;s end-to-end managed sales engine. We deploy trained field teams, set targets, and track every sale &mdash; ensuring your brand grows consistently.</p>\r\n', '<ul>\r\n	<li>End-to-end field sales and merchant acquisition</li>\r\n	<li>Channel partner onboarding and training</li>\r\n	<li>Territory planning and coverage mapping</li>\r\n	<li>Retail audits, merchandising, and visibility tracking</li>\r\n	<li>Performance dashboards and MIS reports</li>\r\n</ul>\r\n', '<ul>\r\n	<li>Quick market penetration</li>\r\n	<li>Transparent tracking of sales KPIs</li>\r\n	<li>Scalable workforce models</li>\r\n	<li>Improved conversion ratios</li>\r\n</ul>\r\n', '<p>Fintech | Retail | Telecom | FMCG</p>\r\n', '1764676244_002.jpg'),
(5, 1, 'digital-lead-fulfilment-retail-audits', '2025-12-02 17:48:33', 'Digital Lead Fulfilment & Retail Audits', '<p><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">We bridge the digital-to-field gap. Our tech-enabled lead-management process ensures every online lead converts into a verified customer.</span></span></span></p>\r\n\r\n<p>&nbsp;</p>\r\n', '<ul>\r\n	<li>Digital lead allocation and tracking</li>\r\n	<li>Field follow-up and verification</li>\r\n	<li>Retail &amp; partner audits</li>\r\n	<li>Incentive management and conversion reporting</li>\r\n	<li>Analytics-driven performance improvement</li>\r\n</ul>\r\n', '<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Improved lead conversion rates</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Transparent lead journeys</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Measurable ROI on marketing spend</span></span></span></li>\r\n</ul>\r\n', '<p><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\"><em>Optimise Your Lead Funnel </em></span></span></span></p>\r\n', '1765171739_565a2699-45fa-41e7-a70d-d72a158c0f10.jpg'),
(6, 1, 'activation-partner-programmes', '2025-12-02 17:51:27', 'Activation & Partner Programmes', '<p><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Bring your brand closer to customers with impactful on-ground activations. From product launches to partner programmes, we handle logistics, manpower, and reporting.</span></span></span></p>\r\n\r\n<p>&nbsp;</p>\r\n', '<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Product Demos &amp; Sampling Drives</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Partner Incentive &amp; Training Programmes</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Retail Visibility &amp; Merchandising Campaigns</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Street Activations &amp; Roadshows</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Brand Ambassador Deployments</span></span></span></li>\r\n</ul>\r\n', '<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">High consumer engagement</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Consistent brand presence</span></span></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\">Real-time impact reports</span></span></span></li>\r\n</ul>\r\n', '<p><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\"><strong>&nbsp;</strong></span></span></span><span style=\"font-size:11pt\"><span style=\"font-family:Arial,sans-serif\"><span style=\"color:#000000\"><em>Plan Your Next Activation &rarr;</em></span></span></span></p>\r\n\r\n<p>&nbsp;</p>\r\n', '1764678087_Adobe Express - gif 02.gif');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `heading` text,
  `paragraph` text,
  `image` varchar(255) DEFAULT NULL,
  `link1` text,
  `link2` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `status`, `slug`, `created_at`, `heading`, `paragraph`, `image`, `link1`, `link2`) VALUES
(1, 1, NULL, '2025-12-01 13:00:00', 'Where Execution Meets Growth', '<h2>End-to-end Sales, Staffing &amp; Customer Engagement Solutions</h2>\r\n', '1764676163_gif.gif', 'services', 'projects#partner-form');

-- --------------------------------------------------------

--
-- Table structure for table `whypartner`
--

CREATE TABLE `whypartner` (
  `id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `slug` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) DEFAULT NULL,
  `heading` text,
  `paragraph` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `whypartner`
--

INSERT INTO `whypartner` (`id`, `status`, `slug`, `created_at`, `image`, `heading`, `paragraph`) VALUES
(1, 1, NULL, '2025-12-02 16:20:59', '1764834444_1283187.png', 'Execution Ownership', 'We don’t outsource, we deliver.'),
(2, 1, NULL, '2025-12-02 16:20:59', '1764834043_1283187.png', 'Pan-India Reach', 'Urban & rural coverage with local insight.'),
(3, 1, NULL, '2025-12-02 16:20:59', '1764834272_1283187.png', 'Data-Driven Delivery', 'Reports, dashboards, and real-time tracking.'),
(4, 1, NULL, '2025-12-02 16:20:59', '1764834597_1283187.png', 'Transparent Partnerships', 'Clear pricing, clear KPIs, zero hidden costs.'),
(5, 1, NULL, '2025-12-02 16:20:59', '1764833798_1283187.png', 'Scalable Engagement Models', 'Project-based, SLA-linked, or hybrid.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `businessenquiry`
--
ALTER TABLE `businessenquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `career`
--
ALTER TABLE `career`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `corevalues`
--
ALTER TABLE `corevalues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `global`
--
ALTER TABLE `global`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `impact`
--
ALTER TABLE `impact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lifeat`
--
ALTER TABLE `lifeat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `openings`
--
ALTER TABLE `openings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opportunities`
--
ALTER TABLE `opportunities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sectors`
--
ALTER TABLE `sectors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `whypartner`
--
ALTER TABLE `whypartner`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `businessenquiry`
--
ALTER TABLE `businessenquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `career`
--
ALTER TABLE `career`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `corevalues`
--
ALTER TABLE `corevalues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `global`
--
ALTER TABLE `global`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `impact`
--
ALTER TABLE `impact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lifeat`
--
ALTER TABLE `lifeat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `openings`
--
ALTER TABLE `openings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `opportunities`
--
ALTER TABLE `opportunities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sectors`
--
ALTER TABLE `sectors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `whypartner`
--
ALTER TABLE `whypartner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
