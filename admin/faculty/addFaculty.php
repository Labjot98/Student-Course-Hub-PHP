<?php
include "../../database/db_connection.php";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the staff data from the form
    $staffId = $_POST['staffId'] ?? '';
    $staffName = $_POST['staffName'] ?? '';

    // If the data is missing, redirect with an error
    if (empty($staffId) || empty($staffName)) {
        header("Location: manageFaculty.php?error=missing_fields");
        exit;
    }

    try {
        // SQL query to insert data
        $sql = "INSERT INTO Staff (StaffID, Name) VALUES (:staffId, :staffName)";

        $stmt = $db_connection->prepare($sql);

        // Bind the data to the query
        $stmt->bindParam(':staffId', $staffId);
        $stmt->bindParam(':staffName', $staffName);

        // Execute the query
        $stmt->execute();

        // Redirect with success message
        header("Location: manageFaculty.php?success=add");
        exit;
    } catch (PDOException $e) {
        // Redirect with error message
        header("Location: manageFaculty.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // If not a POST request, go back to the previous page
    header("Location: manageFaculty.php");
    exit;
}