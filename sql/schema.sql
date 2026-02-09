-- MariaDB/MySQL compatible schema: use LONGTEXT for premises_json and literal JSON strings for seeds
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(120) UNIQUE,
  password_hash VARCHAR(255),
  role ENUM('admin') DEFAULT 'admin',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE,
  name VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS symptoms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE,
  name VARCHAR(255),
  category VARCHAR(100),
  input_type ENUM('bool','enum') DEFAULT 'bool',
  enum_options VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS recommendations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE,
  title VARCHAR(150),
  content TEXT
);

-- Use LONGTEXT instead of JSON to support MariaDB/older MySQL
CREATE TABLE IF NOT EXISTS rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pest_id INT NOT NULL,
  name VARCHAR(150),
  premises_json LONGTEXT NOT NULL,
  conclusion_key VARCHAR(100),
  conclusion_value VARCHAR(100),
  recommendation_id INT NULL,
  priority INT DEFAULT 0,
  FOREIGN KEY (pest_id) REFERENCES pests(id),
  FOREIGN KEY (recommendation_id) REFERENCES recommendations(id)
);

CREATE TABLE IF NOT EXISTS diagnoses (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  pest_id INT NOT NULL,
  farmer_name VARCHAR(120) NULL,
  location VARCHAR(200) NULL,
  diagnosed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  result_key VARCHAR(100),
  result_value VARCHAR(100),
  note TEXT NULL,
  FOREIGN KEY (pest_id) REFERENCES pests(id)
);

CREATE TABLE IF NOT EXISTS diagnosis_details (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  diagnosis_id BIGINT NOT NULL,
  symptom_id INT NOT NULL,
  value_str VARCHAR(100) NULL,
  FOREIGN KEY (diagnosis_id) REFERENCES diagnoses(id),
  FOREIGN KEY (symptom_id) REFERENCES symptoms(id)
);

CREATE TABLE IF NOT EXISTS diagnosis_recommendations (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  diagnosis_id BIGINT NOT NULL,
  recommendation_id INT NOT NULL,
  FOREIGN KEY (diagnosis_id) REFERENCES diagnoses(id),
  FOREIGN KEY (recommendation_id) REFERENCES recommendations(id)
);

-- Seed data
INSERT INTO pests(code, name) VALUES ('WBC','Wereng Batang Coklat')
  ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO symptoms(code,name,category,input_type,enum_options) VALUES
('G01','Daun menguning tidak merata','Daun','bool',NULL),
('G02','Gejala hopperburn (daun coklat kering & rebah)','Daun','bool',NULL),
('G03','Nimfa/dewasa WBC terlihat pada pangkal batang','Populasi','bool',NULL),
('G04','Umur tanaman (minggu)','Umur Tanaman','enum','<4|4-8|>8'),
('G05','Kepadatan WBC (tak. visual)','Populasi','enum','rendah|sedang|tinggi')
ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), input_type=VALUES(input_type), enum_options=VALUES(enum_options);

INSERT INTO recommendations(code,title,content) VALUES
('R_RINGAN','Pengendalian Ringan','Pantau intensif 3-4 hari, atur jarak tanam & sanitasi, manfaatkan musuh alami; hindari aplikasi kimia dini.'),
('R_SEDANG','Pengendalian Sedang','Kurangi nitrogen berlebih, pasang perangkap kuning, pengairan berselang; konsultasi POPT setempat.'),
('R_BERAT','Pengendalian Berat','Lakukan pengendalian terpadu; jika direkomendasikan POPT, gunakan insektisida sesuai label & anjuran resmi.')
ON DUPLICATE KEY UPDATE title=VALUES(title), content=VALUES(content);

-- Seed rules using literal JSON strings (portable)
INSERT INTO rules(pest_id,name,premises_json,conclusion_key,conclusion_value,recommendation_id,priority)
SELECT p.id, 'Rule Ringan',
  '[{\"symptom\":\"G03\",\"op\":\"=\",\"value\":\"true\"},{\"symptom\":\"G05\",\"op\":\"in\",\"value\":\"rendah|sedang\"}]',
  'WBC_Tingkat','Ringan',(SELECT id FROM recommendations WHERE code='R_RINGAN'),10
FROM pests p WHERE p.code='WBC';

INSERT INTO rules(pest_id,name,premises_json,conclusion_key,conclusion_value,recommendation_id,priority)
SELECT p.id, 'Rule Sedang',
  '[{\"symptom\":\"G03\",\"op\":\"=\",\"value\":\"true\"},{\"symptom\":\"G01\",\"op\":\"=\",\"value\":\"true\"},{\"symptom\":\"G05\",\"op\":\"=\",\"value\":\"sedang\"}]',
  'WBC_Tingkat','Sedang',(SELECT id FROM recommendations WHERE code='R_SEDANG'),20
FROM pests p WHERE p.code='WBC';

INSERT INTO rules(pest_id,name,premises_json,conclusion_key,conclusion_value,recommendation_id,priority)
SELECT p.id, 'Rule Berat (hopperburn)',
  '[{\"symptom\":\"G02\",\"op\":\"=\",\"value\":\"true\"},{\"symptom\":\"G05\",\"op\":\"=\",\"value\":\"tinggi\"}]',
  'WBC_Tingkat','Berat',(SELECT id FROM recommendations WHERE code='R_BERAT'),30
FROM pests p WHERE p.code='WBC';
-- Default admin user (email: admin@local, password: admin123)
INSERT INTO users(name,email,password_hash,role) VALUES
('Administrator','admin@local','$2b$12$urXlZJOkHFgcspJZCX2hs.saJO7IRxtxa1njITsQv/9.4c2FIo.8.','admin')
ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash), role=VALUES(role);
