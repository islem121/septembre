<?php
session_start();
if (!isset($_SESSION['id'])) {
  header("Location:login.php");
} else if ($_SESSION['type'] == "etudiant") {
  header("Location:login.php");
}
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
                    <a href="./authentication-login.html" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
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
          <?php
          require_once '../../../../config.php';
          // get connection
          $pdo = config::getConnexion();

          // get etudiants
          $stmtetudiants = $pdo->prepare("SELECT id, email FROM users WHERE type = 'etudiant'");
          $stmtetudiants->execute();
          $etudiants = $stmtetudiants->fetchAll();

          // get sujets
          $stmtsujets = $pdo->prepare("SELECT id, nom FROM Sujet");
          $stmtsujets->execute();
          $sujets = $stmtsujets->fetchAll();
          ?>

          <div class="container mt-4">
            <div class="card shadow-lg p-4">
              <h4 class="mb-4">📩 Envoyer une Sujet</h4>

              <form method="POST">
                <div class="mb-3">
                  <label for="etudiant" class="form-label">etudiant</label>
                  <select name="etudiant" id="etudiant" class="form-control" required>
                    <option value="">-- Sélectionner un etudiant --</option>
                    <?php foreach ($etudiants as $etudiant): ?>
                      <option value="<?= $etudiant['id'] ?>"><?= htmlspecialchars($etudiant['email']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="sujet" class="form-label">Sujet</label>
                  <select name="sujet" id="sujet" class="form-control" required>
                    <option value="">-- Sélectionner une Sujet --</option>
                    <?php foreach ($sujets as $sujet): ?>
                      <option value="<?= $sujet['id'] ?>"><?= htmlspecialchars($sujet['nom']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">📤 Envoyer</button>
              </form>
            </div>
          </div>
          <?php
          // Handle form submit
          if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $etudiant_id = $_POST['etudiant'] ?? null;
            $sujet_id = $_POST['sujet'] ?? null;

            if ($etudiant_id && $sujet_id) {
              // get etudiant email
              $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
              $stmt->execute([$etudiant_id]);
              $etudiant = $stmt->fetch();

              // get sujet name
              $stmt = $pdo->prepare("SELECT nom FROM Sujet WHERE id = ?");
              $stmt->execute([$sujet_id]);
              $sujet = $stmt->fetch();

              if ($etudiant && $sujet) {
                $to_email = $etudiant['email'];
                $subject = "Nouvelle Sujet disponible";
                $body = "Bonjour,\n\nVous avez été invité à participer à l'Sujet : " . $sujet['nom'];
                $headers = "From: isleemguesmiii@gmail.com";

                if (mail($to_email, $subject, $body, $headers)) {
                  echo "✅ Email envoyé avec succès à " . htmlspecialchars($to_email);
                } else {
                  echo "❌ L'envoi de l'email a échoué...";
                }
              }
            }
          }
          ?>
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