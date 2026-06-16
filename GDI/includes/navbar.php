<nav class="navbar navbar-light bg-light mb-4">
    <div class="container-fluid">

        <span class="navbar-brand">Panel</span>

        <div>
            <span><?php echo $_SESSION['user_name']; ?></span>
            <a href="auth/logout.php" class="btn btn-danger btn-sm">Salir</a>
        </div>

    </div>
</nav>