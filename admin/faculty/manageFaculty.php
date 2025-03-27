<?php 
// start the session so we can track user login
session_start();

// include the database connection file so we can interact with the database
include "../../database/db_connection.php";

try {
    // get faculty members along with the programmes and modules they lead
    $sql_query = "SELECT s.StaffID, s.Name, 
                  GROUP_CONCAT(DISTINCT p.ProgrammeName SEPARATOR ', ') as ProgrammeNames,
                  GROUP_CONCAT(DISTINCT m.ModuleName SEPARATOR ', ') as ModuleNames
                  FROM Staff s
                  LEFT JOIN Programmes p ON s.StaffID = p.ProgrammeLeaderID
                  LEFT JOIN Modules m ON s.StaffID = m.ModuleLeaderID
                  GROUP BY s.StaffID, s.Name
                  ORDER BY s.StaffID";

    // prepare and run the query
    $stmt = $db_connection->prepare($sql_query);
    $stmt->execute();

    // fetch the results as an array
    $faculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $err) {
    // store an error message if something goes wrong
    $error_message = "error occurred while fetching details: " . $err->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin dashboard</title>

    <!-- link to external stylesheets for styling -->
    <link rel="stylesheet" href="../../assets/components/header.css">
    <link rel="stylesheet" href="../../assets/css/manageFaculty.css" />
    <link rel="stylesheet" href="../../assets/components/modalStyles.css" />
    <link rel="stylesheet" href="../../assets/components/alertStyles.css" />
    <link rel="stylesheet" href="../../assets/components/footer.css">

    <!-- import google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- import font awesome for icons -->
    <script src="https://kit.fontawesome.com/75dd946e92.js" crossorigin="anonymous"></script>
</head>

<body>
    <!-- include the website header -->
    <?php include "../../includes/header.php"; ?>

    <div class="admin-main-cont">
        <!-- sidebar navigation for the admin -->
        <aside class="side-bar-cont">
            <h1>admin dashboard</h1>
            <ul>
                <li><a href="../index.php">dashboard</a></li>
                <li><a href="../programmes/manageProgrammes.php">programmes</a></li>
                <li><a href="../students/interestedStudents.php">interested students</a></li>
                <li><a href="manageFaculty.php">faculty</a></li>
            </ul>
        </aside>

        <section class="main-cont">
            <div>
                <h1 class="admin-dashboard-header">manage faculty</h1>
            </div>

            <!-- show success messages when an action is completed -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php if ($_GET['success'] == 'update'): ?>
                        faculty member updated successfully!
                    <?php elseif ($_GET['success'] == 'delete'): ?>
                        faculty member deleted successfully!
                    <?php elseif ($_GET['success'] == 'add'): ?>
                        faculty member added successfully!
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- show error messages if something goes wrong -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php if ($_GET['error'] == 'missing_fields'): ?>
                        please fill in all required fields.
                    <?php elseif ($_GET['error'] == 'missing_id'): ?>
                        staff id is required.
                    <?php elseif ($_GET['error'] == 'dependencies'): ?>
                        cannot delete this faculty member because they are linked to programmes or modules.
                    <?php elseif ($_GET['error'] == 'database'): ?>
                        database error: <?php echo htmlspecialchars($_GET['message'] ?? 'unknown error'); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- search bar to find faculty members -->
            <div class="search-outside-cont">
                <input type="search" name="search" id="search" placeholder="search faculty" />
                <button class="search-btn">search</button>
            </div>

            <!-- button to add a new faculty member -->
            <div class="add-faculty-cont">
                <button class="add-faculty-btn">add faculty</button>
            </div>

            <!-- table displaying all faculty members -->
            <div class="faculty-cont">
                <table class="faculty-table">
                    <thead>
                        <tr>
                            <th>staff id</th>
                            <th>name</th>
                            <th>programme leader for</th>
                            <th>module leader for</th>
                            <th>actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($error_message)): ?>
                            <tr>
                                <td colspan="5" class="error-message"><?php echo $error_message; ?></td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($faculty as $fac): ?>
                                <tr data-id="<?php echo htmlspecialchars($fac['StaffID']); ?>">
                                    <td><?php echo htmlspecialchars($fac['StaffID']); ?></td>
                                    <td><?php echo htmlspecialchars($fac['Name']); ?></td>
                                    <td><?php echo htmlspecialchars($fac['ProgrammeNames'] ?? 'none'); ?></td>
                                    <td><?php echo htmlspecialchars($fac['ModuleNames'] ?? 'none'); ?></td>
                                    <td>
                                        <!-- buttons to update or delete faculty members -->
                                        <button class="update-btn">update</button>
                                        <button class="delete-btn">delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- include the website footer -->
    <?php include "../../includes/footer.php"; ?>

    <script>
        // function to filter faculty members based on search input
        document.querySelector('.search-btn').addEventListener('click', function() {
            const searchTerm = document.getElementById('search').value.toLowerCase();
            document.querySelectorAll('.faculty-table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? '' : 'none';
            });
        });

        // auto-hide success/error messages after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => alert.style.display = 'none');
        }, 5000);
    </script>
</body>
</html>
