USE 25RP20388_shareride_db;

CREATE TABLE tbl_users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  user_firstname VARCHAR(255),
  user_lastname VARCHAR(255),
  user_gender VARCHAR(50),
  user_email VARCHAR(255) UNIQUE,
  user_password VARCHAR(255)
);
