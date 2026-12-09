
<?php

include "db.php";

// Get student ID
$id = (int) ($_GET['id'] ?? 0);

// Find student
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    die("Student not found.");
}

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

        $message = "Please enter valid information.";

    } else {

        $update = $conn->prepare(
            "UPDATE students
             SET name = ?,
                 email = ?,
                 department = ?,
                 semester = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "sssii",
            $name,
            $email,
            $department,
            $semester,
            $id
        );

        if ($update->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $message = "Unable to update student.";

        }

        $update->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">

    <h1>Update Student</h1>

    <p class="error">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Student Name</label>

        <input type="text"
               name="name"
               value="<?php echo htmlspecialchars($student['name']); ?>"
               required>

        <label>Email Address</label>

        <input type="email"
               name="email"
               value="<?php echo htmlspecialchars($student['email']); ?>"
               required>

        <label>Department</label>

        <input type="text"
               name="department"
               value="<?php echo htmlspecialchars($student['department']); ?>"
               required>

        <label>Semester</label>

        <input type="number"
               name="semester"
               min="1"
               max="12"
               value="<?php echo $student['semester']; ?>"
               required>

        <button type="submit">Update Student</button>

    </form>

    <a href="index.php" class="back">Back to Home</a>

</div>

</body>
</html>
