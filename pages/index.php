<?php
include "../database/db_connection.php";

try {
    //Fetching courses from database
    $sql_query = $db_connection->query("SELECT * FROM programmes");
    $courses = $sql_query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $err) {
    die("Error occurred while fetching courses" . $err->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Student Hub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css">
    <link rel="stylesheet" href="../assets/css/style.css" />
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
    <section class="hero-section">
        <div class="hero-section-search-container">
            <form id="searchForm" action="programme.php" method="get">
                <input type="search" name="search" id="search" placeholder="Search Course" />
                <select name="level" id="prog-type" title="prog-type">
                    <option value="all" selected>All levels</option>
                    <option value="undergraduate">Undergraduate</option>
                    <option value="postgraduate">Postgraduate</option>
                </select>
                <button type="submit" class="hero-section-btn">Search</button>
            </form>
        </div>
    </section>

    <!--Tagline Section -->
    <section class="tagline-main-container">
        <div class="tagline-left-container">
            <h1>Discover your passion</h1>
            <p>
                Unleash your potential and embrace new challenges. Every step forward
                brings you closer to success. The journey begins with passion and
                determination!
            </p>
        </div>
        <div class="tagline-right-container">
            <img src="../assets/images/tagline-section.jpg" alt="This is an image" class="tagline-img" />
        </div>
    </section>

    <!-- Featured Programmes -->
    <main class="featured-prog-main-container">
        <h1>Featured Programmes</h1>
        <div class="course-container">
            <?php
            //Displaying just 6 courses from the database in the homepage
            $limit = 6;
            for ($idx = 0; $idx < $limit; $idx++):
            ?>
                <div class="course-item">
                    <img src="<?= htmlspecialchars($courses[$idx]["Image"]) ?>" alt="Course image" />
                    <h3> <?= htmlspecialchars($courses[$idx]["ProgrammeName"]) ?> </h3>
                    <p>
                        <?= htmlspecialchars($courses[$idx]["DetailedDescription"] ?? $courses[$idx]["Description"]) ?>
                    </p>
                    <a href="programmeDetails.php?id=<?= urlencode($courses[$idx]["ProgrammeID"]) ?>">
                        <button>Learn More</button>
                    </a>
                </div>
            <?php endfor; ?>
        </div>
    </main>

    <!-- Why DMU section -->
    <section class="why-dmu-main-cont">
        <h1>Why Choose DMU?</h1>
        <div class="why-dmu-inside-cont">
            <div class="why-dmu-item-cont">
                <img src="https://images.pexels.com/photos/10824707/pexels-photo-10824707.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Global Opportunities" />
                <div class="why-dmu-text">
                    <h2>Global Opportunities</h2>
                </div>
                <p class="hidden-text">
                    DMU Global offers international experiences to enhance learning
                    beyond the classroom.
                </p>
            </div>

            <div class="why-dmu-item-cont">
                <img src="https://images.pexels.com/photos/8101458/pexels-photo-8101458.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Excellent Employability" />
                <div class="why-dmu-text">
                    <h2>Excellent Employability</h2>
                </div>
                <p class="hidden-text">
                    DMU graduates have high employment rates, thanks to industry
                    connections and placement opportunities.
                </p>
            </div>

            <div class="why-dmu-item-cont">
                <img src="https://images.pexels.com/photos/5965520/pexels-photo-5965520.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="State-of-the-Art Facilities" />
                <div class="why-dmu-text">
                    <h2>State-of-the-Art Facilities</h2>
                </div>
                <p class="hidden-text">
                    Modern facilities, including AI labs, Cyber labs, and a tech-rich
                    library, make DMU stand out.
                </p>
            </div>
        </div>
    </section>

    <!-- Adding footer -->
    <?php
    include "../includes/footer.php";
    ?>

</body>

</html>