<?php
include "../../database/db_connection.php";

// Check if the form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the staff ID from the form
    $staffId = $_POST['staffId'] ?? '';

    // If staff ID is empty, redirect with an error
    if (empty($staffId)) {
        header("Location: manageFaculty.php?error=missing_id");
        exit;
    }

    try {
        // Start a database transaction
        $db_connection->beginTransaction();

        // Check if the staff member is a programme leader
        $checkProgrammes = "SELECT COUNT(*) FROM Programmes WHERE ProgrammeLeaderID = :staffId";
        $checkProgrammesStmt = $db_connection->prepare($checkProgrammes);
        $checkProgrammesStmt->bindParam(':staffId', $staffId);
        $checkProgrammesStmt->execute();
        $isProgrammeLeader = $checkProgrammesStmt->fetchColumn() > 0;

        // Check if the staff member is a module leader
        $checkModules = "SELECT COUNT(*) FROM Modules WHERE ModuleLeaderID = :staffId";
        $checkModulesStmt = $db_connection->prepare($checkModules);
        $checkModulesStmt->bindParam(':staffId', $staffId);
        $checkModulesStmt->execute();
        $isModuleLeader = $checkModulesStmt->fetchColumn() > 0;

        // If the staff member is a programme leader, set references to NULL
        if ($isProgrammeLeader) {
            $updateProgrammes = "UPDATE Programmes SET ProgrammeLeaderID = NULL WHERE ProgrammeLeaderID = :staffId";
            $updateProgrammesStmt = $db_connection->prepare($updateProgrammes);
            $updateProgrammesStmt->bindParam(':staffId', $staffId);
            $updateProgrammesStmt->execute();
        }

        // If the staff member is a module leader, set references to NULL
        if ($isModuleLeader) {
            $updateModules = "UPDATE Modules SET ModuleLeaderID = NULL WHERE ModuleLeaderID = :staffId";
            $updateModulesStmt = $db_connection->prepare($updateModules);
            $updateModulesStmt->bindParam(':staffId', $staffId);
            $updateModulesStmt->execute();
        }

        // Delete the staff member from the Staff table
        $deleteStaff = "DELETE FROM Staff WHERE StaffID = :staffId";
        $deleteStaffStmt = $db_connection->prepare($deleteStaff);
        $deleteStaffStmt->bindParam(':staffId', $staffId);
        $deleteStaffStmt->execute();

        // Commit the transaction if everything is okay
        $db_connection->commit();

        // Redirect to manageFaculty with a success message
        header("Location: manageFaculty.php?success=delete");
        exit;
    } catch (PDOException $e) {
        // If there is an error, rollback the transaction
        $db_connection->rollBack();

        // Redirect to manageFaculty with error message
        header("Location: manageFaculty.php?error=database&message=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    // If not a POST request, redirect back to the page
    header("Location: manageFaculty.php");
    exit;
}
