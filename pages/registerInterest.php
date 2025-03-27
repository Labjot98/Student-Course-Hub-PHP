<?php
session_start();
include "../database/db_connection.php";

$response = ['success' => false, 'message' => ''];

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $programmeID = $_POST['programmeID'] ?? '';
    $studentName = $_POST['studentName'] ?? '';
    $email = $_POST['email'] ?? '';

    // Validate inputs
    if (empty($programmeID) || empty($studentName) || empty($email)) {
        $response['message'] = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } else {
        try {
            // Check if this email has already registered interest in this programme
            $checkStmt = $db_connection->prepare("SELECT COUNT(*) FROM InterestedStudents WHERE Email = :email AND ProgrammeID = :programmeID");
            $checkStmt->bindParam(':email', $email);
            $checkStmt->bindParam(':programmeID', $programmeID);
            $checkStmt->execute();

            if ($checkStmt->fetchColumn() > 0) {
                $response['message'] = 'You have already registered interest in this programme.';
            } else {
                // Insert the new interest registration
                $insertStmt = $db_connection->prepare("INSERT INTO InterestedStudents (ProgrammeID, StudentName, Email) VALUES (:programmeID, :studentName, :email)");
                $insertStmt->bindParam(':programmeID', $programmeID);
                $insertStmt->bindParam(':studentName', $studentName);
                $insertStmt->bindParam(':email', $email);
                $insertStmt->execute();

                $response['success'] = true;
                $response['message'] = 'Thank you for your interest! We will contact you soon.';
            }
        } catch (PDOException $e) {
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
