
<?php

include "db.php";

// Fetch all student records
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>

    <p class="subtitle">
        Manage student records using PHP and MySQL
    </p>

    <a href="add.php" class="btn">+ Add New Student</a>

    <h2>Student Records</h2>

    <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Semester</th>
                <th>Actions</th>
            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['department']); ?>
                        </td>

                        <td><?php echo $row['semester']; ?></td>

                        <td class="actions">

                            <a class="edit"
                               href="edit.php?id=<?php echo $row['id']; ?>">
                               Edit
                            </a>

                            <form action="delete.php" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this student?');">

                                <input type="hidden" name="id"
                                       value="<?php echo $row['id']; ?>">

                                <button type="submit" class="delete">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No student records found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
