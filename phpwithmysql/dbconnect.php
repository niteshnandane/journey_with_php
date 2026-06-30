<?php
$db= new mysqli("localhost","root","");
if($db -> connect_error){
echo "connect fail";
}
else{
   // echo "connect success";

      $sql_query="create database mydb";
  //  $sql_query="drop database mydb"; 

   if($db->query($sql_query)){
    echo"database create  ";
   }else{
    echo" failed";
   }
}
?>