<?php
// q32.php - minimal CRUD example (PDO)
$dsn = 'mysql:host=127.0.0.1;dbname=testdb;charset=utf8';
$user = 'root'; $pass = '';
$pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

// Create table SQL (run once):
// CREATE TABLE items (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255), status TINYINT DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

// Add
if (isset($_POST['add'])) {
    $stmt=$pdo->prepare("INSERT INTO items (name) VALUES(?)");
    $stmt->execute([$_POST['name']]);
    header("Location: q32.php"); exit;
}
// Delete
if (isset($_GET['delete'])) {
    $stmt=$pdo->prepare("DELETE FROM items WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: q32.php"); exit;
}
// List
$items = $pdo->query("SELECT * FROM items")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><body>
<form method="post"><input name="name"><button name="add">Add</button></form>
<table border="1">
<?php foreach($items as $it): ?>
<tr><td><?= $it['id'] ?></td><td><?=htmlspecialchars($it['name'])?></td><td><a href="?delete=<?=$it['id']?>">Delete</a></td></tr>
<?php endforeach; ?>
</table>
</body></html>