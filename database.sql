CREATE DATABASE IF NOT EXISTS barbershop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barbershop;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(100) NOT NULL,
  price INT NOT NULL,
  duration INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS masters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  specialty VARCHAR(255) NOT NULL,
  description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(255) NOT NULL,
  client_phone VARCHAR(50) NOT NULL,
  service_id INT NOT NULL,
  master_id INT NOT NULL,
  booking_date DATE NOT NULL,
  booking_time TIME NOT NULL,
  status ENUM('новая','обработана') DEFAULT 'новая',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Тестовый админ (логин: admin, пароль: admin123)
INSERT INTO admins (login, password_hash) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Мастера
INSERT INTO masters (name, specialty, description) VALUES
('Александр', 'Основатель • Барбер', 'Стрижка — это диалог'),
('Дмитрий', 'Ведущий мастер', 'Мастерство — в терпении'),
('Никита', 'Специалист по бороде', 'Борода — заявление о себе');

-- 25 услуг
INSERT INTO services (title, description, category, price, duration) VALUES
('Мужская стрижка', 'Классическая стрижка', 'Стрижка', 2500, 60),
('Стрижка бороды', 'Моделирование бороды', 'Борода', 1500, 40),
('Королевское бритьё', 'Бритьё опасной бритвой', 'Бритьё', 3000, 50),
('Детская стрижка', 'Для детей до 10 лет', 'Стрижка', 1500, 40),
('Камуфляж седины', 'Тонирование волос', 'Уход', 2000, 45),
('Стрижка машинкой', 'Быстрая стрижка', 'Стрижка', 1200, 30),
('Стрижка ножницами', 'Классика', 'Стрижка', 2000, 45),
('Бритьё головы', 'Наголо', 'Бритьё', 1500, 40),
('Оформление усов', 'Укладка усов', 'Борода', 800, 20),
('Черная борода', 'Окрашивание', 'Уход', 2500, 60),
('Камуфляж бороды', 'Седину в бороде', 'Уход', 1800, 40),
('Полировка головы', 'Гладкое бритьё', 'Бритьё', 2500, 50),
('Укладка волос', 'Стайлинг', 'Уход', 700, 15),
('Мытье головы', 'С массажем', 'Уход', 500, 15),
('Коррекция бороды', 'Придание формы', 'Борода', 1200, 30),
('Стрижка бороды машинкой', 'Коррекция', 'Борода', 1000, 20),
('Стрижка наголо', 'Без насадки', 'Стрижка', 1000, 20),
('Татуировка хной', 'Временная', 'Услуги', 1500, 30),
('Пирсинг уха', 'Безопасно', 'Услуги', 2000, 20),
('Массаж лица', 'Расслабляющий', 'Уход', 1500, 30),
('Пилинг лица', 'Очищение', 'Уход', 1800, 40),
('Свадебная укладка', 'Для жениха', 'Уход', 3500, 60),
('Чистка лица', 'Глубокая', 'Уход', 2500, 50),
('Бритьё шеи', 'Аккуратное', 'Бритьё', 600, 15),
('Экспресс-стрижка', 'За 15 минут', 'Стрижка', 1000, 15);