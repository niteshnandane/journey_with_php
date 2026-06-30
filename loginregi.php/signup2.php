
<?php
$db=new mysqli("localhost","root","","demo2");
if($db->connect_error){
    echo"failed";
}else{
    if($_SERVER['REQUEST_METHOD']=="POST")
        {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $pass=md5($_POST['password']);
        
        $check_user=" select email from user where email='$email'";
        $response=$db->query($check_user);
        if($response ->num_rows==1)
            {
              echo "user already exist";
            }else{
                $store="insert into user(name,email,password)
                values('$name','$email','$pass')";
                if($db->query($store))
                    {
                        echo" sign up success";
                    }else{
                        echo"failed";
                    }
            }
        }else{
            echo"user unauthorised";
        }
}
?>