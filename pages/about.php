<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Student Hub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css" />
    <link rel="stylesheet" href="../assets/css/about.css" />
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

    <!-- hero section -->
    <section class="hero-main-cont">
        <div class="hero-left-cont">
            <img
                src="https://images.pexels.com/photos/9178812/pexels-photo-9178812.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                alt="About main image" class="hero-top-img">
            <div class="hero-bottom-img-cont">
                <img src="https://images.pexels.com/photos/5965716/pexels-photo-5965716.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="About left image">
                <img src="https://images.pexels.com/photos/7092373/pexels-photo-7092373.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="About right image">
            </div>
        </div>

        <div class="hero-right-cont">
            <h1>Who we are</h1>
            <p>
                At De Montfort University, we are more than just an educational institution! we are a vibrant community committed
                to nurturing talent while fostering innovation and making a meaningful impact on society. Located in the heart of
                Leicester, England, our rich heritage dates back to 1870 with the founding of the Leicester School of Art.
                Today, we continue to honor our motto of  "Excellence and Zeal" by providing outstanding education and embracing a
                passion for learning across a diverse group of people from all over the world.
            </p>
            <button>Read More</button>
        </div>
    </section>

    <!-- mission and values section -->
    <section class="mission-values-outer-cont">
        <section class="mission-values-main-cont">
            <div class="mission-values-left-cont">
                <h2>Mission and values</h2>
                <p>Our mission is to empower students to achieve their potential and contribute positively to the world! We
                    value inclusivity, sustainability, and global engagement while also ensuring that our diverse community thrives in an
                    environment of mutual respect and shared ambition.</p>
                <button>Read More</button>
            </div>
            <div class="mission-values-right-cont">
                <img src="https://images.pexels.com/photos/7973202/pexels-photo-7973202.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Mission and values Image">
            </div>
        </section>
    </section>

    <!-- why choose us section -->
    <section class="why-choose-us-main-cont">
        <div class="why-choose-us-top-cont">
            <h4>BECOME ONE OF US!</h4>
            <h1>Why choose us?</h1>
            <p>DMU stands out for its innovative teaching methods, commitment to diversity and for providing strong industry connections,
                making it a top choice for students seeking a comprehensive and enriching educational experience!</p>
        </div>
        <div class="why-choose-us-bottom-cont">
            <div class="why-choose-us-bottom-text-outside-cont">
                <h1>1</h1>
                <div class="why-choose-us-bottom-text-cont">
                    <h1>Innovative Teaching Excellence</h1>
                    <p>DMU is committed to high quality education, earning a Gold rating in the 2017 TEF and a Silver rating in
                        2023. Our Block Teaching Method allows students to focus on one subject at a time which makes learning more
                        engaging while reducing stress, and improving academic success.</p>
                </div>
            </div>
            <div class="why-choose-us-bottom-text-outside-cont">
                <h1>2</h1>
                <div class="why-choose-us-bottom-text-cont">
                    <h1>Commitment to Diversity and Inclusion</h1>
                    <p>DMU is a leader in promoting equality and diversity within higher education. Our Lead and Inspire
                        initiative, designed to help students from minority backgrounds develop leadership skills, was even shortlisted
                        for the Association of Graduate Careers Advisory Services Award for Excellence in Equality, Diversity, and
                        Inclusivity!</p>
                </div>
            </div>
            <div class="why-choose-us-bottom-text-outside-cont">
                <h1>3</h1>
                <div class="why-choose-us-bottom-text-cont">
                    <h1>Strong Industry Connections and Careers Support</h1>
                    <p>DMU's renowned Careers Team is recognized as one of the best in the country, is dedicated to helping students
                        develop the skills necessary for successful careers. The university provides opportunities to gain industry
                        experience with leading companies such as ASOS, Disney, HSBC, KPMG, the NHS, Microsoft and
                        Rolls-Royce.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Adding Footer -->
    <?php
    include "../includes/footer.php";
    ?>

</body>

</html>