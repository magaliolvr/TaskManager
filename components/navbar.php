<div class="d-flex flex-column flex-shrink-0 p-3 bg-white" style="width: 280px">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
        <svg class="bi pe-none me-2" width="40" height="32" aria-hidden="true">
            <use xlink:href="#bootstrap"></use>
        </svg>
        <span class="fs-4">TaskManager</span>
    </a>
    <hr />

    <!-- Apenas se o usuário estiver logado, pode criar novas tarefas -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <button type="button" onclick="location.href='create-task.php'" class="btn mb-2 btn-primary"
            style="--bs-btn-padding-y: .35rem; --bs-btn-padding-x: .8rem; --bs-btn-font-size: 1rem;">
            New Task
        </button>
    <?php endif; ?>

    <ul class="nav nav-pills flex-column mb-auto">

        <li>
            <a href="dashboard.php" class="nav-link ">
                Dashboard
            </a>
        </li>

        <!-- se o usuario estiver logado, pode ver suas Tasks -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <li>
                <a href="my-tasks.php" class="nav-link ">
                    My Tasks
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="calendar.php" class="nav-link ">
                Calendar
            </a>
        </li>

        <li>
            <a href="settings.php" class="nav-link ">
                Settings
            </a>
        </li>

    </ul>
    <hr />



    <!-- Menu de autenticação -->
    <div class="auth-menu">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Usuário logado -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://github.com/mdo.png" alt="Avatar" width="32" height="32" class="rounded-circle me-2">
                    <strong><?= htmlspecialchars($_SESSION['user_name']); ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-end text-small shadow" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="sign-out.php">Sign out</a></li>
                </ul>
            </div>
        <?php else: ?>
            <!-- Usuário não logado -->
            <div class="d-flex gap-2">
                <a class="btn btn-primary" href="sign-in.php">Sign in</a>
                <a class="btn btn-outline-primary" href="register.php">Register</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS necessário -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> -->
</div>