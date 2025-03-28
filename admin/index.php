<?php
// Starting the session
session_start();

// Adding the database file 
include "../database/db_connection.php";

try {

    $sql_query = "
        SELECT 
            (SELECT COUNT(*) FROM Programmes) AS total_programmes,
            (SELECT COUNT(*) FROM InterestedStudents) AS total_interested_students,
            (SELECT COUNT(*) FROM Staff) AS total_faculty";

    $stmt = $db_connection->prepare($sql_query);
    $stmt->execute();

    // Fetching the counts
    $counts = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_programmes = $counts['total_programmes'];
    $total_interested_students = $counts['total_interested_students'];
    $total_faculty = $counts['total_faculty'];

} catch (PDOException $err) {
    die("Error occurred while fetching courses" . $err->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css">
    <link rel="stylesheet" href="../assets/css/adminPanel.css" />
    <link rel="stylesheet" href="../assets/components/footer.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/75dd946e92.js" crossorigin="anonymous"></script>
</head>

<body>
    <!-- Adding header -->
    <?php
    include "../includes/header.php";
    ?>

    <div class="admin-main-cont">

        <!-- Sidebar -->
        <aside class="side-bar-cont">
            <h1>Admin Dashboard</h1>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="programmes/manageProgrammes.php">Programmes</a></li>
                <li><a href="students/interestedStudents.php">Interested Students</a></li>
                <li><a href="faculty/manageFaculty.php">Faculty</a></li>
            </ul>
        </aside>
        
        <!-- Main section -->
        <section class="main-cont">
            <div>
                <h1 class="admin-dashboard-header">Admin Dashboard</h1>
            </div>
            <div class="info-cards-outside-cont">
                <div class="info-card-cont">
                    <h3>Total Programmes</h3>
                    <p> <?= htmlspecialchars($total_programmes) ?> </p>
                </div>
                <div class="info-card-cont">
                    <h3>Interested Students</h3>
                    <p> <?= htmlspecialchars($total_interested_students) ?> </p>
                </div>
                <div class="info-card-cont">
                    <h3>Faculty members</h3>
                    <p> <?= htmlspecialchars($total_faculty) ?> </p>
                </div>
            </div>
        </section>
    </div>

    <!-- Adding footer -->
    <?php
    include "../includes/footer.php";
    ?>

</body>

</html>