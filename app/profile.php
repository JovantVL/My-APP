<?php
require 'db.php';
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user']]);
$user = $stmt->fetch(); 
?>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card p-4 shadow">
<h3>Profil</h3>
<p><b>Nama:</b> <?= $user['name'] ?></p>
<p><b>Email:</b> <?= $user['email'] ?></p>
<p><b>Bio:</b> <?= $user['bio'] ?></p>

<a href="edit_profile.php" class="btn btn-warning">Edit Profil</a>
</div>
</div>