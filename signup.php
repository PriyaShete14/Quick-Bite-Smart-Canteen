<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $contact_number = $_POST["contact_number"];
    $department = $_POST["department"];

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password, contact_number, department)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $hashed_password,
        $contact_number,
        $department
    );

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>College Sign Up</title>

    <link rel="stylesheet" href="stylek.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <h1>College Sign Up</h1>

            <p class="subtitle">
                Create your account to continue.
            </p>

            <form method="POST" action="signup.php">

                <label for="full_name">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your name"
                    required
                >

                <label for="email">Email ID</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter 6 character password"
                    maxlength="6"
                    minlength="6"
                    required
                >

                <label for="contact_number">Contact Number</label>
                <input
                    type="tel"
                    id="contact_number"
                    name="contact_number"
                    placeholder="Enter your contact number"
                    maxlength="10"
                    minlength="10"
                    pattern="[0-9]{10}"
                    required
                >

                <label for="department">Department</label>

                <select
                    id="department"
                    name="department"
                    required
                >
                    <option value="">Select Department</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Commerce">Commerce</option>
                    <option value="Arts">Arts</option>
                    <option value="Science">Science</option>
                    <option value="Other">Other</option>
                </select>

                <button type="submit" class="signin-btn">
                    Sign Up
                </button>

            </form>

            <?php if ($message != "") { ?>
                <p id="message">
                    <?php echo $message; ?>
                </p>
            <?php } ?>

        </div>

    </div>

</body>
</html>