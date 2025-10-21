<?php
if (isset($_POST["submit"])) {
    $targetdir = "uploads/";
    $targetfile = $targetdir . basename($_FILES["myfile"]["name"]);
    $fileType = strtolower(pathinfo($targetfile, PATHINFO_EXTENSION));

    $allowedExtensions = array("txt","pdf","doc","docx");
    $maxsize = 3*1024*1204;

    if (in_array($fileType, $allowedExtensions) && $_FILES["myfile"]["size"]<=$maxsize)
    {
        if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $targetfile)) {
            echo "File berhasil diunggah.";
            // echo "<h3>Thumbnail:</h3>";
            // echo "<img src='" . $targetfile . "'>";

        }
        else{
            echo "Gagal menggugah file.";
        }
    }
    else{
        echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan";
    }
}
?>