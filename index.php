<?php
require "connect.php";

// Get courses
$stmt = $pdo->query("SELECT * FROM exam_courses");
$courses = $stmt->fetchAll();

// Add student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["studentName"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    $courseID = $_POST["courseID"];

    $stmt = $pdo->prepare("INSERT INTO exam_students (studentName, email, age, courseID) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $age, $courseID]);

    header("Location: index.php");
    exit();
}

// Display students
$stmt = $pdo->query("SELECT exam_students.*, exam_courses.courseName FROM exam_students JOIN exam_courses ON exam_students.courseID = exam_courses.courseID");

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Course Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Student Course Management System</h1>

<h2>Add Student</h2>

<form method="POST">

    Name:
    <input type="text" name="studentName" required><br><br>

    Email:
    <input type="email" name="email" required><br><br>

    Age:
    <input type="number" name="age" required><br><br>

    Course:
    <select name="courseID">
        <?php foreach ($courses as $course) { ?>
            <option value="<?php echo htmlspecialchars($course['courseID']); ?>">
                <?php echo htmlspecialchars($course['courseName']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="submit" value="Add Student">

</form>

<h2>Student Records</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Age</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $student) { ?>

<tr>
    <td><?php echo htmlspecialchars($student['studentID']); ?></td>
    <td><?php echo htmlspecialchars($student['studentName']); ?></td>
    <td><?php echo htmlspecialchars($student['email']); ?></td>
    <td><?php echo htmlspecialchars($student['age']); ?></td>
    <td><?php echo htmlspecialchars($student['courseName']); ?></td>

    <td>
        <a href="edit.php?id=<?php echo $student['studentID']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $student['studentID']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>