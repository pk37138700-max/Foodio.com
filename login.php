    <?php
    include "db.php";
    session_start();

    if(isset($_POST['mobile'])){

        $mobile = $con->real_escape_string($_POST['mobile']);

        $sql = "SELECT * FROM users WHERE mobile='$mobile'";
        $result = $con->query($sql);

        if($result->num_rows > 0){

            $_SESSION['mobile'] = $mobile;

            
            echo "<script>
                    alert('login Successfully');
                    window.location.href = '../index.php';
                </script>";
            exit();

        } else {

            echo "<script>
                    alert('Mobile number not registered!');
                    window.location.href='login.html';
                </script>";
            exit();
        }

    } else {
        header("Location: login.html");
        exit();
    }
    ?>
