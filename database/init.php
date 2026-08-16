<?php


$dbFile = __DIR__ . '/database.sqlite';

// init vzdy vytvori cistou demo databazi
if (file_exists($dbFile)) {
    unlink($dbFile);
}

$db = new PDO('sqlite:' . $dbFile);

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

// SQLite je nema defaultne vzdy zapnute
$db->exec('PRAGMA foreign_keys = ON');

$db->exec("
    CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        role TEXT NOT NULL
    )
");

$db->exec("
    CREATE TABLE classrooms (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        building TEXT NOT NULL
    )
");

$db->exec("
    CREATE TABLE issues (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        classroom_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        description TEXT NOT NULL,
        category TEXT NOT NULL,
        status TEXT NOT NULL DEFAULT 'open',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (classroom_id) REFERENCES classrooms(id)
    )
");

$stmt = $db->prepare("
    INSERT INTO users
    (name, email, password, role)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([
    'Demo Student',
    'student@example.com',
    password_hash('student123', PASSWORD_DEFAULT),
    'user'
]);

$stmt->execute([
    'Admin',
    'admin@example.com',
    password_hash('admin123', PASSWORD_DEFAULT),
    'admin'
]);

$classrooms = [
    ['A101', 'Main building'],
    ['A203', 'Main building'],
    ['B105', 'Science building'],
    ['C301', 'IT building']
];

$stmt = $db->prepare("
    INSERT INTO classrooms
    (name, building)
    VALUES (?, ?)
");

foreach ($classrooms as $classroom) {
    $stmt->execute($classroom);
}

echo "Database created.\n";
