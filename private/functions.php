<?php

function sign_up($connection){
global $status;

        if($_SERVER['REQUEST_METHOD']=="POST"){
            $userNname=$_POST['username'];
            $email=$_POST['email'];
            $password=$_POST['password'];
            $cpassword=$_POST['cpassword'];


            $status.=userNameNumeric($userName);
            $status.=checkUserName($connection,$userName);

            $status.=passwordMatch($password,$cpassword);
            $status.=passwordLength($password);
            $status.=checkpasswordValidation($password);

            $status.=checkEmailExists($connection,$email);
            $status.=checkEmailValidity($email);
            


            if(checkStringLength($status)===0){
                $userName=strtoupper($userName[0]).substr($userName,1);

                $query="INSERT INTO users (email,username,password) VALUES ('$email','$userName','$password')";
                mysqli_query($connection,$query);
                    //redirection
                    header("Location:login.php");
            }   
                
        }
}

function log_in($connection){
global $status;

    if($_SERVER['REQUEST_METHOD']=="POST"){

        $email=$_POST['email'];
        $password=$_POST['password'];
    
        $query="SELECT * FROM users WHERE email='$email'";
        $result=mysqli_query($connection,$query);
    
        if($result && mysqli_num_rows($result)> 0){             
           $userData=mysqli_fetch_assoc($result);

            if($userData['password']==$password){
                session_start();
                $_SESSION['username']=$userData['username'];
                $_SESSION['email']=$userData['email'];
                    //redirection
                 header("Location: index.php");
    
            }else{
                $status.="Incorrect password<br>";
            }
    
        }else{
             $status.="This account does not exist<br>";
        }
    
    }
}

function addPost($connection){
    global $status;
    global $email;

    if(isset($_POST['post'])){
        if(empty($_POST['title'])|| empty($_POST['body'])){
            $status.="title and body cannot be blank<br>";            
        }else{

            $title=$_POST['title'];
            $body=$_POST['body'];

            $fileName=$_FILES['image']['name'];
            $fileTempPath=$_FILES['image']['tmp_name'];
            $fileType=$_FILES['image']['type'];
            $fileError=$_FILES['image']['error'];

            $fileExt=explode(".",$fileName);
            $fileActualExt=strtolower(end($fileExt));

            $allowedExt=['jpg','jpeg','png','pdf','gif'];

            if(in_array($fileActualExt,$allowedExt) && $fileError === 0){

                $fileNewName=uniqid(" ",true).".".$fileActualExt;
                $fileDestination='../images/'.$fileNewName;
                move_uploaded_file($fileTempPath,$fileDestination);
                echo $fileTempPath;
                echo $fileDestination;

                $query="INSERT INTO post (email,title,body,image) VALUES('$email','$title','$body',  
                        '$fileNewName')";

                mysqli_query($connection,$query);
                header("Location:index.php");
                
            }else{

                $status.="unsupported file format<br>";
            }
        }
    }
}

function logout(){
            
        session_start();
        session_unset();
        session_destroy();
        header("location: index.php");
        die();
    
}

//utility functions
function userNameNumeric($varName){
    if(is_numeric($varName) || preg_match('/[\'^$%&*(){},@#~?<><|=_+-]/',$varName)){
        return "Use alphabets only for your first name<br>";
    }else{
            return " ";
        }
}
function passwordMatch($varName,$varName2){
    if($varName!==$varName2){
        return "Passwords don't match<br>";
    }else{
            return " ";
        }
}
function passwordLength($varName){
    if(strlen($varName)<8){
        return "Short password<br>";
    }else{
            return " ";
        }
}
function checkpasswordValidation($varName){
    if( !preg_match("/[a-z]/", $varName)||
		!preg_match("/[A-Z]/", $varName)||
		!preg_match("/[0-9]/", $varName)||
        !preg_match("/[!@#$%&^*(){}?]/",$varName)){
		return 'password must contain numbers,symbols,uppercase and lowercase letters<br>';}
	else{
		return '';}
 }
function checkEmailExists($connection,$varName){
    $query="SELECT * FROM users WHERE email='$varName'";
    $result=mysqli_query($connection,$query);

    if($result){
        if(mysqli_num_rows($result)> 0){
            return "This email is already taken<br>";
        }else{
            return " ";
        }
    }
}
function checkUserName($connection,$varName){
    $query="SELECT * FROM users WHERE username='$varName'";
    $result=mysqli_query($connection,$query);

    if($result){
        if(mysqli_num_rows($result)> 0){
            return "This username is already taken<br>";
        }else{
            return " ";
        }
    }
    
}

function checkStringLength($string){
    $stringLength;
    if(preg_match("/[a-zA-Z]/",$string)){
            $stringLength=strlen($string);
            return $stringLength;
     }else{
            $stringLength=0;
            return $stringLength;
     }

}
function checkEmailValidity($email){
    $explodedEmail=explode("@",$email);
    $emailExtension=strtolower(end($explodedEmail));
    $extensionsArray=array("yahoo.com","gmail.com","outlook.com",);
    if(in_array($emailExtension,$extensionsArray)){
        return " ";
    }else{
        return "Email is not valid<br>";
    }
}