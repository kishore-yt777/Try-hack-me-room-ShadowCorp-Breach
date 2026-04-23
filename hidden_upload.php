<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_FILES['file'])){
    $filename = $_FILES['file']['name'];
    $tmpname = $_FILES['file']['tmp_name'];

    if(pathinfo($filename, PATHINFO_EXTENSION) == "php"){
        move_uploaded_file($tmpname, "uploads/" . $filename);
        echo "Uploaded";
    } else {
        echo "Only PHP files allowed";
    }
} else {
    echo "No file received";
}
?>
