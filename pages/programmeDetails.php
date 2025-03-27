<?php
include "../database/db_connection.php";

//Checking if the programmeID is present in the url
if (!isset($_GET["id"]) || empty(($_GET["id"]))) {
    die("ProgrammeID is missing");
}

$prog_ID = $_GET["id"];

try {
    // Preparing the SQL query
    $sql_query = "SELECT Programmes.*, Levels.LevelName 
              FROM Programmes 
              JOIN Levels ON Programmes.LevelID = Levels.LevelID
              WHERE ProgrammeID = :prog_ID";
    $stmt = $db_connection->prepare($sql_query);

    // Binding the parameter
    $stmt->bindParam(':prog_ID', $prog_ID, PDO::PARAM_INT); // bind the parameter

    // Executing the statement
    $stmt->execute();

    // Fetching the result
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error occurred while fetching course details: " . $e->getMessage());
}

// Get modules by year for the programme
try {
    // Preparing the SQL query to get all modules for this programme
    $sql_query = "SELECT pm.Year, m.ModuleID, m.ModuleName, m.Description, s.Name as ModuleLeader
                 FROM ProgrammeModules pm
                 JOIN Modules m ON pm.ModuleID = m.ModuleID
                 LEFT JOIN Staff s ON m.ModuleLeaderID = s.StaffID
                 WHERE pm.ProgrammeID = :prog_ID
                 ORDER BY pm.Year, m.ModuleName";

    $stmt = $db_connection->prepare($sql_query);
    $stmt->bindParam(':prog_ID', $prog_ID, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch all modules and organize them by year
    $all_modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Organize modules by year
    $modules_by_year = [];
    foreach ($all_modules as $module) {
        $year = $module['Year'];
        if (!isset($modules_by_year[$year])) {
            $modules_by_year[$year] = [];
        }
        $modules_by_year[$year][] = $module;
    }
} catch (PDOException $e) {
    die("Error occurred while fetching course modules: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css">
    <link rel="stylesheet" href="../assets/css/programmeDetails.css">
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

    <!-- Hero section -->
    <section class="hero-section-cont">
        <div class="hero-sec-inside-cont">
            <h1> <?= $course["ProgrammeName"] ?> </h1>
            <button id="reg-int-btn" class="register-interest-btn">Register Interest</button>
        </div>
    </section>

    <!-- section -->
    <section class="main-cont">
        <div class="left-cont">
            <div class="course-overview-cont">
                <h1>Course Overview</h1>
                <p> <?= $course["DetailedDescription"] ?></p>
            </div>
            <div class="course-structure-cont">
                <h1>Course Structure</h1>

                <?php if (empty($modules_by_year)): ?>
                    <p>No modules found for this programme.</p>
                <?php else: ?>
                    <?php foreach ($modules_by_year as $year => $modules): ?>
                        <div class="year-main-cont">
                            <h3 class="year-heading">Year <?= $year ?></h3>
                            <div class="year-content-cont">
                                <?php foreach ($modules as $module): ?>
                                    <div class="module-cont">
                                        <h3 class="module-heading"><?= htmlspecialchars($module["ModuleName"]) ?></h3>
                                        <p><?= htmlspecialchars($module["Description"]) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <section class="tagline-main-container">
                <div class="tagline-left-container">
                    <h1>Block Learning</h1>
                    <p>
                        At DMU, block teaching is key—focus on one subject at a time, get faster feedback, enjoy a
                        simpler schedule, and achieve a better study-life balance.
                    </p>
                </div>
                <div class="tagline-right-container">
                    <img src="https://images.pexels.com/photos/7972538/pexels-photo-7972538.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="This is an image" class="tagline-img" />
                </div>
            </section>

            <div class="key-feat-accre-outer-cont">
                <div class="key-features-cont">
                    <h1>Key Features</h1>
                    <div class="key-features-items-cont">
                        <div class="key-features-left-cont">
                            <ul>
                                <li>Industry-standard software and hardware facilities</li>
                                <li>Small group teaching and personal tutoring system</li>
                                <li>Final year individual and group projects with industry partners</li>
                            </ul>
                        </div>
                        <div class="key-features-right-cont">
                            <ul>
                                <li>Opportunity to attend conferences with guest speakers</li>
                                <li>Coverage of fundamental principles with practical applications</li>
                                <li>
                                    <?php
                                    if ($course["LevelName"] == "Undergraduate") {
                                        echo "Optional year in industry between second and final year <br>";
                                    } else {
                                        echo "Opportunities for collaboration on high-impact research projects <br>";
                                    }
                                    ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accreditation-cont">
                    <h1>Accreditation</h1>
                    <p>This course is fully accredited by the British Computer Society (BCS), ensuring it meets high
                        academic and industry standards. Graduating from a BCS-accredited course enhances your
                        employability and global recognition. It also provides a pathway to professional registration
                        with BCS, including titles such as Chartered IT Professional (CITP) or Registered IT Technician
                        (RITTech).</p>
                </div>
            </div>
        </div>
        <div class="right-cont">
            <h1>Key Information</h1>
            <div>
                <h4>Study Mode</h4>
                <p>Full-time or part-time</p>
            </div>
            <div>
                <h4>Duration</h4>
                <p>
                    <?php
                    if ($course["LevelName"] == "Undergraduate") {
                        echo "3 years full-time <br>";
                    } else {
                        echo "1 year full-time <br>";
                    }
                    ?>
                </p>
            </div>
            <div>
                <h4>Starting</h4>
                <p>
                    <?php
                    $year = date("Y");
                    echo date($year) . "<br>";
                    ?>
                </p>
            </div>
            <div>
                <h4>Campus</h4>
                <p>Leicester</p>
            </div>
            <div class="hr-line"></div>
            <h1>Tuition Fees</h1>
            <div>
                <h4>UK Students</h4>
                <p>
                    <?php
                    if ($course["LevelName"] == "Undergraduate") {
                        echo "£9,535* <br>";
                    } else {
                        echo "£9,700* <br>";
                    }
                    ?>
                </p>
            </div>
            <div>
                <h4>International Students</h4>
                <p>
                    <?php
                    if ($course["LevelName"] == "Undergraduate") {
                        echo "£16,750* <br>";
                    } else {
                        echo "£18100* <br>";
                    }
                    ?>
                </p>
            </div>
            <button class="register-now-btn register-interest-btn">Register Now</button>
        </div>
    </section>

    <!-- Register Interest Modal -->
    <div id="register-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Register Interest in <?= htmlspecialchars($course["ProgrammeName"]) ?></h2>

            <div id="interest-response" class="response-message" style="display: none;"></div>

            <form id="interest-form">
                <input type="hidden" name="programmeID" value="<?= htmlspecialchars($prog_ID) ?>">

                <div class="form-group">
                    <label for="studentName">Full Name *</label>
                    <input type="text" id="studentName" name="studentName" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <button type="submit" class="submit-interest-btn">Submit Interest</button>
            </form>
        </div>
    </div>

    <!-- Adding footer -->
    <?php
    include "../includes/footer.php"
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Year accordion functionality
            const yearHeaders = document.querySelectorAll('.year-heading');

            yearHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const parent = this.parentElement;
                    parent.classList.toggle('active');
                });
            });

            // Module accordion functionality
            const moduleHeaders = document.querySelectorAll('.module-heading');

            moduleHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const parent = this.parentElement;
                    parent.classList.toggle('active');
                });
            });

            // Register Interest Modal Functionality
            const modal = document.getElementById('register-modal');
            const registerButtons = document.querySelectorAll('.register-interest-btn');
            const closeModal = document.querySelector('.close-modal');
            const interestForm = document.getElementById('interest-form');
            const responseDiv = document.getElementById('interest-response');

            // Open modal when register buttons are clicked
            registerButtons.forEach(button => {
                button.addEventListener('click', function() {
                    modal.style.display = 'block';
                });
            });

            // Close modal when X is clicked
            closeModal.addEventListener('click', function() {
                modal.style.display = 'none';
                // Reset form and response message when modal is closed
                interestForm.reset();
                responseDiv.style.display = 'none';
            });

            // Close modal when clicking outside of it
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    // Reset form and response message when modal is closed
                    interestForm.reset();
                    responseDiv.style.display = 'none';
                }
            });

            // Handle form submission
            interestForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(interestForm);

                fetch('registerInterest.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        responseDiv.textContent = data.message;
                        responseDiv.className = data.success ? 'response-message success' : 'response-message error';
                        responseDiv.style.display = 'block';

                        if (data.success) {
                            interestForm.reset();
                            // Close modal after successful submission after 3 seconds
                            setTimeout(() => {
                                modal.style.display = 'none';
                                responseDiv.style.display = 'none';
                            }, 3000);
                        }
                    })
                    .catch(error => {
                        responseDiv.textContent = 'An error occurred. Please try again.';
                        responseDiv.className = 'response-message error';
                        responseDiv.style.display = 'block';
                        console.error('Error:', error);
                    });
            });
        });
    </script>
</body>

</html>