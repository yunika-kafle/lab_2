<?php
// q33.php - outline for performing CRUD on courses and students
// Use PDO as in q32.php. Example table SQL for courses:
// CREATE TABLE courses (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(255), duration VARCHAR(50), status TINYINT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP NULL);

$dsn = 'mysql:host=127.0.0.1;dbname=testdb;charset=utf8';
$pdo = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
// Example: create course
if (isset($_POST['create_course'])) {
    $stmt = $pdo->prepare("INSERT INTO courses (title, duration, status) VALUES (?,?,1)");
    $stmt->execute([$_POST['title'], $_POST['duration']]);
    header("Location: q33.php"); exit;
}
$courses = $pdo->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><body>
<h3>Courses</h3>
<form method="post">Title:<input name="title"> Duration:<input name="duration"><button name="create_course">Create</button></form>
<table border=1>
<?php foreach($courses as $c): ?>
<tr><td><?=$c['id']?></td><td><?=htmlspecialchars($c['title'])?></td><td><?=$c['duration']?></td></tr>
<?php endforeach; ?>
</table>
</body> 
</html>