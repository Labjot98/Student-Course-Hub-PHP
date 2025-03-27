<?php
include "../../database/db_connection.php";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $staffId = $_POST['staffId'] ?? '';
    $staffName = $_POST['staffName'] ?? '';

    // Validate input
    if (empty($staffId) || empty($staffName)) {
        // Redirect back with error
        header("Location: manageFaculty.php?error=missing_fields");
        exit;
    }

    try {
        // Prepare SQL statement
        $sql = "UPDATE Staff 
                SET Name = :staffName 
                WHERE StaffID = :staffId";

        $stmt = $db_connection->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':staffName', $staffName);
        $stmt->bindParam(':staffId', $staffId);

        // Execute the statement
        $stmt->execute();

        // Redirect back with success message
        header("Location: manageFaculty.php?success=update");
        exit;
    } catch (PDOException $e) {
        // Redirect back with error
        header("Location: manageFaculty.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Not a POST request, redirect back
    header("Location: manageFaculty.php");
    exit;
}
