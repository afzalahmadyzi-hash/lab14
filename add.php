
<?php

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $semester = (int) $_POST['semester'];

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $department === "" ||
        $semester < 1 ||
        $semester > 12
    ) {
        $message = "Please enter valid student information.";
    } else {

        // Prepared statement
        $stmt = $conn->prepare(
            "INSERT INTO students
            (name, email, department, semester)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssi",
            $name,
            $email,
            $department,
            $semester
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = "Error adding student.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Add New Student</h1>

    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" action="">

        <label>Student Name</label>

        <input type="text"
               name="name"
               placeholder="Enter student name"
               required>

        <label>Email Address</label>

        <input type="email"
               name="email"
               placeholder="Enter email"
               required>

        <label>Department</label>

        <input type="text"
               name="department"
               placeholder="Enter department"
               required>

        <label>Semester</label>

        <input type="number"
               name="semester"
               min="1"
               max="12"
               placeholder="Enter semester"
               required>

        <button type="submit">Save Student</button>

    </form>

    <a href="index.php" class="back">Back to Home</a>

</div>

</body>
</html>
