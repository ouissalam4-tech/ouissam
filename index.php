<?php
session_start();

function connexpdo($base) {
    $dsn = "mysql:host=localhost;dbname=$base;charset=utf8";
    $user = "root";
    $pass = "admin123";
    try {
        $idcom = new PDO($dsn, $user, $pass);
        $idcom->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $idcom;
    } catch (PDOException $except) {
        return false;
    }
}

$conn = connexpdo('farmers_village');

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = 'admin';
        $_SESSION['role'] = 'admin';
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

$products = [
    [
        'id' => 1,
        'name' => "Farine de riz sans gluten",
        'price' => 80.90,
        'image' => "https://www.greenvillage.ma/vyckungy/2024/09/mvsg_4981_riz_demi_complet_500g_2017-scaled-1.jpg",
        'description' => "Farine de riz bio sans gluten pour toutes vos préparations",
        'stock' => 45,
        'category' => 'farine'
    ],
    [
        'id' => 2,
        'name' => "Farine d'amande bio",
        'price' => 120.50,
        'image' => "https://media.naturalia.fr/media/catalog/product/cache/92d3ef1420f22584d764d2b01ae36138/3/7/3770012380397.jpg",
        'description' => "Farine d'amande finement moulue, riche en protéines",
        'stock' => 60,
        'category' => 'farine'
    ],
    [
        'id' => 3,
        'name' => "Céréales quinoa croustillant",
        'price' => 60.80,
        'image' => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkhIeLH048PkKYPv7hX-GUjhmOO7xoZQjO3A&s",
        'description' => "Céréales de quinoa bio pour un petit-déjeuner nutritif",
        'stock' => 30,
        'category' => 'cereales'
    ]
];

$current_page = $_GET['page'] ?? 'accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FARMER'S VILLAGE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .page { display: none; }
        .page.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .cart-bounce { animation: bounce 0.5s; }
        @keyframes bounce { 
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-100 min-h-screen">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="font-bold text-green-600 text-xl">Farmer's Village</div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="?page=accueil" class="<?php echo $current_page == 'accueil' ? 'text-green-900 bg-green-100' : 'text-green-700'; ?> hover:text-green-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">Accueil</a>
                        <a href="?page=products" class="<?php echo $current_page == 'products' ? 'text-green-900 bg-green-100' : 'text-green-700'; ?> hover:text-green-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">Produits</a>
                        <a href="?page=contact" class="<?php echo $current_page == 'contact' ? 'text-green-900 bg-green-100' : 'text-green-700'; ?> hover:text-green-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">Contact</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
        <div class="flex items-center space-x-3">
            <span class="text-green-700">
                Bonjour, <?php echo htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']); ?>
            </span>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="admin-dashboard.php" class="bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                    Admin
                </a>
            <?php endif; ?>
            <a href="logout.php" class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition-colors text-sm">
                Déconnexion
            </a>
        </div>
    <?php else: ?>
        <div class="flex items-center space-x-3">
            <a href="login.php" class="text-green-700 hover:text-green-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                Connexion
            </a>
            <a href="signup.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                S'inscrire
            </a>
        </div>
    <?php endif; ?>
</div>
            </div>
        </div>
    </nav>

    <div id="accueil-page" class="page <?php echo $current_page == 'accueil' ? 'active' : ''; ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center mb-16">
                <h1 class="text-5xl font-bold text-green-800 mb-6">Bienvenue chez Farmer's Village</h1>
                <p class="text-xl text-green-600 mb-8">Découvrez nos produits biologiques sans gluten pour une alimentation saine</p>
                <a href="?page=products" class="bg-green-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-green-700 transition-colors">
                    Découvrir nos produits
                </a>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="text-4xl mb-4">🌾</div>
                    <h3 class="text-xl font-semibold text-green-800 mb-4">Sans Gluten</h3>
                    <p class="text-green-600">Tous nos produits sont certifiés sans gluten pour votre bien-être</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="text-4xl mb-4">🌱</div>
                    <h3 class="text-xl font-semibold text-green-800 mb-4">Bio & Naturel</h3>
                    <p class="text-green-600">Produits biologiques cultivés dans le respect de l'environnement</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <div class="text-4xl mb-4">🥗</div>
                    <h3 class="text-xl font-semibold text-green-800 mb-4">Diététique</h3>
                    <p class="text-green-600">Parfait pour vos régimes alimentaires spéciaux</p>
                </div>
            </div>
        </div>
    </div>

    <div id="products-page" class="page <?php echo $current_page == 'products' ? 'active' : ''; ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-4xl font-bold text-green-800 mb-8 text-center">Nos Produits Bio</h1>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="w-full h-48 mb-4 flex items-center justify-center bg-gray-100 rounded-lg">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-w-full max-h-full object-contain rounded-lg">
                    </div>
                    <h3 class="text-xl font-semibold text-green-800 mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="text-green-600 mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-green-600"><?php echo number_format($product['price'], 2); ?> DHS</span>
                        <span class="text-sm text-gray-500">Stock: <?php echo $product['stock']; ?></span>
                    </div>
                    <button onclick="addToCart(<?php echo $product['id']; ?>)" class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors">
                        Ajouter au panier
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div id="contact-page" class="page <?php echo $current_page == 'contact' ? 'active' : ''; ?>">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-4xl font-bold text-green-800 mb-8 text-center">Contactez-nous</h1>
            
            <div class="grid md:grid-cols-2 gap-12">
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h2 class="text-2xl font-semibold text-green-800 mb-6">Informations de contact</h2>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <span class="text-2xl mr-4">📍</span>
                            <div>
                                <p class="font-semibold">Adresse</p>
                                <p class="text-green-600">123 Rue Ahmed 6, Casablanca</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-2xl mr-4">📞</span>
                            <div>
                                <p class="font-semibold">Téléphone</p>
                                <p class="text-green-600">+212 54 23 78 90 10</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-2xl mr-4">✉️</span>
                            <div>
                                <p class="font-semibold">Email</p>
                                <p class="text-green-600">info@farmersvillage.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h2 class="text-2xl font-semibold text-green-800 mb-6">Envoyez-nous un message</h2>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-green-700 mb-2">Nom</label>
                            <input type="text" required class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-green-700 mb-2">Email</label>
                            <input type="email" required class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-green-700 mb-2">Message</label>
                            <textarea rows="4" required class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                        </div>
                        <button type="button" onclick="alert('Message envoyé! (Démonstration)')" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors">
                            Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="login-page" class="page <?php echo $current_page == 'login' ? 'active' : ''; ?>">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold text-green-800 mb-8 text-center">Connexion Admin</h1>
                
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="login" value="1">
                    <div>
                        <label class="block text-sm font-medium text-green-700 mb-2">Nom d'utilisateur</label>
                        <input type="text" name="username" required 
                               class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-green-700 mb-2">Mot de passe</label>
                        <input type="password" name="password" required 
                               class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                               placeholder="admin123">
                    </div>
                    <button type="submit" 
                            class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors">
                        Se connecter
                    </button>
                </form>
                
                <div class="mt-4 text-center">
                    <a href="?page=accueil" class="text-green-600 hover:text-green-800">← Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>

    <div id="admin-page" class="page <?php echo $current_page == 'admin' ? 'active' : ''; ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <?php if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin'): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    Accès non autorisé. Veuillez vous connecter en tant qu'administrateur.
                </div>
                <div class="text-center">
                    <a href="?page=login" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                        Se connecter
                    </a>
                </div>
            <?php else: ?>
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-4xl font-bold text-green-800">Tableau de Bord Admin</h1>
                    <a href="?logout=1" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        Déconnexion
                    </a>
                </div>
                
                <div class="grid md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">📦</div>
                            <div>
                                <p class="text-sm text-gray-600">Produits</p>
                                <p class="text-2xl font-bold text-green-600"><?php echo count($products); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">🛒</div>
                            <div>
                                <p class="text-sm text-gray-600">Commandes</p>
                                <p class="text-2xl font-bold text-blue-600">12</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">👥</div>
                            <div>
                                <p class="text-sm text-gray-600">Clients</p>
                                <p class="text-2xl font-bold text-purple-600">45</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <div class="flex items-center">
                            <div class="text-3xl mr-4">💰</div>
                            <div>
                                <p class="text-sm text-gray-600">Revenus</p>
                                <p class="text-2xl font-bold text-green-600">2,845.60 DHS</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-green-800 mb-6">Gestion des Produits</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 mr-3 flex items-center justify-center bg-gray-100 rounded">
                                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-w-full max-h-full object-contain">
                                            </div>
                                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($product['name']); ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo number_format($product['price'], 2); ?> DHS</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $product['stock']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo ucfirst($product['category']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="footer-col">
                    <h5 class="text-lg font-semibold mb-4 text-white">INFORMATIONS</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Paiement sécurisé</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Termes et conditions</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Fidélisation des clients</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h5 class="text-lg font-semibold mb-4 text-white">Nos produits</h5>
                    <ul class="space-y-2">
                        <li><a href="?page=products" class="text-gray-300 hover:text-white transition-colors">Promotions</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h5 class="text-lg font-semibold mb-4 text-white">À propos de nous</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Presse</a></li>
                        <li><a href="?page=contact" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-8 pt-8 border-t border-gray-700">
                <p class="text-center text-gray-400">© 2025 Farmer's Village. All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <script>
        function addToCart(productId) {
            alert('Produit ' + productId + ' ajouté au panier! (Fonctionnalité de démonstration)');
        }
        document.addEventListener('DOMContentLoaded', function() {
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => {
                if (page.classList.contains('active')) {
                    page.style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>