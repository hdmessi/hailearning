-- Cấu trúc CSDL website H.A.I Learning (MySQL 8 / MariaDB 10.6+).
SET NAMES utf8mb4;

CREATE TABLE page_contents (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  page_key VARCHAR(32) NOT NULL UNIQUE,
  title VARCHAR(150) NOT NULL,
  data LONGTEXT NOT NULL COMMENT 'JSON theo application/config/content.php',
  modified DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE programs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(120) NOT NULL COMMENT 'slug bậc học trong trang Chương trình',
  title VARCHAR(250) NOT NULL,
  alias VARCHAR(120) NOT NULL,
  university VARCHAR(250) NOT NULL DEFAULT '',
  logo VARCHAR(400) NOT NULL DEFAULT '',
  image VARCHAR(400) NOT NULL DEFAULT '',
  status VARCHAR(16) NOT NULL DEFAULT 'open',
  active TINYINT NOT NULL DEFAULT 1,
  order_no INT NOT NULL DEFAULT 0,
  data LONGTEXT NOT NULL COMMENT 'JSON theo application/config/content.php',
  created DATETIME NOT NULL,
  modified DATETIME NULL,
  UNIQUE KEY category_alias (category, alias)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  fullname VARCHAR(250) NOT NULL DEFAULT '',
  avatar VARCHAR(250) NULL,
  role VARCHAR(250) NULL,
  description TEXT NULL,
  email VARCHAR(50) NOT NULL UNIQUE,
  is_active TINYINT NOT NULL DEFAULT 1,
  is_superuser TINYINT NOT NULL DEFAULT 0,
  created DATETIME NOT NULL,
  modified DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE session_users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  session_key VARCHAR(125) NOT NULL UNIQUE,
  expired DATETIME NOT NULL,
  user_id INT NOT NULL UNIQUE,
  created DATETIME NOT NULL,
  modified DATETIME NULL,
  FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `groups` (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(225) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permission_controllers (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT '',
  site_id INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE permissions (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  description VARCHAR(225) NOT NULL DEFAULT '',
  controller_id INT NOT NULL,
  back_url VARCHAR(50) NULL,
  UNIQUE KEY controller_action (controller_id, name),
  FOREIGN KEY (controller_id) REFERENCES permission_controllers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE group_permissions (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  group_id INT NOT NULL,
  permission_id INT NOT NULL,
  UNIQUE KEY group_permission (group_id, permission_id),
  FOREIGN KEY (group_id) REFERENCES `groups` (id),
  FOREIGN KEY (permission_id) REFERENCES permissions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_groups (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  group_id INT NOT NULL,
  UNIQUE KEY user_group (user_id, group_id),
  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (group_id) REFERENCES `groups` (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_permissions (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  permission_id INT NOT NULL,
  UNIQUE KEY user_permission (user_id, permission_id),
  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (permission_id) REFERENCES permissions (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE throttle_hits (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  hit_key CHAR(64) CHARACTER SET ascii NOT NULL,
  created DATETIME NOT NULL,
  KEY key_created (hit_key, created),
  KEY created (created)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blogs (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  alias VARCHAR(250) NOT NULL UNIQUE,
  short_description VARCHAR(250) NOT NULL DEFAULT '',
  description LONGTEXT NOT NULL,
  gallery TEXT NULL COMMENT 'JSON danh sách ảnh',
  quote TEXT NULL,
  description_after LONGTEXT NULL,
  image VARCHAR(400) NOT NULL DEFAULT '',
  author VARCHAR(100) NOT NULL DEFAULT 'Admin',
  published_at DATETIME NOT NULL,
  active TINYINT NOT NULL DEFAULT 1,
  order_no INT NOT NULL DEFAULT 0,
  user_id INT NULL,
  created DATETIME NOT NULL,
  modified DATETIME NULL,
  KEY published (active, order_no, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  alias VARCHAR(100) NOT NULL UNIQUE,
  image VARCHAR(250) NOT NULL DEFAULT '',
  active TINYINT NOT NULL DEFAULT 1,
  order_by INT NOT NULL DEFAULT 0,
  created DATETIME NOT NULL,
  modified DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_tags (
  blog_id INT NOT NULL,
  tag_id INT NOT NULL,
  PRIMARY KEY (blog_id, tag_id),
  KEY tag_id (tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_comments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  blog_id INT NOT NULL,
  fullname VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL DEFAULT '',
  phone VARCHAR(20) NOT NULL DEFAULT '',
  address VARCHAR(250) NOT NULL DEFAULT '',
  content TEXT NOT NULL,
  active TINYINT NOT NULL DEFAULT 0 COMMENT '0 chờ duyệt, 1 đã duyệt',
  created DATETIME NOT NULL,
  modified DATETIME NULL,
  KEY blog_active (blog_id, active),
  FOREIGN KEY (blog_id) REFERENCES blogs (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contacts (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(32) NOT NULL UNIQUE,
  source VARCHAR(16) NOT NULL DEFAULT 'contact' COMMENT 'contact, program, appointment',
  fullname VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL DEFAULT '',
  email VARCHAR(254) NOT NULL DEFAULT '',
  address VARCHAR(250) NOT NULL DEFAULT '',
  appointment_date DATE NULL,
  program VARCHAR(250) NOT NULL DEFAULT '',
  topics TEXT NULL,
  message TEXT NULL,
  process TINYINT NOT NULL DEFAULT 0,
  created DATETIME NOT NULL,
  modified DATETIME NULL,
  KEY process_created (process, created),
  KEY created (created)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admin_audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  occurred_at DATETIME NOT NULL,
  actor_id INT NOT NULL,
  actor VARCHAR(50) NOT NULL,
  module VARCHAR(16) CHARACTER SET ascii NOT NULL,
  action VARCHAR(16) CHARACTER SET ascii NOT NULL,
  target_id INT NOT NULL,
  target VARCHAR(250) NOT NULL,
  changes MEDIUMTEXT NOT NULL,
  KEY occurred (occurred_at),
  KEY actor_time (actor_id, occurred_at),
  KEY module_target (module, target_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
