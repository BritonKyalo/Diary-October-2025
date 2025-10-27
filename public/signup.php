<?php
session_start();
include('../private/databaseconnect.php');
include('../private/functions.php');

$status="";

sign_up($connection);



echo <<<__END
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link rel="stylesheet"  href="../private/css/signup.css">
    <title>Sign Up</title>
</head>
<body>
     <div class="content rounded">
           <header>
                 <h3 class="text-center fw-bold my-4">Sign Up</h3>
           </header>
           <p class="text-danger text-center">$status</p>
           <form action="signup.php" method="POST">
                <input type="text" name="username" placeholder="Username" class="rounded py-2 text-center" required>
                <input type="email" name="email" placeholder="email" class="rounded py-2 text-center" required>
                <input type="password" name="password" placeholder="password" class="rounded py-2 text-center"  required>
                <input type="password" name="cpassword" placeholder="confirm password" class="rounded py-2 text-center"  required>
                <button type="submit" class="text-muted fw-bold rounded py-2">Sign Up</button>
           </form>
    </div>   
</body>
</html>
__END;


?>