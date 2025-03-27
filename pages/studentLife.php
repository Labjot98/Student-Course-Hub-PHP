<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Student Hub</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/components/header.css" />
    <link rel="stylesheet" href="../assets/css/studentLife.css" />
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
            <h1>Life at DMU</h1>
            <p>Experience a vibrant campus life where innovation, collaboration, and community come together to inspire your
                academic journey</p>
        </div>
    </section>

    <!-- student testimonial -->
    <section class="student-testimonial-cont">
        <div class="testimonial-img-cont">
            <img src="https://images.pexels.com/photos/1438081/pexels-photo-1438081.jpeg?auto=compress&cs=tinysrgb&w=600"
                alt="Testinomial image">
        </div>
        <div class="testimonial-text-cont">
            <p class="testimonial-text">"Studying at De Montfort University has been an incredible journey. The mix of
                hands-on projects and supportive lecturers has made learning exciting and practical. I've had the chance to join
                hackathons, make great friends, and even mentor first-year students. University life isn't just about
                classes—it's about growth, experiences, and finding your path. I wouldn't trade it for anything!"</p>
            <div class="empty-cont"></div>
            <p class="testimonial-name">- Nathan Ellis</p>
            <p class="testimonial-course">- Computer Science Student</p>
        </div>
    </section>

    <!-- Leicester city section  -->
    <section class="leicester-main-cont">
        <h1>Leicester City</h1>
        <div class="leicester-inside-cont">
            <div class="lei-item-cont">
                <img src="https://images.pexels.com/photos/1684187/pexels-photo-1684187.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Cultural diversity">
                <div class="lei-item-text">
                    <h2>
                        Cultural Diversity
                    </h2>
                </div>
                <p class="hidden-text">
                    Leicester is one of the UK's most multicultural cities, with a variety of restaurants, festivals, and cultural
                    events representing communities from around the world.
                </p>
            </div>

            <div class="lei-item-cont">
                <img
                    src="https://images.pexels.com/photos/18887159/pexels-photo-18887159/free-photo-of-railing-and-table-and-pillow.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Affordable living">
                <div class="lei-item-text">
                    <h2>
                        Affordable Living
                    </h2>
                </div>
                <p class="hidden-text">
                    Compared to other UK cities, Leicester offers a lower cost of living, from budget-friendly accommodation to
                    student discounts on food, travel, and entertainment.
                </p>
            </div>

            <div class="lei-item-cont">
                <img src="https://images.pexels.com/photos/4778421/pexels-photo-4778421.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Vibrant student community">
                <div class="lei-item-text">
                    <h2>
                        Vibrant Student Community
                    </h2>
                </div>
                <p class="hidden-text">
                    With two major universities—De Montfort University and the University of Leicester—Leicester is home to a
                    diverse and lively student population, making it easy to connect and build friendships.
                </p>
            </div>

        </div>
        <div class="leicester-inside-cont">
            <div class="lei-item-cont">
                <img src="https://images.pexels.com/photos/2513611/pexels-photo-2513611.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Lively nightlife">
                <div class="lei-item-text">
                    <h2>
                        Lively Nightlife
                    </h2>
                </div>
                <p class="hidden-text">
                    From student club nights to cozy pubs and live music venues, Leicester offers a vibrant nightlife scene with
                    plenty of entertainment options
                </p>
            </div>

            <div class="lei-item-cont">
                <img src="https://images.pexels.com/photos/3991976/pexels-photo-3991976.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Rich sports culture">
                <div class="lei-item-text">
                    <h2>
                        Rich Sports Culture
                    </h2>
                </div>
                <p class="hidden-text">
                    Home to Leicester City Football Club and Leicester Tigers Rugby Club, the city is perfect for sports lovers.
                    You can also join university sports societies and fitness clubs.
                </p>
            </div>

            <div class="lei-item-cont">
                <img src="https://images.pexels.com/photos/4964994/pexels-photo-4964994.jpeg?auto=compress&cs=tinysrgb&w=600"
                    alt="Thriving job opportunities">
                <div class="lei-item-text">
                    <h2>
                        Thriving Job Opportunities
                    </h2>
                </div>
                <p class="hidden-text">
                    With a growing economy and many part-time job opportunities, Leicester is a great place for students looking
                    to gain work experience alongside their studies.
                </p>
            </div>

        </div>
    </section>

    <!-- Campus map -->
    <section class="campus-map-main-cont">
        <h1 class="campus-map-heading">
            Explore the campus
        </h1>
        <div class="map-cont">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2421.6682048341245!2d-1.1424313227711107!3d52.629839772090115!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4879ddcfc377f7cd%3A0xd91c9efcc41fdd79!2sDe%20Montfort%20University!5e0!3m2!1sen!2suk!4v1741265641455!5m2!1sen!2suk"
                allowfullscreen="true" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <!-- Adding Footer -->
    <?php
    include "../includes/footer.php";
    ?>

</body>

</html>