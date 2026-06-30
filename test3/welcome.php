<?php
echo $_POST['email'];
$method= $_SERVER['REQUEST_METHOD'];
if($method=="POST"){
    echo $_POST['email'];
}else{
    echo"data not receive";
}

?>