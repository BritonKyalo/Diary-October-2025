<?php
session_start();

include('../private/databaseconnect.php');
include('../private/functions.php');

if(isset($_SESSION['email'])){

    $email=$_SESSION['email'];
    $status="";
    addPost($connection);

echo <<< __END
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
            <link rel="stylesheet"  href="../private/css/posts.css">
            <title>POST</title>
        </head>
        <body>
            <div class="content rounded">
                <nav class="navbar navbar-expand-lg navbar-fixed py-2">
                    <div class="container-fluid">
                        <a class="navbar-brand text-light" href="#"></a>
                        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"     
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-center align-center" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item list-style-none">
                                    <a class="nav-link fw-bold" aria-current="page" href="index.php">Home</a>
                                </li>
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="posts.php">Posts</a>
                                </li>  
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="logout.php">Logout</a>
                                </li>                     
                            </ul>
                        </div>
                    </div>
                </nav> 
                            <h2 class="text-center fw-bold fs-4 mb-4">Add To Diary</h2>
                            <p class="text-center text-danger">$status</p>
                <div class="post">
                    <form action="posts.php"  method="POST" enctype="multipart/form-data">
                        <input type="text" placeholder="title" name="title" class="display-type rounded" id="title">
                        <textarea name="body" class="display-type rounded" id="text-area" placeholder="All about your day"></textarea>
                        <input type="file" name="image" class="display-type bg-black rounded text-light">
                        <button type="submit" id="post-btn" name="post" class="mt-3 px-5 py-2 fw-bold rounded ">Post</button>
                    </form>
                </div>                
            </div>
            <!-- JavaScript Bundle with Popper -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous">
            </script>
        </body>
        </html>
 __END;

}else{
    header("Location:index.php");
}



