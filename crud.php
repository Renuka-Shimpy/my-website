<?php
include "db.php";

$message = "";
$editMode = false;
$editId = "";
$name = "";
$email = "";
$course = "";

if (isset($_POST["insert"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $course = trim($_POST["course"]);

    if ($name != "" && $email != "" && $course != "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $course);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $message = "Record inserted successfully.";
        $name = "";
        $email = "";
        $course = "";
    } else {
        $message = "Please fill all fields.";
    }
}

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    $message = "Record deleted successfully.";
}

if (isset($_GET["edit"])) {
    $editMode = true;
    $editId = (int)$_GET["edit"];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id=$editId");
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row["name"];
        $email = $row["email"];
        $course = $row["course"];
    }
}

if (isset($_POST["update"])) {
    $editId = (int)$_POST["id"];
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $course = trim($_POST["course"]);

    if ($name != "" && $email != "" && $course != "") {
        $stmt = mysqli_prepare($conn, "UPDATE students SET name=?, email=?, course=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $course, $editId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $message = "Record updated successfully.";
        $editMode = false;
        $editId = "";
        $name = "";
        $email = "";
        $course = "";
    } else {
        $message = "Please fill all fields.";
        $editMode = true;
    }
}

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP MySQL CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid #444; }
        th, td { padding: 8px; text-align: left; }
        input[type="text"], input[type="email"] { width: 300px; padding: 6px; }
        .msg { color: green; font-weight: bold; }
        .actions a { margin-right: 10px; }
    </style>
</head>
<body>
    <h2>Student CRUD Application (PHP-MySQL)</h2>

    <?php if ($message != "") { ?>
        <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$editId); ?>">

        Name:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br><br>

        Email:<br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        Course:<br>
        <input type="text" name="course" value="<?php echo htmlspecialchars($course); ?>" required><br><br>

        <?php if ($editMode) { ?>
            <input type="submit" name="update" value="Update Record">
            <a href="crud.php">Cancel</a>
        <?php } else { ?>
            <input type="submit" name="insert" value="Insert Record">
        <?php } ?>
    </form>

    <h3>Student Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($students)) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td><?php echo htmlspecialchars($row["course"]); ?></td>
                <td class="actions">
                    <a href="crud.php?edit=<?php echo $row["id"]; ?>">Edit</a>
                    <a href="crud.php?delete=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
