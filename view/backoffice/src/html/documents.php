<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location:login.php");
} else if ($_SESSION['type'] == "client") {
  header("Location:login.php");
}

if (isset($_GET['logout'])) {
  // Destroy the session
  session_destroy();
  // Redirect to the login page
  header("Location: login.php");
}
include('../../../../controller/documentC.php');

$documentC = new documentC();
$documents = $documentC->read($_GET['id']);

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modernize Free</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href=# class="text-nowrap logo-img">
            <img src="../assets/images/logos/dark-logo.svg" width="180" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <?php include("side.php") ?>
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                <i class="ti ti-bell-ringing"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <a href="https://adminmart.com/product/modernize-free-bootstrap-admin-dashboard/" target="_blank" class="btn btn-primary">Download Free</a>
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-list-check fs-6"></i>
                      <p class="mb-0 fs-3">My Task</p>
                    </a>
                    <a href="?logout" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      <div class="container-fluid">
        <!--  Row 1 -->
        <div class="row">
          <br>
          <h1 class="mt-5">Gerer les documents</h1>
          <br><br>
          <div class="mt-5">
            <div class="row">
              <div class="col-6">
                <form action="?search" method="get">
                  <input type="text" class=" form-control" placeholder="Chercher .. " name="search">
                </form>
              </div>
            </div>
          </div>
          <table class="table table-striped mt-5">
            <thead class="table-dark">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Nom du fichier</th>
                <th scope="col">Sujet</th>
                <th scope="col">Utilisateur</th>
                <th scope="col">Status</th>
                <th scope="col">Options</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($documents as $doc): ?>
                <tr>
                  <th scope="row"><?= $doc['id'] ?></th>
                  <!-- Extract only filename from chemin -->
                  <td><?= basename($doc['chemin']) ?></td>
                  <td><?= $doc['idsujet'] ?></td>
                  <td><?= $doc['iduser'] ?></td>
                  <td>
                    <form action="" method="post" class="d-flex">
                      <input type="hidden" name="id" value="<?= $doc['id'] ?>">

                      <select name="status" class="form-select me-2">
                        <option value="Non traite" <?= $doc['status'] === 'Non traite' ? 'selected' : '' ?>>Non traite</option>
                        <option value="valide" <?= $doc['status'] === 'valide' ? 'selected' : '' ?>>Valide</option>
                        <option value="non valide" <?= $doc['status'] === 'non valide' ? 'selected' : '' ?>>Non valide</option>
                      </select>
                      <?php

                      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $id = $_POST['id'];
                        $status = $_POST['status'];

                        $documentC = new DocumentC();
                        $documentC->updateStatus($id, $status);

                        // Redirect back to the list
                        echo "<meta http-equiv='refresh' content='0'>";
                        exit;
                      }
                      ?>
                      <button type="submit" class="btn btn-sm btn-warning">✏️ Modifier</button>
                    </form>
                  </td>
                  <td>
                    <a href="/web1/view/backoffice/src/uploads/<?= urlencode(basename($doc['chemin'])) ?>"
                      class="btn btn-success"
                      download>
                      📥 Télécharger
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>

</html>