<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard ORMVA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="background">
        <div class="content">
            <!-- Graphiques -->
        <div class="text-center mb-5">
  <h1 class="section-title"><i class="bi bi-bar-chart-line-fill"></i> Vue d'ensemble</h1>
  <h1 class="mb-4 text-center">Dashboard ORMVA</h1>

  <div class="container">
    <div class="row justify-content-between">
      <div class="col-md-6 d-flex justify-content-center">
        <div class="chart-container">
          <canvas id="barChart"></canvas>
        </div>
      </div>
      <div class="col-md-6 d-flex justify-content-center">
        <div class="chart-container">
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>


            <!-- Filtres & Consultations -->
            <div class="text-center my-5">
                <h2 class="section-title"><i class="bi bi-file-earmark-text-fill"></i> Consultations & Appels d'offres
                </h2>
                <p class="text-black">Filtrer, trier et consulter les projets en cours</p>
            </div>

            <!-- Filtres -->
            <div class="filters-container mb-4 container">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <input type="text" class="form-control" id="searchInput"
                            placeholder="Recherche par titre ou organisation">
                    </div>
                    <div class="col-md-3 mb-2">
                        <select id="filterType" class="form-select">
                            <option value="">Tous les types</option>
                            <option value="AO">Appel d'offres</option>
                            <option value="Avis">Avis</option>
                            <option value="Consultation">Consultation</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <select id="filterStatus" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="open">En cours</option>
                            <option value="closing">Terminé</option>
                            <option value="closed">>En attente</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select id="sortBy" class="form-select">
                            <option value="date-asc">Date ↑</option>
                            <option value="date-desc">Date ↓</option>
                            <option value="budget-asc">Budget ↑</option>
                            <option value="budget-desc">Budget ↓</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Liste des consultations -->
            <div class="container">
                <div class="row g-4" id="consultationList">
                    <!-- Projet 1 -->
                    <div class="col-md-4 consultation-item" data-type="AO" data-status="open" data-date="2025-07-10"
                        data-budget="500000" data-title="Aménagement" data-org="ORMVA">
                        <div class="card-consultation p-4 shadow-sm border-start border-4 rounded">
                            <h5>Travaux d'aménagement du canal</h5>
                            <p class="text-muted mb-1"><strong>Organisation:</strong> ORMVA</p>
                            <p class="mb-1"><strong>Budget:</strong> 500 000 DH</p>
                            <p class="mb-2"><strong>Date limite:</strong> 10/07/2025</p>
                            <span class="status-badge status-open">Ouvert</span>
                        </div>
                    </div>

                    <!-- Projet 2 -->
                    <div class="col-md-4 consultation-item" data-type="Consultation" data-status="closing"
                        data-date="2025-07-08" data-budget="35000" data-title="Irrigation" data-org="Service Technique">
                        <div class="card-consultation p-4 shadow-sm border-start border-4 rounded">
                            <h5>Maintenance des systèmes d'irrigation</h5>
                            <p class="text-muted mb-1"><strong>Organisation:</strong> Service Technique</p>
                            <p class="mb-1"><strong>Budget:</strong> 35 000 DH</p>
                            <p class="mb-2"><strong>Date limite:</strong> 08/07/2025</p>
                            <span class="status-badge status-pending">En attente</span>
                        </div>
                    </div>

                    <!-- Projet 3 -->
                    <div class="col-md-4 consultation-item" data-type="Avis" data-status="closed" data-date="2025-06-20"
                        data-budget="80000" data-title="Nettoyage" data-org="Service Logistique">
                        <div class="card-consultation p-4 shadow-sm border-start  border-4 rounded">
                            <h5>Nettoyage des locaux</h5>
                            <p class="text-muted mb-1"><strong>Organisation:</strong> Service Logistique</p>
                            <p class="mb-1"><strong>Budget:</strong> 80 000 DH</p>
                            <p class="mb-2"><strong>Date limite:</strong> 20/06/2025</p>
                            <span class="status-badge status-terminated">Terminé</span>
                        </div>
                    </div>

                    <!-- Projet 4 -->
                    <div class="col-md-4 consultation-item" data-type="AO" data-status="open" data-date="2025-08-01"
                        data-budget="1200000" data-title="Réservoirs" data-org="ORMVA SM">
                        <div class="card-consultation p-4 shadow-sm border-start border-4 rounded">
                            <h5>Construction de réservoirs d’eau</h5>
                            <p class="text-muted mb-1"><strong>Organisation:</strong> ORMVA SM</p>
                            <p class="mb-1"><strong>Budget:</strong> 1 200 000 DH</p>
                            <p class="mb-2"><strong>Date limite:</strong> 01/08/2025</p>
                            <span class="status-badge status-pending">En attente</span>
                        </div>
                    </div>

                    <!-- Projet 5 -->
                    <div class="col-md-4 consultation-item" data-type="Consultation" data-status="open"
                        data-date="2025-07-25" data-budget="120000" data-title="Informatique"
                        data-org="DIR Informatique">
                        <div class="card-consultation p-4 shadow-sm border-start border-4 rounded">
                            <h5>Fourniture de matériel informatique</h5>
                            <p class="text-muted mb-1"><strong>Organisation:</strong> DIR Informatique</p>
                            <p class="mb-1"><strong>Budget:</strong> 120 000 DH</p>
                            <p class="mb-2"><strong>Date limite:</strong> 25/07/2025</p>
                            <span class="status-badge status-terminated">Terminé</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>