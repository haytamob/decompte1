<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>📁 Importer Bordereau</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Font: Tajawal -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
  <!-- Icons (Bootstrap Icons) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Tajawal', sans-serif;
      background: linear-gradient(135deg, #e6f4ea, #ffffff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 128, 0, 0.1);
      padding: 30px;
      width: 100%;
      max-width: 500px;
      background: #ffffff;
    }

    .card h2 {
      color: #198754;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .form-label {
      font-weight: 600;
      margin-top: 10px;
    }

    .form-control:focus {
      border-color: #198754;
      box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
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

    .navbar {
      position: absolute;
      top: 0;
      width: 100%;
      background: #198754;
      color: #fff;
    }

    .navbar-brand {
      color: #fff;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <!-- Header avec logo -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="bi bi-bank"></i> ORMVA - Gestion des Marchés
      </a>
    </div>
  </nav>

  <div class="card mt-5">
    <h2 class="text-center"><i class="bi bi-file-earmark-excel"></i> Importer un Bordereau</h2>
    
    <form action="upload.php" method="POST" enctype="multipart/form-data">
      
      <div class="mb-3">
        <label for="nom_marche" class="form-label"><i class="bi bi-pencil-square"></i> Nom du Marché</label>
        <input type="text" id="nom_marche" name="nom_marche" class="form-control" placeholder="Ex: Réhabilitation Canal A" required>
      </div>

      <div class="mb-3">
        <label for="numero_marche" class="form-label"><i class="bi bi-hash"></i> Numéro du Marché</label>
        <input type="text" id="numero_marche" name="numero_marche" class="form-control" placeholder="Ex: 2025-001" required>
      </div>

      <div class="mb-3">
        <label for="bp_file" class="form-label"><i class="bi bi-upload"></i> Fichier Excel</label>
        <input type="file" id="bp_file" name="bp_file" class="form-control" accept=".xlsx,.xls" required>
      </div>

      <button type="submit" class="btn btn-success w-100">
        ✅ Téléverser Bordereau
      </button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
