<?php
include "db.php";

if (isset($_POST["add_student"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $db->exec("INSERT INTO students (name, email) VALUES ('$name', '$email')");
}

if (isset($_POST["add_course"])) {
    $course = $_POST["course_name"];
    $teacher = $_POST["teacher"];
    $db->exec("INSERT INTO courses (course_name, teacher) VALUES ('$course', '$teacher')");
}

if (isset($_POST["add_registration"])) {
    $student = $_POST["student_name"];
    $course = $_POST["reg_course_name"];
    $db->exec("INSERT INTO registrations (student_name, course_name) VALUES ('$student', '$course')");
}

if (isset($_GET["delete_student"])) {
    $id = $_GET["delete_student"];
    $db->exec("DELETE FROM students WHERE id=$id");
}

if (isset($_GET["delete_course"])) {
    $id = $_GET["delete_course"];
    $db->exec("DELETE FROM courses WHERE id=$id");
}

if (isset($_GET["delete_registration"])) {
    $id = $_GET["delete_registration"];
    $db->exec("DELETE FROM registrations WHERE id=$id");
}

if (isset($_POST["update_student"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $db->exec("UPDATE students SET name='$name', email='$email' WHERE id=$id");
}

if (isset($_POST["update_course"])) {
    $id = $_POST["id"];
    $course = $_POST["course_name"];
    $teacher = $_POST["teacher"];
    $db->exec("UPDATE courses SET course_name='$course', teacher='$teacher' WHERE id=$id");
}

if (isset($_POST["update_registration"])) {
    $id = $_POST["id"];
    $student = $_POST["student_name"];
    $course = $_POST["course_name"];
    $db->exec("UPDATE registrations SET student_name='$student', course_name='$course' WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Registration Database</h1>
<p>This is a simple project for adding, viewing, editing, and deleting registration records.</p>

<h2>Add Student</h2>
<form method="post">
    <input type="text" name="name" placeholder="Student name" required>
    <input type="email" name="email" placeholder="Student email" required>
    <button type="submit" name="add_student">Add Student</button>
</form>

<h2>Add Course</h2>
<form method="post">
    <input type="text" name="course_name" placeholder="Course name" required>
    <input type="text" name="teacher" placeholder="Teacher name" required>
    <button type="submit" name="add_course">Add Course</button>
</form>

<h2>Add Registration</h2>
<form method="post">
    <input type="text" name="student_name" placeholder="Student name" required>
    <input type="text" name="reg_course_name" placeholder="Course name" required>
    <button type="submit" name="add_registration">Add Registration</button>
</form>

<hr>

<h2>Students</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Update</th>
    <th>Delete</th>
</tr>

<?php
$students = $db->query("SELECT * FROM students");
while ($row = $students->fetchArray()) {
    echo "<tr>";
    echo "<form method='post'>";
    echo "<td><input type='hidden' name='id' value='{$row['id']}'>{$row['id']}</td>";
    echo "<td><input type='text' name='name' value='{$row['name']}'></td>";
    echo "<td><input type='text' name='email' value='{$row['email']}'></td>";
    echo "<td><button type='submit' name='update_student'>Update</button></td>";
    echo "<td><a href='?delete_student={$row['id']}'>Delete</a></td>";
    echo "</form>";
    echo "</tr>";
}
?>
</table>

<h2>Courses</h2>
<table>
<tr>
    <th>ID</th>
    <th>Course</th>
    <th>Teacher</th>
    <th>Update</th>
    <th>Delete</th>
</tr>

<?php
$courses = $db->query("SELECT * FROM courses");
while ($row = $courses->fetchArray()) {
    echo "<tr>";
    echo "<form method='post'>";
    echo "<td><input type='hidden' name='id' value='{$row['id']}'>{$row['id']}</td>";
    echo "<td><input type='text' name='course_name' value='{$row['course_name']}'></td>";
    echo "<td><input type='text' name='teacher' value='{$row['teacher']}'></td>";
    echo "<td><button type='submit' name='update_course'>Update</button></td>";
    echo "<td><a href='?delete_course={$row['id']}'>Delete</a></td>";
    echo "</form>";
    echo "</tr>";
}
?>
</table>

<h2>Registrations</h2>
<table>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Course</th>
    <th>Update</th>
    <th>Delete</th>
</tr>

<?php
$regs = $db->query("SELECT * FROM registrations");
while ($row = $regs->fetchArray()) {
    echo "<tr>";
    echo "<form method='post'>";
    echo "<td><input type='hidden' name='id' value='{$row['id']}'>{$row['id']}</td>";
    echo "<td><input type='text' name='student_name' value='{$row['student_name']}'></td>";
    echo "<td><input type='text' name='course_name' value='{$row['course_name']}'></td>";
    echo "<td><button type='submit' name='update_registration'>Update</button></td>";
    echo "<td><a href='?delete_registration={$row['id']}'>Delete</a></td>";
    echo "</form>";
    echo "</tr>";
}
?>
</table>

</body>
</html>