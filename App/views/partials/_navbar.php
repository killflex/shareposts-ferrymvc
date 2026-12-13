<nav class="navbar md:navbar-expand bg-1 mb-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= urlroot(); ?>"><?= sitename(); ?></a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= urlroot() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= urlroot('about') ?>">About</a>
                    </li>
                </ul>
                <ul class="nav navbar-nav ml-auto">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <span class="nav-link">Hi, <?= e($_SESSION['user_name']) ?></span>
                        </li>
                        <li class="nav-item">
                            <form action="<?= urlroot('users/logout') ?>" method="post" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="<?= urlroot('users/register') ?>">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= urlroot('users/login') ?>">Login</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item d-flex align-items-center">
                        <input type="checkbox" class="checkbox" id="theme-toggle" aria-label="Toggle dark mode">
                        <label for="theme-toggle" class="checkbox-label mb-0">
                            <i class="fas fa-moon"></i>
                            <i class="fas fa-sun"></i>
                            <span class="ball"></span>
                        </label>
                    </li>
                </ul>
            </div>
        </dialog>
    </div>
</nav>