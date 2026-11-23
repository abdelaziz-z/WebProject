<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';

$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
$pdo->exec("DROP TABLE IF EXISTS registrations, messages, contact_messages, events, users");
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

$pdo->exec("CREATE TABLE users (
  user_id VARCHAR(20) PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','organizer','admin') NOT NULL DEFAULT 'student',
  status ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE events (
  event_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  category ENUM('workshop','seminar','competition','social','sports') NOT NULL,
  event_date DATE NOT NULL,
  event_time TIME NOT NULL,
  place VARCHAR(150) NOT NULL,
  seats INT NOT NULL,
  description TEXT NOT NULL,
  organizer_id VARCHAR(20) NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (organizer_id) REFERENCES users(user_id) ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE registrations (
  registration_id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  student_id VARCHAR(20) NOT NULL,
  team_name VARCHAR(100),
  status ENUM('registered','attended','missed','cancelled') NOT NULL DEFAULT 'registered',
  registered_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (event_id, student_id),
  FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE
)");

$pdo->exec("CREATE TABLE messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(20) NOT NULL,
  message_type ENUM('feedback','suggestion','complaint') NOT NULL,
  event_id INT,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  wants_reply TINYINT(1) NOT NULL DEFAULT 1,
  status ENUM('received','under_review','resolved') NOT NULL DEFAULT 'received',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE SET NULL
)");

$pdo->exec("CREATE TABLE contact_messages (
  contact_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject ENUM('question','event','organizer','feedback') NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pw = password_hash('Pass1234', PASSWORD_DEFAULT);

$users = [
 ['A001','Admin User','0100000001','admin@campuspulse.edu','admin'],
 ['O001','Tech Club','0100000002','techclub@campuspulse.edu','organizer'],
 ['O002','Student Activities','0100000003','activities@campuspulse.edu','organizer'],
 ['O003','Sports Committee','0100000004','sports@campuspulse.edu','organizer'],
 ['O004','Photography Society','0100000005','photo@campuspulse.edu','organizer'],
 ['O005','Engineering Society','0100000006','eng@campuspulse.edu','organizer'],
 ['S2026001','Mohamed Abubaker','0111111111','mohamed@campuspulse.edu','student'],
 ['S2026002','Abdelaziz Abubaker','0122222222','abdelaziz@campuspulse.edu','student'],
 ['S2026003','Yousif Osman','0133333333','yousif@campuspulse.edu','student'],
 ['S2026004','Awad Fikri','0144444444','awad@campuspulse.edu','student'],
 ['S2026005','Abdelsalam Ali','0155555555','abdelsalam@campuspulse.edu','student'],
];
$st = $pdo->prepare("INSERT INTO users (user_id, full_name, phone, email, password, role) VALUES (?,?,?,?,?,?)");
foreach ($users as $u) { $st->execute([$u[0],$u[1],$u[2],$u[3],$pw,$u[4]]); }

$events = [
 ['Web Development Workshop','workshop','2026-11-28','10:00','Building B, Lab 204',30,'Build your first responsive website from scratch.','O001','approved'],
 ['Meta Hacker','competition','2026-11-30','09:00','Business Cafeteria',60,'24 hours. Your team. One big idea. Win and get a big prize.','O001','approved'],
 ['Career Day Seminar','seminar','2026-12-05','13:00','Conference Hall',150,'Meet companies and learn how to start your career.','O002','approved'],
 ['Campus Movie Night','social','2026-12-12','19:00','Open Theater',200,'Bring your friends and enjoy a movie under the stars.','O002','approved'],
 ['Photography Basics Workshop','workshop','2026-12-01','11:00','Art Building, Room 12',25,'Learn how to use light and angles to take better photos.','O004','pending'],
 ['Inter-Faculty Football Cup','sports','2026-11-25','16:00','Main Stadium',100,'Each faculty sends one team to fight for the cup.','O003','pending'],
 ['Robotics Showcase','competition','2026-12-10','12:00','Engineering Hall',80,'Teams show the robots they built during the semester.','O005','pending'],
];
$st = $pdo->prepare("INSERT INTO events (title,category,event_date,event_time,place,seats,description,organizer_id,status) VALUES (?,?,?,?,?,?,?,?,?)");
$ids = [];
foreach ($events as $e) { $st->execute($e); $ids[] = $pdo->lastInsertId(); }

$regs = [
 [0,'S2026001',null,'registered'],[0,'S2026002',null,'registered'],
 [1,'S2026001','Team Alpha','registered'],[1,'S2026003','Team Alpha','registered'],
 [1,'S2026004','Code Ninjas','registered'],[2,'S2026002',null,'registered'],
 [2,'S2026005',null,'cancelled'],[3,'S2026003',null,'registered'],[3,'S2026004',null,'registered'],
];
$st = $pdo->prepare("INSERT INTO registrations (event_id,student_id,team_name,status) VALUES (?,?,?,?)");
foreach ($regs as $r) { $st->execute([$ids[$r[0]],$r[1],$r[2],$r[3]]); }

$check = $pdo->query("SELECT password FROM users WHERE user_id='S2026001'")->fetchColumn();
echo "<h2>SETUP DONE</h2>Users: ".$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
echo "<br>Password check S2026001 / Pass1234: ".(password_verify('Pass1234',$check) ? "OK" : "FAILED");