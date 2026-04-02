<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// base URL auto-detect — works on localhost/forums and on live hosting
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
// if we are inside partials/ folder, go one level up
if (basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'partials') {
    $base = rtrim(dirname($base), '/\\');
}
$base = $base ?: '/';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="<?php echo $base; ?>/style.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand" href="<?php echo $base; ?>/">iDiscuss</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/About.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/contact.php">Contact</a></li>
            </ul>

            <form class="d-flex me-2" action="<?php echo $base; ?>/search.php" method="get" role="search">
                <div class="input-group">
                    <input class="form-control form-control-sm"
                        type="search"
                        name="q"
                        placeholder="Search threads or categories..."
                        aria-label="Search"
                        style="min-width:220px; border-radius:8px 0 0 8px;">
                    <button class="btn btn-primary btn-sm" type="submit" style="border-radius:0 8px 8px 0;">Search</button>
                </div>
            </form>

            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === 'true'): ?>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">
                        Welcome, <strong><?php echo htmlspecialchars($_SESSION['useremail']); ?></strong>
                    </span>
                    <a href="<?php echo $base; ?>/partials/_logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-success btn-sm"
                        data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    <button type="button" class="btn btn-primary btn-sm"
                        data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</button>
                </div>
            <?php endif; ?>
        </div>

    </div>
</nav>

<?php
include 'partials/_loginModal.php';
include 'partials/_signupModal.php';

if (isset($_SESSION['flash'])) {
    $type = htmlspecialchars($_SESSION['flash']['type']);
    $msg  = htmlspecialchars($_SESSION['flash']['msg']);
    echo '
    <div class="alert alert-' . $type . ' alert-dismissible fade show mb-0 rounded-0" role="alert" id="flashAlert">
        <div class="container">' . $msg . '</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(function() {
            var el = document.getElementById("flashAlert");
            if (el) bootstrap.Alert.getOrCreateInstance(el).close();
        }, 3000);
    </script>';
    unset($_SESSION['flash']);
}
?>
