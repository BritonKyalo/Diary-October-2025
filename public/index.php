<?php
session_start();

include('../private/databaseconnect.php');
include('../private/functions.php');


   if(!isset($_SESSION['username'])){
     
           //redirection
           header("Location: login.php");
           die();
     }else{
        $userName=$_SESSION['username'];
        $userName=strtoupper($userName[0]).substr($userName,1);
         $email=$_SESSION['email'];


echo <<<__END
     <!DOCTYPE html>
     <html lang="en">
     <head>
         <meta charset="UTF-8">
         <meta http-equiv="X-UA-Compatible" content="IE=edge">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
         <link  rel="stylesheet" href="../private/css/index.css">
         <title>DIARY</title>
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
          <h1 class="text-center fw-bold fs-3 mb-4">My Diary<span id="date" class="fs-6"></span></h1>
          <p class="ms-4">Welcome $userName</p>
__END;
                                                                            

   $query="SELECT * FROM post WHERE email='$email'";
   $result=mysqli_query($connection,$query);

   if($result && mysqli_num_rows($result)>0){
      $rows=mysqli_num_rows($result);

   echo "<section class='display mx-2'>";

       for($i=0;$i<$rows;$i++){

         mysqli_data_seek($result,$i);
         $title=mysqli_fetch_assoc($result)['title'];

         mysqli_data_seek($result,$i);
         $body=mysqli_fetch_assoc($result)['body'];

         mysqli_data_seek($result,$i);
         $image=mysqli_fetch_assoc($result)['image'];

echo    <<<__END
         <button type="button" class="border-0 bg-black">
            <div class="diary-info">
               <div class="image img-fluid">
                  <img src="../images/$image" alt="image">
               </div>
               <div class="diary-text">
                  <div>
                     <h4 class="text-uppercase">$title</h4>
                  </div>
                  
               </div>
            </div>
         </button>
__END;
       }

   echo "</section>";

}else{

echo <<<__END
         <div><p>No posts yet</p></div>
   
__END;

}

}

 echo <<<__END
      <!-- JavaScript Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous">
        </script>
        <script src="../private/script.js">
        </script>
   </div>
</html>
__END;   

