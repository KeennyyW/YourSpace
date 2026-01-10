<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <?php if ($is_logged_in): ?>
            <a href="me.php" class="btn btn-primary" role="button">See Profile</a>
            <form action="home.php" method="post" class="d-inline">
                <button type="submit" name="logout" class="btn btn-primary mx-2" value="logout">Logout</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" role="button">Login</a>
        <?php endif; ?>

        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav flex-row mx-auto">
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Games</h2></a></li>
            </ul>

            <form class="d-flex" role="search" action="../pages/search.php" method="GET">
                <input class="form-control me-2" type="search" placeholder="Search for List" aria-label="Search" name="query">
                <button class="btn btn-dark" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>