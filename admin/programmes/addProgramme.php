<?php
include "../../database/db_connection.php";

// Checking if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Getting form data
    $programmeName = $_POST['programmeName'] ?? '';
    $levelId = $_POST['levelId'] ?? '';
    $description = $_POST['description'] ?? '';
    $detailedDescription = $_POST['detailedDescription'] ?? '';
    $image = $_POST['image'] ?? '';
    $programmeLeaderId = $_POST['programmeLeaderId'] ?? null;

    // Validating the user input
    if (empty($programmeName) || empty($levelId) || empty($description)) {
        // Redirecting back with error
        header("Location: manageProgrammes.php?error=missing_fields");
        exit;
    }

    try {
        $sql = "INSERT INTO Programmes (ProgrammeName, LevelID, Description, DetailedDescription, Image, ProgrammeLeaderID) 
                VALUES (:programmeName, :levelId, :description, :detailedDescription, :image, :programmeLeaderId)";

        $stmt = $db_connection->prepare($sql);

        // Binding parameters
        $stmt->bindParam(':programmeName', $programmeName);
        $stmt->bindParam(':levelId', $levelId);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':detailedDescription', $detailedDescription);
        $stmt->bindParam(':image', $image);


        if (empty($programmeLeaderId)) {
            $stmt->bindValue(':programmeLeaderId', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(':programmeLeaderId', $programmeLeaderId);
        }

        $stmt->execute();

        // Redirecting back with success message
        header("Location: manageProgrammes.php?success=add");
        exit;
    } catch (PDOException $e) {
        // Redirecting back with error
        header("Location: manageProgrammes.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Not a POST request, redirect back
    header("Location: manageProgrammes.php");
    exit;
}
