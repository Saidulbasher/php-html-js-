CREATE DATABASE IF NOT EXISTS bookhub;
USE bookhub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE books 
MODIFY COLUMN description TEXT,
MODIFY COLUMN cover_url VARCHAR(500);

CREATE TABLE IF NOT EXISTS email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    to_email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE contact_messages 
ADD COLUMN is_read TINYINT DEFAULT 0,
ADD COLUMN admin_reply TEXT;

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample contact message (optional)
INSERT INTO contact_messages (name, email, subject, message) VALUES 
('John Smith', 'john@example.com', 'Website Feedback', 'Great website! Love the book collection.');

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    type ENUM('top10', 'online', 'printed') NOT NULL,
    rank INT,
    description TEXT,
    cover_url VARCHAR(500)
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    page_type ENUM('top10', 'online', 'printed'),
    comment TEXT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE


);
-- Make sure the comments table has the proper structure
ALTER TABLE comments 
MODIFY COLUMN book_id INT NULL,
MODIFY COLUMN page_type VARCHAR(50) NOT NULL,
ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;

-- Add some sample comments for testing
INSERT INTO comments (user_id, page_type, comment, rating, created_at) VALUES
(1, 'top10', 'Great book selection!', 5, NOW()),
(1, 'online', 'Love the digital books!', 4, NOW());

CREATE TABLE publishers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    established INT,
    headquarters VARCHAR(100),
    description TEXT
);

-- Insert sample publishers
INSERT INTO publishers (name, established, headquarters, description) VALUES
('Penguin Random House', 2013, 'Sydney', 'One of the largest publishing companies in Australia'),
('HarperCollins', 1989, 'Melbourne', 'Global publishing house with strong Australian presence'),
('Allen & Unwin', 1990, 'Sydney', 'Independent Australian publisher');

-- Insert sample books (updated with descriptions and cover URLs)
INSERT INTO books (title, author, year, category, type, rank, description, cover_url) VALUES
('The Thursday Murder Club', 'Richard Osman', 2020, 'crime', 'top10', 1, 'A mystery novel about a group of retirees investigating murders', 'https://covers.openlibrary.org/b/isbn/9780241988268-M.jpg'),
('Where the Crawdads Sing', 'Delia Owens', 2020, 'fiction', 'top10', 2, 'A coming-of-age murder mystery set in North Carolina', 'https://covers.openlibrary.org/b/isbn/9780735219113-M.jpg'),
('Atomic Habits', 'James Clear', 2021, 'non-fiction', 'top10', 3, 'A guide to building good habits and breaking bad ones', 'https://covers.openlibrary.org/b/isbn/9780735211292-M.jpg'),
('It Ends With Us', 'Colleen Hoover', 2022, 'romance', 'top10', 4, 'A contemporary romance novel about relationships', 'https://covers.openlibrary.org/b/isbn/9781501110368-M.jpg'),
('The Midnight Library', 'Matt Haig', 2021, 'fiction', 'top10', 5, 'A novel about a library between life and death', 'https://covers.openlibrary.org/b/isbn/9781786892706-M.jpg'),
('The Seven Husbands of Evelyn Hugo', 'Taylor Jenkins Reid', 2021, 'fiction', 'top10', 6, 'A novel about an aging Hollywood star', 'https://covers.openlibrary.org/b/isbn/9781501161933-M.jpg'),
('The Silent Patient', 'Alex Michaelides', 2020, 'thriller', 'top10', 7, 'A psychological thriller about a woman who stops speaking', 'https://covers.openlibrary.org/b/isbn/9781250301697-M.jpg'),
('Educated', 'Tara Westover', 2020, 'memoir', 'top10', 8, 'A memoir about growing up in a survivalist family', 'https://covers.openlibrary.org/b/isbn/9780399590504-M.jpg'),
('Normal People', 'Sally Rooney', 2020, 'fiction', 'top10', 9, 'A novel about the complex relationship between two teenagers', 'https://covers.openlibrary.org/b/isbn/9781984822178-M.jpg'),
('The Vanishing Half', 'Brit Bennett', 2021, 'fiction', 'top10', 10, 'A novel about twin sisters and racial identity', 'https://covers.openlibrary.org/b/isbn/9780525536291-M.jpg'),
('Project Hail Mary', 'Andy Weir', 2021, 'sci-fi', 'online', NULL, 'A science fiction novel about a lone astronaut', 'https://covers.openlibrary.org/b/isbn/9780593135204-M.jpg'),
('The Four Winds', 'Kristin Hannah', 2021, 'historical fiction', 'online', NULL, 'A historical novel set during the Great Depression', 'https://covers.openlibrary.org/b/isbn/9781250178602-M.jpg'),
('The Invisible Life of Addie LaRue', 'V.E. Schwab', 2021, 'fantasy', 'online', NULL, 'A fantasy novel about a woman who makes a Faustian bargain', 'https://covers.openlibrary.org/b/isbn/9780765387561-M.jpg'),
('The Guest List', 'Lucy Foley', 2021, 'mystery', 'online', NULL, 'A murder mystery set on a remote island', 'https://covers.openlibrary.org/b/isbn/9780062868930-M.jpg'),
('Such a Fun Age', 'Kiley Reid', 2021, 'fiction', 'online', NULL, 'A novel about race and privilege', 'https://covers.openlibrary.org/b/isbn/9780525541905-M.jpg'),
('A Promised Land', 'Barack Obama', 2020, 'memoir', 'printed', NULL, 'Memoir by the 44th President of the United States', 'https://covers.openlibrary.org/b/isbn/9780241491515-M.jpg'),
('Greenlights', 'Matthew McConaughey', 2020, 'memoir', 'printed', NULL, 'Memoir by the Academy Award-winning actor', 'https://covers.openlibrary.org/b/isbn/9780593139134-M.jpg'),
('The Song of Achilles', 'Madeline Miller', 2021, 'historical fiction', 'printed', NULL, 'A retelling of the Iliad from Patroclus perspective', 'https://covers.openlibrary.org/b/isbn/9780062060624-M.jpg'),
('Circe', 'Madeline Miller', 2020, 'fantasy', 'printed', NULL, 'A mythological fantasy about the witch Circe', 'https://covers.openlibrary.org/b/isbn/9781408890042-M.jpg'),
('Klara and the Sun', 'Kazuo Ishiguro', 2021, 'sci-fi', 'printed', NULL, 'A science fiction novel about an artificial friend', 'https://covers.openlibrary.org/b/isbn/9780571364886-M.jpg');