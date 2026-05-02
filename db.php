<?php
// db.php — MySQL database setup

function getDB() {
    static $db = null;
    if ($db) return $db;

    $host = 'localhost';
    $dbName = 'library';
    $user = 'root';
    $pass = '';

    // Create database if it doesn't exist
    $createDb = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $createDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $createDb->exec("CREATE DATABASE IF NOT EXISTS `$dbName`
        CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $db = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // Create tables
    $db->exec("CREATE TABLE IF NOT EXISTS books (
        id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
        book_id VARCHAR(50) UNIQUE NOT NULL,
        title VARCHAR(255) NOT NULL,
        author VARCHAR(255) NOT NULL,
        isbn VARCHAR(50) NOT NULL,
        status VARCHAR(32) DEFAULT 'available'
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS students (
        id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
        student_id VARCHAR(50) UNIQUE NOT NULL,
        name VARCHAR(255) NOT NULL,
        class VARCHAR(100)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS borrows (
        id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
        book_id VARCHAR(50) NOT NULL,
        student_id VARCHAR(50) NOT NULL,
        borrow_date DATE NOT NULL,
        due_date DATE NOT NULL,
        return_date DATE,
        status VARCHAR(32) DEFAULT 'active'
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL
    )");

    // Seed data (only if empty)
    $count = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
    if ($count == 0) {
        $books = [
            ['B1021','Maths 101','A. Mensah','978-3-16-148410-0','available'],
            ['B1022','Science Basics','B. Asante','978-0-06-112008-4','available'],
            ['B1023','English Skills','K. Owusu','979-8-88-634567-1','borrowed'],
            ['B1024','History of Ghana','E. Darko','978-1-40-130943-5','available'],
            ['B1025','Biology Plus','F. Agyei','978-0-74-323348-5','borrowed'],
            ['B1026','ICT Fundamentals','G. Boateng','978-0-39-335022-3','available'],
        ];
        $stmt = $db->prepare("INSERT INTO books (book_id,title,author,isbn,status) VALUES (?,?,?,?,?)");
        foreach ($books as $b) $stmt->execute($b);
    }

    $count2 = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
    if ($count2 == 0) {
        $students = [
            ['S001','Kofi Mensah','Form 1A'],
            ['S002','Ama Asante','Form 2B'],
            ['S003','Kwame Darko','Form 3A'],
            ['S004','Abena Boateng','Form 1B'],
        ];
        $stmt = $db->prepare("INSERT INTO students (student_id,name,class) VALUES (?,?,?)");
        foreach ($students as $s) $stmt->execute($s);
    }

    $count3 = $db->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($count3 == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
        $stmt->execute(['admin', $hash]);
    }

    $countB = $db->query("SELECT COUNT(*) FROM borrows")->fetchColumn();
    if ($countB == 0) {
        $stmt = $db->prepare("INSERT INTO borrows (book_id,student_id,borrow_date,due_date,status) VALUES (?,?,?,?,?)");
        $stmt->execute(['B1023','S001',date('Y-m-d', strtotime('-5 days')),date('Y-m-d', strtotime('+9 days')),'active']);
        $stmt->execute(['B1025','S002',date('Y-m-d', strtotime('-3 days')),date('Y-m-d', strtotime('+11 days')),'active']);
    }

    return $db;
}
?>
```