<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $targetDir = "uploads/";
    
   
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileType = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
    $fileName = uniqid() . "." . $fileType; // Unique name para dili mag-overlap
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        // I-save tanan sa SESSION
        $_SESSION['cv_data'] = [
            'name'      => htmlspecialchars($_POST['name']),
            'email'     => htmlspecialchars($_POST['email']),
            'phone'     => htmlspecialchars($_POST['phone']),
            'address'   => htmlspecialchars($_POST['address']),
            'education' => htmlspecialchars($_POST['education']),
            'skills'    => htmlspecialchars($_POST['skills']),
            'photo'     => $targetFile
        ];
        
        // E-REDIRECT ngadto sa cv.php
        header("Location: cv.php");
        exit();
    } else {
        echo "Error: Wala na-upload ang picture. Siguroa nga naay 'uploads' folder.";
    }
} else {
    header("Location: index.php");
}
?>