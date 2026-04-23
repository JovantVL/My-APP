<?php
require 'db.php';
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT name,email FROM users");
$users = $stmt->fetchAll(); 
?>

<?php include 'navbar.php'; ?>

<div class="container">
<h3>Daftar User</h3>

<table class="table table-bordered">
<tr><th>Nama</th><th>Email</th></tr>

<?php foreach($users as $u): ?>
<tr>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>