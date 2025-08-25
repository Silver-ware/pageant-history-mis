# Pageant History MIS

This repository contains a recovered version of the Pageant History Management Information System.  

The fully working system was lost due to a corrupted device, and at that time the developer had not yet used Git or GitHub for backup. This version is outdated and incomplete, but it can still serve **minor functionalities** with a MySQL database using the appropriate schema and packages listed in `composer.json`.

## Database Schema

```sql
CREATE TABLE `awards` (
  `award_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `recipient` int(11) NOT NULL
);

CREATE TABLE `contestants` (
  `contestant_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `level` enum('College','SHS') NOT NULL,
  `house` enum('Vierrdy','Roxxo','Cahel','Giallio','Azul') NOT NULL
);

CREATE TABLE `eventmedia` (
  `media_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `type` enum('recent','gallery') NOT NULL,
  `media_format` enum('photo','video') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `theme` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `description` text DEFAULT NULL
);

CREATE TABLE `judges` (
  `judge_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
);

CREATE TABLE `multimedia` (
  `media_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `contestant_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `judge_id` int(11) DEFAULT NULL
);

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `usertype` varchar(50) DEFAULT NULL,
  `usn` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `time_created` timestamp NOT NULL DEFAULT current_timestamp()
);
