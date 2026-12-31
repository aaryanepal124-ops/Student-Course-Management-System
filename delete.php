
<?php
require "connect.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM exam_students WHERE studentID=?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
