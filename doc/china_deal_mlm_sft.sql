-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2017 at 06:41 PM
-- Server version: 10.1.16-MariaDB
-- PHP Version: 5.5.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `china_deal_mlm_sft`
--

-- --------------------------------------------------------

--
-- Table structure for table `complain`
--

CREATE TABLE `complain` (
  `COMPLAIN_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `COMPLAIN_TO` varchar(10) NOT NULL,
  `SUBJECT` varchar(255) NOT NULL,
  `DESCRIPTION` text NOT NULL,
  `FEEDBACK` text NOT NULL,
  `CREATED_BY` int(11) DEFAULT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `FEEDBACK_DATE` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `complain`
--

INSERT INTO `complain` (`COMPLAIN_ID`, `USER_ID`, `COMPLAIN_TO`, `SUBJECT`, `DESCRIPTION`, `FEEDBACK`, `CREATED_BY`, `CREATED_DATE`, `FEEDBACK_DATE`) VALUES
(1, 2, 'admin', 'ami shesh', 'vai, ami toh shseh.', 'kere??? tor abar ki hoilo re??', 2, '2017-03-05 01:58:55', '2017-03-05 02:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `ip_denied`
--

CREATE TABLE `ip_denied` (
  `IP_ID` int(11) NOT NULL,
  `IP_ADDRESS` varchar(255) NOT NULL,
  `EXPIRE_DATE` date NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `UPDATED_BY` int(11) NOT NULL,
  `UPDATED_DATE` datetime NOT NULL,
  `STATUS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mature_share`
--

CREATE TABLE `mature_share` (
  `M_SHARE_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `SHARE_ID` int(11) NOT NULL,
  `SHARE_IN_PERCENT` int(11) NOT NULL,
  `SHARE_AMOUNT` int(11) NOT NULL,
  `REST_SHARE_AMOUNT` int(11) NOT NULL,
  `WITHDRAW_STATUS` int(11) NOT NULL,
  `WITHDRAW_DATE` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `messaging`
--

CREATE TABLE `messaging` (
  `MSG_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `RECEIVER_ID` int(11) DEFAULT NULL,
  `MESSAGE` text NOT NULL,
  `REPLY` text NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `REPLY_DATE` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `messaging`
--

INSERT INTO `messaging` (`MSG_ID`, `USER_ID`, `RECEIVER_ID`, `MESSAGE`, `REPLY`, `CREATED_BY`, `CREATED_DATE`, `REPLY_DATE`) VALUES
(1, 9, 2, 'Ki vai, ki khobor. Teka koi??', 'Teka nai vai. Khub zhamelay asi.', 9, '2017-03-05 01:38:19', '2017-03-05 01:39:13'),
(2, 9, 2, 'MLM lagbo??', 'Hmm. Lagbo.', 9, '2017-03-05 01:39:48', '2017-03-05 01:40:10'),
(3, 2, 9, 'Ki bhai, project er ki khobor?', 'Teka nai, toh project o nai.', 2, '2017-03-05 01:40:44', '2017-03-05 01:41:10');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PAYMENT_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `PAYMENT_TYPE` int(11) NOT NULL,
  `ACC_NUMBER` varchar(20) NOT NULL,
  `TRANSACTION_ID` varchar(20) NOT NULL,
  `API_RESPONSE` text NOT NULL,
  `AMOUNT` float(9,2) NOT NULL,
  `CHARGE` float(9,2) NOT NULL,
  `NET_AMOUNT` float(9,2) NOT NULL,
  `TRANS_STATUS` int(11) NOT NULL,
  `TRANS_NOTE` varchar(255) NOT NULL,
  `APPROVAL_NOTE` varchar(255) NOT NULL,
  `REQ_DATE` date NOT NULL,
  `PAYMENT_BY` int(11) NOT NULL,
  `PAYMENT_DATE` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`PAYMENT_ID`, `USER_ID`, `PAYMENT_TYPE`, `ACC_NUMBER`, `TRANSACTION_ID`, `API_RESPONSE`, `AMOUNT`, `CHARGE`, `NET_AMOUNT`, `TRANS_STATUS`, `TRANS_NOTE`, `APPROVAL_NOTE`, `REQ_DATE`, `PAYMENT_BY`, `PAYMENT_DATE`) VALUES
(1, 2, 1, '01919593216', '7392792479927', '', 50.00, 2.50, 47.50, 2, 'Withdraw request to admin & payment process isbKash', 'Request approved. Please check your bKash account', '2017-02-28', 1, '2017-03-03'),
(2, 9, 1, '01526311653', '', '', 20.00, 0.00, 0.00, 3, 'Withdraw request to admin & payment process isbKash', '', '2017-03-04', 0, '0000-00-00'),
(3, 9, 1, '01672123321', '', '', 21.00, 0.00, 0.00, 1, 'Withdraw request to admin & payment process isbKash', '', '2017-03-04', 0, '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `PERMISSION_ID` int(11) NOT NULL,
  `PERMISSION_NAME` varchar(100) NOT NULL COMMENT 'example: create order, edit PI, Create User etc',
  `DETAILS` varchar(250) DEFAULT NULL,
  `GROUP_NAME` varchar(200) DEFAULT NULL,
  `MENU_NAME` varchar(50) NOT NULL,
  `ROUTE_NAME` varchar(100) NOT NULL,
  `PARENT_ID` int(11) NOT NULL,
  `STATUS` tinyint(4) NOT NULL COMMENT '1=Pending | 2=Approved | 3=Resolved | 4=Forwarded  | 5=Deployed  | 6=New  | 7=Active  | 8=Initiated  | 9=On Progress  | 10=Delivered  | -2=Declined | -3=Canceled | -5=Taking out | -6=Renewed/Replaced | -7=Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`PERMISSION_ID`, `PERMISSION_NAME`, `DETAILS`, `GROUP_NAME`, `MENU_NAME`, `ROUTE_NAME`, `PARENT_ID`, `STATUS`) VALUES
(1, 'create_user', NULL, 'user', 'create_user', 'create_user', 0, 1),
(2, 'manage_user', NULL, 'user', 'manage_user', 'manage_user', 0, 1),
(3, 'create_role', NULL, 'user', 'create_role', 'create_role', 0, 1),
(4, 'manage_role', NULL, 'user', 'manage_role', 'manage_role', 0, 1),
(5, 'change_user_password', NULL, 'settings', 'change_user_password', 'change_user_password', 0, 1),
(6, 'add_ip_blocking', NULL, 'settings', 'add_ip_blocking', 'add_ip_blocking', 0, 1),
(7, 'manage_ip_blocking', NULL, 'settings', 'ip_blocking_system', 'manage_ip_blocking', 0, 1),
(8, 'add_new_complain', NULL, 'complain', 'add_new_complain', 'add_new_complain', 0, 1),
(9, 'manage_complain', NULL, 'complain', 'manage_complain', 'manage_complain', 0, 1),
(10, 'my_complains', NULL, 'complain', 'my_complains', 'my_complains', 0, 1),
(11, 'send_message', NULL, 'messaging', 'send_message', 'send_message', 0, 1),
(12, 'my_inbox', NULL, 'messaging', 'my_inbox', 'my_inbox', 0, 1),
(13, 'my_outbox', NULL, 'messaging', 'my_outbox', 'my_outbox', 0, 1),
(14, 'new_registration', NULL, 'registration_panel', 'today''s_registration', 'new_registration', 0, 1),
(15, 'pending_registration', NULL, 'registration_panel', 'pending_registration', 'pending_registration', 0, 1),
(16, 'ban_user', NULL, 'registration_panel', 'ban_user', 'ban_user', 0, 1),
(17, 'premium_user', NULL, 'registration_panel', 'premium_user', 'premium_user', 0, 1),
(18, 'non_premium_user', NULL, 'registration_panel', 'non_premium_user', 'non_premium_user', 0, 1),
(19, 'initial_settings', NULL, 'settings', 'software_settings', 'initial_settings', 0, 1),
(20, 'send_money', NULL, 'balance', 'send_money', 'send_money', 0, 1),
(21, 'return_money', NULL, 'balance', 'return_money', 'return_money', 0, 1),
(22, 'transfer_balance_history', NULL, 'balance', 'transfer_balance_history', 'transfer_balance_history', 0, 1),
(23, 'pin_setup', NULL, 'settings', 'pin_setup', 'pin_setup', 0, 1),
(24, 'return_balance_history', NULL, 'balance', 'return_balance_history', 'return_balance_history', 0, 1),
(25, 'reffer_income', NULL, 'income', 'reffer_income', 'reffer_income', 0, 1),
(26, 'generation_income', NULL, 'income', 'generation_income', 'generation_income', 0, 1),
(27, 'mature_share_income', NULL, 'income', 'mature_share_income', 'mature_share_income', 0, 1),
(28, 'buy_share', NULL, 'share', 'buy_share', 'buy_share', 0, 1),
(29, 'manage_share', NULL, 'share', 'manage_share', 'manage_share', 0, 1),
(30, 'share_income', NULL, 'income', 'share_income', 'share_income', 0, 1),
(31, 'mature_share', NULL, 'share', 'mature_share', 'mature_share', 0, 1),
(32, 'balance_withdraw', NULL, 'withdraw_request', 'balance_withdraw', 'balance_withdraw', 0, 1),
(33, 'manage_withdraw', NULL, 'withdraw_request', 'manage_withdraw', 'manage_withdraw', 0, 1),
(34, 'my_referral_user', NULL, 'settings', 'my_referral_user', 'my_referral_user', 0, 1),
(35, 'my_profile', NULL, 'settings', 'my_profile', 'my_profile', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `ROLE_ID` int(11) NOT NULL,
  `ROLE_NAME` varchar(100) NOT NULL,
  `DETAILS` varchar(255) DEFAULT NULL,
  `PERMISSION_NAME` text NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` datetime NOT NULL,
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_DATE` datetime DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`ROLE_ID`, `ROLE_NAME`, `DETAILS`, `PERMISSION_NAME`, `CREATED_BY`, `CREATED_DATE`, `UPDATED_BY`, `UPDATED_DATE`, `STATUS`) VALUES
(1, 'Super Admin', NULL, '', 1, '2015-10-03 17:01:53', 1, '2016-12-13 11:08:05', 7),
(2, 'China Deal User', NULL, 'send_money,transfer_balance_history,add_new_complain,my_complains,generation_income,mature_share_income,reffer_income,share_income,my_inbox,my_outbox,send_message,change_user_password,my_profile,my_referral_user,pin_setup,buy_share,manage_share,mature_share,balance_withdraw,manage_withdraw', 1, '2017-02-22 03:08:18', 1, '2017-03-05 02:01:25', 7);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `SETTINGS_ID` int(11) NOT NULL,
  `LEVEL_ONE` int(11) NOT NULL,
  `LEVEL_TWO` int(11) NOT NULL,
  `LEVEL_THREE` int(11) NOT NULL,
  `LEVEL_FOUR` int(11) NOT NULL,
  `LEVEL_FIVE` int(11) NOT NULL,
  `PER_MONTH_SHARE_GIVEN` int(11) NOT NULL,
  `SHARE_AMOUNT_MATURE` int(11) NOT NULL,
  `SHARE_EXPIRED` int(11) NOT NULL,
  `REFFER_INCOME` int(11) NOT NULL,
  `MINIMUM_INVESTMENT` int(11) NOT NULL,
  `WITHDRAW_CHARGE_BK` int(11) NOT NULL,
  `WITHDRAW_CHARGE_PM` int(11) NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` date NOT NULL,
  `UPDATED_BY` int(11) NOT NULL,
  `UPDATED_DATE` date NOT NULL,
  `STATUS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`SETTINGS_ID`, `LEVEL_ONE`, `LEVEL_TWO`, `LEVEL_THREE`, `LEVEL_FOUR`, `LEVEL_FIVE`, `PER_MONTH_SHARE_GIVEN`, `SHARE_AMOUNT_MATURE`, `SHARE_EXPIRED`, `REFFER_INCOME`, `MINIMUM_INVESTMENT`, `WITHDRAW_CHARGE_BK`, `WITHDRAW_CHARGE_PM`, `CREATED_BY`, `CREATED_DATE`, `UPDATED_BY`, `UPDATED_DATE`, `STATUS`) VALUES
(1, 5, 4, 3, 2, 1, 10, 90, 365, 10, 50, 5, 10, 1, '2017-02-24', 1, '2017-02-28', 7);

-- --------------------------------------------------------

--
-- Table structure for table `share_balance`
--

CREATE TABLE `share_balance` (
  `SHARE_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `PER_SHARE_AMOUNT` int(11) NOT NULL,
  `TOTAL_SHARE` int(11) NOT NULL,
  `TOTAL_AMOUNT` int(11) NOT NULL,
  `SHARE_EXPIRED` date NOT NULL,
  `BUY_DATETIME` datetime NOT NULL,
  `CREATED_DATE` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `share_balance`
--

INSERT INTO `share_balance` (`SHARE_ID`, `USER_ID`, `PER_SHARE_AMOUNT`, `TOTAL_SHARE`, `TOTAL_AMOUNT`, `SHARE_EXPIRED`, `BUY_DATETIME`, `CREATED_DATE`) VALUES
(1, 2, 50, 4, 200, '2018-02-26', '2017-02-26 05:30:25', '2017-02-26'),
(3, 7, 50, 1, 50, '2018-02-26', '2017-02-26 06:35:44', '2017-02-26'),
(4, 9, 50, 1, 50, '2018-02-27', '2017-02-27 02:20:04', '2017-02-27'),
(5, 10, 50, 1, 50, '2018-02-28', '2017-02-28 07:06:03', '2017-02-28');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `USER_ID` int(11) NOT NULL,
  `ROLE_ID` int(11) DEFAULT NULL,
  `USER_REG_ID` varchar(255) DEFAULT NULL,
  `USER_NAME` varchar(50) NOT NULL,
  `USER_EMAIL` varchar(50) NOT NULL,
  `MEMBER_ID` varchar(255) NOT NULL,
  `USER_PHONE` varchar(50) NOT NULL,
  `USER_TYPE` varchar(50) NOT NULL,
  `USER_PASSWORD` varchar(50) NOT NULL,
  `USER_PASSWORD_HISTORY` varchar(250) DEFAULT NULL,
  `CREATED_BY` int(11) DEFAULT NULL,
  `CREATED_DATE` datetime DEFAULT NULL,
  `UPDATED_BY` int(11) DEFAULT NULL,
  `UPDATED_DATE` datetime DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL COMMENT '1=active | -1=inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`USER_ID`, `ROLE_ID`, `USER_REG_ID`, `USER_NAME`, `USER_EMAIL`, `MEMBER_ID`, `USER_PHONE`, `USER_TYPE`, `USER_PASSWORD`, `USER_PASSWORD_HISTORY`, `CREATED_BY`, `CREATED_DATE`, `UPDATED_BY`, `UPDATED_DATE`, `STATUS`) VALUES
(1, 0, '0', 'admin', 'admin@chinadeal.com', '', '', 'admin', 'BHJXG2x8AGi89kcjdk5_kGoKdwLRndUkx7aWlWtXupU%2C', NULL, 1, '2017-02-18 00:00:00', 1, NULL, 9),
(2, 2, '1', 'mintu', 'mintu@gmail.com', '', '01912523212', 'user', 'BHJXG2x8AGi89kcjdk5_kGoKdwLRndUkx7aWlWtXupU%2C', NULL, 1, '2017-02-23 00:00:00', NULL, NULL, 7),
(7, 2, '10', 'Nobir Uddin', 'nobir@hotmail.com', '', '01526129876', 'User', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', NULL, NULL, '2017-02-24 04:09:32', NULL, NULL, 7),
(8, 2, '11', 'Lucky Ali', 'lucky@hotmail.com', '', '01825381868', 'User', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', NULL, NULL, '2017-02-24 04:14:01', NULL, NULL, 7),
(9, 2, '9', 'Shuvo Miya', 'shuvo@gmail.com', '', '01943672125', 'User', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', NULL, NULL, '2017-02-26 07:06:56', NULL, NULL, 7),
(10, 2, '13', 'Rafiq Islam', 'rafiq@gmail.com', '', '01953201479', 'User', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', NULL, NULL, '2017-02-28 06:53:29', NULL, NULL, 7);

-- --------------------------------------------------------

--
-- Table structure for table `user_balance`
--

CREATE TABLE `user_balance` (
  `BALANCE_ID` int(11) NOT NULL,
  `USER_ID` int(11) NOT NULL,
  `BALANCE_TYPE` enum('GET','POST') NOT NULL,
  `AMOUNT` int(11) NOT NULL,
  `REASON` varchar(255) NOT NULL,
  `USER_NOTE` varchar(255) NOT NULL,
  `TRANS_DATE` datetime NOT NULL,
  `PROVIDER_ID` int(11) NOT NULL,
  `TRANS_STATUS` int(11) NOT NULL,
  `CREATED_DATE` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_balance`
--

INSERT INTO `user_balance` (`BALANCE_ID`, `USER_ID`, `BALANCE_TYPE`, `AMOUNT`, `REASON`, `USER_NOTE`, `TRANS_DATE`, `PROVIDER_ID`, `TRANS_STATUS`, `CREATED_DATE`) VALUES
(1, 2, 'GET', 350, 'Balance Transfer From admin', '', '2017-02-25 03:41:14', 1, 1, '2017-02-25'),
(2, 2, 'GET', 10, 'Balance Transfer From admin', '', '2017-02-25 03:42:24', 1, 1, '2017-02-25'),
(3, 2, 'GET', 10, 'Balance Transfer From admin', '', '2017-02-25 03:43:11', 1, 1, '2017-02-25'),
(4, 2, 'GET', 10, 'Balance Transfer From admin', '', '2017-02-25 03:43:36', 1, 1, '2017-02-25'),
(5, 2, 'GET', 10, 'Balance Transfer From admin', '', '2017-02-25 03:43:47', 1, 1, '2017-02-25'),
(6, 2, 'POST', 20, 'Balance Return By admin', 'Return money.', '2017-02-25 04:47:50', 1, 0, '2017-02-25'),
(7, 2, 'POST', 10, 'Balance Return By admin', 'Again returned', '2017-02-25 04:48:33', 1, 0, '2017-02-25'),
(10, 2, 'POST', 200, 'Share Purched by mintu', '', '2017-02-26 05:30:25', 0, 5, '2017-02-26'),
(11, 2, 'GET', 10, 'Balance Transfer From admin', '', '2017-02-26 05:53:14', 1, 1, '2017-02-26'),
(12, 7, 'GET', 60, 'Balance Transfer From admin', '', '2017-02-26 06:03:52', 1, 1, '2017-02-26'),
(15, 7, 'POST', 50, 'Share Purched by Nobir Uddin', '', '2017-02-26 06:35:44', 0, 5, '2017-02-26'),
(16, 2, 'GET', 5, 'Got reffre bonus for joining Nobir Uddin', '', '2017-02-26 06:35:44', 7, 2, '2017-02-26'),
(18, 8, 'GET', 50, 'Balance Transfer From mintu', '50 dollar provided', '2017-02-26 07:16:38', 2, 1, '2017-02-26'),
(19, 2, 'POST', 50, 'Balance transfer to Lucky Ali', '', '2017-02-26 07:16:38', 0, 1, '2017-02-26'),
(20, 9, 'GET', 70, 'Balance Transfer From mintu', '', '2017-02-27 02:18:54', 2, 1, '2017-02-27'),
(21, 2, 'POST', 70, 'Balance transfer to Shuvo Miya', '', '2017-02-27 02:18:54', 0, 1, '2017-02-27'),
(22, 9, 'POST', 50, 'Share Purched by Shuvo Miya', '', '2017-02-27 02:20:04', 0, 5, '2017-02-27'),
(23, 2, 'GET', 5, 'Got reffre bonus for joining Shuvo Miya', '', '2017-02-27 02:20:04', 9, 2, '2017-02-27'),
(24, 2, 'GET', 10, 'Balance Transfer From Shuvo Miya', '', '2017-02-27 02:20:40', 9, 1, '2017-02-27'),
(25, 9, 'POST', 10, 'Balance transfer to mintu', '', '2017-02-27 02:20:40', 0, 1, '2017-02-27'),
(26, 2, 'POST', 50, 'Withdraw request to admin & payment process isbKash', '', '2017-02-28 04:05:26', 0, 6, '2017-02-28'),
(27, 2, 'GET', 50, 'Balance Transfer From admin', '', '2017-02-28 07:00:37', 1, 1, '2017-02-28'),
(28, 10, 'GET', 50, 'Balance Transfer From mintu', '', '2017-02-28 07:02:49', 2, 1, '2017-02-28'),
(29, 2, 'POST', 50, 'Balance transfer to Rafiq Islam', '', '2017-02-28 07:02:49', 0, 1, '2017-02-28'),
(30, 10, 'POST', 50, 'Share Purched by Rafiq Islam', '', '2017-02-28 07:06:03', 0, 5, '2017-02-28'),
(31, 9, 'GET', 5, 'Got reffre bonus for joining Rafiq Islam', '', '2017-02-28 07:06:03', 10, 2, '2017-02-28'),
(32, 9, 'GET', 50, 'Balance Transfer From admin', '', '2017-03-04 10:35:32', 1, 1, '2017-03-04'),
(33, 9, 'POST', 20, 'Withdraw request to admin & payment process isbKash', '', '2017-03-04 10:36:44', 0, 6, '2017-03-04'),
(34, 9, 'POST', 21, 'Withdraw request to admin & payment process isbKash', '', '2017-03-04 10:37:56', 0, 6, '2017-03-04'),
(35, 9, 'GET', 20, 'Withdraw request cancelled, refund balance $20.00 to user', '', '2017-03-05 02:18:14', 0, 7, '2017-03-05');

-- --------------------------------------------------------

--
-- Table structure for table `user_log`
--

CREATE TABLE `user_log` (
  `LOG_ID` int(11) NOT NULL,
  `USER_ID` varchar(255) NOT NULL,
  `USER_TYPE` varchar(255) NOT NULL,
  `LOG_TIME` datetime NOT NULL,
  `LOGOUT_TIME` datetime NOT NULL,
  `SCREEN_NAME` varchar(255) NOT NULL,
  `SCREEN_VALUE` varchar(255) NOT NULL,
  `BROWSER` varchar(100) NOT NULL,
  `PLATFORM` varchar(100) NOT NULL,
  `LOG_TYPE` varchar(100) NOT NULL,
  `IP` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_log`
--

INSERT INTO `user_log` (`LOG_ID`, `USER_ID`, `USER_TYPE`, `LOG_TIME`, `LOGOUT_TIME`, `SCREEN_NAME`, `SCREEN_VALUE`, `BROWSER`, `PLATFORM`, `LOG_TYPE`, `IP`) VALUES
(1, '16', 'reseller', '2017-01-20 05:48:58', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(2, '16', 'reseller', '2017-01-20 05:53:10', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(3, '16', 'reseller', '2017-01-20 05:52:50', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(4, '16', 'reseller', '2017-01-20 05:54:31', '2017-01-20 05:54:34', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(5, '16', 'reseller', '2017-01-20 05:55:04', '2017-01-20 05:55:07', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(6, '1', '0', '2017-01-20 05:59:18', '2017-01-20 06:01:51', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(7, '1', 'Admin', '2017-01-20 06:02:00', '2017-01-20 06:02:10', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(8, '1', 'Admin', '2017-01-20 06:02:22', '0000-00-00 00:00:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(9, '16', 'reseller', '2017-01-20 06:07:49', '2017-01-21 03:55:17', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(10, '1', 'Admin', '2017-01-20 08:10:07', '0000-00-00 00:00:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(11, '16', 'reseller', '2017-01-21 03:55:58', '2017-01-21 03:59:13', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(12, '17', 'reseller', '2017-01-21 03:59:40', '2017-01-21 04:00:32', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(13, '16', 'reseller', '2017-01-21 04:00:39', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(14, '1', 'Admin', '2017-01-24 01:33:24', '2017-01-24 01:35:51', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(15, '1', 'Admin', '2017-01-24 02:05:16', '2017-01-24 02:05:49', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(16, '1', 'Admin', '2017-01-24 02:15:44', '2017-01-24 02:42:16', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(17, '1', 'Admin', '2017-01-24 02:42:21', '0000-00-00 00:00:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(18, '1', 'Admin', '2017-01-25 12:16:12', '2017-01-25 01:08:17', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(19, '1', 'Admin', '2017-01-25 01:45:32', '2017-01-25 07:04:08', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(20, '1', 'Admin', '2017-01-25 07:10:58', '2017-01-25 10:08:25', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(21, '1', 'Admin', '2017-01-25 10:08:29', '2017-01-26 02:53:01', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(22, '1', 'Admin', '2017-01-26 06:30:43', '2017-01-27 04:53:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(23, '17', 'reseller', '2017-01-27 02:36:08', '2017-01-27 03:25:18', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(24, '17', 'reseller', '2017-01-27 03:25:26', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(25, '1', 'Admin', '2017-01-27 04:53:07', '0000-00-00 00:00:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(26, '1', 'Admin', '2017-01-28 12:48:07', '2017-01-28 03:50:21', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(27, '17', 'reseller', '2017-01-28 12:59:52', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '::1'),
(28, '1', 'Admin', '2017-01-29 12:30:32', '2017-01-29 12:31:06', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(29, '17', 'reseller', '2017-01-29 12:32:01', '2017-01-29 01:36:34', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(30, '1', 'Admin', '2017-01-29 01:36:54', '2017-01-30 06:39:58', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(31, '1', 'Admin', '2017-02-01 03:03:55', '2017-02-03 02:00:49', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(32, '16', 'reseller', '2017-02-01 03:11:36', '2017-02-02 03:38:56', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(33, '16', 'reseller', '2017-02-02 03:39:07', '2017-02-02 04:19:36', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(34, '16', 'reseller', '2017-02-02 04:19:50', '2017-02-02 02:38:24', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(35, '16', 'reseller', '2017-02-02 02:38:32', '2017-02-03 02:00:13', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(36, '16', 'reseller', '2017-02-03 02:00:20', '2017-02-03 04:23:23', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(37, '17', 'reseller', '2017-02-03 02:00:53', '2017-02-03 02:28:16', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(38, '1', 'Admin', '2017-02-03 02:28:21', '2017-02-03 03:33:18', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(39, '17', 'reseller', '2017-02-03 03:33:25', '2017-02-03 03:45:24', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(40, '1', 'Admin', '2017-02-03 03:45:29', '2017-02-03 04:10:20', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(41, '17', 'reseller', '2017-02-03 04:10:28', '2017-02-03 04:13:52', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(42, '1', 'Admin', '2017-02-03 04:13:56', '2017-02-11 11:41:34', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(43, '17', 'reseller', '2017-02-03 04:23:28', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(44, '17', 'reseller', '2017-02-03 04:32:00', '2017-02-03 02:01:22', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(45, '16', 'reseller', '2017-02-03 02:01:28', '2017-02-03 02:04:53', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(46, '17', 'reseller', '2017-02-03 02:05:23', '2017-02-03 02:17:34', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(47, '20', 'reseller', '2017-02-03 02:17:38', '2017-02-03 02:18:26', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(48, '17', 'reseller', '2017-02-03 02:18:35', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(49, '1', 'Admin', '2017-02-18 07:23:13', '0000-00-00 00:00:00', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(50, '1', 'Admin', '2017-02-18 11:41:26', '2017-02-18 11:45:05', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(51, '1', 'Admin', '2017-02-18 11:53:09', '2017-02-19 12:00:03', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(52, '1', 'Admin', '2017-02-19 01:14:23', '2017-02-19 01:37:29', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(53, '1', 'Admin', '2017-02-19 04:37:40', '2017-02-19 04:40:58', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(54, '1', 'Admin', '2017-02-22 03:06:58', '2017-02-22 08:53:57', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(55, '2', 'user', '2017-02-24 12:58:10', '2017-02-24 01:00:10', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(56, '2', 'user', '2017-02-24 01:01:08', '2017-02-24 01:01:33', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(57, '1', 'Admin', '2017-02-24 01:02:03', '2017-02-24 01:22:49', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(58, '1', 'Admin', '2017-02-24 01:22:57', '2017-02-24 01:32:15', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(59, '1', 'Admin', '2017-02-24 01:32:20', '2017-02-24 01:34:46', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(60, '2', 'user', '2017-02-24 01:34:54', '2017-02-24 01:35:33', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(61, '1', 'Admin', '2017-02-24 01:43:29', '2017-02-26 03:51:42', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(62, '2', 'user', '2017-02-26 03:51:50', '2017-02-26 03:53:46', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(63, '1', 'Admin', '2017-02-26 03:53:59', '2017-02-26 03:56:38', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(64, '2', 'user', '2017-02-26 03:56:43', '2017-02-26 05:32:36', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(65, '1', 'Admin', '2017-02-26 05:31:36', '2017-02-26 06:04:11', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(66, '2', 'user', '2017-02-26 05:52:39', '2017-02-26 06:02:28', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(67, '7', 'User', '2017-02-26 06:02:59', '2017-02-26 06:51:03', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(68, '2', 'user', '2017-02-26 06:04:25', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(69, '1', 'Admin', '2017-02-26 06:51:10', '2017-02-26 06:51:35', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(70, '2', 'user', '2017-02-26 06:53:37', '2017-02-26 07:05:26', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(71, '1', 'Admin', '2017-02-26 07:04:14', '2017-02-27 02:19:22', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(72, '8', 'User', '2017-02-26 07:06:27', '2017-02-26 07:06:41', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(73, '9', 'User', '2017-02-26 07:07:27', '2017-02-26 07:07:31', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(74, '2', 'user', '2017-02-26 07:07:36', '2017-02-27 02:19:06', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(75, '9', 'User', '2017-02-27 02:19:11', '2017-02-27 02:21:21', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(76, '2', 'user', '2017-02-27 02:19:27', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(77, '2', 'user', '2017-02-27 02:21:24', '2017-02-27 03:27:50', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(78, '9', 'User', '2017-02-27 03:27:57', '2017-02-27 03:28:13', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(79, '2', 'user', '2017-02-27 03:28:17', '2017-02-27 04:02:53', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(80, '2', 'user', '2017-02-27 04:02:58', '2017-02-27 01:54:44', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(81, '1', 'Admin', '2017-02-27 04:03:34', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(82, '1', 'Admin', '2017-02-27 01:54:58', '2017-02-27 02:03:48', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(83, '2', 'user', '2017-02-27 02:03:54', '2017-02-27 02:03:59', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(84, '1', 'Admin', '2017-02-27 02:04:05', '2017-02-28 06:48:20', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(85, '2', 'user', '2017-02-27 02:04:37', '2017-02-28 04:42:01', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(86, '1', 'Admin', '2017-02-28 06:51:35', '2017-02-28 10:00:54', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(87, '10', 'User', '2017-02-28 06:55:02', '2017-02-28 06:55:21', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(88, '2', 'user', '2017-02-28 06:55:26', '2017-02-28 07:03:21', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(89, '10', 'User', '2017-02-28 07:03:31', '2017-02-28 07:06:40', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(90, '9', 'User', '2017-02-28 07:06:52', '2017-02-28 07:07:35', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(91, '2', 'user', '2017-02-28 07:07:39', '2017-03-01 12:42:47', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(92, '1', 'Admin', '2017-03-01 12:30:50', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(93, '2', 'user', '2017-03-01 12:42:50', '2017-03-01 01:01:40', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(94, '1', 'Admin', '2017-03-01 01:01:47', '2017-03-01 01:23:31', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(95, '2', 'user', '2017-03-01 01:23:36', '2017-03-01 01:24:02', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(96, '1', 'Admin', '2017-03-01 01:24:09', '2017-03-01 02:09:42', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(97, '2', 'user', '2017-03-01 02:09:46', '2017-03-01 02:10:50', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(98, '1', 'Admin', '2017-03-01 02:10:56', '2017-03-01 06:28:27', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(99, '2', 'user', '2017-03-01 03:56:15', '0000-00-00 00:00:00', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(100, '2', 'user', '2017-03-01 06:28:31', '2017-03-01 07:01:02', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(101, '1', 'Admin', '2017-03-01 06:28:56', '2017-03-01 11:46:47', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(102, '1', 'Admin', '2017-03-02 03:26:10', '2017-03-02 03:05:25', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(103, '2', 'user', '2017-03-02 03:39:53', '2017-03-02 05:23:49', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(104, '1', 'Admin', '2017-03-03 05:37:42', '2017-03-05 01:35:38', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(105, '2', 'user', '2017-03-04 10:30:54', '2017-03-04 10:34:15', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(106, '9', 'User', '2017-03-04 10:34:24', '2017-03-04 11:40:58', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(107, '9', 'User', '2017-03-05 01:35:13', '2017-03-05 01:37:08', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(108, '2', 'user', '2017-03-05 01:35:42', '2017-03-05 02:01:43', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(109, '9', 'User', '2017-03-05 01:37:29', '2017-03-05 01:59:50', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(110, '1', 'Admin', '2017-03-05 01:59:56', '2017-03-05 02:55:14', '0', '0', 'Firefox', 'Windows 7', 'Desktop', '127.0.0.1'),
(111, '2', 'user', '2017-03-05 02:01:49', '2017-03-05 02:02:08', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(112, '2', 'user', '2017-03-05 02:02:20', '2017-03-05 02:17:25', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(113, '9', 'User', '2017-03-05 02:17:34', '2017-03-05 02:22:01', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(114, '2', 'user', '2017-03-06 11:07:59', '2017-03-06 11:18:04', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1'),
(115, '1', 'Admin', '2017-03-06 11:18:10', '2017-03-06 11:20:59', '0', '0', 'Chrome', 'Windows 7', 'Desktop', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `user_pin`
--

CREATE TABLE `user_pin` (
  `PIN_ID` int(11) NOT NULL,
  `USER_ID` varchar(255) NOT NULL,
  `PIN` varchar(255) NOT NULL,
  `PIN_EXPIRE_DATE` date NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` date NOT NULL,
  `UPDATED_BY` int(11) NOT NULL,
  `UPDATED_DATE` date NOT NULL,
  `STATUS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_pin`
--

INSERT INTO `user_pin` (`PIN_ID`, `USER_ID`, `PIN`, `PIN_EXPIRE_DATE`, `CREATED_BY`, `CREATED_DATE`, `UPDATED_BY`, `UPDATED_DATE`, `STATUS`) VALUES
(1, '1', 'l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C', '2017-03-27', 1, '2017-02-25', 0, '0000-00-00', 7),
(2, '2', 'l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C', '2017-03-28', 2, '2017-02-26', 0, '0000-00-00', 7),
(3, '7', 'l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C', '2017-03-28', 7, '2017-02-26', 0, '0000-00-00', 7),
(4, '9', 'l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C', '2017-03-29', 9, '2017-02-27', 0, '0000-00-00', 7),
(5, '10', 'l0y7QkzEyLXkyLLL_BEuJVjUterSeR98qEDwMa1y0TI%2C', '2017-03-30', 10, '2017-02-28', 0, '0000-00-00', 7);

-- --------------------------------------------------------

--
-- Table structure for table `user_registration`
--

CREATE TABLE `user_registration` (
  `USER_REG_ID` int(11) NOT NULL,
  `FIRST_NAME` varchar(20) NOT NULL,
  `LAST_NAME` varchar(20) NOT NULL,
  `EMAIL` varchar(30) NOT NULL,
  `ADDRESS` varchar(255) NOT NULL,
  `MOBILE` varchar(20) NOT NULL,
  `MY_ID` varchar(100) NOT NULL,
  `REFFER_ID` varchar(100) NOT NULL,
  `REFFER_PAY_STATUS` tinyint(2) NOT NULL DEFAULT '0',
  `ACC_STATUS` tinyint(2) NOT NULL DEFAULT '0',
  `NATIONAL_ID` varchar(30) NOT NULL,
  `COUNTRY` varchar(20) NOT NULL,
  `NID_FILE` varchar(100) NOT NULL,
  `IMAGE` varchar(255) NOT NULL,
  `INIT` varchar(100) NOT NULL,
  `LEVEL_1` varchar(100) NOT NULL,
  `LEVEL_2` varchar(100) NOT NULL,
  `LEVEL_3` varchar(100) NOT NULL,
  `LEVEL_4` varchar(100) NOT NULL,
  `LEVEL_5` varchar(100) NOT NULL,
  `CREATED_BY` int(11) NOT NULL,
  `CREATED_DATE` date NOT NULL,
  `UPDATED_BY` int(11) NOT NULL,
  `UPDATED_DATE` datetime NOT NULL,
  `STATUS` tinyint(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_registration`
--

INSERT INTO `user_registration` (`USER_REG_ID`, `FIRST_NAME`, `LAST_NAME`, `EMAIL`, `ADDRESS`, `MOBILE`, `MY_ID`, `REFFER_ID`, `REFFER_PAY_STATUS`, `ACC_STATUS`, `NATIONAL_ID`, `COUNTRY`, `NID_FILE`, `IMAGE`, `INIT`, `LEVEL_1`, `LEVEL_2`, `LEVEL_3`, `LEVEL_4`, `LEVEL_5`, `CREATED_BY`, `CREATED_DATE`, `UPDATED_BY`, `UPDATED_DATE`, `STATUS`) VALUES
(1, 'Mintu', 'Ali', 'mintu@gmail.com', 'Zhigatola', '01919791521', '2812e5cf', '0', 1, 1, '34567212198886662', 'Bangladesh', '14670739_2416781115011600_3371764589143348538_n.png', '14568067_386802121707534_7828315152587233097_n.jpg', '', '0', '0', '0', '0', '0', 1, '2017-02-23', 2, '2017-03-01 05:46:12', 7),
(9, 'Shuvo', 'Miya', 'shuvo@gmail.com', '', '01943672125', '8d2eee28', '2812e5cf', 1, 1, '902349483944802', 'Bangladesh', '', '', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', '2', '0', '0', '0', '0', 0, '2017-02-23', 0, '0000-00-00 00:00:00', 7),
(10, 'Nobir', 'Uddin', 'nobir@hotmail.com', '', '01526129876', '70e9dbe2', '2812e5cf', 1, 1, '', 'Bangladesh', '', '', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', '2', '0', '0', '0', '0', 0, '2017-02-24', 0, '0000-00-00 00:00:00', 7),
(11, 'Lucky', 'Ali', 'lucky@hotmail.com', '', '01825381868', 'bdddf732', '70e9dbe2', 0, 1, '', 'Bahrain', '', '', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', '7', '2', '0', '0', '0', 0, '2017-02-24', 0, '0000-00-00 00:00:00', 7),
(12, 'Sajid', 'Khan', 'sajid@ymail.com', '', '01919791391', '154aa686', 'bdddf732', 0, 0, '', 'Australia', '', '', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', '8', '7', '2', '0', '0', 0, '2017-02-24', 0, '0000-00-00 00:00:00', 0),
(13, 'Rafiq', 'Islam', 'rafiq@gmail.com', '', '01953201479', 'ba3c5e7b', '8d2eee28', 1, 1, '', 'Bangladesh', '', '', 'qYmSQ7dg94yLlIS1G5_i4FG7yHfqAB2hxjLx7vL7hPw%2C', '9', '2', '0', '0', '0', 0, '2017-02-28', 0, '0000-00-00 00:00:00', 7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `complain`
--
ALTER TABLE `complain`
  ADD PRIMARY KEY (`COMPLAIN_ID`);

--
-- Indexes for table `ip_denied`
--
ALTER TABLE `ip_denied`
  ADD PRIMARY KEY (`IP_ID`);

--
-- Indexes for table `mature_share`
--
ALTER TABLE `mature_share`
  ADD PRIMARY KEY (`M_SHARE_ID`);

--
-- Indexes for table `messaging`
--
ALTER TABLE `messaging`
  ADD PRIMARY KEY (`MSG_ID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PAYMENT_ID`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`PERMISSION_ID`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`ROLE_ID`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`SETTINGS_ID`);

--
-- Indexes for table `share_balance`
--
ALTER TABLE `share_balance`
  ADD PRIMARY KEY (`SHARE_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`USER_ID`);

--
-- Indexes for table `user_balance`
--
ALTER TABLE `user_balance`
  ADD PRIMARY KEY (`BALANCE_ID`);

--
-- Indexes for table `user_log`
--
ALTER TABLE `user_log`
  ADD PRIMARY KEY (`LOG_ID`);

--
-- Indexes for table `user_pin`
--
ALTER TABLE `user_pin`
  ADD PRIMARY KEY (`PIN_ID`);

--
-- Indexes for table `user_registration`
--
ALTER TABLE `user_registration`
  ADD PRIMARY KEY (`USER_REG_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `complain`
--
ALTER TABLE `complain`
  MODIFY `COMPLAIN_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `ip_denied`
--
ALTER TABLE `ip_denied`
  MODIFY `IP_ID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `mature_share`
--
ALTER TABLE `mature_share`
  MODIFY `M_SHARE_ID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `messaging`
--
ALTER TABLE `messaging`
  MODIFY `MSG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PAYMENT_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `PERMISSION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `ROLE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `SETTINGS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `share_balance`
--
ALTER TABLE `share_balance`
  MODIFY `SHARE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `USER_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `user_balance`
--
ALTER TABLE `user_balance`
  MODIFY `BALANCE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
--
-- AUTO_INCREMENT for table `user_log`
--
ALTER TABLE `user_log`
  MODIFY `LOG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;
--
-- AUTO_INCREMENT for table `user_pin`
--
ALTER TABLE `user_pin`
  MODIFY `PIN_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `user_registration`
--
ALTER TABLE `user_registration`
  MODIFY `USER_REG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
