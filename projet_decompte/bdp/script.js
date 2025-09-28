document.addEventListener('DOMContentLoaded', function () {
  // Bar Chart
  const ctx1 = document.getElementById('barChart').getContext('2d');
  new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: ['Projet A', 'Projet B', 'Projet C'],
      datasets: [{
        label: 'Avancement (%)',
        data: [70, 55, 85],
        backgroundColor: ['#0b5394', '#7c63bc', '#2d204c']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: true,
          text: 'Avancement des Projets',
          color: '#000'
        },
        legend: {
          labels: { color: '#000' }
        }
      },
      scales: {
        x: { ticks: { color: '#000' } },
        y: { ticks: { color: '#000' } }
      }
    }
  });

  // Pie Chart
  const ctx2 = document.getElementById('pieChart').getContext('2d');
  new Chart(ctx2, {
    type: 'pie',
    data: {
      labels: ['Terminé', 'En cours', 'En attente'],
      datasets: [{
        data: [40, 35, 25],
        backgroundColor: ['#57b2bf', '#114371', '#d1d9e1']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: true,
          text: 'Répartition des Projets',
          color: '#000'
        },
        legend: {
          labels: { color: '#000' }
        }
      }
    }
  });

  // Filtres
  const searchInput = document.getElementById('searchInput');
  const filterType = document.getElementById('filterType');
  const filterStatus = document.getElementById('filterStatus');
  const sortBy = document.getElementById('sortBy');
  const items = document.querySelectorAll('.consultation-item');

  function filterCards() {
    const search = searchInput.value.toLowerCase();
    const type = filterType.value;
    const status = filterStatus.value;

    items.forEach(item => {
      const title = item.getAttribute('data-title').toLowerCase();
      const org = item.getAttribute('data-org').toLowerCase();
      const itemType = item.getAttribute('data-type');
      const itemStatus = item.getAttribute('data-status');

      const match = (!type || itemType === type) &&
                    (!status || itemStatus === status) &&
                    (title.includes(search) || org.includes(search));

      item.style.display = match ? '' : 'none';
    });
  }

  function sortCards() {
    const sortValue = sortBy.value;
    const container = document.getElementById('consultationList');
    const visibleItems = Array.from(items).filter(item => item.style.display !== 'none');

    const sortedItems = visibleItems.sort((a, b) => {
      if (sortValue.includes('date')) {
        return sortValue === 'date-asc'
          ? new Date(a.dataset.date) - new Date(b.dataset.date)
          : new Date(b.dataset.date) - new Date(a.dataset.date);
      } else {
        return sortValue === 'budget-asc'
          ? parseFloat(a.dataset.budget) - parseFloat(b.dataset.budget)
          : parseFloat(b.dataset.budget) - parseFloat(a.dataset.budget);
      }
    });

    sortedItems.forEach(el => container.appendChild(el));
  }

  searchInput.addEventListener('input', () => {
    filterCards();
    sortCards();
  });

  filterType.addEventListener('change', () => {
    filterCards();
    sortCards();
  });

  filterStatus.addEventListener('change', () => {
    filterCards();
    sortCards();
  });

  sortBy.addEventListener('change', () => {
    sortCards();
  });
});
