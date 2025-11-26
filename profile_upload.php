<?php
$name = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   
    $name = trim($_POST['username']);
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }


    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0) {
        $errors[] = "Profile picture is required.";
    } else {

        $file = $_FILES['photo'];
        $filename = $file['name'];
        $filetype = $file['type'];
        $filesize = $file['size'];
        $tmp_name = $file['tmp_name'];

      
        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

        if (!in_array($filetype, $allowed)) {
            $errors[] = "Invalid file type. Only JPG, PNG, GIF allowed.";
        }

        if ($filesize > 2 * 1024 * 1024) { 
            $errors[] = "File size exceeds 2MB limit.";
        }
    }

  
    if (empty($errors)) {

      
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $destination = "uploads/" . $filename;

     
        if (move_uploaded_file($tmp_name, $destination)) {
            $success = "Profile Picture Uploaded Successfully!";
        } else {
            $errors[] = "Error saving file.";
        }
    }
}
?>

<h2>Profile Picture Upload</h2>

<form method="POST" enctype="multipart/form-data">
    User Name:  
    <input type="text" name="username" value="<?php echo $name; ?>">
    <br><br>

    Select Profile Picture:
    <input type="file" name="photo">
    <br><br>

    <button type="submit">Upload</button>
</form>

<hr>

<?php

if (!empty($errors)) {
    echo "<h3>Upload Errors:</h3>";
    echo "<ul style='color:red;'>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
}


if ($success) {
    echo "<h3 style='color:green;'>$success</h3>";
    echo "<p><b>User Name:</b> $name</p>";
    echo "<h4>File Information:</h4>";
    echo "File Name: $filename <br>";
    echo "File Size: " . round($filesize / 1024 / 1024, 2) . " MB<br>";
    echo "File Type: $filetype <br>";
    echo "Saved Location: $destination <br><br>";
    echo "<img src='$destination' width='200px'>";
}
?>
