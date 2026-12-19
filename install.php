<?php require 'config.php';
foreach([
'CREATE TABLE IF NOT EXISTS admins(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) UNIQUE,password VARCHAR(255))',
'CREATE TABLE IF NOT EXISTS projects(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(150),summary VARCHAR(255),content TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)',
'CREATE TABLE IF NOT EXISTS media(id INT AUTO_INCREMENT PRIMARY KEY,project_id INT,type VARCHAR(5),file VARCHAR(100),FOREIGN KEY(project_id) REFERENCES projects(id) ON DELETE CASCADE)',
'CREATE TABLE IF NOT EXISTS plans(id INT AUTO_INCREMENT PRIMARY KEY,project_id INT,name VARCHAR(80),price DECIMAL(10,2),period VARCHAR(20),features TEXT,FOREIGN KEY(project_id) REFERENCES projects(id) ON DELETE CASCADE)',
'CREATE TABLE IF NOT EXISTS settings(k VARCHAR(50) PRIMARY KEY,v TEXT)',
'CREATE TABLE IF NOT EXISTS orders(id INT AUTO_INCREMENT PRIMARY KEY,ref VARCHAR(40) UNIQUE,item VARCHAR(300),amount INT,currency VARCHAR(3),email VARCHAR(190),phone VARCHAR(20),status VARCHAR(10) DEFAULT "pending",created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,paid_at DATETIME NULL)'] as $sql) $db->exec($sql);
if(q('SELECT COUNT(*) FROM admins')->fetchColumn()) exit('Already installed. Delete install.php.');
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(strlen($_POST['password'])<8)$msg='Use at least 8 characters.';
  else{q('INSERT INTO admins(username,password) VALUES(?,?)',[trim($_POST['username']),password_hash($_POST['password'],PASSWORD_DEFAULT)]);
  exit('Done. Delete install.php, then <a href="admin.php">sign in</a>.');}
} ?>
<h2>Create admin account</h2><p><?=e($msg)?></p>
<form method="post"><input name="username" placeholder="Username" required> <input type="password" name="password" placeholder="Password" required> <button>Create</button></form>
