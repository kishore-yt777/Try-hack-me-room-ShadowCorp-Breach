<?php
if(isset($_FILES['file'])){
    if($_FILES['file']['type'] == "image/png"){
        move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $_FILES['file']['name']);
        echo "Uploaded";
    } else {
        echo "Only PNG allowed";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file">
<button>Upload</button>
</form>
