<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Header</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
/* Header Fix */
.navbar {
    background: #6aaa1e;
    overflow: visible !important;
}

.navbar .icon-btn {
    color: white;
    font-size: 20px;
    margin-left: 15px;
    position: relative;
}

/* Tooltip fix */
.tooltip {
    z-index: 9999 !important;
}
</style>
</head>
<body>

<nav class="navbar px-4">
    <div class="container-fluid">

        <!-- Left -->
        <span class="navbar-brand text-white">
            <i class="fa fa-user"></i> Logout
        </span>

        <!-- Right Icons -->
        <div class="d-flex align-items-center">

            <!-- Search -->
            <a href="#" class="icon-btn"
               data-bs-toggle="tooltip"
               data-bs-placement="bottom"
               data-bs-title="Search">
                <i class="fa fa-search"></i>
            </a>

            <!-- Cart -->
            <a href="cart.php" class="icon-btn position-relative"
               data-bs-toggle="tooltip"
               data-bs-placement="bottom"
               data-bs-title="Cart">
                <i class="fa fa-shopping-cart"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    3
                </span>
            </a>

            <!-- Profile -->
            <a href="profile.php" class="icon-btn"
               data-bs-toggle="tooltip"
               data-bs-placement="bottom"
               data-bs-title="Profile">
                <i class="fa fa-user-circle"></i>
            </a>

        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tooltip Initialization (IMPORTANT) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

</body>
</html>
