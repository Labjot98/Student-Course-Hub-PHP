<?php
// Starting the session
session_start();

// Adding the database file
include "../../database/db_connection.php";

try {
    // Fetching programmes from database with all required fields
    $sql_query = "SELECT p.ProgrammeID, p.ProgrammeName, l.LevelID, l.LevelName, 
                         p.Description, p.DetailedDescription, p.Image,
                         s.StaffID, s.Name AS ModuleLeader
                  FROM Programmes p
                  JOIN Levels l ON p.LevelID = l.LevelID
                  LEFT JOIN Staff s ON p.ProgrammeLeaderID = s.StaffID";

    $stmt = $db_connection->prepare($sql_query);
    $stmt->execute();
    
    // Fetching the programmes
    $programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $err) {
    die("Error occurred while fetching details: " . $err->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/components/header.css">
    <link rel="stylesheet" href="../../assets/css/manageProgrammes.css" />
    <link rel="stylesheet" href="../../assets/components/modalStyles.css" />
    <link rel="stylesheet" href="../../assets/components/alertStyles.css" />
    <link rel="stylesheet" href="../../assets/components/footer.css">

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
    include "../../includes/header.php";
    ?>

    <div class="admin-main-cont">

        <!-- Sidebar -->
        <aside class="side-bar-cont">
            <h1>Admin Dashboard</h1>
            <ul>
                <li><a href="../index.php">Dashboard</a></li>
                <li><a href="manageProgrammes.php">Programmes</a></li>
                <li><a href="../students/interestedStudents.php">Interested Students</a></li>
                <li><a href="../faculty/manageFaculty.php">Faculty</a></li>
            </ul>
        </aside>

        <section class="main-cont">
            <div>
                <h1 class="admin-dashboard-header">Manage Programmes</h1>
            </div>

            <!-- Displaying success or error messages -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php if ($_GET['success'] == 'update'): ?>
                        Programme updated successfully!
                    <?php elseif ($_GET['success'] == 'delete'): ?>
                        Programme deleted successfully!
                    <?php elseif ($_GET['success'] == 'add'): ?>
                        Programme added successfully!
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php if ($_GET['error'] == 'missing_fields'): ?>
                        Please fill in all required fields.
                    <?php elseif ($_GET['error'] == 'missing_id'): ?>
                        Programme ID is required.
                    <?php elseif ($_GET['error'] == 'dependencies'): ?>
                        Cannot delete this programme because it has modules or interested students associated with it.
                    <?php elseif ($_GET['error'] == 'database'): ?>
                        Database error: <?php echo htmlspecialchars($_GET['message'] ?? 'Unknown error'); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Search section -->
            <div class="search-outside-cont">
                <input type="search" name="search" id="search" placeholder="Search Programme" />
                <button class="search-btn">Search</button>
            </div>
            
            <!-- Add programme -->
            <div class="add-prog-cont">
                <button class="add-prog-btn">Add Programme</button>
            </div>

            <!-- Programme main section -->
            <div class="programmes-cont">
                <table class="programmes-table">
                    <thead>
                        <tr>
                            <th>Programme Name</th>
                            <th>Level</th>
                            <th>Description</th>
                            <th>Programme Leader</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($error_message)): ?>
                            <tr>
                                <td colspan="5" class="error-message"><?php echo $error_message; ?></td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($programmes as $programme): ?>
                                <tr data-id="<?php echo htmlspecialchars($programme['ProgrammeID']); ?>">
                                    <td><?php echo htmlspecialchars($programme['ProgrammeName']); ?></td>
                                    <td><?php echo htmlspecialchars($programme['LevelName']); ?></td>
                                    <td><?php echo htmlspecialchars($programme['Description']); ?></td>
                                    <td><?php echo htmlspecialchars($programme['ModuleLeader'] ?? 'N/A'); ?></td>
                                    <td>
                                        <button class="update-btn">Update</button>
                                        <button class="delete-btn">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Adding footer -->
    <?php
    include "../../includes/footer.php";
    ?>

    <!-- Update Modal -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Update Programme</h2>
            <form id="updateForm" method="post" action="updateProgramme.php">
                <input type="hidden" id="programmeId" name="programmeId">

                <div class="form-group">
                    <label for="programmeName">Programme Name</label>
                    <input type="text" id="programmeName" name="programmeName" required>
                </div>

                <div class="form-group">
                    <label for="levelId">Level</label>
                    <select id="levelId" name="levelId" required>
                        <?php
                        // Fetching all levels from the database
                        try {
                            $levelQuery = "SELECT LevelID, LevelName FROM Levels";
                            $levelStmt = $db_connection->prepare($levelQuery);
                            $levelStmt->execute();
                            $levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($levels as $level) {
                                echo "<option value='" . $level['LevelID'] . "'>" . htmlspecialchars($level['LevelName']) . "</option>";
                            }
                        } catch (PDOException $err) {
                            echo "<option value=''>Error loading levels</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="detailedDescription">Detailed Description</label>
                    <textarea id="detailedDescription" name="detailedDescription"></textarea>
                </div>

                <div class="form-group">
                    <label for="programmeLeaderId">Programme Leader</label>
                    <select id="programmeLeaderId" name="programmeLeaderId">
                        <option value="">-- Select Programme Leader --</option>
                        <?php
                        // Fetching all staff from the database
                        try {
                            $staffQuery = "SELECT StaffID, Name FROM Staff";
                            $staffStmt = $db_connection->prepare($staffQuery);
                            $staffStmt->execute();
                            $staffMembers = $staffStmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($staffMembers as $staff) {
                                echo "<option value='" . $staff['StaffID'] . "'>" . htmlspecialchars($staff['Name']) . "</option>";
                            }
                        } catch (PDOException $err) {
                            echo "<option value=''>Error loading staff</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Image URL</label>
                    <input type="text" id="image" name="image">
                </div>

                <div class="form-actions">
                    <button type="submit" class="update-submit-btn">Update Programme</button>
                    <button type="button" class="cancel-btn" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Confirm Deletion</h2>
            <p>Are you sure you want to delete this programme? This action cannot be undone.</p>
            <p class="warning">Warning: This will also delete all associated modules and student interest records.</p>
            <form id="deleteForm" method="post" action="deleteProgramme.php">
                <input type="hidden" id="deleteProgrammeId" name="programmeId">
                <div class="form-actions">
                    <button type="submit" class="confirm-delete-btn">Delete</button>
                    <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Programme Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Add New Programme</h2>
            <form id="addForm" method="post" action="addProgramme.php">
                <div class="form-group">
                    <label for="add_programmeName">Programme Name</label>
                    <input type="text" id="add_programmeName" name="programmeName" required>
                </div>

                <div class="form-group">
                    <label for="add_levelId">Level</label>
                    <select id="add_levelId" name="levelId" required>
                        <option value="">-- Select Level --</option>
                        <?php
                        // Fetching all levels from the database
                        try {
                            $levelQuery = "SELECT LevelID, LevelName FROM Levels";
                            $levelStmt = $db_connection->prepare($levelQuery);
                            $levelStmt->execute();
                            $levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($levels as $level) {
                                echo "<option value='" . $level['LevelID'] . "'>" . htmlspecialchars($level['LevelName']) . "</option>";
                            }
                        } catch (PDOException $err) {
                            echo "<option value=''>Error loading levels</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="add_description">Description</label>
                    <textarea id="add_description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="add_detailedDescription">Detailed Description</label>
                    <textarea id="add_detailedDescription" name="detailedDescription"></textarea>
                </div>

                <div class="form-group">
                    <label for="add_programmeLeaderId">Programme Leader</label>
                    <select id="add_programmeLeaderId" name="programmeLeaderId">
                        <option value="">-- Select Programme Leader --</option>
                        <?php
                        // Fetching all staff from the database
                        try {
                            $staffQuery = "SELECT StaffID, Name FROM Staff";
                            $staffStmt = $db_connection->prepare($staffQuery);
                            $staffStmt->execute();
                            $staffMembers = $staffStmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($staffMembers as $staff) {
                                echo "<option value='" . $staff['StaffID'] . "'>" . htmlspecialchars($staff['Name']) . "</option>";
                            }
                        } catch (PDOException $err) {
                            echo "<option value=''>Error loading staff</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="add_image">Image URL</label>
                    <input type="text" id="add_image" name="image">
                </div>

                <div class="form-actions">
                    <button type="submit" class="update-submit-btn">Add Programme</button>
                    <button type="button" class="cancel-btn" onclick="closeAddModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Getting the modals
        const updateModal = document.getElementById('updateModal');
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        const addModal = document.getElementById('addModal');

        // Getting the <span> elements that close the modals
        const updateSpan = updateModal.querySelector('.close');
        const deleteSpan = deleteConfirmModal.querySelector('.close');
        const addSpan = addModal.querySelector('.close');

        updateSpan.onclick = function() {
            updateModal.style.display = "none";
        }

        deleteSpan.onclick = function() {
            deleteConfirmModal.style.display = "none";
        }

        addSpan.onclick = function() {
            addModal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == updateModal) {
                updateModal.style.display = "none";
            }
            if (event.target == deleteConfirmModal) {
                deleteConfirmModal.style.display = "none";
            }
            if (event.target == addModal) {
                addModal.style.display = "none";
            }
        }

        // Function to close the update modal
        function closeModal() {
            updateModal.style.display = "none";
        }

        // Function to close the delete confirmation modal
        function closeDeleteModal() {
            deleteConfirmModal.style.display = "none";
        }

        // Function to close the add modal
        function closeAddModal() {
            addModal.style.display = "none";
        }

        // Function to open the update modal and populate it with programme data
        function openUpdateModal(programmeId, programmeName, levelId, description, detailedDescription, image, programmeLeaderId) {
            // Set the values in the form
            document.getElementById('programmeId').value = programmeId;
            document.getElementById('programmeName').value = programmeName;
            document.getElementById('levelId').value = levelId;
            document.getElementById('description').value = description;
            document.getElementById('detailedDescription').value = detailedDescription || '';
            document.getElementById('image').value = image || '';
            document.getElementById('programmeLeaderId').value = programmeLeaderId || '';

            // Displaying the modal
            updateModal.style.display = "block";
        }

        // Function to open the delete confirmation modal
        function openDeleteModal(programmeId) {
            document.getElementById('deleteProgrammeId').value = programmeId;
            deleteConfirmModal.style.display = "block";
        }

        // Addding event listeners to all update buttons
        document.querySelectorAll('.update-btn').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const programmeId = row.dataset.id;

                // Fetching the full programme details
                fetch(`getProgrammeDetails.php?id=${programmeId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const programme = data.programme;
                            openUpdateModal(
                                programme.ProgrammeID,
                                programme.ProgrammeName,
                                programme.LevelID,
                                programme.Description,
                                programme.DetailedDescription,
                                programme.Image,
                                programme.ProgrammeLeaderID
                            );
                        } else {
                            alert('Error fetching programme details: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // Fallback to using the data from the table row if AJAX fails
                        const programmeName = row.cells[0].textContent;
                        const levelName = row.cells[1].textContent;
                        const description = row.cells[2].textContent;
                        const programmeLeader = row.cells[3].textContent;

                        // Finding the level ID based on the level name
                        const levelSelect = document.getElementById('levelId');
                        let levelId = '';
                        for (let i = 0; i < levelSelect.options.length; i++) {
                            if (levelSelect.options[i].textContent === levelName) {
                                levelId = levelSelect.options[i].value;
                                break;
                            }
                        }

                        // Finding the programme leader ID based on the leader name
                        const leaderSelect = document.getElementById('programmeLeaderId');
                        let programmeLeaderId = '';
                        if (programmeLeader !== 'N/A') {
                            for (let i = 0; i < leaderSelect.options.length; i++) {
                                if (leaderSelect.options[i].textContent === programmeLeader) {
                                    programmeLeaderId = leaderSelect.options[i].value;
                                    break;
                                }
                            }
                        }

                        openUpdateModal(programmeId, programmeName, levelId, description, '', '', programmeLeaderId);
                    });
            });
        });

        // Adding event listeners to all delete buttons
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const row = this.closest('tr');
                const programmeId = row.dataset.id;
                openDeleteModal(programmeId);
            });
        });

        // Addding event listener to the add programme button
        document.querySelector('.add-prog-btn').addEventListener('click', function() {
            // Clearing the form fields
            document.getElementById('add_programmeName').value = '';
            document.getElementById('add_levelId').value = '';
            document.getElementById('add_description').value = '';
            document.getElementById('add_detailedDescription').value = '';
            document.getElementById('add_programmeLeaderId').value = '';
            document.getElementById('add_image').value = '';

            // Displaying the modal
            addModal.style.display = "block";
        });

        // Search functionality
        document.querySelector('.search-btn').addEventListener('click', function() {
            const searchTerm = document.getElementById('search').value.toLowerCase();
            const rows = document.querySelectorAll('.programmes-table tbody tr');

            rows.forEach(row => {
                const programmeName = row.cells[0].textContent.toLowerCase();
                const level = row.cells[1].textContent.toLowerCase();
                const description = row.cells[2].textContent.toLowerCase();
                const leader = row.cells[3].textContent.toLowerCase();

                if (programmeName.includes(searchTerm) ||
                    level.includes(searchTerm) ||
                    description.includes(searchTerm) ||
                    leader.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>

</html>