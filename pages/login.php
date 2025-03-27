<?php
session_start();

// to include database connection 
include "../database/db_connection.php";

$error = '';

// processing the login info from submission 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  // validating the inputs 
  if (empty($email) || empty($password)) {
    $error = "Please enter both email and password.";
  } else {
    try {
      // to check if the email already exists
      $stmt = $db_connection->prepare("SELECT UserID, FullName, Email, Password, Role FROM Users WHERE Email = :email");
      $stmt->bindParam(':email', $email);
      $stmt->execute();

      if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // verifying password
        if (password_verify($password, $user['Password'])) {
          // in case the password is correct, create session
          $_SESSION['user_id'] = $user['UserID'];
          $_SESSION['full_name'] = $user['FullName'];
          $_SESSION['email'] = $user['Email'];
          $_SESSION['role'] = $user['Role'];

          // redirecting based on the role
          if ($user['Role'] === 'admin') {
            header("Location: ../admin/index.php");
          } else {
            header("Location: index.php");
          }
          exit;
        } else {
          $error = "Invalid password.";
        }
      } else {
        $error = "Email not found.";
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
  <title>Login</title>
  <!-- CSS -->
  <link rel="stylesheet" href="../assets/css/login.css" />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet" />
</head>

<body>
  <div class="main-container">
    <div class="login-box">
      <div class="left-cont"></div>
      <div class="right-cont">
        <h1>Login</h1>
        <p>Login to your account</p>

        <?php if (!empty($error)): ?>
          <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered']) && $_GET['registered'] == 'success'): ?>
          <div class="success-message">Registration successful! Please login.</div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
          <div class="form-field-cont">
            <label for="email">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="Enter your email"
              required />
          </div>
          <div class="form-field-cont">
            <div class="password-row">
              <label for="password">Password</label>
              <a href="#" class="forgot-link">Forgot password?</a>
            </div>
            <input type="password" id="password" name="password" placeholder="Enter your password" required />
          </div>
          <button type="submit">Login</button>
          <div class="signup-text-cont">
            Don't have an account? <a href="register.php">Sign up</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>