<nav class="navbar">

    <div class="d-flex align-items-center">

        <i class="bi bi-list toggle-btn"></i>

        <h4 class="ms-3 mb-0 fw-bold">
            Dashboard
        </h4>

    </div>

    <div class="d-flex align-items-center">

        <span class="me-3 text-secondary">
            <?php echo date("l, d F Y"); ?>
        </span>

        <span class="badge bg-primary p-2">

            <i class="bi bi-person-circle"></i>

            <?php echo $_SESSION['nama']; ?>

        </span>

    </div>

</nav>