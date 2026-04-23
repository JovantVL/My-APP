<?php
require 'db.php';
session_start();

$msg = "";

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if(!$user){
        $msg = "Email tidak ditemukan!";
    } else if(password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['id'];
        header("Location: profile.php");
        exit;
    } else {
        $msg = "Password salah!";
    }
}
?>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card p-4 shadow mx-auto" style="max-width:400px;">
<h3 class="text-center">Login</h3>

<?php if($msg): ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-success w-100" name="login">Login</button>
</form>
</div>
</div>