CREATE DATABASE Final_Project;
USE Final_Project;

CREATE TABLE users (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255),
    `email` VARCHAR(255)
);

CREATE TABLE posts (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(255),
    `content` TEXT,
    `user_id` INT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

CREATE TABLE comments (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `content` TEXT,
    `post_id` INT,
    `user_id` INT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

INSERT INTO users (name, email) VALUES
('hsen', 'hsen@gmail.com'),
('jaafar', 'jaafar@gmail.com'),
('ali', 'ali@gmail.com');

INSERT INTO posts (title, content, user_id) VALUES
('learn php', 'its a back-end language', 1),
('learn html', 'its a front-end language', 1),
('learn js', 'its a front-end language', 1),
('learn css', 'its a front-end language', 1),
('learn sql', 'its a lanuage for datbase', 1),
('learn thunder-client', 'its an app to test api', 1),
('learn js', 'its a front-end language', 1),
('learn css', 'its a front-end language', 1),
('learn sql', 'its a lanuage for datbase', 1),
('learn thunder-client', 'its an app to test api', 1),
('learn laravel', 'its a php framework', 2),
('learn learn .net', 'its a c# framework', 2),
('learn flask', 'its a python framework', 2),
('learn bootstrap', 'library for css', 2),
('learn coding', 'to be a computer engineer', 3),
('learn math', 'to understand everything and to think well', 3);

INSERT INTO comments (content, post_id, user_id) VALUES
('Great explanation about PHP!', 1, 2),
('I love PHP backend.', 1, 3),
('Clear and simple.', 1, 2),
('Very helpful content.', 1, 3),
('Now I understand the basics.', 1, 2),
('Thanks for sharing.', 1, 3),
('PHP is awesome!', 1, 2),
('Keep it up!', 1, 3),
('This post made it easy.', 1, 2),
('Using it in my project now.', 1, 3),
('The best intro to PHP.', 1, 2),
('Well written post.', 1, 3),
('Appreciate the info.', 1, 2),
('It helped a lot.', 1, 3),
('Waiting for the next one.', 1, 2),
('I needed this HTML overview.', 2, 2),
('Nice summary on JavaScript.', 3, 3),
('CSS finally makes sense.', 4, 2),
('Thanks for SQL basics.', 5, 3),
('Thunder Client is new to me.', 6, 2),
('Laravel is powerful!', 11, 1),
('.NET feels complex.', 12, 1),
('Flask is my favorite.', 13, 1),
('Bootstrap saves time.', 14, 1),
('Good tips for beginners.', 15, 2),
('Math is useful every day.', 16, 3);
