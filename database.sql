CREATE DATABASE IF NOT EXISTS sassy_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sassy_gym;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    membership_type VARCHAR(100) NOT NULL,
    registered_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    specialization VARCHAR(120) NOT NULL,
    experience_years TINYINT UNSIGNED NOT NULL,
    rating DECIMAL(2,1) NOT NULL,
    certifications VARCHAR(255) NOT NULL,
    category VARCHAR(60) NOT NULL,
    photo_url VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS memberships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    price DECIMAL(7,2) NOT NULL,
    period VARCHAR(60) NOT NULL,
    features TEXT NOT NULL,
    highlight VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS workout_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(140) NOT NULL,
    difficulty VARCHAR(60) NOT NULL,
    goal VARCHAR(80) NOT NULL,
    schedule VARCHAR(180) NOT NULL,
    trainer_name VARCHAR(120) NOT NULL,
    calories_estimate VARCHAR(60) NOT NULL,
    duration VARCHAR(60) NOT NULL,
    image_url VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(120) NOT NULL,
    story TEXT NOT NULL,
    before_image VARCHAR(255) NOT NULL,
    after_image VARCHAR(255) NOT NULL,
    video_url VARCHAR(255) NULL,
    rating DECIMAL(2,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS trainer_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trainer_id INT NOT NULL,
    available_date DATE NOT NULL,
    available_time VARCHAR(20) NOT NULL,
    is_booked TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    client_name VARCHAR(120) NOT NULL,
    client_email VARCHAR(160) NOT NULL,
    client_phone VARCHAR(40) NOT NULL,
    trainer_name VARCHAR(120) NOT NULL,
    membership_plan VARCHAR(100) NOT NULL,
    session_date DATE NOT NULL,
    session_time VARCHAR(20) NOT NULL,
    notes TEXT NULL,
    status VARCHAR(60) NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    phone VARCHAR(40) NULL,
    message TEXT NOT NULL,
    submitted_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO trainers (name, specialization, experience_years, rating, certifications, category, photo_url) VALUES
('Joel Carter', 'Strength Training Specialist', 8, 4.9, 'NFPT Certified, Performance Coach', 'Strength Training', 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg'),
('Mia Thompson', 'Cardio and Endurance Coach', 7, 4.8, 'ACE Certified, Heart Rate Specialist', 'Cardio', 'https://images.pexels.com/photos/1552249/pexels-photo-1552249.jpeg'),
('Ava Reed', 'Yoga and Recovery Coach', 6, 4.9, 'RYT 500, Mobility Expert', 'Yoga', 'https://images.pexels.com/photos/4056723/pexels-photo-4056723.jpeg'),
('Cole Bennett', 'CrossFit and Conditioning', 9, 4.9, 'CF-L1, Olympic Lifting Coach', 'CrossFit', 'https://images.pexels.com/photos/4164032/pexels-photo-4164032.jpeg'),
('Luna Harper', 'Bodybuilding and Strength', 10, 5.0, 'IFBB Pro, Supplement Coach', 'Bodybuilding', 'https://images.pexels.com/photos/1421286/pexels-photo-1421286.jpeg'),
('Zoe Martinez', 'Weight Loss Coach', 5, 4.8, 'NASM Certified, Nutrition Coach', 'Weight Loss', 'https://images.pexels.com/photos/4324027/pexels-photo-4324027.jpeg');

INSERT INTO trainer_availability (trainer_id, available_date, available_time, is_booked) VALUES
(1, '2026-06-01', '06:00 AM', 0),
(1, '2026-06-01', '08:00 AM', 0),
(2, '2026-06-02', '10:00 AM', 0),
(2, '2026-06-02', '04:00 PM', 0),
(3, '2026-06-03', '06:00 PM', 0),
(4, '2026-06-04', '07:00 AM', 0),
(5, '2026-06-05', '05:00 PM', 0),
(6, '2026-06-06', '12:00 PM', 0);

INSERT INTO memberships (name, price, period, features, highlight) VALUES
('Starter Plan', 49.00, 'month', 'Access to premium equipment; 2 coaching sessions / week; Basic nutrition guide; Community workouts', 'Ideal for kickstarting accountability'),
('Pro Plan', 89.00, 'month', 'Unlimited training access; Weekly accountability check-ins; Personalized meal plan; Advanced progress tracking', 'Best value for committed members'),
('Elite Transformation Plan', 149.00, 'month', 'Dedicated coach; Daily accountability support; Nutrition, recovery, mindset guidance; Priority booking', 'Premium access for transformation-focused members');

INSERT INTO workout_programs (title, difficulty, goal, schedule, trainer_name, calories_estimate, duration, image_url) VALUES
('Fat Loss Program', 'Intermediate', 'Fat Loss', '4 training days per week', 'Zoe Martinez', '500 kcal/session', '8 weeks', 'https://images.pexels.com/photos/3823039/pexels-photo-3823039.jpeg'),
('Muscle Gain', 'Advanced', 'Muscle Gain', '5 strength sessions weekly', 'Luna Harper', '620 kcal/session', '12 weeks', 'https://images.pexels.com/photos/1552252/pexels-photo-1552252.jpeg'),
('HIIT Training', 'Intermediate', 'HIIT', 'High intensity interval circuits', 'Cole Bennett', '700 kcal/session', '6 weeks', 'https://images.pexels.com/photos/3768915/pexels-photo-3768915.jpeg'),
('Women’s Fitness', 'Beginner', 'Women’s Fitness', 'Balanced strength & mobility', 'Ava Reed', '420 kcal/session', '8 weeks', 'https://images.pexels.com/photos/4761784/pexels-photo-4761784.jpeg'),
('Home Workouts', 'Beginner', 'Home Workouts', 'Minimal equipment required', 'Mia Thompson', '350 kcal/session', '4 weeks', 'https://images.pexels.com/photos/414029/pexels-photo-414029.jpeg'),
('Athletic Conditioning', 'Advanced', 'Athletic Conditioning', 'Speed, power, recovery sessions', 'Joel Carter', '580 kcal/session', '10 weeks', 'https://images.pexels.com/photos/7031929/pexels-photo-7031929.jpeg');

INSERT INTO testimonials (client_name, story, before_image, after_image, video_url, rating) VALUES
('Samuel N.', 'SASSY GYM gave me structure, energy, and a coach who held me accountable. I lost 14kg and gained a powerful mindset.', 'https://images.pexels.com/photos/1552249/pexels-photo-1552249.jpeg', 'https://images.pexels.com/photos/4758212/pexels-photo-4758212.jpeg', '', 4.9),
('Grace K.', 'My training plan was premium, my coach stayed on me, and the community drove me to complete my first competition.', 'https://images.pexels.com/photos/3757374/pexels-photo-3757374.jpeg', 'https://images.pexels.com/photos/1552105/pexels-photo-1552105.jpeg', '', 5.0),
('Leah W.', 'The accountability system made every session count. I dropped body fat, improved my endurance, and found a team I trust.', 'https://images.pexels.com/photos/1954524/pexels-photo-1954524.jpeg', 'https://images.pexels.com/photos/2261485/pexels-photo-2261485.jpeg', '', 4.8);

INSERT INTO users (full_name, email, password_hash, membership_type, registered_at) VALUES
('Sample Member', 'member@sassyfitness.com', '$2y$10$uNyhKD1KJ1Wz8u9Ll7V6NOtAlB1A9q4gUKyW8N50XWcnh6N76HqTS', 'Pro Plan', NOW());
