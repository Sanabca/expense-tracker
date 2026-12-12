CREATE TABLE IF NOT EXISTS users(
   id int PRIMARY KEY AUTO_INCREMENT,
   name varchar(255) NOT NULL,
   email varchar(255) NOT NULL UNIQUE,
   password varchar(255) NOT NULL,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories(
   id int PRIMARY KEY AUTO_INCREMENT,
   name VARCHAR(255) NOT NULL,
   user_id INT NOT NULL,
   type enum ('expense', 'income') NOT NULL,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
   UNIQUE KEY unique_user_category (user_id, name, type),
   FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);