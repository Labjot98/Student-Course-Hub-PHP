<?php
include "../../database/db_connection.php";

// Checking if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Getting programme ID
    $programmeId = $_POST['programmeId'] ?? '';

    // Validating input
    if (empty($programmeId)) {
        // Redirecting back with error
        header("Location: manageProgrammes.php?error=missing_id");
        exit;
    }

    try {
        // Starting a transaction
        $db_connection->beginTransaction();

        // checking if there are any dependencies in ProgrammeModules
        $checkModules = "SELECT COUNT(*) FROM ProgrammeModules WHERE ProgrammeID = :programmeId";
        $checkModulesStmt = $db_connection->prepare($checkModules);
        $checkModulesStmt->bindParam(':programmeId', $programmeId);
        $checkModulesStmt->execute();
        $hasModules = $checkModulesStmt->fetchColumn() > 0;

        // Checking if there are any interested students
        $checkStudents = "SELECT COUNT(*) FROM InterestedStudents WHERE ProgrammeID = :programmeId";
        $checkStudentsStmt = $db_connection->prepare($checkStudents);
        $checkStudentsStmt->bindParam(':programmeId', $programmeId);
        $checkStudentsStmt->execute();
        $hasStudents = $checkStudentsStmt->fetchColumn() > 0;

        // deleting the dependencies first
        if ($hasModules) {
            $deleteModules = "DELETE FROM ProgrammeModules WHERE ProgrammeID = :programmeId";
            $deleteModulesStmt = $db_connection->prepare($deleteModules);
            $deleteModulesStmt->bindParam(':programmeId', $programmeId);
            $deleteModulesStmt->execute();
        }

        if ($hasStudents) {
            $deleteStudents = "DELETE FROM InterestedStudents WHERE ProgrammeID = :programmeId";
            $deleteStudentsStmt = $db_connection->prepare($deleteStudents);
            $deleteStudentsStmt->bindParam(':programmeId', $programmeId);
            $deleteStudentsStmt->execute();
        }

        // Now deleting the programme
        $deleteProgramme = "DELETE FROM Programmes WHERE ProgrammeID = :programmeId";
        $deleteProgrammeStmt = $db_connection->prepare($deleteProgramme);
        $deleteProgrammeStmt->bindParam(':programmeId', $programmeId);
        $deleteProgrammeStmt->execute();

        // Committing the transaction
        $db_connection->commit();

        // Redirecting back with success message
        header("Location: manageProgrammes.php?success=delete");
        exit;
    } catch (PDOException $e) {
        // Rollback the transaction in case of error
        $db_connection->rollBack();

        // Redirect back with error
        header("Location: manageProgrammes.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // Not a POST request, redirect back
    header("Location: manageProgrammes.php");
    exit;
}
