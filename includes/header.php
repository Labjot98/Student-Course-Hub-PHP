<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current script path
$currentPath = $_SERVER['PHP_SELF'];

// Determine if we're in admin area
$inAdmin = (strpos($currentPath, '/admin/') !== false);

// Determine if we're in pages directory
$inPages = (strpos($currentPath, '/pages/') !== false);

// Calculate the root path
if ($inAdmin) {
    // For admin pages, count how many directories deep we are
    $pathParts = explode('/', trim($currentPath, '/'));
    $adminIndex = array_search('admin', $pathParts);
    $depth = count($pathParts) - $adminIndex - 1; // -1 to exclude the filename
    $rootPath = str_repeat('../', $depth);
} elseif ($inPages) {
    // For pages in the pages directory, we just need to go up one level
    $rootPath = '../';
} else {
    // For pages at the root level
    $rootPath = '';
}
?>

<!-- Header -->
<header>
    <a href="<?php echo $rootPath; ?>pages/index.php">
        <div class="header-logo-container">
            <h2>De Montfort</h2>
            <div>
                <h2>University</h2>
            </div>
        </div>
    </a>
    <nav>
        <ul>
            <li><a href="<?php echo $rootPath; ?>pages/index.php">Home</a></li>
            <li><a href="<?php echo $rootPath; ?>pages/programme.php">Programmes</a></li>
            <li>
                <a href="<?php echo $rootPath; ?>pages/studentLife.php">Student Life</a>
            </li>
            <li><a href="<?php echo $rootPath; ?>pages/about.php">About</a></li>
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="<?php echo $rootPath; ?>admin/index.php">Admin Dashboard</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="header-right-container">
        <?php if (isset($_SESSION['user_id'])): ?>
            <button><a href="<?php echo $rootPath; ?>pages/logout.php">Logout</a></button>
        <?php else: ?>
            <button><a href="<?php echo $rootPath; ?>pages/login.php">Login</a></button>
            <button><a href="<?php echo $rootPath; ?>pages/register.php">Sign Up</a></button>
        <?php endif; ?>
    </div>
</header>