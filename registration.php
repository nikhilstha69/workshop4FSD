<?php
// Initialize variables
$name = "";
$email = "";
$password = "";
$confirm_password = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Trim user inputs
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // -------------------------------
    // VALIDATION
    // -------------------------------

    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors['password'] = "Password must include at least one special character.";
    }

    if ($confirm_password !== $password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // -------------------------------
    // PROCESS IF NO ERRORS
    // -------------------------------
    if (empty($errors)) {

        $file = "users.json";

        // Create file if not exists
        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        // Read existing data
        $jsonData = file_get_contents($file);
        $users = json_decode($jsonData, true);

        if (!is_array($users)) {
            $users = [];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user data
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add user
        $users[] = $newUser;

        // Write updated data back to file
        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            $success = "Registration successful!";
            $name = $email = $password = $confirm_password = "";
        } else {
            $errors['file'] = "Error saving data. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

    <h2>User Registration</h2>

    <?php if (!empty($success)) : ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="post" action="">

        <!-- NAME -->
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <p class="error"><?php echo $errors['name'] ?? ''; ?></p>

        <!-- EMAIL -->
        <label>Email</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <p class="error"><?php echo $errors['email'] ?? ''; ?></p>

        <!-- PASSWORD -->
        <label>Password</label>
        <input type="password" name="password">
        <p class="error"><?php echo $errors['password'] ?? ''; ?></p>

        <!-- CONFIRM PASSWORD -->
        <label>Confirm Password</label>
        <input type="password" name="confirm_password">
        <p class="error"><?php echo $errors['confirm_password'] ?? ''; ?></p>

        <button type="submit">Register</button>

        <p class="error"><?php echo $errors['file'] ?? ''; ?></p>
    </form>

</div>

</body>
</html>
