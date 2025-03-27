<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../../database/db_connection.php";

// Initialize variables
$search = '';
$message = '';
$messageType = '';

// Handle delete action
if (isset($_POST['delete']) && isset($_POST['interestID'])) {
    $interestID = $_POST['interestID'];

    try {
        $deleteStmt = $db_connection->prepare("DELETE FROM InterestedStudents WHERE InterestID = :interestID");
        $deleteStmt->bindParam(':interestID', $interestID);
        $deleteStmt->execute();

        $message = "Record deleted successfully!";
        $messageType = "success";
    } catch (PDOException $e) {
        $message = "Error deleting record: " . $e->getMessage();
        $messageType = "error";
    }
}

// Handle search
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];

    try {
        $searchQuery = "SELECT i.InterestID, i.StudentName, i.Email, i.ProgrammeID, p.ProgrammeName, i.RegisteredAt
            FROM InterestedStudents i
            JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
            WHERE i.StudentName LIKE :search 
            OR i.Email LIKE :search 
            OR p.ProgrammeName LIKE :search
            ORDER BY i.RegisteredAt DESC";

        $stmt = $db_connection->prepare($searchQuery);
        $searchParam = "%{$search}%";
        $stmt->bindParam(':search', $searchParam);
        $stmt->execute();

        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error searching records: " . $e->getMessage();
        $messageType = "error";
        $students = [];
    }
} else {
    // Fetch all students if no search
    try {
        $sql_query = "SELECT i.InterestID, i.StudentName, i.Email, i.ProgrammeID, p.ProgrammeName, i.RegisteredAt
            FROM InterestedStudents i
            JOIN Programmes p ON i.ProgrammeID = p.ProgrammeID
            ORDER BY i.RegisteredAt DESC";

        $stmt = $db_connection->prepare($sql_query);
        $stmt->execute();

        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $err) {
        $message = "Error occurred while fetching details: " . $err->getMessage();
        $messageType = "error";
        $students = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Interested Students</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/components/header.css">
    <link rel="stylesheet" href="../../assets/css/interestedStudents.css" />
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
    <?php include "../../includes/header.php"; ?>

    <div class="admin-main-cont">
        <aside class="side-bar-cont">
            <h1>Admin Dashboard</h1>
            <ul>
                <li><a href="../index.php">Dashboard</a></li>
                <li><a href="../programmes/manageProgrammes.php">Programmes</a></li>
                <li><a href="interestedStudents.php">Interested Students</a></li>
                <li><a href="../faculty/manageFaculty.php">Faculty</a></li>
            </ul>
        </aside>

        <section class="main-cont">
            <div>
                <h1 class="admin-dashboard-header">Manage Interested Students</h1>
            </div>

            <!-- Message display -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- search section  -->
            <div class="search-outside-cont">
                <input type="search" name="search" id="search" placeholder="Search student" value="<?php echo htmlspecialchars($search); ?>" />
                <button class="search-btn" id="searchButton">Search</button>
                <?php if (!empty($search)): ?>
                    <a href="interestedStudents.php" class="reset-btn">Reset</a>
                <?php endif; ?>
            </div>

            <div class="students-cont">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course Name</th>
                            <th>Registered At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px;">No students found</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['StudentName']); ?></td>
                                    <td><?php echo htmlspecialchars($student['Email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['ProgrammeName']); ?></td>
                                    <td><?php echo htmlspecialchars($student['RegisteredAt'] ?? 'N/A'); ?></td>
                                    <td>
                                        <button class="mail-btn" data-id="<?php echo $student['InterestID']; ?>" data-email="<?php echo htmlspecialchars($student['Email']); ?>" data-name="<?php echo htmlspecialchars($student['StudentName']); ?>" data-programme="<?php echo htmlspecialchars($student['ProgrammeName']); ?>" data-programme-id="<?php echo $student['ProgrammeID']; ?>">Mail</button>
                                        <button class="delete-btn" data-id="<?php echo $student['InterestID']; ?>" data-name="<?php echo htmlspecialchars($student['StudentName']); ?>">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Email Modal -->
    <div id="emailModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Send Email to Student</h2>
            <form id="emailForm" action="sendEmail.php" method="POST">
                <input type="hidden" id="studentId" name="studentId">
                <input type="hidden" id="programmeId" name="programmeId">

                <div class="form-group">
                    <label for="recipient">To:</label>
                    <input type="email" id="recipient" name="recipient" readonly>
                </div>

                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="8" required></textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="includeDetails" name="includeDetails" checked>
                        Include Programme Details
                    </label>
                </div>

                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="closeEmailModal()">Cancel</button>
                    <button type="submit" class="send-btn">Send Email</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Confirm Deletion</h2>
            <p>Are you sure you want to delete the record for <span id="deleteStudentName"></span>?</p>
            <form id="deleteForm" action="deleteStudent.php" method="POST">
                <input type="hidden" id="deleteInterestID" name="interestID">
                <input type="hidden" name="delete" value="1">
                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="confirm-delete-btn">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Adding footer -->
    <?php include "../../includes/footer.php"; ?>

    <script>
        // Get the modals
        const emailModal = document.getElementById('emailModal');
        const deleteModal = document.getElementById('deleteModal');

        // Get the <span> elements that close the modals
        const emailSpan = emailModal.querySelector('.close');
        const deleteSpan = deleteModal.querySelector('.close');

        // When the user clicks on <span> (x), close the modal
        emailSpan.onclick = function() {
            emailModal.style.display = "none";
        }

        deleteSpan.onclick = function() {
            deleteModal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == emailModal) {
                emailModal.style.display = "none";
            }
            if (event.target == deleteModal) {
                deleteModal.style.display = "none";
            }
        }

        // Function to close the email modal
        function closeEmailModal() {
            emailModal.style.display = "none";
        }

        // Function to close the delete confirmation modal
        function closeDeleteModal() {
            deleteModal.style.display = "none";
        }

        // Function to open the email modal
        function openEmailModal(id, email, name, programme, programmeId) {
            document.getElementById('studentId').value = id;
            document.getElementById('programmeId').value = programmeId;
            document.getElementById('recipient').value = email;
            document.getElementById('subject').value = `Information about ${programme} programme`;

            // Set default message
            document.getElementById('message').value = `Dear ${name},\n\nThank you for your interest in the ${programme} programme at De Montfort University.\n\nI am writing to provide you with more information about this programme.\n\nIf you have any questions, please don't hesitate to contact us.\n\nBest regards,\nAdmissions Team\nDe Montfort University`;

            emailModal.style.display = "block";
        }

        // Function to open the delete confirmation modal
        function openDeleteModal(id, name) {
            document.getElementById('deleteInterestID').value = id;
            document.getElementById('deleteStudentName').textContent = name;

            deleteModal.style.display = "block";
        }

        // Add event listeners to all mail buttons
        document.querySelectorAll('.mail-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const email = this.getAttribute('data-email');
                const name = this.getAttribute('data-name');
                const programme = this.getAttribute('data-programme');
                const programmeId = this.getAttribute('data-programme-id');

                openEmailModal(id, email, name, programme, programmeId);
            });
        });

        // Add event listeners to all delete buttons
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');

                openDeleteModal(id, name);
            });
        });

        // Search functionality
        document.getElementById('searchButton').addEventListener('click', function() {
            const searchTerm = document.getElementById('search').value;
            if (searchTerm.trim() !== '') {
                window.location.href = 'interestedStudents.php?search=' + encodeURIComponent(searchTerm);
            }
        });

        // Allow search on Enter key
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('searchButton').click();
            }
        });

        // Email form submission
        document.getElementById('emailForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            // Disable submit button to prevent multiple submissions
            const submitBtn = this.querySelector('.send-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            fetch('send_email.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Email sent successfully!');
                        closeEmailModal();
                    } else {
                        alert('Error sending email: ' + data.message);
                    }
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Send Email';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Send Email';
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