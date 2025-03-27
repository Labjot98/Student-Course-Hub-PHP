<?php
include "../database/db_connection.php";

try {
    // Fetching courses from database with level information
    $sql_query = "SELECT p.*, l.LevelName 
                  FROM Programmes p
                  JOIN Levels l ON p.LevelID = l.LevelID
                  ORDER BY p.ProgrammeName";

    $stmt = $db_connection->prepare($sql_query);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $err) {
    die("Error occurred while fetching courses: " . $err->getMessage());
}

// Get search parameters from URL (if coming from homepage)
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$selectedLevel = isset($_GET['level']) ? $_GET['level'] : 'all';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Student Hub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css" />
    <link rel="stylesheet" href="../assets/css/programme.css" />
    <link rel="stylesheet" href="../assets/components/footer.css" />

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
    <!-- Adding Header -->
    <?php
    include "../includes/header.php";
    ?>

    <!-- Hero section -->
    <section class="hero-section-cont">
        <div class="hero-sec-inside-cont">
            <h1>Find a course</h1>
        </div>
    </section>

    <!-- search section -->
    <div class="search-outside-cont">
        <div class="prog-type-cont">
            <div>
                <input type="radio" name="course-type" id="all" value="all" <?php echo $selectedLevel === 'all' ? 'checked' : ''; ?> />
                <label for="all">All</label>
            </div>
            <div>
                <input type="radio" name="course-type" id="undergraduate" value="undergraduate" <?php echo $selectedLevel === 'undergraduate' ? 'checked' : ''; ?> />
                <label for="undergraduate">Undergraduate</label>
            </div>
            <div>
                <input type="radio" name="course-type" id="postgraduate" value="postgraduate" <?php echo $selectedLevel === 'postgraduate' ? 'checked' : ''; ?> />
                <label for="postgraduate">Postgraduate</label>
            </div>
        </div>
        <div class="search-inside-cont">
            <input type="search" name="search" id="search" placeholder="Search Course" value="<?php echo htmlspecialchars($searchTerm); ?>" />
            <button class="search-btn">Search</button>
        </div>
    </div>

    <!-- main section -->
    <main class="programmes-main-cont">
        <?php if (empty($courses)): ?>
            <div class="no-courses">
                <p>No courses found.</p>
            </div>
        <?php else: ?>
            <?php foreach ($courses as $course):
                $levelClass = strtolower($course["LevelName"]) === "undergraduate" ? "undergraduate" : "postgraduate";
            ?>
                <div class="prog-outside-cont" data-level="<?= htmlspecialchars($levelClass) ?>">
                    <div class="empty-underline-cont"></div>
                    <div class="prog-detail-cont">
                        <h3><?= htmlspecialchars($course["ProgrammeName"]) ?></h3>
                        <p class="level-badge"><?= htmlspecialchars($course["LevelName"]) ?></p>
                        <p>
                            <?= htmlspecialchars($course["Description"]) ?>
                        </p>
                        <a href="programmeDetails.php?id=<?= urlencode($course["ProgrammeID"]) ?>">
                            <button class="view-course-btn">View Course</button>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- No results message (hidden by default) -->
        <div id="no-results" class="no-results" style="display: none;">
            <p>No courses match your search criteria.</p>
        </div>
    </main>

    <!-- Adding Footer -->
    <?php
    include "../includes/footer.php";
    ?>

    <script>
        // Get DOM elements
        const searchInput = document.getElementById('search');
        const searchButton = document.querySelector('.search-btn');
        const radioButtons = document.querySelectorAll('input[name="course-type"]');
        const courseCards = document.querySelectorAll('.prog-outside-cont');
        const noResultsMessage = document.getElementById('no-results');

        // Simple search function
        function searchCourses() {
            const searchText = searchInput.value.toLowerCase();
            let selectedType = 'all';

            // Get selected radio button value
            for (let i = 0; i < radioButtons.length; i++) {
                if (radioButtons[i].checked) {
                    selectedType = radioButtons[i].value;
                    break;
                }
            }

            let foundCourses = false;

            // Loop through all courses
            for (let i = 0; i < courseCards.length; i++) {
                const card = courseCards[i];
                const title = card.querySelector('h3').textContent.toLowerCase();
                const description = card.querySelector('p:not(.level-badge)').textContent.toLowerCase();
                const level = card.getAttribute('data-level');

                // Hide or show based on search and filter
                if ((title.indexOf(searchText) !== -1 || description.indexOf(searchText) !== -1) &&
                    (selectedType === 'all' || level === selectedType)) {
                    card.style.display = 'block';
                    foundCourses = true;
                } else {
                    card.style.display = 'none';
                }
            }

            // Show message if no courses found
            if (foundCourses) {
                noResultsMessage.style.display = 'none';
            } else {
                noResultsMessage.style.display = 'block';
            }
        }

        // Add click event to search button
        searchButton.addEventListener('click', searchCourses);

        // Add change event to radio buttons
        for (let i = 0; i < radioButtons.length; i++) {
            radioButtons[i].addEventListener('change', searchCourses);
        }

        // Run search on page load if there's a search term
        if (searchInput.value !== '') {
            searchCourses();
        }
    </script>
</body>

</html>