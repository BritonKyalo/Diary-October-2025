<?php 
echo <<<__END
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="trial.php" method="POST">
        orange<input type="checkbox" name="fruits[]">
        banana<input type="checkbox" name="fruits[]">
        watermelon<input type="checkbox" name="fruits[]">
        apple<input type="checkbox" name="fruits[]">
        <input type="submit" name="submit">
    </form>
</body>
</html>
__END;

if(isset($_POST['submit'])){
    $fruits=$_POST['fruits'];
    echo $fruits[0];
    
    for($i=1;$i<count($fruits);$i++){
           echo $fruits[$i];
    }
}
// class Human{
    
// }
// class Briton extends Human{
//     function name($name){
//         echo "Hello your name is $this->name ";
//     }
//     function name($name){
//         echo "Hello $this->name";
//     }

// }
// $obj=new Briton();
// echo "$obj->name('kobe')";

