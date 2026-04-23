<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container">
    <a class="navbar-brand" href="#">MyApp</a>

    <div>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="profile.php" class="btn btn-light btn-sm">Profil</a>
            <a href="users.php" class="btn btn-light btn-sm">Users</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-success btn-sm">Login</a>
            <a href="register.php" class="btn btn-primary btn-sm">Register</a>
        <?php endif; ?>
    </div>
</div>
</nav>