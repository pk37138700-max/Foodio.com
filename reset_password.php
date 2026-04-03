<?php
include "db.php";

if(isset($_POST['username'])){

    $username = $_POST['username'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    if($newpassword != $confirmpassword){
        echo "<script>
                alert('Password not matching');
                window.location.href='forgot_password.html';
              </script>";
        exit();
    }

    $hash = md5($newpassword);

    $check = "SELECT * FROM admin WHERE username='$username'";
    $res = $con->query($check);

    if($res->num_rows > 0){
        $update = "UPDATE admin SET password='$hash' WHERE username='$username'";
        $con->query($update);

        echo "<script>
                alert('Password Reset Successful');
                window.location.href='adminlogin.html';
              </script>";
    } else {
        echo "<script>
                alert('Username not found');
                window.location.href='forgot_password.html';
              </script>";
    }

} else {
    header("Location: forgot_password.html");
}
?>
