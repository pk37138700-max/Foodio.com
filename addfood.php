<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $food_name = $_POST['name'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $description = $_POST['description'];

   
    $imageName = $_FILES['image']['name'];
    $tempPath = $_FILES['image']['tmp_name'];

    
    $folder = "uploads/" . $imageName;

    
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }


    move_uploaded_file($tempPath, $folder);


    $save_path = "uploads/" . $imageName;


    $sql = "INSERT INTO food_items (food_name, price, discount_price, description, image)
            VALUES ('$food_name', '$price', '$discount', '$description', '$save_path')";

    if(mysqli_query($con, $sql)){
        echo "<script>alert('Food Added Successfully'); window.location.href='./addfood.html';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
