CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_email (email)
);

CREATE TABLE consultants (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  bio TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_user_id (user_id)
);

CREATE TABLE clients (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_user_id (user_id)
);

CREATE TABLE sessions (
  id INT AUTO_INCREMENT,
  consultant_id INT NOT NULL,
  client_id INT NOT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (consultant_id) REFERENCES consultants(id),
  FOREIGN KEY (client_id) REFERENCES clients(id),
  INDEX idx_consultant_id (consultant_id),
  INDEX idx_client_id (client_id)
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT,
  session_id INT NOT NULL,
  amount DECIMAL(10, 2) NOT NULL,
  payment_method VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (session_id) REFERENCES sessions(id),
  INDEX idx_session_id (session_id)
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT,
  session_id INT NOT NULL,
  rating TINYINT NOT NULL,
  review TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (session_id) REFERENCES sessions(id),
  INDEX idx_session_id (session_id)
);

INSERT INTO users (username, email, password, role) VALUES
  ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin'),
  ('user1', 'user1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'user'),
  ('guest1', 'guest1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'guest');

INSERT INTO consultants (user_id, name, bio) VALUES
  (1, 'Consultant 1', 'Bio for consultant 1'),
  (2, 'Consultant 2', 'Bio for consultant 2');

INSERT INTO clients (user_id, name) VALUES
  (3, 'Client 1'),
  (1, 'Client 2');

INSERT INTO sessions (consultant_id, client_id, start_time, end_time) VALUES
  (1, 1, '2022-01-01 10:00:00', '2022-01-01 11:00:00'),
  (2, 2, '2022-01-02 11:00:00', '2022-01-02 12:00:00');

INSERT INTO payments (session_id, amount, payment_method) VALUES
  (1, 100.00, 'Credit Card'),
  (2, 200.00, 'PayPal');

INSERT INTO reviews (session_id, rating, review) VALUES
  (1, 5, 'Great session!'),
  (2, 4, 'Good session, but could be improved.');