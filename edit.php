
<?php
require "connect.php";

$id = $_GET["id"];

// Get student
$stmt = $pdo->prepare("SELECT * FROM exam_students WHERE studentID=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

// Get courses
$stmt = $pdo->query("SELECT * FROM exam_courses");
$courses = $stmt->fetchAll();

// Update student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["studentName"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    $courseID = $_POST["courseID"];

    $stmt = $pdo->prepare("UPDATE exam_students SET studentName=?, email=?, age=?, courseID=? WHERE studentID=?");
    $stmt->execute([$name, $email, $age, $courseID, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Student</h1>

<form method="POST">

    Name:
    <input type="text" name="studentName" value="<?php echo htmlspecialchars($student['studentName']); ?>" required><br><br>

    Email:
    <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>

    Age:
    <input type="number" name="age" value="<?php echo htmlspecialchars($student['age']); ?>" required><br><br>

    Course:
    <select name="courseID">
        <?php foreach ($courses as $course) { ?>
            <option value="<?php echo htmlspecialchars($course['courseID']); ?>"
            <?php if ($course['courseID'] == $student['courseID']) echo "selected"; ?>>
                <?php echo htmlspecialchars($course['courseName']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="submit" value="Update Student">

</form>

</body>
</html>
