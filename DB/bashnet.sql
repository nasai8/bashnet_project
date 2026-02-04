CREATE DATABASE IF NOT EXISTS bashnet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bashnet_db;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_sha256 CHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS prices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  price_riyal INT NOT NULL,
  hours_label VARCHAR(50) NOT NULL,
  data_label VARCHAR(50) NOT NULL,
  validity_label VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS sales_points (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  area VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NOT NULL
);

CREATE TABLE IF NOT EXISTS login_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  session_key VARCHAR(64) NOT NULL,
  card_number VARCHAR(80) NOT NULL,
  speed VARCHAR(50) NOT NULL,
  ip_address VARCHAR(60) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password_sha256) VALUES ('admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9')
ON DUPLICATE KEY UPDATE username=username;

TRUNCATE TABLE prices;
INSERT INTO prices (price_riyal, hours_label, data_label, validity_label) VALUES
(100, '4 ساعات', '300 ميجا', '3 أيام'),
(200, '8 ساعات', '800 ميجا', '7 أيام'),
(250, '9 ساعات', '1000M', '7 أيام'),
(300, '48 ساعة', '1500 ميجا', '10 أيام'),
(350, '48 ساعة', '1800 ميجا', '14 يوم'),
(500, '48 ساعة', '2000M', '20 يوم'),
(5500, 'مفتوح', '27.777 جيجا', '30 يوم');

TRUNCATE TABLE sales_points;
INSERT INTO sales_points (name, area, phone) VALUES
('باش نت - المركز الرئيسي', 'المركز الرئيسي', '777123456'),
('سوبر ماركت الهادي', 'النهضة', '777222333'),
('مكتبة الأمل', 'التحرير', '777444555'),
('بقالة الريان', 'الحصبة', '777666777'),
('الجيلاني موبايل', 'شميلة', '777888999'),
('سوبر ماركت الخليج', 'الروضة', '777111222'),
('مجمع سرحان', 'مذبح', '777333444');


CREATE INDEX idx_login_logs_session ON login_logs(session_key, id);

ALTER TABLE login_logs ADD COLUMN session_key VARCHAR(64) NOT NULL AFTER id;
