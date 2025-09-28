<?php
session_start();
require 'config.php';
require __DIR__ . '/vendor/autoload.php';

// Connexion à la base de données
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ormvae', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la base n'existe pas, la créer
    try {
        $pdo = new PDO('mysql:host=localhost', 'root', '');
        $pdo->exec("CREATE DATABASE IF NOT EXISTS ormvae CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE ormvae");
        
        // Créer les tables nécessaires
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS marche (
                num_marche VARCHAR(50) PRIMARY KEY,
                objet VARCHAR(255),
                montant_initiale DECIMAL(12,2),
                date_aprobat DATE,
                date_commencement DATE,
                delai VARCHAR(50),
                retenue_garantie DECIMAL(12,2),
                penalite DECIMAL(12,2),
                revision_prix DECIMAL(12,2),
                imputation_budgetaire VARCHAR(50),
                id_societe INT
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS decompte (
                num_decompte VARCHAR(50) PRIMARY KEY,
                date_decompte DATE,
                num_marche VARCHAR(50),
                id_societe INT,
                FOREIGN KEY (num_marche) REFERENCES marche(num_marche)
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS article (
                num_article VARCHAR(50) PRIMARY KEY,
                prix_unitaire DECIMAL(12,2),
                unite_mesure VARCHAR(50),
                designation TEXT
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS bordereau_prix (
                num_marche VARCHAR(50),
                num_article VARCHAR(50),
                quantite DECIMAL(12,2),
                PRIMARY KEY (num_marche, num_article),
                FOREIGN KEY (num_marche) REFERENCES marche(num_marche),
                FOREIGN KEY (num_article) REFERENCES article(num_article)
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS ligne_decompte (
                num_decompte VARCHAR(50),
                num_article VARCHAR(50),
                quantite_realisee DECIMAL(12,2),
                PRIMARY KEY (num_decompte, num_article),
                FOREIGN KEY (num_decompte) REFERENCES decompte(num_decompte),
                FOREIGN KEY (num_article) REFERENCES article(num_article)
            )
        ");
        
    } catch (PDOException $e2) {
        die("Erreur de création de la base de données: " . $e2->getMessage());
    }
}

$nom = $_SESSION['bp_temp']['nom_marche'] ?? 'SansNom';
$numero = $_SESSION['bp_temp']['numero_marche'] ?? 'SansNumero';

$selected = $_POST['selected'] ?? [];
$designation = $_POST['designation'] ?? [];
$unite = $_POST['unite'] ?? [];
$pu = $_POST['pu'] ?? [];
$qte = $_POST['qte'] ?? [];

if (empty($selected)) {
  echo "❌ Aucune ligne sélectionnée.";
  exit;
}

// === Création du marché ===
$stmt = $pdo->prepare("INSERT INTO marche (
  num_marche, objet, montant_initiale, date_aprobat, date_commencement, delai,
  retenue_garantie, penalite, revision_prix, imputation_budgetaire, id_societe
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$numero, $nom, 0, date('Y-m-d'), date('Y-m-d'), '0', 0, 0, 0, '0', 1]);

// === Création du décompte ===
$stmt = $pdo->prepare("INSERT INTO decompte (num_decompte, date_decompte, num_marche, id_societe) VALUES (?, ?, ?, ?)");
$num_decompte = uniqid("DEC-");
$stmt->execute([$num_decompte, date('Y-m-d'), $numero, 1]);

$total_HT = 0;

foreach ($selected as $i) {
  if (!isset($designation[$i], $unite[$i], $pu[$i], $qte[$i])) continue;

  $des = $designation[$i];
  $un = $unite[$i];
  $prix = floatval($pu[$i]);
  $quantite = floatval($qte[$i]);

  $stmt = $pdo->prepare("INSERT INTO article (num_article, prix_unitaire, unite_mesure, designation) VALUES (?, ?, ?, ?)");
  $num_article = uniqid("ART-");
  $stmt->execute([$num_article, $prix, $un, $des]);

  $stmt = $pdo->prepare("INSERT INTO bordereau_prix (num_marche, num_article, quantite) VALUES (?, ?, ?)");
  $stmt->execute([$numero, $num_article, $quantite]);

  $stmt = $pdo->prepare("INSERT INTO ligne_decompte (num_decompte, num_article, quantite_realisee) VALUES (?, ?, ?)");
  $stmt->execute([$num_decompte, $num_article, $quantite]);

  $total_HT += $prix * $quantite;
}

$TVA = $total_HT * 0.2;
$TTC = $total_HT + $TVA;

// === Génération du PDF ===
$mpdf = new \Mpdf\Mpdf(['format' => 'A4', 'default_font' => 'dejavusans']);

$html = '
<style>   
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
  h2, h3 { text-align: center; color: #198754; margin: 0; }
  p { margin: 5px 0; }
  table { border-collapse: collapse; width: 100%; margin-top: 20px; }
  th, td { border: 1px solid #333; padding: 5px; text-align: center; }
  thead { background: #198754; color: #fff; }
  tfoot td { font-weight: bold; }
</style>

<h3>ROYAUME DU MAROC<br>
OFFICE REGIONAL DE MISE EN VALEUR AGRICOLE</h3>

<p style="text-align: right;">N° Décompte: ' . htmlspecialchars($num_decompte) . '</p>

<h2>Décompte Provisoire</h2>

<p><b>Marché:</b> ' . htmlspecialchars($nom) . '</p>
<p><b>Montant TTC:</b> ' . number_format($TTC, 2) . ' DH</p>

<table>
<thead>
  <tr>
    <th>N°</th>
    <th>Désignation</th>
    <th>Unité</th>
    <th>Quantité</th>
    <th>PU (DH)</th>
    <th>Total Ligne</th>
  </tr>
</thead>
<tbody>
';

foreach ($selected as $k => $i) {
  if (!isset($designation[$i], $unite[$i], $pu[$i], $qte[$i])) continue;

  $ligne = $pu[$i] * $qte[$i];
  $html .= '
  <tr>
    <td>' . ($k + 1) . '</td>
    <td>' . htmlspecialchars($designation[$i]) . '</td>
    <td>' . htmlspecialchars($unite[$i]) . '</td>
    <td>' . htmlspecialchars($qte[$i]) . '</td>
    <td>' . number_format($pu[$i], 2) . '</td>
    <td>' . number_format($ligne, 2) . '</td>
  </tr>';
}

$html .= '
</tbody>
<tfoot>
  <tr>
    <td colspan="5" align="right">Total HT</td>
    <td>' . number_format($total_HT, 2) . ' DH</td>
  </tr>
  <tr>
    <td colspan="5" align="right">TVA (20%)</td>
    <td>' . number_format($TVA, 2) . ' DH</td>
  </tr>
  <tr>
    <td colspan="5" align="right">Total TTC</td>
    <td>' . number_format($TTC, 2) . ' DH</td>
  </tr>
</tfoot>
</table>

<p style="margin-top:40px;">Visa du Directeur _____________________</p>
';

$mpdf->WriteHTML($html);
$mpdf->Output("Decompte-$numero.pdf", "I");
?>