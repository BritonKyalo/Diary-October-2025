<?php
include('../private/databaseconnect.php');
include('../private/functions.php');

$status="";

log_in($connection);


echo <<<__END
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link rel="stylesheet"  href="../private/css/login.css">
</head>
<body>
     <div class="content bg-muted rounded">
            <header>
                 <h3 class="text-center fw-bold my-4">LogIn</h3>
            </header>
            <p class="text-center text-danger mb-2">$status</p>
            <form action="login.php" method="POST">
                <input type="email" name="email" placeholder="email" autocomplete="off" class="rounded py-2 text-center" required>
                <input type="password" name="password" placeholder="password" autocomplete="off" class="rounded py-2 text-center" required min="8">
                <button type="submit" class="text-dark rounded py-1 px-2 fw-bold">Log In</button>
            </form>
            <p class="text-center">Not signed up?<a href="signup.php" class="text-decoration-none">Sign Up</a></p>
       
      </div>   
</body>
</html>
__END;
?>