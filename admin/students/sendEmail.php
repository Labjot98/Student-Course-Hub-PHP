<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize response array
$response = [
    'success' => false,
    'message' => ''
];

// Check if required fields are provided
if (
    !isset($_POST['recipient']) || empty($_POST['recipient']) ||
    !isset($_POST['subject']) || empty($_POST['subject']) ||
    !isset($_POST['message']) || empty($_POST['message'])
) {

    $response['message'] = 'Please fill in all required fields';
    echo json_encode($response);
    exit;
}

// Get form data
$recipient = filter_var($_POST['recipient'], FILTER_SANITIZE_EMAIL);
$subject = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
$message = $_POST['message'];
$includeDetails = isset($_POST['includeDetails']) && $_POST['includeDetails'] === 'on';
$programmeId = isset($_POST['programmeId']) ? $_POST['programmeId'] : null;

// Validate email address
if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Invalid email address';
    echo json_encode($response);
    exit;
}

// If including programme details, fetch them from the database
if ($includeDetails && $programmeId) {
    try {
        include "../../database/db_connection.php";

        // Get programme details
        $programmeQuery = "SELECT p.ProgrammeName, p.Description, l.LevelName, s.Name as ProgrammeLeader
                          FROM Programmes p
                          JOIN Levels l ON p.LevelID = l.LevelID
                          JOIN Staff s ON p.ProgrammeLeaderID = s.StaffID
                          WHERE p.ProgrammeID = :programmeId";

        $programmeStmt = $db_connection->prepare($programmeQuery);
        $programmeStmt->bindParam(':programmeId', $programmeId);
        $programmeStmt->execute();

        $programme = $programmeStmt->fetch(PDO::FETCH_ASSOC);

        // Get modules for this programme
        $modulesQuery = "SELECT m.ModuleName, m.Description, s.Name as ModuleLeader
                        FROM ProgrammeModules pm
                        JOIN Modules m ON pm.ModuleID = m.ModuleID
                        JOIN Staff s ON m.ModuleLeaderID = s.StaffID
                        WHERE pm.ProgrammeID = :programmeId
                        ORDER BY pm.Year, m.ModuleName";

        $modulesStmt = $db_connection->prepare($modulesQuery);
        $modulesStmt->bindParam(':programmeId', $programmeId);
        $modulesStmt->execute();

        $modules = $modulesStmt->fetchAll(PDO::FETCH_ASSOC);

        // Add programme details to the message
        if ($programme) {
            $programmeDetails = "\n\n--- PROGRAMME DETAILS ---\n\n";
            $programmeDetails .= "Programme: " . $programme['ProgrammeName'] . "\n";
            $programmeDetails .= "Level: " . $programme['LevelName'] . "\n";
            $programmeDetails .= "Programme Leader: " . $programme['Name'] . "\n";
            $programmeDetails .= "Description: " . $programme['Description'] . "\n\n";

            // Add modules information
            if (!empty($modules)) {
                $programmeDetails .= "--- MODULES ---\n\n";

                foreach ($modules as $module) {
                    $programmeDetails .= "Module: " . $module['ModuleName'] . "\n";
                    $programmeDetails .= "Module Leader: " . $module['Name'] . "\n";
                    $programmeDetails .= "Description: " . $module['Description'] . "\n\n";
                }
            }

            // Append programme details to the message
            $message .= $programmeDetails;
        }
    } catch (PDOException $e) {
        // Continue even if fetching details fails
        error_log("Failed to fetch programme details: " . $e->getMessage());
    }
}

// Create a simple email log in the database
try {
    include "../../database/db_connection.php";

    // Create EmailLog table if it doesn't exist
    $createTableQuery = "CREATE TABLE IF NOT EXISTS EmailLog (
        EmailLogID INT AUTO_INCREMENT PRIMARY KEY,
        RecipientEmail VARCHAR(255) NOT NULL,
        Subject VARCHAR(255) NOT NULL,
        SentBy INT,
        SentAt DATETIME NOT NULL,
        Status VARCHAR(50) DEFAULT 'Pending'
    )";

    $db_connection->exec($createTableQuery);

    // Log the email
    $logQuery = "INSERT INTO EmailLog (RecipientEmail, Subject, SentBy, SentAt) 
                VALUES (:recipient, :subject, :sentBy, NOW())";

    $logStmt = $db_connection->prepare($logQuery);
    $logStmt->bindParam(':recipient', $recipient);
    $logStmt->bindParam(':subject', $subject);
    $sentBy = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
    $logStmt->bindParam(':sentBy', $sentBy);
    $logStmt->execute();

    $emailLogId = $db_connection->lastInsertId();
} catch (PDOException $e) {
    // Continue even if logging fails
    error_log("Failed to log email: " . $e->getMessage());
}

// Prepare email headers
$headers = "From: De Montfort University <dmuDummyEmail@dmu.ac.uk>\r\n";
$headers .= "Reply-To: dmuDummyEmail@dmu.ac.uk\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send the email
$mail_sent = mail($recipient, $subject, $message, $headers);

// Update the email log with the result
if (isset($emailLogId)) {
    try {
        $updateQuery = "UPDATE EmailLog SET Status = :status WHERE EmailLogID = :id";
        $updateStmt = $db_connection->prepare($updateQuery);
        $status = $mail_sent ? 'Sent' : 'Failed';
        $updateStmt->bindParam(':status', $status);
        $updateStmt->bindParam(':id', $emailLogId);
        $updateStmt->execute();
    } catch (PDOException $e) {
        error_log("Failed to update email log: " . $e->getMessage());
    }
}

// Prepare response
if ($mail_sent) {
    $response['success'] = true;
    $response['message'] = 'Email sent successfully';
} else {
    $response['message'] = 'Failed to send email. Please try again later.';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
