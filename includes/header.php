<?php
// Start a PHP session if one doesn't exist already
// This is needed to keep track of logged-in users
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current page URL path
$currentPath = $_SERVER['PHP_SELF'];

// Check if we're in the admin section of the website
$inAdmin = (strpos($currentPath, '/admin/') !== false);

// Check if we're in the pages directory
$inPages = (strpos($currentPath, '/pages/') !== false);

// Calculate the correct path to the root directory
// This helps make sure links work correctly from any page
if ($inAdmin) {
    // If we're in admin area, count how many folders deep we are
    $pathParts = explode('/', trim($currentPath, '/'));
    $adminIndex = array_search('admin', $pathParts);
    $depth = count($pathParts) - $adminIndex - 1; // -1 to exclude the filename
    $rootPath = str_repeat('../', $depth);
} elseif ($inPages) {
    // If we're in the pages directory, go up one level
    $rootPath = '../';
} else {
    // If we're at the root level
    $rootPath = '';
}
?>

<!-- Header Section -->
<header>
    <!-- University Logo - This will be hidden on mobile -->
    <a href="<?php echo $rootPath; ?>pages/index.php">
        <div class="header-logo-container">
            <h2>De Montfort</h2>
            <div>
                <h2>University</h2>
            </div>
        </div>
    </a>
    
    <!-- Hamburger Menu Button - Only visible on mobile -->
    <div class="menu-toggle" id="menuToggle">
        <span></span> <!-- These three spans create the hamburger icon -->
        <span></span>
        <span></span>
    </div>
    
    <!-- Navigation Menu -->
    <nav id="mainNav">
        <ul>
            <li><a href="<?php echo $rootPath; ?>pages/index.php">Home</a></li>
            <li><a href="<?php echo $rootPath; ?>pages/programme.php">Programmes</a></li>
            <li><a href="<?php echo $rootPath; ?>pages/studentLife.php">Student Life</a></li>
            <li><a href="<?php echo $rootPath; ?>pages/about.php">About</a></li>
            
            <!-- Show Admin Dashboard link only if user is logged in as admin -->
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="<?php echo $rootPath; ?>admin/index.php">Admin Dashboard</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <!-- Login/Signup Buttons -->
    <div class="header-right-container">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Show Logout button if user is logged in -->
            <button><a href="<?php echo $rootPath; ?>pages/logout.php">Logout</a></button>
        <?php else: ?>
            <!-- Show Login and Sign Up buttons if user is not logged in -->
            <button><a href="<?php echo $rootPath; ?>pages/login.php">Login</a></button>
            <button><a href="<?php echo $rootPath; ?>pages/register.php">Sign Up</a></button>
        <?php endif; ?>
    </div>
</header>

<!-- JavaScript for Mobile Menu Toggle -->
<script>
    // Wait until the page is fully loaded before running this code
    document.addEventListener('DOMContentLoaded', function() {
        // Get references to the menu button and navigation menu
        const menuToggle = document.getElementById('menuToggle');
        const mainNav = document.getElementById('mainNav');
        
        // When the menu button is clicked, toggle the menu open/closed
        menuToggle.addEventListener('click', function() {
            // Add or remove the 'active' class to show/hide the menu
            menuToggle.classList.toggle('active');
            mainNav.classList.toggle('active');
        });
        
        // Close the menu when a navigation link is clicked
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Remove the 'active' class to hide the menu
                menuToggle.classList.remove('active');
                mainNav.classList.remove('active');
            });
        });
        
        // Close the menu when clicking outside of it
        document.addEventListener('click', function(event) {
            // Check if the click was outside the menu and menu button
            const clickedOnMenu = event.target.closest('nav');
            const clickedOnToggle = event.target.closest('.menu-toggle');
            
            if (!clickedOnMenu && !clickedOnToggle && mainNav.classList.contains('active')) {
                // If clicked outside and menu is open, close it
                menuToggle.classList.remove('active');
                mainNav.classList.remove('active');
            }
        });
        
        // Reset the menu when the window is resized to desktop size
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && mainNav.classList.contains('active')) {
                // If screen is larger than mobile size and menu is open, close it
                menuToggle.classList.remove('active');
                mainNav.classList.remove('active');
            }
        });
    });
</script>