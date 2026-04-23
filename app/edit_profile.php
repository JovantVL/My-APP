<?php
require 'db.php';
session_start();

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $bio = $_POST['bio'];

    $update = $pdo->prepare("UPDATE users SET name=?, bio=? WHERE id=?");
    $update->execute([$name,$bio,$id]);

    header("Location: profile.php");
}
?>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card p-4 shadow mx-auto" style="max-width:400px;">
<h3>Edit Profil</h3>

<form method="POST">
<input class="form-control mb-2" type="text" name="name" value="<?= $user['name'] ?>">
<textarea class="form-control mb-2" name="bio"><?= $user['bio'] ?></textarea>
<button class="btn btn-warning w-100" name="update">Update</button>
</form>

</div>
</div>