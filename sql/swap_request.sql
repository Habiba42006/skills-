CREATE TABLE swap_requests (

    request_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    skill_name VARCHAR(100) NOT NULL,

    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);