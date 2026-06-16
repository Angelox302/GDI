<div class="topbar d-flex justify-content-between align-items-center">

    <h5 class="mb-0">
        <?php echo $titulo ?? 'Dashboard'; ?>
    </h5>

    <div>
        <span class="me-3">
            👤 <?php echo $_SESSION['user_name'] ?? 'Usuario'; ?>
        </span>

        <span class="badge bg-litoral-purple">
            <?php echo ucfirst($_SESSION['profile'] ?? 'Usuario'); ?>
        </span>
    </div>

</div>