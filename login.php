<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $conn = connexpdo('farmers_village');
    
    if ($conn) {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
            $stmt->execute([':username' => $username, ':email' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['logged_in'] = true;
                
                if ($user['role'] === 'admin') {
                    header('Location: admin-dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = "Nom d'utilisateur ou mot de passe incorrect";
            }
        } catch (Exception $e) {
            error_log("Erreur login: " . $e->getMessage());

            if (!empty($username) && !empty($password)) {
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'customer';
                $_SESSION['first_name'] = $username;
                $_SESSION['last_name'] = 'Utilisateur';
                $_SESSION['email'] = $username . '@demo.com';
                $_SESSION['demo_user'] = true;
                
                header('Location: index.php');
                exit();
            } else {
                $error = "Veuillez remplir tous les champs";
            }
        }
    } else {
        if (!empty($username) && !empty($password)) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'customer';
            $_SESSION['first_name'] = $username;
            $_SESSION['last_name'] = 'Utilisateur';
            $_SESSION['email'] = $username . '@demo.com';
            $_SESSION['demo_user'] = true;
            
            header('Location: index.php');
            exit();
        } else {
            $error = "Veuillez remplir tous les champs";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Farmer's Village</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-green-800 mb-8 text-center">Connexion</h1>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-green-700 mb-2">Nom d'utilisateur ou Email</label>
                    <input type="text" name="username" required 
                           class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Entrez votre nom d'utilisateur">
                </div>
                <div>
                    <label class="block text-sm font-medium text-green-700 mb-2">Mot de passe</label>
                    <input type="password" name="password" required 
                           class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                           placeholder="Entrez votre mot de passe">
                </div>
                <button type="submit" 
                        class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors">
                    Se connecter
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600">Pas encore de compte ? 
                    <a href="signup.php" class="text-green-600 hover:text-green-800">S'inscrire</a>
                </p>
            </div>
            
            <div class="mt-4 text-center">
                <a href="index.php" class="text-green-600 hover:text-green-800">← Retour à l'accueil</a>
            </div>
            <div class="mt-6 p-3 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-700 text-center">
                    <strong>Mode démonstration :</strong> Vous pouvez utiliser n'importe quel nom d'utilisateur et mot de passe
                </p>
            </div>
        </div>
    </div>
</body>
</html>