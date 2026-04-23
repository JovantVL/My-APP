<?php
require 'db.php';
session_start();

$msg = "";

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $bio = $_POST['bio'];

    $check = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        $msg = "Email sudah digunakan!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,bio) VALUES(?,?,?,?)");
        $stmt->execute([$name,$email,$password,$bio]);
        $msg = "Registrasi berhasil!";
    }
}
?>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card p-4 shadow mx-auto" style="max-width:400px;">
<h3 class="text-center">Register</h3>

<?php if($msg): ?>
<div class="alert alert-info"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">
<input class="form-control mb-2" type="text" name="name" placeholder="Nama" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<textarea class="form-control mb-2" name="bio" placeholder="Bio"></textarea>
<button class="btn btn-primary w-100" name="register">Register</button>
</form>
</div>
</div>