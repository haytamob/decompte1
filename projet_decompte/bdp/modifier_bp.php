
<?php
require 'config.php';
session_start();

if (!isset($_SESSION['bp_temp'])) {
  echo "Aucune donnée en session.";
  exit;
}

$bp = $_SESSION['bp_temp'];

// Debug - Afficher la structure des données
echo "<!-- Debug BP Data -->";
echo "<!-- BP Structure: " . print_r($bp, true) . " -->";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Bordereau | Décompte</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tajawal Font -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Tajawal', sans-serif;
      background: #f1f8f4;
      padding: 40px;
    }

    h2 {
      color: #198754;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .table thead {
      background: #198754;
      color: #fff;
    }

    .btn-success {
      background: #198754;
      border: none;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-success:hover {
      background: #157347;
      transform: translateY(-2px);
    }

    .form-check-input:checked {
      background-color: #198754;
      border-color: #198754;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2><i class="bi bi-card-checklist"></i> Bordereau pour le Marché : <?= htmlspecialchars($bp['nom_marche']) ?></h2>

    <form action="decompte.php" method="POST">
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th scope="col">✔️</th>
              <th scope="col">Désignation</th>
              <th scope="col">Unité</th>
              <th scope="col">Prix Unitaire</th>
              <th scope="col">Quantité Réalisée</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bp['articles'] as $index => $row): 
              // Ignorer les lignes vides ou qui ne contiennent pas de désignation
              if (empty($row[1]) || !isset($row[1]) || trim($row[1]) === '') {
                continue;
              }
              
              // Ignorer les lignes qui sont des en-têtes ou des sous-totaux
              $designation = trim($row[1]);
              if (stripos($designation, 'DESIGNATIONS') !== false || 
                  stripos($designation, 'SOUS TOTAL') !== false || 
                  stripos($designation, 'TOTAL') !== false ||
                  stripos($designation, 'RECAPITULATION') !== false) {
                continue;
              }
            ?>
              <tr>
                <td class="text-center">
                  <input class="form-check-input" type="checkbox" name="selected[]" value="<?= $index ?>">
                </td>
                <td>
                  <?= htmlspecialchars($designation) ?>
                  <input type="hidden" name="designation[]" value="<?= htmlspecialchars($designation) ?>">
                </td>
                <td>
                  <?= htmlspecialchars($row[2] ?? '') ?>
                  <input type="hidden" name="unite[]" value="<?= htmlspecialchars($row[2] ?? '') ?>">
                </td>
                <td>
                  <?php 
                  // Prix unitaire est dans la colonne E (index 4)
                  $prix = '';
                  if (isset($row[4]) && is_numeric($row[4])) {
                    $prix = number_format((float)$row[4], 2);
                  }
                  echo $prix . ' DH';
                  ?>
                  <input type="hidden" name="pu[]" value="<?= htmlspecialchars($prix) ?>">
                </td>
                <td>
                  <input type="number" class="form-control" name="qte[]" value="0" min="0" step="0.01">
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <button type="submit" class="btn btn-success">
        <i class="bi bi-arrow-right-circle"></i> Continuer Décompte
      </button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
