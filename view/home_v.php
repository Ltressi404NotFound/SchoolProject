<?php
$success = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $matricule = isset($_POST['matricule']) ? trim($_POST['matricule']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $email_send = isset($_POST['send_email']) ? true : false;

    if ($nom === '') $errors[] = "Le nom est requis.";
    if ($matricule === '') $errors[] = "Le matricule est requis.";
    if ($description === '') $errors[] = "La description de la réclamation est requise.";
    $uploadedFilePath = null;
    if (!empty($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['attachment'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Erreur lors du téléchargement du fichier.";
            $maxSize = 2 * 1024 * 1024; 
            $allowed = ['image/jpeg','image/png','application/pdf','image/gif'];
            if ($f['size'] > $maxSize) $errors[] = "Fichier trop lourd (max 2MB).";
            if (!in_array(mime_content_type($f['tmp_name']), $allowed)) $errors[] = "Type de fichier non autorisé.";

            if (empty($errors)) {
                $uploadDir =  __DIR__. '/uploads';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $baseName = bin2hex(random_bytes(8)) . "_" . basename($f['name']);
                $target = $uploadDir . '/' . $baseName;
                if (move_uploaded_file($f['tmp_name'], $target)) {
                    $uploadedFilePath = 'uploads/' . $baseName;
                } else {
                    $errors[] = "Impossible d'enregistrer le fichier.";
                }
            }
        }
    }

    if (empty($errors)) {
        $success = "Réclamation envoyée avec succès !";
    }
}
$contacts = [
    [
        'title' => 'Direction Générale',
        'phone' => '08 53 60 20 59 58',
        'phone2' => '08323 65 593',
        'addr' => "Campus principal, Bât A",
        'img' => 'assets/img/campus1.jpg'
    ],
    [
        'title' => 'Service Financier',
        'phone' => '05 5601 50 80 98',
        'phone2' => '001 63 68 578',
        'addr' => "Bât. Finances",
        'img' => 'assets/img/campus2.jpg'
    ],
    [
        'title' => 'Scolarité & Affaires Académiques',
        'phone' => '06 23 44 99 11',
        'phone2' => '06 23 44 99 12',
        'addr' => "Bureau scolarité",
        'img' => 'assets/img/campus3.jpg'
    ]
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contacts & Réclamations — Suivi Scolaire</title>
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/CSC/style.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <img src="assets/image/Screenshot 2025-08-21 093505.png" alt="logo" width="36" height="36">
        <span class="fs-5">Suivi Scolaire IUC</span>
      </a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <form class="d-flex" role="search">
          <input class="form-control form-control-sm" type="search" placeholder="Rechercher">
        </form>
        <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px">
          T
        </div>
      </div>
    </div>
  </nav>
  <header class="py-4 bg-white shadow-sm mb-4">
    <div class="container">
      <h1 class="h4 mb-0">Contacts & Réclamations</h1>
      <small class="text-muted">Contactez les services utiles ou soumettez une réclamation</small>
    </div>
  </header>
  <main class="container mb-5">
    <div class="row gx-4">
      <section class="col-lg-6 mb-4">
        <h3 class="h5 mb-3">Contacts Utiles</h3>

        <?php foreach ($contacts as $c): ?>
        <div class="contact-card mb-3 shadow-sm rounded-3 p-3 d-flex gap-3 align-items-start fade-up">
          <img src="<?= htmlspecialchars($c['img']) ?>" alt="" class="thumb rounded" width="80" height="60">
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start">
              <h5 class="mb-1"><?= htmlspecialchars($c['title']) ?></h5>
              <small class="text-muted">Info</small>
            </div>
            <p class="mb-1 small text-muted"><?= htmlspecialchars($c['addr']) ?></p>
            <p class="mb-0">
              <strong>Tel:</strong> <?= htmlspecialchars($c['phone']) ?><br>
              <strong>Tel:</strong> <?= htmlspecialchars($c['phone2']) ?>
            </p>
          </div>
        </div>
        <?php endforeach; ?>

      </section>
      <section class="col-lg-6">
        <h3 class="h5 mb-3">Soumettre une Réclamation</h3>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form id="claimForm" class="card p-4 shadow-sm" method="post" enctype="multipart/form-data" novalidate>
          <div class="mb-3">
            <label class="form-label">Nom Complet</label>
            <input name="nom" type="text" class="form-control" value="<?= isset($nom) ? htmlspecialchars($nom) : '' ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Matricule Étudiant</label>
            <input name="matricule" type="text" class="form-control" value="<?= isset($matricule) ? htmlspecialchars($matricule) : '' ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description détaillée</label>
            <textarea name="description" rows="5" class="form-control" required><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Joindre un fichier (image/pdf, max 2MB)</label>
            <input name="attachment" class="form-control" type="file" accept=".jpg,.jpeg,.png,.gif,.pdf">
          </div>

          <div class="form-check form-switch mb-3">
            <input name="send_email" class="form-check-input" type="checkbox" id="sendEmail" <?= isset($email_send) && $email_send ? 'checked' : '' ?>>
            <label class="form-check-label" for="sendEmail">Recevoir un ticket de suivi par email</label>
          </div>

          <div class="d-flex gap-2">
            <button id="submitBtn" type="submit" class="btn btn-success btn-lg rounded-pill shadow-sm">Envoyer la Réclamation</button>
            <button type="reset" class="btn btn-outline-secondary">Réinitialiser</button>
          </div>

        </form>
      </section>

    </div>
  </main>
  <footer class="py-4 bg-white border-top">
    <div class="container d-flex justify-content-between">
      <div>
        <strong>À propos de IUC</strong>
        <div class="small text-muted">Règlement intérieur • Intranet</div>
      </div>
      <div class="text-muted small">© <?= date('Y') ?> IUC. Tous droits réservés</div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.js">
document.addEventListener('DOMContentLoaded', function () {
  const items = document.querySelectorAll('.fade-up');
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        e.target.classList.add('in-view');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });

  items.forEach(it => io.observe(it));
  const form = document.getElementById('claimForm');
  const submitBtn = document.getElementById('submitBtn');

  form.addEventListener('submit', function (ev) {
    let valid = true;
    const requireds = form.querySelectorAll('[required]');
    requireds.forEach(inp => {
      if (!inp.value.trim()) {
        inp.classList.add('is-invalid');
        valid = false;
      } else {
        inp.classList.remove('is-invalid');
      }
    });

    if (!valid) {
      ev.preventDefault();
      submitBtn.classList.add('shake');
      setTimeout(()=> submitBtn.classList.remove('shake'), 500);
    } else {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Envoi...';
    }
  });

});
  </script>
</body>
</html>