<?php
session_start();
include('../private/databaseconnect.php');
include('../private/functions.php');

function managePosts($connection){
if(isset($_POST["delete"])){
    $query="DELETE FROM post WHERE id='$id'";
    msqli_query($connection,$query);
    
    header("Location: index.php");

}

if(isset($_POST['read-more'])){

    $query="SELECT * FROM post  WHERE id='$id'";

            $result=msqli_query($connection,$query);
            $image= mysqli_fetch_assoc($result)['image'];
            $title= mysqli_fetch_assoc($result)['title'];
            $body= $result->fetch_assoc()['body'];


echo <<< __END
             <!DOCTYPE html>
             <html lang="en">
             <head>
                 <meta charset="UTF-8">
                 <meta http-equiv="X-UA-Compatible" content="IE=edge">
                 <meta name="viewport" content="width=device-width, initial-scale=1.0">
                 <title>view posts</title>
                 <link  rel="stylesheet" href="../css/manage.css?v=<?php echo time();?>">
             </head>
             <body>
             <div class="navigation-bar">
             <nav>
                 <ul>
                     <li><a href="index.php"  id="about-link" >HOME</a></li> 
                     <li><a href="admin.php" id="logout-link" >ADMIN</a></li>
                     <li><a href="logout.php"  id="about-link" >LOG OUT</a></li>
                     </ul>
             </nav>
         </div>
         <div class="content">
             <div>$image</div>
             <div class="title">
              $title
             </div>
             <div  class="body">
               $body
             </div>
        </div> 
             </body>
             </html>
             
__END;

    }
}

