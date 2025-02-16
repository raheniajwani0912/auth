<?php
require_once('../app/init.inc.php');

if(!isset($_GET['t'])) {
    $status['status'] = "error";
    $status['message'] = "Trying to access unauthorized page!";
    $_SESSION['flash'] = $status;
    redirect('forgot-password.php');
    die();
}

$token = $_GET['t'];
$tokenObj = Token::isValid($queryBuilder, $token);
if(!$tokenObj) {
    $status['status'] = "error";
    $status['message'] = "Token has been expired! Please generate a new one!";
    $_SESSION['flash'] = $status;
    redirect('forgot-password.php');
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth | Reset Password</title>

    <!-- CUSTOM STYLE -->
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/responsive.css">
</head>
<body>
    <div class="container">
        <div class="d-grid grid-cols-2 main-container">
            <!-- VISUAL CONTAINER STARTS -->
            <div class="visual-container bg-primary d-flex flex-column flex-center">
                <img src="images/reset-password.svg" alt="login image" class="img-responsive visual-container__image">
            </div>
            <!-- VISUAL CONTAINER ENDS -->
            <!-- FORM CONTAINER STARTS -->
            <div class="form-container d-flex flex-column">
                <h2 class="form-container__title">Reset Password!</h2>
                <!-- FORM STARTS -->
                <form action="./routes.php" method="POST" class="mt-3">
                    <input type="hidden" name="userId" value="<?=$tokenObj['user_id']?>"/>
                    <input type="hidden" name="token" value="<?=$tokenObj['token']?>"/>
                    <div class="input-container d-flex flex-column">
                        <label for="newpassword" class="input-label">New Password</label>
                        <input type="password" name="newpassword" id="newpassword" class="input-field" placeholder="Enter your new password">
                        <!-- <span class="error-message" id="newPasswordError">inavlid new password</span> -->
                    </div>
                    <div class="input-container d-flex flex-column">
                        <label for="confirmpassword" class="input-label">Confirm Password</label>
                        <input type="password" name="confirmpassword" id="confirmpassword" class="input-field" placeholder="Enter your confirm password">
                        <!-- <span class="error-message" id="newPasswordError">inavlid confirm password</span> -->
                    </div>
                    <button type="submit" name="reset_password" class="btn btn-primary">Reset Password</button>
                </form>
                <!-- FORM ENDS -->
            </div>
            <!-- FORM CONTAINER ENDS -->
        </div>
    </div>
</body>
</html>
