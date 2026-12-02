<div class="d-flex">
    <div class="sidebar bg-white border-end p-3" style="width: 250px; min-height: 100vh;">
        <h5 class="mb-4 text-primary fw-bold">Stockim</h5>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item mb-1">
                <a href="/stockim/dashboard.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-light fw-bold' : '' ?>">Inicio</a>
            </li>
            <li class="nav-item mb-1">
                <a href="/stockim/productos/index.php" class="nav-link text-dark <?= strpos($_SERVER['PHP_SELF'], 'productos') !== false ? 'bg-light fw-bold' : '' ?>">Productos</a>
            </li>
            <li class="nav-item mb-1">
                <a href="/stockim/categorias/index.php" class="nav-link text-dark <?= strpos($_SERVER['PHP_SELF'], 'categorias') !== false ? 'bg-light fw-bold' : '' ?>">Categorías</a>
            </li>
            <li class="nav-item mb-1">
                <a href="/stockim/movimientos/index.php" class="nav-link text-dark <?= strpos($_SERVER['PHP_SELF'], 'movimientos') !== false ? 'bg-light fw-bold' : '' ?>">Movimientos</a>
            </li>
            <?php if ($_SESSION['rol'] === 'admin'): ?>
            <li class="nav-item mb-1">
                <a href="/stockim/usuarios/index.php" class="nav-link text-dark <?= strpos($_SERVER['PHP_SELF'], 'usuarios') !== false ? 'bg-light fw-bold' : '' ?>">Usuarios</a>
            </li>
            <?php endif; ?>
        </ul>
        <hr>
        <div class="mt-auto">
            <div class="small text-muted mb-2"><?= htmlspecialchars($_SESSION['nombre']) ?> (<?= $_SESSION['rol'] ?>)</div>
            <a href="/stockim/auth/logout.php" class="btn btn-outline-danger btn-sm w-100">Cerrar sesión</a>
        </div>
    </div>
    <div class="flex-grow-1 p-4 bg-light">