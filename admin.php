<?php
session_start();

// menyertakan file koneksi
include "koneksi.php";

// jika belum login, arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// hanya halaman ini yang boleh dibuka lewat parameter page
$page = $_GET['page'] ?? "dashboard";
if (!in_array($page, ["dashboard", "article"], true)) {
    $page = "dashboard";
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
  </head>
  <body class="min-vh-100 d-flex flex-column">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm sticky-top bg-danger-subtle">
      <div class="container">
        <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
          aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="admin.php?page=article">Article</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($_SESSION['username']) ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->
    <!-- content begin -->
    <section id="content" class="p-5 flex-grow-1">
      <div class="container">
        <?php
        echo '<h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">' . ucfirst($page) . '</h4>';
        include($page . ".php");
        ?>
      </div>
    </section>
    <!-- content end -->
    <!-- footer begin -->
    <footer class="text-center p-3 bg-danger-subtle">
      <div>
        <a href="https://www.instagram.com/hastahitra?mdxt=NWh0eHBxcnhrcXM1" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-instagram"></i></a>
        <a href="https://x.com/Rip_ilap" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-twitter"></i></a>
        <a href="https://wa.me/qr/WQ7DXIWO6AE5N1" target="_blank" rel="noopener" class="text-body fs-4 mx-2"><i class="bi bi-whatsapp"></i></a>
      </div>
      <div>Hitra Say Bharast &copy; 2026</div>
    </footer>
    <!-- footer end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
