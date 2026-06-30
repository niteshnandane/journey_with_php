<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index
    .php" method="post">
email<br>
<input type="email" name="email">
<br>
<input type="submit"> 
</form>
</body>
</html>

<?php
echo $_POST['email'];
$method= $_SERVER['REQUEST_METHOD'];
if($method=="POST"){
    echo $_POST['email'];
}else{
    echo"data not receive";
}

?>