<?php
$db=new mysqli("localhost","root","","demo");
if($db->connect_error){
    echo" s/w not open";
}else{
   // echo" s/w is open";
   /* $q="
   create table user(
   id int(11) NOT NULL AUTO_INCREMENT,
   name varchar(50),
   email varchar(60),
   password varchar(60),
   PRIMARY KEY(id)
   )
   "; */
          if($_SERVER['REQUEST_METHOD']=="POST")
          {  
     $name=$_POST['name'];
     $email=$_POST['email'];
     $pass=md5($_POST['password']);

   $q="insert into user(name,email,password)
   values('$name','$email','$pass')
   ";


  if($db->query($q))
    {
        $msg="data inserted";
    }else{
       $msg= "data not inserted";
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 300px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 10px;
    }

    input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      width: 100%;
      padding: 10px;
      margin-top: 15px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Registration Form</h2>

    <form action="stored.php" method="post">
      <label for="name">Name</label>
      <input
        type="text"
        id="name"
        name="name"
        placeholder="Enter your name"
        required
      >

      <label for="email">Email</label>
      <input
        type="email"
        id="email"
        name="email"
        placeholder="Enter your email"
        required
      >

      <label for="password">Password</label>
      <input
        type="password"
        id="password"
        name="password"
        placeholder="Enter your password"
        required
      >

      <button type="submit">Submit</button>
    </form>
    <?php echo $msg ?>
  </div>

</body>
</html>

