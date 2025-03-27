<?php
session_start();

// in case user is already logged in, redirecting them to the appropriate page
if (isset($_SESSION['user_id'])) {
  if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/adminPanel.php");
  } else {
    header("Location: index.php");
  }
  exit;
}

// to include the database connection
include "../database/db_connection.php";

$error = '';
$fullName = '';
$email = '';

// processing the registration info form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullName = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirm-password'] ?? '';

  // to validate diff inputs
  if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
  } elseif (strlen($password) < 6) {
    $error = "Password must be at least 6 characters long.";
  } else {
    try {
      // to check whether the email already exists
      $stmt = $db_connection->prepare("SELECT COUNT(*) FROM Users WHERE Email = :email");
      $stmt->bindParam(':email', $email);
      $stmt->execute();

      if ($stmt->fetchColumn() > 0) {
        $error = "Email already exists. Please use a different email or login.";
      } else {
        // hashing the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // inserting the new user
        $stmt = $db_connection->prepare("INSERT INTO Users (FullName, Email, Password) VALUES (:fullName, :email, :password)");
        $stmt->bindParam(':fullName', $fullName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->execute();

        // redirecting them to the login page with a success message
        header("Location: login.php?registered=success");
        exit;
      }
    } catch (PDOException $e) {
      $error = "Database error: " . $e->getMessage();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up</title>
  <!-- CSS -->
  <link rel="stylesheet" href="../assets/css/register.css" />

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
  <div class="main-container">
    <div class="signup-box">
      <div class="left-cont"></div>
      <div class="right-cont">
        <h1>Sign Up</h1>
        <p>Create your account</p>

        <?php if (!empty($error)): ?>
          <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
          <div class="form-field-cont">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required value="<?php echo htmlspecialchars($fullName); ?>" />
          </div>
          <div class="form-field-cont">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo htmlspecialchars($email); ?>" />
          </div>
          <div class="form-field-cont">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create a password" required />
            <small>Password must be at least 6 characters long</small>
          </div>
          <div class="form-field-cont">
            <label for="confirm-password">Confirm Password</label>
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required />
          </div>
          <button type="submit">Sign Up</button>
          <div class="login-text-cont">
            Already have an account? <a href="login.php">Login</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>