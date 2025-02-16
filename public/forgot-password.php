<?php
require_once('../app/init.inc.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/responsive.css">
</head>
<body>
    <div class="d-flex flex-center forgot-container">
        <div class="forgot-card d-flex flex-center flex-column">
            <img src="/images/Lock.svg" alt="" class="img-responsive">
            <h2 class="form-container__title">Forgot Password ?</h2>
            <p class="text-center forgot-info mt-1">Enter the email address associated with your account, and we'll send you a link to reset your password.</p>
            <?php include_once('../app/resources/_alert.inc.php'); ?>
            <!-- FORM CONTAINER STARTS -->
            <div class="forgot-form">
                <!-- FORM STARTS -->
                <form action="./routes.php" class="mt-1" method="POST">
                    <div class="input-container d-flex flex-column">
                        <label for="email" class="input-label">Email</label>
                        <input type="text" name="email" id="email" class="input-field" placeholder="Enter your email">
                        <!-- <span class="error-message" id="emailError">inavlid email</span> -->
                    </div>
                    <button type="submit" name="forgot_password" class="btn btn-primary">Send Reset Link</button>
                </form>
                <!-- FORM ENDS -->
                <p class="create-account">Never mind <a href="login.php" class="text-primary">Take me back to login</a></p>
            </div>
            <!-- FORM CONTAINER ENDS -->
        </div>
    </div>
</body>
</html>

<?php
performCleanUp();
?>
