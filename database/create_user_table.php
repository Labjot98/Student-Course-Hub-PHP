<?php
include "db_connection.php";

try {
    // Create Users table
    $sql = "CREATE TABLE IF NOT EXISTS Users (
        UserID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(100) NOT NULL,
        Email VARCHAR(100) NOT NULL UNIQUE,
        Password VARCHAR(255) NOT NULL,
        Role ENUM('admin', 'user') DEFAULT 'user',
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $db_connection->exec($sql);

    // Insert a default admin user
    $checkAdmin = "SELECT COUNT(*) FROM Users WHERE Email = 'admin@example.com'";
    $stmt = $db_connection->prepare($checkAdmin);
    $stmt->execute();

    if ($stmt->fetchColumn() == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertAdmin = "INSERT INTO Users (FullName, Email, Password, Role) 
                        VALUES ('Admin User', 'admin@example.com', :password, 'admin')";
        $stmt = $db_connection->prepare($insertAdmin);
        $stmt->bindParam(':password', $adminPassword);
        $stmt->execute();

        echo "Default admin user created.<br>";
    }

    echo "Users table created successfully.";
} catch (PDOException $e) {
    echo "Error creating Users table: " . $e->getMessage();
}
