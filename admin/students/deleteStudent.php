<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// include "auth_check.php";
include "../../database/db_connection.php";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get student interest ID
    $interestID = $_POST['interestID'] ?? '';

    // Validate input
    if (empty($interestID)) {
        // Redirect back with error
        header("Location: interestedStudents.php?error=missing_id");
        exit;
    }

    try {
        // Start a transaction
        $db_connection->beginTransaction();

        // Get student details for logging purposes
        $getStudentQuery = "SELECT StudentName, Email, ProgrammeID FROM InterestedStudents WHERE InterestID = :interestID";
        $getStudentStmt = $db_connection->prepare($getStudentQuery);
        $getStudentStmt->bindParam(':interestID', $interestID);
        $getStudentStmt->execute();
        $student = $getStudentStmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            // Student not found
            $db_connection->rollBack();
            header("Location: interestedStudents.php?error=not_found");
            exit;
        }

        // Delete the student record
        $deleteQuery = "DELETE FROM InterestedStudents WHERE InterestID = :interestID";
        $deleteStmt = $db_connection->prepare($deleteQuery);
        $deleteStmt->bindParam(':interestID', $interestID);
        $deleteStmt->execute();

        // Commit the transaction
        $db_connection->commit();

        // Log the deletion (optional)
        $logMessage = "Deleted student record: " . $student['StudentName'] . " (" . $student['Email'] . ")";
        error_log($logMessage);

        // Redirect back with success message
        header("Location: interestedStudents.php?success=delete");
        exit;
    } catch (PDOException $e) {
        // Rollback the transaction in case of error
        $db_connection->rollBack();

        // Redirect back with error
        header("Location: interestedStudents.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Not a POST request, redirect back
    header("Location: interestedStudents.php");
    exit;
}
