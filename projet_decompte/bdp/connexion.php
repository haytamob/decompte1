<?php
// Database Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'projet_decompte';

// Establish connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS $db_name ");
$conn->select_db($db_name);
$create_table_sql = "CREATE TABLE IF NOT EXISTS users (
    ID INT(11) AUTO_INCREMENT PRIMARY KEY,
    Nom_complet VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table_sql);
$admin_email = 'admin@gmail.com';
$stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    
    $nom_complet = 'admin ormvao';
    $password = 'adminadmin';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_stmt = $conn->prepare("INSERT INTO users (Nom_complet, email, password) VALUES (?, ?, ?)");
    $insert_stmt->bind_param("sss", $nom_complet, $admin_email, $hashed_password);
    $insert_stmt->execute();
    $insert_stmt->close();
}
$stmt->close();

// Initialize variables
session_start();
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'login';
$message = '';
$message_type = '';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_submit'])) {
        // Login form processing
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $message = 'Veuillez remplir tous les champs';
            $message_type = 'error';
        } else {
            // Check if user exists
            $stmt = $conn->prepare("SELECT ID, Nom_complet, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $stmt->bind_result($user_id, $nom_complet, $stored_password);
                $stmt->fetch();

                // Verify password
                if (password_verify($password, $stored_password)) {
                    $message = 'Connexion réussie !';
                    $message_type = 'success';
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['email'] = $email;
                    $_SESSION['nom_complet'] = $nom_complet;
                    $_SESSION['loggedin'] = true;
                    
                    // Redirect to dashboard
                    header("Location: home.php");
                    exit();
                } else {
                    $message = 'Mot de passe incorrect.';
                    $message_type = 'error';
                }
            } else {
                $message = 'Email introuvable.';
                $message_type = 'error';
            }
            $stmt->close();
        }
    } elseif (isset($_POST['register_submit'])) {
        // Registration form processing
        $nom_complet = trim($_POST['nom_complet']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($nom_complet) || empty($email) || empty($password) || empty($confirm_password)) {
            $message = 'Veuillez remplir tous les champs';
            $message_type = 'error';
        } elseif ($password !== $confirm_password) {
            $message = 'Les mots de passe ne correspondent pas';
            $message_type = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Adresse email invalide';
            $message_type = 'error';
        } elseif (!isset($_POST['terms'])) {
            $message = 'Veuillez accepter les conditions d\'utilisation';
            $message_type = 'error';
        } else {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = 'Cet email est déjà utilisé !';
                $message_type = 'error';
            } else {
                // Hash password securely
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user
                $stmt = $conn->prepare("INSERT INTO users (Nom_complet, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nom_complet, $email, $hashed_password);

                if ($stmt->execute()) {
                    $message = 'Compte créé avec succès !';
                    $message_type = 'success';
                    echo '<script>alert("Inscription réussie !");</script>';
                    
                    // Auto-login after registration
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['email'] = $email;
                    $_SESSION['nom_complet'] = $nom_complet;
                    $_SESSION['loggedin'] = true;
                    
                    // Redirect to dashboard after 2 seconds
                    header("Location: home.php");
                } else {
                    $message = 'Erreur lors de la création du compte.';
                    $message_type = 'error';
                }
            }
            $stmt->close();
        }
        $current_tab = 'register';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ORMVAO - Connexion | Marchés Publics</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}
body::before {
    content: '';
    position: absolute;
    top: -10px;
    left: -10px;
    right: -10px;
    bottom: -10px;
    background: url('../img/img2.jpeg') center/cover no-repeat fixed;
    z-index: -1;
}
.logo-container {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 150px;
    height: auto;
    z-index: 100;
}
.logo-container img {
    width: 100%;
    height: auto;
}
.login-container {
    width: 360px;
    max-width: 360px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(2px);
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    height: auto;
    min-height: 500px;
}
.form-side {
    padding: 40px 30px;
}
.form-header {
    text-align: center;
    margin-bottom: 30px;
    color: white;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}
.form-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 10px;
}
.form-subtitle {
    font-size: 14px;
    opacity: 0.9;
}
.tabs {
    display: flex;
    margin-bottom: 25px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}
.tab {
    flex: 1;
    padding: 12px;
    text-align: center;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    color: rgba(255,255,255,0.7);
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
}
.tab.active {
    color: white;
    border-bottom-color: white;
}
.tab:hover {
    color: white;
}
.message {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    background: rgba(0,0,0,0.3);
    color: white;
    border-left: 4px solid;
}
.message.success {
    border-color: #4CAF50;
}
.message.error {
    border-color: #F44336;
}
.form-content {
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.form-group {
    margin-bottom: 10px;
}
.form-label {
    display: block;
    color: white;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}
.form-input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: rgba(255,255,255,0.1);
    color: white;
}
.form-input:focus {
    outline: none;
    border-color: white;
    background: rgba(255,255,255,0.2);
    box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
}
.form-input::placeholder {
    color: rgba(255,255,255,0.5);
}
.checkbox-group {
    display: flex;
    align-items: flex-start;
    margin: 18px 0;
}
.checkbox {
    margin-right: 10px;
    margin-top: 2px;
}
.checkbox-label {
    font-size: 13px;
    color: rgba(255,255,255,0.8);
    line-height: 1.4;
}
.checkbox-label a {
    color: white;
    text-decoration: none;
    font-weight: 600;
}
.checkbox-label a:hover {
    text-decoration: underline;
}
.submit-btn {
    width: 100%;
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    padding: 14px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
    backdrop-filter: blur(5px);
}
.submit-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}
.submit-btn:active {
    transform: translateY(0);
}
.forgot-password {
    text-align: center;
    margin-top: 18px;
}
.forgot-password a {
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}
.forgot-password a:hover {
    text-decoration: underline;
}
.security-badge {
    text-align: center;
    margin-top: 20px;
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
}
.security-badge::before {
    content: '🔒';
    margin-right: 5px;
}
</style>
</head>
<body>
    <div class="logo-container"> 
        <img src="../img/logo_ormvao-removebg-preview.png" alt="ORMVAO Logo">
    </div>
    <div class="login-container">
        <div class="form-side">
            <div class="form-header">
                <h2 class="form-title">
                    <?php echo $current_tab === 'register' ? 'Créer un Compte' : 'Accès Sécurisé'; ?>
                </h2>
                <p class="form-subtitle">
                    <?php echo $current_tab === 'register' ? 'Rejoignez la plateforme ORMVA' : 'Connectez-vous à votre espace professionnel'; ?>
                </p>
            </div>
            <div class="tabs">
                <a href="?tab=login" class="tab <?php echo $current_tab === 'login' ? 'active' : ''; ?>">Connexion</a>
                <a href="?tab=register" class="tab <?php echo $current_tab === 'register' ? 'active' : ''; ?>">Inscription</a>
            </div>
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($current_tab === 'login'): ?>
            <div class="form-content">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" name="email" placeholder="Votre email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" class="form-input" name="password" placeholder="Votre mot de passe" required>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" class="checkbox" name="remember" id="remember">
                        <label for="remember" class="checkbox-label">Se souvenir de moi</label>
                    </div>
                    
                    <button type="submit" name="login_submit" class="submit-btn">Se connecter</button>
                    
                    <div class="forgot-password">
                        <a href="forgot_password.php">Mot de passe oublié ?</a>
                    </div>
                    
                    <div class="security-badge">
                        Connexion sécurisée SSL
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <?php if ($current_tab === 'register'): ?>
            <div class="form-content">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-input" name="nom_complet" placeholder="Votre nom complet" value="<?php echo isset($_POST['nom_complet']) ? htmlspecialchars($_POST['nom_complet']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email professionnel</label>
                        <input type="email" class="form-input" name="email" placeholder="Votre email professionnel" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" class="form-input" name="password" placeholder="Créez un mot de passe (min. 8 caractères)" minlength="8" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" class="form-input" name="confirm_password" placeholder="Confirmez le mot de passe" minlength="8" required>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" class="checkbox" name="terms" id="terms" required>
                        <label for="terms" class="checkbox-label">
                            J'accepte les <a href="terms.php">conditions d'utilisation</a>
                        </label>
                    </div>

                    <button type="submit" name="register_submit" class="submit-btn">S'inscrire</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>