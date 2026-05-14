CREATE TABLE skills (
    skill_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    skill_title VARCHAR(100) NOT NULL,
    skill_description TEXT,
    skill_level ENUM('Beginner','Intermediate','Advanced') DEFAULT 'Beginner',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE CASCADE
);
