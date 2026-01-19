<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a href="home.php" class="navbar-brand btn btn-outline-primary border-0">Home</a>

        <?php if (($_SESSION['username'] ?? '') == "admin"): ?>
            <a href="admin.php" class="navbar-brand btn btn-outline-primary border-0">Admin</a>
        <?php endif; ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto"></ul>

            <div class="d-flex align-items-center gap-2">
                <form class="d-flex" role="search" action="../pages/search.php" method="GET">
                    <input class="form-control me-2" type="search" placeholder="Search for List" aria-label="Search" name="query">
                    <button class="btn btn-dark" type="submit">Search</button>
                </form>

                <?php if ($is_logged_in): ?>

                    <a href="me.php" class="btn btn-primary" role="button">Profile</a>
                    <form action="home.php" method="post" class="m-0">
                        <button type="submit" name="logout" class="btn btn-outline-danger" value="logout">Logout</button>
                    </form>

                <?php else: ?>
                    <a href="login.php" class="btn btn-primary" role="button">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>