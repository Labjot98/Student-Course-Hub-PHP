<?php
include "../../database/db_connection.php";

// Checking if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Getting form data
    $programmeId = $_POST['programmeId'] ?? '';
    $programmeName = $_POST['programmeName'] ?? '';
    $levelId = $_POST['levelId'] ?? '';
    $description = $_POST['description'] ?? '';
    $detailedDescription = $_POST['detailedDescription'] ?? '';
    $image = $_POST['image'] ?? '';
    $programmeLeaderId = $_POST['programmeLeaderId'] ?? null;

    // Validating the input
    if (empty($programmeId) || empty($programmeName) || empty($levelId) || empty($description)) {
        // Redirecting back with error
        header("Location: manageProgrammes.php?error=missing_fields");
        exit;
    }

    try {
        $sql = "UPDATE Programmes 
                SET ProgrammeName = :programmeName, 
                    LevelID = :levelId, 
                    Description = :description, 
                    DetailedDescription = :detailedDescription,
                    Image = :image,
                    ProgrammeLeaderID = :programmeLeaderId 
                WHERE ProgrammeID = :programmeId";

        $stmt = $db_connection->prepare($sql);

        // Binding parameters
        $stmt->bindParam(':programmeName', $programmeName);
        $stmt->bindParam(':levelId', $levelId);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':detailedDescription', $detailedDescription);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':programmeId', $programmeId);

        // Handling null programme leader
        if (empty($programmeLeaderId)) {
            $stmt->bindValue(':programmeLeaderId', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(':programmeLeaderId', $programmeLeaderId);
        }

        // Execute 
        $stmt->execute();

        // Redirecting back with success message
        header("Location: manageProgrammes.php?success=update");
        exit;
    } catch (PDOException $e) {
        // Redirect back with error
        header("Location: manageProgrammes.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Not a POST request, redirect back
    header("Location: manageProgrammes.php");
    exit;
}
