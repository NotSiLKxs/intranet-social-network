-- Social intranet schema
-- Import this file from phpMyAdmin or the MySQL CLI.

CREATE DATABASE IF NOT EXISTS socialdb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE socialdb;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS friends;
DROP TABLE IF EXISTS message;
DROP TABLE IF EXISTS photos;
DROP TABLE IF EXISTS post;
DROP TABLE IF EXISTS members;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE members (
  member_id INT NOT NULL AUTO_INCREMENT,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  address VARCHAR(100) NOT NULL DEFAULT '',
  email VARCHAR(100) NOT NULL DEFAULT '',
  gender VARCHAR(20) NOT NULL,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT 'images/default-avatar.svg',
  birthdate VARCHAR(10) NOT NULL DEFAULT '',
  mobile VARCHAR(32) NOT NULL DEFAULT '',
  status VARCHAR(100) NOT NULL DEFAULT '',
  work VARCHAR(100) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_seen_at DATETIME DEFAULT NULL,
  PRIMARY KEY (member_id),
  UNIQUE KEY uq_members_username (username),
  KEY idx_members_last_seen_at (last_seen_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post (
  post_id INT NOT NULL AUTO_INCREMENT,
  member_id INT NOT NULL,
  content VARCHAR(1000) NOT NULL,
  date_posted DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (post_id),
  KEY idx_post_member (member_id),
  CONSTRAINT fk_post_member
    FOREIGN KEY (member_id) REFERENCES members(member_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE photos (
  photos_id INT NOT NULL AUTO_INCREMENT,
  location VARCHAR(255) NOT NULL,
  member_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (photos_id),
  KEY idx_photos_member (member_id),
  CONSTRAINT fk_photos_member
    FOREIGN KEY (member_id) REFERENCES members(member_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE friends (
  friends_id INT NOT NULL AUTO_INCREMENT,
  my_id INT NOT NULL,
  my_friend_id INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (friends_id),
  UNIQUE KEY uq_friend_pair (my_id, my_friend_id),
  KEY idx_friend_reverse (my_friend_id, my_id),
  CONSTRAINT fk_friends_member
    FOREIGN KEY (my_id) REFERENCES members(member_id)
    ON DELETE CASCADE,
  CONSTRAINT fk_friends_friend
    FOREIGN KEY (my_friend_id) REFERENCES members(member_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE message (
  message_id INT NOT NULL AUTO_INCREMENT,
  sender_id INT NOT NULL,
  reciever_id INT NOT NULL,
  content TEXT NOT NULL,
  date_sended DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at DATETIME DEFAULT NULL,
  deleted_by_sender TINYINT(1) NOT NULL DEFAULT 0,
  deleted_by_receiver TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (message_id),
  KEY idx_message_sender (sender_id),
  KEY idx_message_reciever (reciever_id, date_sended),
  KEY idx_message_reciever_read (reciever_id, read_at, deleted_by_receiver),
  CONSTRAINT fk_message_sender
    FOREIGN KEY (sender_id) REFERENCES members(member_id)
    ON DELETE CASCADE,
  CONSTRAINT fk_message_reciever
    FOREIGN KEY (reciever_id) REFERENCES members(member_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
