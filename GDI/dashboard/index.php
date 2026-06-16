<?php
include('../config/db.php');

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$role      = $_SESSION['profile']   ?? '';
$user_name = $_SESSION['user_name'] ?? 'Usuario';

// ── STATS ──────────────────────────────────────────────
$productos   = $conn->query("SELECT COUNT(*) as total FROM products   WHERE is_active = 1")->fetch_assoc();
$categorias  = $conn->query("SELECT COUNT(*) as total FROM categories WHERE is_active = 1")->fetch_assoc();
$marcas      = $conn->query("SELECT COUNT(*) as total FROM brands     WHERE is_active = 1")->fetch_assoc();
$ubicaciones = $conn->query("SELECT COUNT(*) as total FROM locations  WHERE is_active = 1")->fetch_assoc();
$movimientos = $conn->query("SELECT COUNT(*) as total FROM movements")->fetch_assoc();

if ($role === 'admin') {
    $usuarios = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_active = 1")->fetch_assoc();
}

// ── ÚLTIMOS 5 PRODUCTOS ────────────────────────────────
$recientes = $conn->query("
    SELECT p.name, c.name AS category, b.name AS brand, p.stock, p.created_at
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands     b ON p.brand_id    = b.id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
    LIMIT 5
");

$titulo = "Dashboard";
include('../includes/header.php');
include('../includes/sidebar.php');
?>

<div class="main-content">
<div class="container-fluid px-4 mt-4">

    <!-- BIENVENIDA -->
    <div class="welcome-banner mb-4">
        <div>
            <h4 class="mb-1">👋 Bienvenido, <?= htmlspecialchars($user_name) ?></h4>
            <span class="badge role-badge text-white"><?= htmlspecialchars(ucfirst($role)) ?></span>
        </div>
        <div class="text-muted small"><?= date('d \d\e F, Y') ?></div>
    </div>

    <!-- STATS -->
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-purple">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Productos</div>
                        <div class="stat-number"><?= $productos['total'] ?></div>
                    </div>
                    <i class="bi bi-box-seam stat-icon"></i>
                </div>
                <a href="/GDI/productos/index.php" class="stat-link">Ver todos <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-blue">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Categorías</div>
                        <div class="stat-number"><?= $categorias['total'] ?></div>
                    </div>
                    <i class="bi bi-tags stat-icon"></i>
                </div>
                <a href="/GDI/categories/index.php" class="stat-link">Ver todas <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-green">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Marcas</div>
                        <div class="stat-number"><?= $marcas['total'] ?></div>
                    </div>
                    <i class="bi bi-building stat-icon"></i>
                </div>
                <a href="/GDI/brands/index.php" class="stat-link">Ver todas <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-yellow">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Ubicaciones</div>
                        <div class="stat-number"><?= $ubicaciones['total'] ?></div>
                    </div>
                    <i class="bi bi-geo-alt stat-icon"></i>
                </div>
                <a href="/GDI/locations/index.php" class="stat-link">Ver todas <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <!-- Movimientos totales -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-blue">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Movimientos</div>
                        <div class="stat-number"><?= $movimientos['total'] ?></div>
                    </div>
                    <i class="bi bi-arrow-left-right stat-icon"></i>
                </div>
                <a href="/GDI/movimientos/index.php" class="stat-link">Ver historial <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-red">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label text-black">Usuarios</div>
                        <div class="stat-number text-black"><?= $usuarios['total'] ?></div>
                    </div>
                    <i class="bi bi-people stat-icon text-black"></i>
                </div>
                <a href="/GDI/users/index.php" class="stat-link">Ver todos <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- ÚLTIMOS PRODUCTOS -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history text-purple me-2"></i>Últimos productos agregados</h6>
            <?php if (in_array($role, ['admin', 'gestor'])): ?>
                <a href="/GDI/productos/create.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Nuevo producto
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Stock</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recientes->num_rows === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No hay productos registrados aún.</td></tr>
                <?php endif; ?>
                <?php while($r = $recientes->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= htmlspecialchars($r['category'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($r['brand']    ?? '—') ?></td>
                        <td>
                            <?php
                                $s     = intval($r['stock']);
                                $color = $s > 10 ? 'success' : ($s > 0 ? 'warning' : 'danger');
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= $s ?></span>
                        </td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($r['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>