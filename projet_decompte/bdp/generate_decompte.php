<?php
require 'config.php';
require __DIR__ . '/vendor/autoload.php'; // تأكد من المسار

$mpdf = new \Mpdf\Mpdf([
  'mode' => 'utf-8',
  'format' => 'A4',
  'default_font' => 'dejavusans' // أفضل خط لدعم العربية والفرنسية
]);

// مثال استرجاع البيانات
$id_decompte = $_GET['id'] ?? 1;

// 🗂️ استرجع البيانات الفعلية
$marche = $pdo->query("SELECT * FROM marche WHERE id_marche = 1")->fetch();
$decompte = $pdo->query("SELECT * FROM decomptes WHERE id_decompte = $id_decompte")->fetch();

$articles = $pdo->query("
  SELECT a.designation, a.unite, a.prix_unitaire, q.quantite_realisee 
  FROM quantites_realisees q
  JOIN articles a ON q.id_article = a.id_article
  WHERE q.id_decompte = $id_decompte
")->fetchAll();

$totalHT = 0;
$rows = '';

foreach ($articles as $i => $row) {
  $ligne = $row['prix_unitaire'] * $row['quantite_realisee'];
  $totalHT += $ligne;

  $rows .= "
    <tr>
      <td>".($i+1)."</td>
      <td>{$row['designation']}</td>
      <td>{$row['unite']}</td>
      <td>{$row['quantite_realisee']}</td>
      <td>".number_format($row['prix_unitaire'], 2)."</td>
      <td>".number_format($ligne, 2)."</td>
    </tr>
  ";
}

$tva = $totalHT * 0.2;
$ttc = $totalHT + $tva;

// HTML القالب
$html = "
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 5px; text-align: center; }
</style>

<h3 style='text-align:center;'>ROYAUME DU MAROC<br>MINISTÈRE DE L'AGRICULTURE<br>ORMVA Ouarzazate</h3>

<h4>Marché N°: {$marche['id_marche']}</h4>
<p>Objet: {$marche['titre']}</p>

<h4>Décompte Provisoire N° {$id_decompte}</h4>

<table>
  <thead>
    <tr>
      <th>N°</th>
      <th>Désignation</th>
      <th>Unité</th>
      <th>Quantité</th>
      <th>PU HT</th>
      <th>Total HT</th>
    </tr>
  </thead>
  <tbody>
    $rows
  </tbody>
</table>

<p><b>Total HT:</b> ".number_format($totalHT, 2)." DH</p>
<p><b>TVA 20%:</b> ".number_format($tva, 2)." DH</p>
<p><b>Total TTC:</b> ".number_format($ttc, 2)." DH</p>
";

$mpdf->WriteHTML($html);
$mpdf->Output("decompte_{$id_decompte}.pdf", "I");
