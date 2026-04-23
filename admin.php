<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Welcome Admin Panel";
?>

<form action="hidden_upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload</button>
</form>
