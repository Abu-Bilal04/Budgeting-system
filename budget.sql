-- phpMyAdmin SQL Dump
-- version 2.11.0
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Dec 28, 2010 at 11:03 PM
-- Server version: 5.0.45
-- PHP Version: 5.2.4

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

--
-- Database: `budget`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(30) NOT NULL auto_increment,
  `uname` varchar(30) NOT NULL,
  `pword` varchar(30) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `uname`, `pword`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `budget`
--

CREATE TABLE `budget` (
  `id` int(11) NOT NULL auto_increment,
  `income` mediumtext NOT NULL,
  `pre_estimate` mediumtext NOT NULL,
  `pre_performance` mediumtext NOT NULL,
  `year_estimate` mediumtext NOT NULL,
  `expenditure` mediumtext NOT NULL,
  `exp_estimate` mediumtext NOT NULL,
  `exp_performance` mediumtext NOT NULL,
  `estimated_exp` mediumtext NOT NULL,
  `budget_year` varchar(20) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `budget`
--

INSERT INTO `budget` (`id`, `income`, `pre_estimate`, `pre_performance`, `year_estimate`, `expenditure`, `exp_estimate`, `exp_performance`, `estimated_exp`, `budget_year`) VALUES
(2, 'GOVERNMENT, FOOTWEAR PRODUCTION, LEATHER PRODUCTION, OTHERS', '150000, 150000, 150000, 150000', '130000, 130000, 130000, 130000', '230000, 34000, 23000, 900000', 'RENOVATION, SALARY, RENOVATION, RENOVATION', '1500000, 1500000, 1500000, 1500000', '1300000, 1300000, 1300000, 1300000', '45000, 67000, 56000, 12000', '2020'),
(3, 'GOVERNMENT, FOOTWEAR PRODUCTION, LEATHER PRODUCTION, OTHERS', '150000, 150000, 150000, 150000', '130000, 1680000, 130600, 138000', '230000, 230000, 230000, 34000', 'RENOVATION, SALARY, RENOVATION, RENOVATION', '1500000, 1500000, 1500000, 1500000', '1300000, 1300000, 1300000, 1300000', '12000, 12000, 12000, 45000', '2021'),
(4, 'GOVERNMENT, FOOTWEAR PRODUCTION, LEATHER PRODUCTION, OTHERS', '150000, 150000, 150000, 150000', '19000, 130900, 130800, 130000', '34000, 34000, 230000, 230000', 'RENOVATION, SALARY, RENOVATION, RENOVATION', '1500000, 1500000, 1500000, 1500000', '1300000, 1300000, 1300000, 1300000', '45000, 56000, 45000, 45000', '2022');

-- --------------------------------------------------------

--
-- Table structure for table `income_source`
--

CREATE TABLE `income_source` (
  `id` int(11) NOT NULL auto_increment,
  `income` varchar(5000) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `income_source`
--

INSERT INTO `income_source` (`id`, `income`) VALUES
(1, 'GOVERNMENT'),
(3, 'LEATHER PRODUCTION');

-- --------------------------------------------------------

--
-- Table structure for table `year_budget`
--

CREATE TABLE `year_budget` (
  `id` int(30) NOT NULL auto_increment,
  `budget_year` varchar(1000) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `year_budget`
--

INSERT INTO `year_budget` (`id`, `budget_year`) VALUES
(4, '2020'),
(6, '2021'),
(7, '2022');
