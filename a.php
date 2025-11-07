<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $type = $_POST['type'];           
    $file = $_FILES['gallery'];       
    $folderName = $type;              

    if (!is_dir($folderName)) {
        mkdir($folderName, 0777, true);
    }

    $targetFile = $folderName . "/" . basename($file["name"]);

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        echo "File uploaded successfully to folder: $folderName";
    } else {
        echo "Failed to upload file!";
    }
}
?>

<html>
<body>
    <h2>Upload Page</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        
        Select Type:
        <select name="type" required>
            <option value="">-- Select --</option>
            <option value="csd">csd</option>
            <option value="csc">csc</option>
        </select>
        <br><br>

        Upload File:
        <input type="file" name="gallery" required>
        <br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>