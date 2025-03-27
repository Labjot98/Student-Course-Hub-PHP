<?php
include "../../database/db_connection.php";

header('Content-Type: application/json');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Programme ID is required']);
    exit;
}

//Getting the programme id
$programmeId = $_GET['id'];

try {
    $query = "SELECT ProgrammeID, ProgrammeName, LevelID, ProgrammeLeaderID, 
                     Description, DetailedDescription, Image 
              FROM Programmes 
              WHERE ProgrammeID = :programmeId";

    $stmt = $db_connection->prepare($query);
    $stmt->bindParam(':programmeId', $programmeId);
    $stmt->execute();

    // fetching the result
    $programme = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($programme) {
        echo json_encode(['success' => true, 'programme' => $programme]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Programme not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
