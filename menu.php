<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Agenda - Menu</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      min-height: 100vh;
      background: url('purple-calendar-clock-icon-3d-reminder-notification-concept-website-ui-purple-background-3d-rendering-illustration.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      flex-direction: column;
      color: #003366;
    }

    .overlay {
      background: none
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px 20px;
    }

    .top-bar {
      width: 100%;
      background: rgba(0, 119, 204, 0.9);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 25px;
      flex-wrap: wrap;
    }

    .top-bar h1 {
      font-size: 24px;
      letter-spacing: 1px;
      margin: 5px 0;
    }

    .logout-btn {
      background-color: white;
      color: #0077cc;
      padding: 8px 16px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      font-size: 14px;
      transition: background-color 0.3s;
    }

    .logout-btn:hover {
      background-color: #e0e0e0;
    }

    .welcome {
      margin-top: 40px;
      text-align: center;
    }

    .welcome h2 {
      font-size: 32px;
      font-weight: bold;
      color:white;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }

    .welcome p {
      font-size: 18px;
      color: white;
    }

    .date-box {
      margin: 20px 0;
      padding: 10px 20px;
      background: #0077cc;
      color: white;
      border-radius: 10px;
      font-size: 16px;
    }

    .menu {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      width: 100%;
      max-width: 400px;
    }

    .btn {
      display: block;
      width: 100%;
      text-align: center;
      padding: 15px;
      background: #0077cc;
      color: white;
      border-radius: 8px;
      font-size: 18px;
      font-weight: bold;
      text-decoration: none;
      transition: background-color 0.3s, transform 0.2s;
    }

    .btn:hover {
      background-color: #005fa3;
      transform: translateY(-3px);
    }

    footer {
      text-align: center;
      padding: 20px 10px;
      font-size: 16px;
      background: rgba(0, 0, 0, 0.05);
      margin-top: auto;
      color: #555;
      font-style: italic;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .menu {
        width: 90%;
      }

      .top-bar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .top-bar h1 {
        font-size: 20px;
      }

      .logout-btn {
        align-self: flex-end; }
  </style>
</head>

<body>
  <div class="top-bar">
    <h1>Bienvenue dans votre agenda</h1>
    <a href="logout.php" class="logout-btn">Déconnexion</a>
  </div>

  <div class="overlay">

    <div class="welcome">
      <h2>Bienvenue !</h2>
      <p>Gérez votre temps et vos activités efficacement.</p>
    </div>

    <div class="date-box">
      <script>
        const today = new Date();
        document.write(today.toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
      </script>
    </div>

    <div class="menu">
      <a href="mon_agenda.php" class="btn">Mon Agenda</a>
      <a href="mon_departement.php" class="btn">Mon Département</a>
      <a href="departements.php" class="btn">Départements</a>
      <a href="blocnotes.php" class="btn">Mes notes</a>
      
    </div>
    
  </div>

  <footer>
    « Qui veut accomplir de grandes choses doit savoir s'organiser. »
  </footer>
</body>
</html>
