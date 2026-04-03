<?php
session_start();
include "db.php";

if(isset($_POST['username']) && isset($_POST['password'])) {

    $username = $con->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);  
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $con->query($sql);

    if($result->num_rows == 1){
        $_SESSION['admin'] = $username;

        echo "<script>
                alert('Login Successful');
                window.location.href='addfood.html';
              </script>";
        exit();
    } 
    else {
        echo "<script>
                alert('Invalid username or password');
                window.location.href='adminlogin.html';
              </script>";
        exit();
    }

} else {
    header("Location: adminlogin.html");
    exit();
}
?>
