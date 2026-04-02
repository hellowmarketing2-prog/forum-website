-- iDiscuss Database Setup
-- Run this in InfinityFree phpMyAdmin

CREATE TABLE IF NOT EXISTS `user` (
    `sno`        INT(11) NOT NULL AUTO_INCREMENT,
    `user_name`  VARCHAR(100) DEFAULT NULL,
    `user_email` VARCHAR(150) NOT NULL,
    `user_pass`  VARCHAR(255) NOT NULL,
    `timestamp`  DATETIME DEFAULT current_timestamp(),
    PRIMARY KEY (`sno`)
);

CREATE TABLE IF NOT EXISTS `categories` (
    `category_id`          INT(11) NOT NULL AUTO_INCREMENT,
    `category_name`        VARCHAR(100) NOT NULL,
    `category_description` TEXT DEFAULT NULL,
    `category_img`         VARCHAR(200) DEFAULT NULL,
    PRIMARY KEY (`category_id`)
);

CREATE TABLE IF NOT EXISTS `threads` (
    `thread_id`      INT(11) NOT NULL AUTO_INCREMENT,
    `thread_title`   VARCHAR(255) NOT NULL,
    `thread_desc`    TEXT DEFAULT NULL,
    `thread_cat_id`  INT(11) DEFAULT NULL,
    `thread_user_id` VARCHAR(150) DEFAULT NULL,
    `timestamp`      DATETIME DEFAULT current_timestamp(),
    PRIMARY KEY (`thread_id`)
);

CREATE TABLE IF NOT EXISTS `comments` (
    `comment_id`      INT(11) NOT NULL AUTO_INCREMENT,
    `comment_content` TEXT NOT NULL,
    `thread_id`       INT(11) DEFAULT NULL,
    `comment_by`      VARCHAR(150) DEFAULT NULL,
    `comment_time`    DATETIME DEFAULT current_timestamp(),
    PRIMARY KEY (`comment_id`)
);

-- Default categories
INSERT INTO `categories` (`category_name`, `category_description`, `category_img`) VALUES
('Python',     'Experienced programmers in any other language can pick up Python very quickly, and beginners find the clean syntax easy to learn.',         'python-image.jpeg'),
('JavaScript', 'JavaScript is the language of the web. Build interactive frontends, powerful backends with Node.js, and everything in between.',           'coding1.jpg'),
('Web Design', 'HTML, CSS, Bootstrap, Tailwind and more. Discuss layouts, responsiveness, and beautiful UI design patterns.',                              'coding2.jpg'),
('C / C++',    'The foundation of systems programming. Memory management, algorithms, data structures, and performance optimization.',                     'coding3.jpg'),
('Databases',  'MySQL, PostgreSQL, MongoDB and more. Ask about queries, schema design, indexing, and database performance.',                               'coding4.jpg'),
('General',    'General programming questions, career advice, and tech discussions that do not fit anywhere else.',                                        'coding5.jpg');
