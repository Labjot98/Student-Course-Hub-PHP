<?php

//Configuring the database
$host = "localhost";
$dbname = "student_course_hub";
$username = "root";
$password = "";

try {
    //Creating a PDO instance
    $db_connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    //Setting error mode to Exception
    $db_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $err) {
    echo "Database connection failed: " . $err->getMessage();
}
