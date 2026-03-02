<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= base_url() ?>">
            CollegeInfoHub
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- LEFT MENU -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url() ?>">Home</a>
                </li>
            </ul>

            <!-- SEARCH BAR RIGHT -->
            <form class="d-flex me-3" method="get" action="<?= base_url('colleges/search') ?>">
                <input class="form-control me-2" type="search" name="q"
                       placeholder="Search college, city, state, rank">
                <button class="btn btn-outline-light">Search</button>
            </form>

            <!-- LOGIN / SIGNUP -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('auth/login') ?>">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('auth/register') ?>">Signup</a>
                </li>
            </ul>

        </div>
    </div>
</nav>
