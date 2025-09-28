<?php
session_start();
require 'config.php';

// Stocker la sélection temporairement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['selected'] = $_POST['selected'];
    $_SESSION['designation'] = $_POST['designation'];
    $_SESSION['unite'] = $_POST['unite'];
    $_SESSION['pu'] = $_POST['pu'];
    $_SESSION['qte'] = $_POST['qte'];
}

$selected = $_SESSION['selected'] ?? [];
$designation = $_SESSION['designation'] ?? [];
$unite = $_SESSION['unite'] ?? [];
$pu = $_SESSION['pu'] ?? [];
$qte = $_SESSION['qte'] ?? [];

// Check if we have data
if (empty($selected)) {
    die("No data found in session. Please go back and select items.");
}

$totalHT = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Décompte Provisoire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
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
    .table tfoot {
      background: #e9f7ef;
      font-weight: bold;
    }
    .btn-success {
      background: #198754;
      border: none;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📑 Décompte Provisoire</h2>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>Désignation</th>
          <th>Unité</th>
          <th>PU</th>
          <th>Quantité</th>
          <th>Total Ligne</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($selected as $i): 
          $ligne = (float)$pu[$i] * (float)$qte[$i];
          $totalHT += $ligne; ?>
          <tr>
            <td><?= htmlspecialchars($designation[$i]) ?></td>
            <td><?= htmlspecialchars($unite[$i]) ?></td>
            <td><?= number_format((float)$pu[$i], 2) ?> DH</td>
            <td><?= htmlspecialchars($qte[$i]) ?></td>
            <td><?= number_format($ligne, 2) ?> DH</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <?php
          $tva = $totalHT * 0.2;
          $ttc = $totalHT + $tva;
        ?>
        <tr>
          <td colspan="4" class="text-end">💰 Montant HT :</td>
          <td><?= number_format($totalHT, 2) ?> DH</td>
        </tr>
        <tr>
          <td colspan="4" class="text-end">💰 TVA (20%) :</td>
          <td><?= number_format($tva, 2) ?> DH</td>
        </tr>
        <tr>
          <td colspan="4" class="text-end">💰 Total TTC :</td>
          <td><?= number_format($ttc, 2) ?> DH</td>
        </tr>
      </tfoot>
    </table>
  </div>

  <form action="save_bp.php" method="POST" class="mt-4">
    <?php foreach ($selected as $i): ?>
      <input type="hidden" name="selected[]" value="<?= $i ?>">
      <input type="hidden" name="designation[]" value="<?= htmlspecialchars($designation[$i]) ?>">
      <input type="hidden" name="unite[]" value="<?= htmlspecialchars($unite[$i]) ?>">
      <input type="hidden" name="pu[]" value="<?= $pu[$i] ?>">
      <input type="hidden" name="qte[]" value="<?= $qte[$i] ?>">
    <?php endforeach; ?>

    <button type="submit" class="btn btn-success">
      ✅ Valider & Enregistrer
    </button>
  </form>
</div>

</body>
</html>
