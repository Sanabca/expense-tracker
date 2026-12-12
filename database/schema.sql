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

CREATE TABLE IF NOT EXISTS transactions(
   id INT PRIMARY KEY AUTO_INCREMENT,
   user_id INT NOT NULL,
   category_id INT NOT NULL,
   type ENUM('expense', 'income') NOT NULL,
   amount DECIMAL(10, 2) NOT NULL,
   description VARCHAR(255) DEFAULT NULL,
   transaction_date DATE NOT NULL,
   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
   INDEX idx_user_date (user_id, transaction_date),
   INDEX idx_user_category (user_id, category_id),
   FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
   FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);