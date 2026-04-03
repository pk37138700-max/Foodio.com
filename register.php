<?php
include "db.php";

if(isset($_POST['mobile'])){
    $mobile = $con->real_escape_string($_POST['mobile']);


    $check = "SELECT * FROM users WHERE mobile='$mobile'";
    $res = $con->query($check);

    if($res->num_rows > 0){
        echo "<script>
                alert('Already Registered! Try logging in.');
                window.location.href='login.html';
              </script>";
    } else {
        $sql = "INSERT INTO users (mobile) VALUES ('$mobile')";
        if($con->query($sql)){
            echo "<script>
                    alert('Registration Successful!');
                    window.location.href='../index.php';
                  </script>";
        } else {
            echo "Error: " . $con->error;
        }
    }
} else {
    header("Location: login.html");
}

?>
