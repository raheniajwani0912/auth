<?php

require_once("../app/init.inc.php");

    if(!Auth::check()){
        redirect('login.php');
        return;
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Dashboard</h1>
    <>Welcome <?= Auth::user()['username']; ?>,</p>
    <p>This is secure page,which you can only access after log in.</p>
    <form action="./routes.php" method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
</body>
</html>