CREATE DATABASE IF NOT EXISTS chatbot_db;
USE chatbot_db;

CREATE TABLE IF NOT EXISTS chatbot (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255),
  reply TEXT
);

INSERT INTO chatbot (question, reply) VALUES
('hi', 'Hi! How are you? I am your chatbot.'),
('hello', 'Hello! How can I help you?'),
('how are you', 'I am great! How about you?'),
('your name', 'My name is PHP Chatbot!'),
('bye', 'Bye! See you again!');
