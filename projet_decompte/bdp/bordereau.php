<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'projet_decompte';
$username = 'root';
$password = '';

$total_ht = 0;
$tva = 0;
$total_ttc = 0;
$retenue_garantie = 0;
$montant_net = 0;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Créer la table si elle n'existe pas
    $pdo->exec("CREATE TABLE IF NOT EXISTS bordereaux (
        id INT AUTO_INCREMENT PRIMARY KEY,
        numero VARCHAR(20),
        designation TEXT,
        quantite DECIMAL(12,2) DEFAULT 1,
        unite VARCHAR(10),
        prix_unitaire DECIMAL(12,2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Ajouter la colonne numero si elle n'existe pas (pour les tables existantes)
    try {
        $pdo->exec("ALTER TABLE bordereaux ADD COLUMN numero VARCHAR(20) AFTER id");
    } catch (PDOException $e) {
        // La colonne existe déjà, ignorer l'erreur
    }
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sauvegarder le bordereau
    if (isset($_POST['save_bordereau'])) {
        // Sauvegarder les infos entreprise en session
        $_SESSION['entreprise_info'] = [
            'nom_entreprise' => trim($_POST['nom_entreprise']),
            'rc_numero' => trim($_POST['rc_numero']),
            'cnss_numero' => trim($_POST['cnss_numero']),
            'patente_numero' => trim($_POST['patente_numero']),
            'compte_bancaire' => trim($_POST['compte_bancaire']),
            'objet_marche' => trim($_POST['objet_marche']),
            'numero_marche' => trim($_POST['numero_marche']),
            'date_marche' => trim($_POST['date_marche']),
            'lieu' => trim($_POST['lieu']),
            'montant_total' => trim($_POST['montant_marche'] ?? ''),
            'montant_marche' => trim($_POST['montant_marche']),
            'imputation_source' => trim($_POST['imputation_source']),
        ];
        
        // Vider la table avant de sauvegarder les nouveaux articles
        $pdo->exec("TRUNCATE TABLE bordereaux");
        
        // Insérer les articles
        $stmt = $pdo->prepare("INSERT INTO bordereaux (numero, designation, unite, quantite, prix_unitaire) VALUES (?, ?, ?, ?, ?)");        
        if (isset($_POST['numero']) && is_array($_POST['numero'])) {
            foreach ($_POST['numero'] as $index => $numero) {
                if (!empty($_POST['designation'][$index]) && isset($_POST['prix_unitaire'][$index])) {
                    $stmt->execute([
                        trim($numero),
                        trim($_POST['designation'][$index]),
                        trim($_POST['unite'][$index] ?? ''),
                        floatval($_POST['quantite'][$index] ?? 1),  // Default to 1 if not set
                        floatval($_POST['prix_unitaire'][$index])
                    ]);
                }
            }
        }
        
        header("Location: ".$_SERVER['PHP_SELF']."?page=decompte");
        exit;
    }
    
    // Générer le décompte
    if (isset($_POST['generate_decompte'])) {
        $articles = $pdo->query("SELECT * FROM bordereaux")->fetchAll(PDO::FETCH_ASSOC);
        $selected_items = [];
        $total_ht = 0;

        foreach ($_POST['items'] as $item_id => $item) {
            // Only process if the item is selected and quantity > 0
            if (!empty($item['selected']) && !empty($item['quantite']) && $item['quantite'] > 0) {
                // Find the article by ID
                foreach ($articles as $article) {
                    if ($article['id'] == $item_id) {
                        $prix_total = $article['prix_unitaire'] * $item['quantite'];
                        $selected_items[] = [
                            'numero' => $article['numero'],
                            'designation' => $article['designation'],
                            'unite' => $article['unite'],
                            'quantite' => $item['quantite'],
                            'prix_unitaire' => $article['prix_unitaire'],
                            'prix_total' => $prix_total
                        ];
                        $total_ht += $prix_total;
                        break;
                    }
                }
            }
        }

        $tva = $total_ht * 0.20;
        $total_ttc = $total_ht + $tva;
        $retenue_garantie = $total_ttc * 0.10;
        $montant_net = $total_ttc - $retenue_garantie;

        $show_decompte = true;
    }
    
    // Handle print action
    if (isset($_POST['imprimer'])) {
        $entreprise_info = $_SESSION['entreprise_info'] ?? [];
        $nom_entreprise = htmlspecialchars($entreprise_info['nom_entreprise'] ?? '');
        $numero_marche = htmlspecialchars($entreprise_info['numero_marche'] ?? '');
        $objet_marche = htmlspecialchars($entreprise_info['objet_marche'] ?? '');
        $nom_entreprise = htmlspecialchars($entreprise_info['nom_entreprise'] ?? '');
        $lieu = htmlspecialchars($entreprise_info['lieu'] ?? '');
        $montant_total = htmlspecialchars($entreprise_info['montant_total'] ?? '');
        $RC = htmlspecialchars($entreprise_info['rc_numero'] ?? '');
        $compte_bancaire = htmlspecialchars($entreprise_info['compte_bancaire'] ?? '');
        $date = htmlspecialchars($entreprise_info['date_marche'] ?? '');
        $cnss = htmlspecialchars($entreprise_info['cnss_numero'] ?? '');
        $patente= htmlspecialchars($entreprise_info['patente_numero'] ?? '');
      
        echo '<div style="font-family: \'Times New Roman\', Times, serif; color: #000; background: #fff; width: 100%; margin: 0; padding: 0;">';
        echo "<div style='width:100%; margin-top: 20px;'>";
        echo "<div style='float:left; width:60%; font-size:14px; text-align:center; line-height:1.2;'>";
        echo "ROYAUME DU MAROC<br>";
        echo "MINISTERE DE L'AGRICULTURE,<br>";
        echo "DE LA PECHE MARITIME,<br>";
        echo "DU DEVELOPPEMENT RURAL ET DES EAUX ET FORETS<br>";
        echo "OFFICE REGIONAL DE MISE EN VALEUR AGRICOLE DE OUARZAZATE";
        echo "</div>";
        echo "<div style='float:right; width:30%; text-align:right; font-size:13px; line-height:1.2;margin-right:100px; '>";
        echo "N° FICHE DE DEPENSES<br>";
        echo "EXERCICE 2025<br>";
        echo "PARTIE<br>";
        echo "CHAPITRE ARTICLE<br>";
        echo "PARAGRAPHE";
        echo "</div>";
        echo "<div style='clear:both;'></div>";
        echo "</div>";
        echo "<hr style='border: 1px solid #000; margin: 10px 0; margin-top: 100px;'>";
        echo "<div style='text-align:center; font-weight:bold; font-size:16px; margin: 20px 0 10px 0; text-decoration:underline;'>";
        echo "Marché N°: $numero_marche";
        echo "</div>";
        echo "<div style='font-size:14px; margin-bottom: 18px; text-align:left;'>";
        echo "<span style='font-weight:bold;'>Objet :</span><br>";
        echo "<span style='display:inline-block; max-width: 95%; word-break: break-word; white-space: pre-line; vertical-align:top;'>";
        echo nl2br(htmlspecialchars($objet_marche));
        echo "</span>";
        echo "</div>";
        echo "<div style='width:100%; margin-bottom: 10px;'>";
        echo "<div style='float:left; width:60%; font-size:14px;'>";
        echo "<span style='font-weight:bold;'>M. </span>$nom_entreprise<br>";
        echo "<span style='font-weight:bold;'>A. </span>$lieu";
        echo "</div>";
        echo "<div style='float:right; width:38%; text-align:right; font-size:14px;'>";
        echo "<span style='font-weight:bold;'>Montant de l'acompte</span><br>";
        echo number_format($montant_marche, 2) . " DHS";
        echo "</div>";
        echo "<div style='clear:both;'></div>";
        echo "</div>";
        echo "<div style='font-size:14px; margin-bottom: 8px;'>";
        echo "<span style='font-weight:bold;'>R.C. N° :</span> $RC, A : $lieu<br>";
        echo "<span style='font-weight:bold;'>Compte Bancaire :</span> $compte_bancaire<br>";
        echo "<span style='font-weight:bold;'>C.N.S.S N° :</span> $cnss<br>";
        echo "<span style='font-weight:bold;'>PATENTE N° :</span> $patente";
        echo "</div>";
        echo "<div style='font-size:13px; font-style:italic; margin-bottom: 10px;'>";
        echo "Marché O.R.M.V.A.O. Approuvé le $date par Le Directeur de l'Office Régional de Mise en Valeur Agricole de $lieu";
        echo "</div>";
        echo "</div>";
        
        echo '<div style="margin-top: 20px;">';
        if (isset($total_ttc)):
            echo '<p><strong>Montant de l\'acompte:</strong> '.number_format($total_ttc, 2).' DH</p>';
        endif;
        echo '</div>';
        
        echo '<p><strong>Montant de l\'acompte:</strong> ' . number_format($montant_marche, 2) . ' DHS</p>';
        
        echo '<div style="margin-bottom: 10px; text-align: right; font-weight: bold;">';
        echo 'Montant de l\'acompte : ' . number_format($montant_marche, 2) . ' DHS</div>';
        
        echo '<table border="1" style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom: 20px;">';
        echo '<thead>';
        echo '<tr>';
        echo '<th style="padding:4px;">N° PRIX</th>';
        echo '<th style="padding:4px;">DESIGNATIONS DES TRAVAUX</th>';
        echo '<th style="padding:4px;">Unité</th>';
        echo '<th style="padding:4px;">Quantité</th>';
        echo '<th style="padding:4px;">Prix unitaire en DH<br>(hors TVA)</th>';
        echo '<th style="padding:4px;">Prix total<br>(DH)</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        foreach ($selected_items as $item):
            echo '<tr>';
            echo '<td style="padding:4px; text-align:center;">'.htmlspecialchars($item['numero']).'</td>';
            echo '<td style="padding:4px;">'.htmlspecialchars($item['designation']).'</td>';
            echo '<td style="padding:4px; text-align:center;">'.htmlspecialchars($item['unite']).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.htmlspecialchars($item['quantite']).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.number_format($item['prix_unitaire'], 2).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.number_format($item['prix_total'], 2).'</td>';
            echo '</tr>';
        endforeach;
        echo '</tbody>';
        echo '</table>';
        
        echo '</div>';
        
        echo '<table border="1" style="width:100%; border-collapse:collapse; font-size:13px; margin-top: 20px;">';
        echo '<tr>';
        echo '<td colspan="2" style="font-style:italic; text-align:center;">RECAPITULATION</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td style="font-weight:bold;">TOTAL GLOBAL HORS TAXES</td>';
        echo '<td style="text-align:right; font-weight:bold;">'.number_format($total_ht, 2).' DH</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td style="font-weight:bold;">MONTANT DE LA TVA 20 %</td>';
        echo '<td style="text-align:right; font-weight:bold;">'.number_format($tva, 2).' DH</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td style="font-weight:bold;">TOTAL GLOBAL TTC</td>';
        echo '<td style="text-align:right; font-weight:bold;">'.number_format($total_ttc, 2).' DH</td>';
        echo '</tr>';
        echo '</table>';
        
        echo '</div>';
        
        echo '<table border="1" style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom: 20px;">';
        echo '<thead>';
        echo '<tr>';
        echo '<th style="padding:4px;">N° PRIX</th>';
        echo '<th style="padding:4px;">DESIGNATIONS DES TRAVAUX</th>';
        echo '<th style="padding:4px;">Unité</th>';
        echo '<th style="padding:4px;">Quantité</th>';
        echo '<th style="padding:4px;">Prix unitaire en DH<br>(hors TVA)</th>';
        echo '<th style="padding:4px;">Prix total<br>(DH)</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        foreach ($selected_items as $item):
            echo '<tr>';
            echo '<td style="padding:4px; text-align:center;">'.htmlspecialchars($item['numero']).'</td>';
            echo '<td style="padding:4px;">'.htmlspecialchars($item['designation']).'</td>';
            echo '<td style="padding:4px; text-align:center;">'.htmlspecialchars($item['unite']).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.htmlspecialchars($item['quantite']).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.number_format($item['prix_unitaire'], 2).'</td>';
            echo '<td style="padding:4px; text-align:right;">'.number_format($item['prix_total'], 2).'</td>';
            echo '</tr>';
        endforeach;
        echo '</tbody>';
        echo '</table>';
        
        echo '<tr>';
        echo '<td colspan="6" style="font-weight:bold; text-align:left;">F &nbsp; Aménagement de seguia et khetarra Dao Tazakhte Oumramane C.T Ghessate</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td colspan="5" style="font-weight:bold; text-align:right;">SOUS TOTAL H.T. - F -</td>';
        echo '<td style="font-weight:bold; text-align:right;">220,518.53</td>';
        echo '</tr>';
        
        echo '</div>';
        
        exit;
    }
}

// Determine which page to show
$current_page = isset($_GET['page']) ? $_GET['page'] : 'bordereau';
$entreprise_info = $_SESSION['entreprise_info'] ?? [];
$montant_marche = $entreprise_info['montant_marche'] ?? 0;
$selected_items = $selected_items ?? [];
$total_ht = $total_ht ?? 0;
$tva = $tva ?? 0;
$total_ttc = $total_ttc ?? 0;
$retenue_garantie = $retenue_garantie ?? 0;
$montant_net = $montant_net ?? 0;
$articles = $pdo->query("SELECT * FROM bordereaux")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['page']) && $_GET['page'] === 'bordereau') {
    unset($_SESSION['decompte_numero']);
}

if (isset($_GET['page']) && $_GET['page'] === 'decompte' && isset($_GET['new'])) {
    if (!isset($_SESSION['decompte_numero'])) {
        $_SESSION['decompte_numero'] = 1;
    } else {
        $_SESSION['decompte_numero']++;
    }
}
$decompte_numero = $_SESSION['decompte_numero'] ?? 1;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_page === 'bordereau' ? 'Bordereau des Prix' : 'Décompte' ?></title>
    <style>
        body, html {
            margin: 0 !important;
            padding: 0 !important;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2, h3 {
            color: #333;
            margin-bottom: 20px;
        }
        .form-section {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 6px;
            border-left: 4px solid #2196F3;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .form-group {
            flex: 1;
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-group textarea {
            height: 60px;
            resize: vertical;
        }
        .small-input {
            width: 100px !important;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            color: #333;
        }
        .btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 10px;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #45a049;
        }
        .btn-remove {
            background: #f44336;
            padding: 8px 16px;
            font-size: 12px;
        }
        .btn-remove:hover {
            background: #d32f2f;
        }
        .btn-primary {
            background: #2196F3;
        }
        .btn-primary:hover {
            background: #0b7dda;
        }
        .btn-secondary {
            background: #FF9800;
        }
        .btn-secondary:hover {
            background: #F57C00;
        }
        .actions {
            text-align: center;
            margin-top: 30px;
        }
        .error {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
        }
        .recapitulation {
            margin-top: 30px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
        }
        .recapitulation table {
            width: 50%;
            margin-left: auto;
        }
        .recapitulation .total {
            font-weight: bold;
            background: #e7f3fe;
        }
        .nav-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .nav-tabs a {
            padding: 10px 20px;
            text-decoration: none;
            color: #333;
            background: #f1f1f1;
            margin-right: 5px;
            border-radius: 4px 4px 0 0;
        }
        .nav-tabs a.active {
            background: #2196F3;
            color: white;
        }
        @media print {
            .no-print, .actions, .nav-tabs {
                display: none;
            }
            body {
                background: none;
            }
            .container {
                box-shadow: none;
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }
            @page {
                margin: 10mm;
            }
        }
    
    @media print {
        .no-print, .no-print * {
            display: none !important;
        }
        body {
            background: none !important;
        }
    }

    .objet-wrap {
        display: inline-block;
        max-width: 90%;
        word-break: break-word;
        white-space: pre-line;
    }

    /* Reduce left margin for decompte page */
    .decompte-page .container {
        padding-left: 10px;
    }

    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body class="<?= $current_page === 'decompte' ? 'decompte-page' : '' ?>">
    <div class="container">
        <div class="nav-tabs">
            <a href="?page=bordereau" class="<?= $current_page === 'bordereau' ? 'active' : '' ?>">Bordereau</a>
            <a href="?page=decompte" class="<?= $current_page === 'decompte' ? 'active' : '' ?>">Décompte</a>
        </div>
        
        <?php if ($current_page === 'bordereau'): ?>
        <h2>Bordereau des Prix</h2>
        
        <form method="post" id="bordereau-form">
            <div class="form-section">
                <h3>Informations de l'Entreprise</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom de l'entreprise *:</label>
                        <input type="text" name="nom_entreprise" value="<?= htmlspecialchars($entreprise_info['nom_entreprise'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>RC N°:</label>
                        <input type="text" name="rc_numero" value="<?= htmlspecialchars($entreprise_info['rc_numero'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>CNSS N°:</label>
                        <input type="text" name="cnss_numero" value="<?= htmlspecialchars($entreprise_info['cnss_numero'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Patente N°:</label>
                        <input type="text" name="patente_numero" value="<?= htmlspecialchars($entreprise_info['patente_numero'] ?? '') ?>">
                    </div>
                     <div class="form-group">
                        <label> A :</label>
                        <input type="text" name="lieu" value="<?= htmlspecialchars($entreprise_info['lieu'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Compte Bancaire:</label>
                    <input type="text" name="compte_bancaire" value="<?= htmlspecialchars($entreprise_info['compte_bancaire'] ?? '') ?>">
                </div>
            </div>

            <div class="form-section">
                <h3>Informations du Marché</h3>
                <div class="form-group">
                    <label>Objet du marché:</label>
                    <textarea name="objet_marche" placeholder="Travaux d'aménagement..."><?= htmlspecialchars($entreprise_info['objet_marche'] ?? '') ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Numéro de marché:</label>
                        <input type="text" name="numero_marche" value="<?= htmlspecialchars($entreprise_info['numero_marche'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Date du marché:</label>
                        <input type="date" name="date_marche" value="<?= htmlspecialchars($entreprise_info['date_marche'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Montant de l'acompte :</label>
                        <input type="text" name="montant_marche" value="<?= htmlspecialchars($entreprise_info['montant_marche'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Imputation source financement:</label>
                        <input type="text" name="imputation_source" value="<?= htmlspecialchars($entreprise_info['imputation_source'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <h3>Articles du Bordereau</h3>
            <table id="bordereau-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">N°</th>
                        <th>Désignation des travaux</th>
                        <th style="width: 100px;">Quantité</th>
                        <th style="width: 80px;">Unité</th>
                        <th style="width: 120px;">Prix unitaire (DH)</th>
                        <th style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($articles)): ?>
                    <tr>
                        <td><input type="text" name="numero[]" class="small-input"></td>
                        <td><input type="text" name="designation[]" required></td>
                        <td><input type="number" name="quantite[]" step="0.01" min="0" value="1" class="small-input"></td> 
                        <td><input type="text" name="unite[]" class="small-input" placeholder="m3, kg..."></td>
                        <td><input type="number" name="prix_unitaire[]" step="0.01" min="0" class="small-input"></td>
                        <td><button type="button" class="btn btn-remove">Supprimer</button></td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($articles as $index => $article): ?>
                        <tr>
                            <td><input type="text" name="numero[]" class="small-input" value="<?= htmlspecialchars($article['numero']) ?>"></td>
                            <td><input type="text" name="designation[]" required value="<?= htmlspecialchars($article['designation']) ?>"></td>
                            <td><input type="number" name="quantite[]" step="0.01" min="0" value="<?= htmlspecialchars($article['quantite'] ?? 1) ?>" class="small-input"></td> 
                            <td><input type="text" name="unite[]" class="small-input" placeholder="m3, kg..." value="<?= htmlspecialchars($article['unite']) ?>"></td>
                            <td><input type="number" name="prix_unitaire[]" step="0.01" min="0" class="small-input" value="<?= htmlspecialchars($article['prix_unitaire']) ?>"></td>
                            <td><button type="button" class="btn btn-remove">Supprimer</button></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="actions">
                <button type="button" id="add-row" class="btn btn-secondary">Ajouter une ligne</button>
                <button type="submit" name="save_bordereau" class="btn btn-primary">Enregistrer et Passer au Décompte</button>
            </div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Ajouter une nouvelle ligne
                document.getElementById('add-row').addEventListener('click', function() {
                    const tbody = document.querySelector('#bordereau-table tbody');
                    const newRow = document.createElement('tr');
                    
                    newRow.innerHTML = `
                        <td><input type="text" name="numero[]" class="small-input"></td>
                        <td><input type="text" name="designation[]" required></td>
                        <td><input type="number" name="quantite[]" step="0.01" min="0" value="1" class="small-input"></td>
                        <td><input type="text" name="unite[]" class="small-input" placeholder="m3, kg..."></td>
                        <td><input type="number" name="prix_unitaire[]" step="0.01" min="0" class="small-input"></td>
                        <td><button type="button" class="btn btn-remove">Supprimer</button></td>
                    `;
                    
                    tbody.appendChild(newRow);
                });
                
                // Supprimer une ligne
                document.addEventListener('click', function(e) {
                    if (e.target.classList.contains('btn-remove')) {
                        const row = e.target.closest('tr');
                        const tbody = row.closest('tbody');
                        if (tbody.querySelectorAll('tr').length > 1) {
                            row.remove();
                        } else {
                            alert("Vous devez avoir au moins une ligne dans le bordereau.");
                        }
                    }
                });

                // Validation du formulaire
                document.getElementById('bordereau-form').addEventListener('submit', function(e) {
                    const designations = document.querySelectorAll('input[name="designation[]"]');
                    let hasValidRow = false;
                    
                    designations.forEach(function(input) {
                        if (input.value.trim() !== '') {
                            hasValidRow = true;
                        }
                    });
                    
                    if (!hasValidRow) {
                        e.preventDefault();
                        alert('Veuillez remplir au moins une ligne du bordereau.');
                    }
                });
            });
        </script>

        <?php elseif ($current_page === 'decompte'): ?>
        
        <?php if (!isset($show_decompte)): ?>
        <h2>Sélection des Articles pour le Décompte</h2>
        
        <div class="entreprise-info">
            <h3>Informations de l'Entreprise</h3>
            <p><strong>Nom:</strong> <?= htmlspecialchars($entreprise_info['nom_entreprise'] ?? '') ?></p>
            <p><strong>RC N°:</strong> <?= htmlspecialchars($entreprise_info['rc_numero'] ?? '') ?></p>
            <p><strong>CNSS N°:</strong> <?= htmlspecialchars($entreprise_info['cnss_numero'] ?? '') ?></p>
            <p><strong>Patente N°:</strong> <?= htmlspecialchars($entreprise_info['patente_numero'] ?? '') ?></p>
            <p><strong>Lieu:</strong> <?= htmlspecialchars($entreprise_info['lieu'] ?? '') ?></p>
            <p><strong>Compte Bancaire:</strong> <?= htmlspecialchars($entreprise_info['compte_bancaire'] ?? '') ?></p>
        </div>
        
        <div class="form-section">
            <h3>Informations du Marché</h3>
            <p><strong>Objet:</strong></p>
            <div style="font-size:14px; margin-bottom: 10px; text-align:left;">
                <span style="font-weight:bold;">Objet :</span>
                <span style="font-weight:bold;">
                    <?= nl2br(htmlspecialchars($entreprise_info['objet_marche'])) ?>
                </span>
            </div>
            <p><strong>Numéro:</strong> <?= htmlspecialchars($entreprise_info['numero_marche'] ?? '') ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($entreprise_info['date_marche'] ?? '') ?></p>
            <p><strong>Montant de l'acompte:</strong> <?= number_format($montant_marche, 2) ?> DH</p>
        </div>
        
        <form method="post">
            <table>
                <thead>
                    <tr>
                        <th>Sélection</th>
                        <th>N°</th>
                        <th>Désignation</th>
                        <th>Unité</th>
                        <th>Prix unitaire (DH)</th>
                        <th>Quantité</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><input type="checkbox" name="items[<?= $article['id'] ?>][selected]"></td>
                        <td><?= htmlspecialchars($article['numero']) ?></td>
                        <td><?= htmlspecialchars($article['designation']) ?></td>
                        <td><?= htmlspecialchars($article['unite']) ?></td>
                        <td><?= number_format($article['prix_unitaire'], 2) ?></td>
                        <td><input type="number" name="items[<?= $article['id'] ?>][quantite]" step="0.01" min="0" class="small-input" value="0"></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="actions">
                <button type="submit" name="generate_decompte" class="btn btn-primary">Générer le Décompte</button>
                <a href="?page=bordereau" class="btn">Modifier le Bordereau</a>
            </div>
        </form>
        
        <?php else: ?>
        <?php if ($show_decompte ?? false): ?>
        <div id="contenuPDF">
            <!-- Header -->
            <div style="width:100%; margin-top: 20px;">
                <div style="float:left; width:60%; font-size:14px; text-align:center; line-height:1.2;">
                    ROYAUME DU MAROC<br>
                    MINISTERE DE L'AGRICULTURE,<br>
                    DE LA PECHE MARITIME,DU<br>
                    DEVELOPPEMENT RURAL ET DES EAUX ET FORETS<br>
                    OFFICE REGIONAL DE MISE EN VALEUR<br>
                    AGRICOLE DE OUARZAZATE
                </div>
                <div style="float:right; width:38%; text-align:right; font-size:13px; line-height:1.2;">
                    N° FICHE DE DEPENSE<br>
                    EXERCICE 2024<br>
                    PARTIE<br>
                    CHAPITRE ARTICLE<br>
                    PARAGRAPHE<br>
                    <span style="display:inline-block; margin-top:12px; font-size:12px; font-weight:bold;">
                        <?= htmlspecialchars($entreprise_info['imputation_source'] ?? '') ?>
                    </span>
                </div>
                <div style="clear:both;"></div>
            </div>
            <!-- Marché N° -->
            <div style="text-align:center; font-weight:bold; font-size:16px; margin: 10px 0 25px 0; text-decoration:underline;">
                Marché N°<?= htmlspecialchars($entreprise_info['numero_marche']) ?>/OR/OZ
            </div>
            <!-- Objet -->
            <div style="font-size:14px; margin-bottom: 35px; text-align:left;">
                <span style="font-weight:bold;">Objet :</span>
                <span style="font-weight:bold;">
                    <?= nl2br(htmlspecialchars($entreprise_info['objet_marche'])) ?>
                </span>
            </div>
            <!-- Company and Amount Info -->
            <div style="width:100%; margin-bottom: 30px;">
                <div style="float:left; width:60%; font-size:14px;">
                    <span style="font-weight:bold;">M. </span><?= htmlspecialchars($entreprise_info['nom_entreprise']) ?><br>
                    <span style="font-weight:bold;">A. </span><?= htmlspecialchars($entreprise_info['lieu'] ?? '') ?>
                </div>
                <div style="float:right; width:38%; text-align:right; font-size:14px;">
                    <span style="font-weight:bold;">Montant de l'acompte</span><br>
                    <span style="font-weight:bold;"><?= number_format($montant_marche, 2) ?> DHS</span>
                </div>
                <div style="clear:both;"></div>
            </div>
            <!-- Legal and Bank Info -->
            <div style="font-size:14px; margin-bottom: 18px;">
                <span style="font-weight:bold;">R.C. N° :</span> <?= htmlspecialchars($entreprise_info['rc_numero']) ?> A <?= htmlspecialchars($entreprise_info['lieu'] ?? '') ?><br>
                <span style="font-weight:bold;">INFORMATION BANCAIRE :</span> <?= htmlspecialchars($entreprise_info['compte_bancaire']) ?>
            </div>
            <!-- CNSS and PATENTE -->
            <div style="font-size:14px; margin-bottom: 18px;">
                <span style="font-weight:bold;">C.N.S.S N° :</span> <?= htmlspecialchars($entreprise_info['cnss_numero']) ?><br>
                <span style="font-weight:bold;">PATENTE N° :</span> <?= htmlspecialchars($entreprise_info['patente_numero']) ?>
            </div>
            <!-- Approval Line -->
            <div style="font-size:13px; font-style:italic; margin-bottom: 18px;">
                Marché O.R.M.V.A.O. Approuvé le <?= htmlspecialchars($entreprise_info['date_marche']) ?> par Le Directeur de l'Office Régional de Mise en Valeur Agricole de <?= htmlspecialchars($entreprise_info['lieu'] ?? '') ?>
            </div>
        </div>
        <div style="margin: 30px 0 10px 0;">
            <div style="text-align:center; font-weight:bold; text-decoration:underline; font-size:15px; margin: 20px 0 5px 0;">
                DECOMPTE PROVISOIRE N° <?= $decompte_numero ?>
            </div>
            <div style="text-align:center; font-size:13px; margin-bottom:10px;">
                des prestations exécutées et des dépenses faites à la date du <?= htmlspecialchars($entreprise_info['date_marche']) ?>
            </div>
        </div>
        <table border="1" style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom: 20px;">
            <thead>
                <tr>
                    <th style="padding:4px;">N° PRIX</th>
                    <th style="padding:4px;">DESIGNATIONS DES TRAVAUX</th>
                    <th style="padding:4px;">Unité</th>
                    <th style="padding:4px;">Quantité</th>
                    <th style="padding:4px;">Prix unitaire en DH<br>(hors TVA)</th>
                    <th style="padding:4px;">Prix total<br>(DH)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($selected_items as $item): ?>
                <tr>
                    <td style="padding:4px; text-align:center;"><?= htmlspecialchars($item['numero']) ?></td>
                    <td style="padding:4px;"><?= htmlspecialchars($item['designation']) ?></td>
                    <td style="padding:4px; text-align:center;"><?= htmlspecialchars($item['unite']) ?></td>
                    <td style="padding:4px; text-align:right;"><?= htmlspecialchars($item['quantite']) ?></td>
                    <td style="padding:4px; text-align:right;"><?= number_format($item['prix_unitaire'], 2) ?></td>
                    <td style="padding:4px; text-align:right;"><?= number_format($item['prix_total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <table border="1" style="width:100%; border-collapse:collapse; font-size:13px; margin-top: 20px;">
            <tr>
                <td colspan="2" style="font-style:italic; text-align:center;">RECAPITULATION</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">TOTAL GLOBAL HORS TAXES</td>
                <td style="text-align:right; font-weight:bold;"><?= number_format($total_ht, 2) ?> DH</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">MONTANT DE LA TVA 20 %</td>
                <td style="text-align:right; font-weight:bold;"><?= number_format($tva, 2) ?> DH</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">TOTAL GLOBAL TTC</td>
                <td style="text-align:right; font-weight:bold;"><?= number_format($total_ttc, 2) ?> DH</td>
            </tr>
        </table>
        <div class="actions no-print" style="margin-top: 20px;">
            <button type="button" onclick="window.print()" class="btn btn-primary no-print">Imprimer</button>
            <a href="?page=decompte&new=1" class="btn">Nouveau Décompte</a>
            <a href="?page=bordereau" class="btn">Modifier Bordereau</a>
        </div>
        <?php endif; ?>
        
        <?php endif; ?>
        
        <?php endif; ?>
    </div>
    <script>
async function telechargerPDF() {
    const { jsPDF } = window.jspdf;
    const original = document.getElementById("contenuPDF");
    const clone = original.cloneNode(true);

    clone.querySelectorAll('.no-print, button').forEach(el => el.remove());

    // Set the width to match the original for html2canvas
    clone.style.width = original.offsetWidth + "px";
    clone.style.position = "absolute";
    clone.style.left = "-9999px";
    document.body.appendChild(clone);

    try {
        const canvas = await html2canvas(clone, { scale: 2 });
        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF({
            orientation: "portrait",
            unit: "pt",
            format: "a4"
        });
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Calculate the image height to keep aspect ratio
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pageWidth;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        // Center the image vertically if it's shorter than the page
        const y = pdfHeight < pageHeight ? (pageHeight - pdfHeight) / 2 : 0;

        pdf.addImage(imgData, "PNG", 0, y, pdfWidth, pdfHeight);
        pdf.save("decompte.pdf");
    } catch (error) {
        alert("Erreur lors de la génération du PDF.");
        console.error("Erreur:", error);
    } finally {
        document.body.removeChild(clone);
    }
}
</script>
</body>
</html>