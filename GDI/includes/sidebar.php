<?php $role = $_SESSION['profile'] ?? ''; ?>

<div class="sidebar">

    <!-- Logo / Marca -->
    <div class="sidebar-brand text-center">
        <div class="sidebar-brand-text text-light">
            💜 GDI SYSTEM
        </div>
        <small class="text-light">Inventario</small>
    </div>

    <!-- Menú -->
    <div class="mt-3">

        <a href="/GDI/dashboard/index.php" class="nav-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <!-- ADMIN + GESTOR + USUARIO -->
        <?php if (in_array($role, ['admin', 'gestor', 'usuario'])): ?>
            <a href="/GDI/productos/index.php" class="nav-link">
                <i class="bi bi-box-seam"></i> Productos
            </a>

            <a href="/GDI/categories/index.php" class="nav-link">
                <i class="bi bi-tags"></i> Categorías
            </a>

            <a href="/GDI/brands/index.php" class="nav-link">
                <i class="bi bi-building"></i> Marcas
            </a>

            <a href="/GDI/locations/index.php" class="nav-link">
                <i class="bi bi-geo-alt"></i> Ubicaciones
            </a>

            <!-- Movimientos: visible para todos los roles -->
            <a href="/GDI/movimientos/index.php" class="nav-link">
                <i class="bi bi-arrow-left-right"></i> Movimientos
            </a>
        <?php endif; ?>

        <!-- SOLO ADMIN -->
        <?php if ($role === 'admin'): ?>
            <hr class="text-light">

            <a href="/GDI/users/index.php" class="nav-link">
                <i class="bi bi-people"></i> Usuarios
            </a>

            <!-- Auditoría: solo admin puede verla -->
            <a href="/GDI/logs/index.php" class="nav-link">
                <i class="bi bi-shield-check"></i> Auditoría
            </a>
        <?php endif; ?>

        <hr class="text-light">

        <a href="/GDI/auth/logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </a>

    </div>

</div>