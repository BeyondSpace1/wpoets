CREATE DATABASE IF NOT EXISTS wpoets_test;
USE wpoets_test;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Seed data
INSERT INTO categories (name) VALUES ('Service One'), ('Service Two'), ('Service Three');

INSERT INTO items (category_id, title, description, image_url, display_order) VALUES 
(1, 'Strategy & Planning', 'Deep dive into market analysis and strategic roadmap development.', 'https://placehold.co/600x600?text=Strategy+1', 1),
(1, 'Execution', 'Turning plans into reality with agile methodology.', 'https://placehold.co/600x600?text=Execution+1', 2),
(2, 'UI/UX Design', 'Crafting user-centric interfaces that engage and convert.', 'https://placehold.co/600x600?text=Design+2', 1),
(2, 'Prototyping', 'Rapid development of interactive prototypes for feedback.', 'https://placehold.co/600x600?text=Prototype+2', 2),
(3, 'Web Development', 'Building scalable and secure web applications.', 'https://placehold.co/600x600?text=Web+3', 1),
(3, 'Maintenance', 'Ongoing support and optimization for peak performance.', 'https://placehold.co/600x600?text=Maintenance+3', 2);
