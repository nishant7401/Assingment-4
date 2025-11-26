<?php

$fullname = $username = $email = $age = "";
$errors = [];
$password_strength = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

   
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $username = htmlspecialchars(trim($_POST['username']));
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $age      = trim($_POST['age']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];


   
    if (empty($fullname)) {
        $errors['fullname'] = "Full name is required.";
    } elseif (strlen($fullname) < 3) {
        $errors['fullname'] = "Full name must be at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors['fullname'] = "Full name can contain only letters and spaces.";
    }

  
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors['username'] = "Username must be 5-15 characters, letters, numbers, underscore only.";
    }

  
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    } elseif (strpos($email, " ") !== false) {
        $errors['email'] = "Email must not contain spaces.";
    }

 
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Password must be 8+ chars, 1 uppercase, 1 lowercase, 1 number.";
    }

   
    if ($confirm !== $password) {
        $errors['confirm'] = "Passwords do not match.";
    }

    if (empty($age)) {
        $errors['age'] = "Age is required.";
    } elseif (!is_numeric($age)) {
        $errors['age'] = "Age must be a number.";
    } elseif ($age < 18 || $age > 100) {
        $errors['age'] = "Age must be between 18 and 100.";
    }

  
    if (!empty($password)) {
        if (strlen($password) < 8) {
            $password_strength = "Weak";
        } elseif (preg_match("/(?=.*[A-Z])(?=.*[a-z])(?=.*\d)/", $password)) {
            $password_strength = "Strong";
        } else {
            $password_strength = "Medium";
        }
    }

    
    if (empty($errors)) {
        echo "<h2>Registration Successful!</h2>";
        echo "Full Name: $fullname <br>";
        echo "Username: $username <br>";
        echo "Email: $email <br>";
        echo "Age: $age <br>";
        echo "Password Strength: $password_strength <br>";
        exit; 
    }
}
?>

<h2>Secure Registration Form</h2>

<form method="POST">

Full Name:  
<input type="text" name="fullname" value="<?php echo $fullname; ?>">
<span style="color:red;"><?php echo $errors['fullname'] ?? ""; ?></span>
<br><br>

Username:  
<input type="text" name="username" value="<?php echo $username; ?>">
<span style="color:red;"><?php echo $errors['username'] ?? ""; ?></span>
<br><br>

Email:  
<input type="email" name="email" value="<?php echo $email; ?>">
<span style="color:red;"><?php echo $errors['email'] ?? ""; ?></span>
<br><br>

Password:  
<input type="password" name="password">
<span style="color:red;"><?php echo $errors['password'] ?? ""; ?></span>
<br><br>

Confirm Password:  
<input type="password" name="confirm">
<span style="color:red;"><?php echo $errors['confirm'] ?? ""; ?></span>
<br><br>

Age:  
<input type="number" name="age" value="<?php echo $age; ?>">
<span style="color:red;"><?php echo $errors['age'] ?? ""; ?></span>
<br><br>

<button type="submit">Register</button>

</form>

<?php
if ($password_strength) {
    echo "<p>Password Strength: <b>$password_strength</b></p>";
}
?>
