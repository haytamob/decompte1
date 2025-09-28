<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Portail Marché - ORMVA</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
      display: flex;
      flex-direction: column;
      color: #3a4a56;
      overflow-x: hidden;
    }

    /* Header with subtle animation */
    header {
      background: #fefefe;
      padding: 10px 20px;
      color: #2f4858;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: relative;
      z-index: 10;
      transform: translateY(-10px);
      animation: slideDown 0.6s cubic-bezier(0.23, 1, 0.32, 1) forwards;
    }

    @keyframes slideDown {
      0% { transform: translateY(-10px); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
    }

    header img {
      height: 60px;
      width: auto;
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
      transition: all 0.4s ease;
    }

    header:hover img {
      transform: scale(1.03) rotate(1deg);
    }

    header h1 {
      font-size: 1.5rem;
      font-weight: 600;
      flex-grow: 1;
      text-align: center;
      margin-right: 60px;
      position: relative;
    }

    header h1::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: #2f4858;
      transition: width 0.5s ease;
    }

    header:hover h1::after {
      width: 80%;
    }

    header .decoration {
      position: absolute;
      top: 10px;
      right: 20px;
      font-style: italic;
      font-size: 13px;
      color: #7a8b95;
      animation: fadeIn 1.5s ease-out 0.3s forwards;
      opacity: 0;
    }

    @keyframes fadeIn {
      to { opacity: 1; }
    }

    main {
      flex: 1;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 40px;
      padding: 60px 20px;
      perspective: 1200px;
    }

    .card {
      background: #ffffff;
      width: 400px;
      height: 550px;
      border-radius: 16px;
      box-shadow: 0 6px 15px rgba(58, 74, 86, 0.1);
      text-align: center;
      padding: 30px 25px;
      cursor: pointer;
      transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      opacity: 0;
      position: relative;
      overflow: hidden;
      transform: translateY(20px);
      animation: cardFloat 8s ease-in-out infinite;
      animation-delay: calc(var(--delay) * 0.2s);
    }

    .card:nth-child(1) { --delay: 1; }
    .card:nth-child(2) { --delay: 2; }
    .card:nth-child(3) { --delay: 3; }

    @keyframes cardFloat {
      0%, 100% { transform: translateY(0) rotate(0.5deg); }
      50% { transform: translateY(-8px) rotate(-0.5deg); }
    }

    .card::before {
      content: "";
      position: absolute;
      top: -40px;
      left: -40px;
      width: 120px;
      height: 120px;
      background: linear-gradient(120deg, rgba(168, 192, 191, 0.2), rgba(120, 140, 140, 0.1));
      border-radius: 50%;
      filter: blur(30px);
      z-index: 0;
      transition: all 0.6s ease;
    }

    .card:hover {
      box-shadow: 0 20px 40px rgba(58, 74, 86, 0.25);
      transform: translateY(-10px) scale(1.03) !important;
      animation: none;
    }

    .card:hover::before {
      top: -50px;
      left: -50px;
      width: 200px;
      height: 200px;
      background: linear-gradient(120deg, rgba(168, 192, 191, 0.3), rgba(120, 140, 140, 0.2));
    }

    .card .icon {
      font-size: 48px;
      color: #4a6b7c;
      margin-bottom: 18px;
      transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      display: inline-block;
      text-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .card:hover .icon {
      color: #2f4858;
      transform: scale(1.2) rotate(10deg);
      text-shadow: 0 6px 12px rgba(47,72,88,0.2);
    }

    .card h3 {
      font-size: 22px;
      margin-bottom: 14px;
      font-weight: 600;
      position: relative;
      display: inline-block;
    }

    .card h3::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: #a8c0bf;
      transition: width 0.5s ease;
    }

    .card:hover h3::after {
      width: 100%;
    }

    .card p {
      font-size: 15px;
      color: #586f7c;
      transition: color 0.3s ease;
    }

    .card:hover p {
      color: #3a4a56;
    }

    .card button {
      margin-top: 20px;
      padding: 10px 28px;
      border-radius: 30px;
      border: none;
      background: linear-gradient(to right, #a8c0bf, #8fa9a8);
      color: #fff;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      z-index: 1;
      box-shadow: 0 4px 10px rgba(168,192,191,0.4);
    }

    .card button::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, #2f4858, #3a5a6b);
      transition: all 0.5s ease;
      z-index: -1;
    }

    .card button:hover {
      box-shadow: 0 6px 15px rgba(47,72,88,0.4);
      transform: translateY(-3px);
    }

    .card button:hover::before {
      left: 0;
    }

    .card button span {
      position: relative;
      z-index: 2;
      transition: all 0.3s ease;
    }

    .card button:hover span {
      letter-spacing: 1px;
      color: #a8c0bf;
    }

    /* Floating particles background */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }

    .particle {
      position: absolute;
      background: rgba(168, 192, 191, 0.15);
      border-radius: 50%;
      animation: float 15s infinite linear;
    }

    @keyframes float {
      0% {
        transform: translateY(0) translateX(0) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 1;
      }
      90% {
        opacity: 0.7;
      }
      100% {
        transform: translateY(-100vh) translateX(100px) rotate(360deg);
        opacity: 0;
      }
    }

    /* Hover ripple effect */
    .ripple {
      position: absolute;
      border-radius: 50%;
      background: rgba(168, 192, 191, 0.3);
      transform: scale(0);
      animation: ripple 0.6s linear;
      pointer-events: none;
    }

    @keyframes ripple {
      to {
        transform: scale(2.5);
        opacity: 0;
      }
    }

    @media (max-width: 768px) {
      main {
        flex-direction: column;
        padding: 40px 10px;
      }
      .card {
        width: 90%;
      }
      header h1 {
        margin-right: 0;
        font-size: 1.3rem;
      }
    }
  </style>
</head>
<body>

  <!-- Floating particles background -->
  <div class="particles" id="particles"></div>

  <header>
    <img src="../img/logo_ormvao-removebg-preview.png" alt="Logo ORMVA">
    <h1>Plateforme des Marchés Publics</h1>
    <div class="decoration">Bienvenue</div>
  </header>

  <main>
    

  <div class="card" onclick="navigateTo('bordereau_exel.php')" tabindex="0">
  <div class="icon"><i class="fa-solid fa-file-excel"></i></div>
  <h3>Ajouter un Bordereau (Excel)</h3>
  <p>Importez automatiquement un bordereau des prix depuis un fichier Excel.</p>
  <p class="text-muted">Ce bordereau sera utilisé pour générer un décompte de vos travaux.</p>
  <button><span>En savoir plus</span></button>
</div>

<!-- Ajouter un bordereau manuellement -->
<div class="card" onclick="navigateTo('bordereau.php')" tabindex="0">
  <div class="icon"><i class="fa-solid fa-pen-to-square"></i></div>
  <h3>Ajouter un Bordereau (Manuel)</h3>
  <p>Ajoutez les lignes de votre bordereau des prix une par une manuellement.</p>
  <p class="text-muted">Ce bordereau sera utilisé pour générer un décompte précis.</p>
  <button><span>En savoir plus</span></button>
</div>

    <div class="card" onclick="navigateTo('dashboard.php')" tabindex="0">
      <div class="icon"><i class="fa-solid fa-chart-line"></i></div>
      <h3>Tableau de Bord</h3>
      <p>Suivez l'état d'avancement des projets de manière visuelle et synthétique grâce à ce tableau de bord interactif.</p>
      <button><span>En savoir plus</span></button>
    </div>
  </main>

  <script>
    function navigateTo(page) {
      window.location.href = page;
    }

    // Animate cards on load
    document.querySelectorAll('.card').forEach((card, index) => {
      setTimeout(() => {
        card.style.opacity = 1;
        card.style.transform = 'translateY(0)';
      }, 300 * index);
    });

    // Create floating particles
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 20;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Random properties
        const size = Math.random() * 15 + 5;
        const posX = Math.random() * 100;
        const duration = Math.random() * 20 + 10;
        const delay = Math.random() * 5;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${posX}%`;
        particle.style.animationDuration = `${duration}s`;
        particle.style.animationDelay = `${delay}s`;
        
        particlesContainer.appendChild(particle);
      }
    }
    
    // Create ripple effect on click
    document.querySelectorAll('.card').forEach(card => {
      card.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;
        
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });
    
    // Initialize particles when page loads
    window.addEventListener('load', createParticles);
  </script>

</body>
</html>