<?php
require_once 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$conn = connexpdo('farmers_village');

$stats = [
    'total_products' => 0,
    'total_orders' => 0,
    'total_customers' => 0,
    'total_revenue' => 0
];

if ($conn) {
    try {
        $stats['total_products'] = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $stats['total_orders'] = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $stats['total_customers'] = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $stats['total_revenue'] = $conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
        
        $products = $conn->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

        $orders = $conn->query("SELECT o.*, u.first_name, u.last_name 
                               FROM orders o 
                               LEFT JOIN users u ON o.user_id = u.id 
                               ORDER BY o.created_at DESC 
                               LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
        
        $customers = $conn->query("SELECT u.*, COUNT(o.id) as order_count, COALESCE(SUM(o.total_amount), 0) as total_spent
                                  FROM users u 
                                  LEFT JOIN orders o ON u.id = o.user_id AND o.payment_status = 'paid'
                                  WHERE u.role = 'customer'
                                  GROUP BY u.id
                                  ORDER BY u.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log("Erreur dashboard: " . $e->getMessage());
        $products = [];
        $orders = [];
        $customers = [];
    }
} else {
    $products = [
        ['id' => 1, 'name' => 'Farine de riz sans gluten', 'price' => 80.90, 'stock' => 45, 'category' => 'farine'],
        ['id' => 2, 'name' => "Farine d'amande bio", 'price' => 120.50, 'stock' => 60, 'category' => 'farine']
    ];
    $orders = [];
    $customers = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Farmer's Village</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="font-bold text-green-600 text-xl">Farmer's Village Admin</div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Bonjour, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                        Déconnexion
                    </a>
                    <a href="index.php" class="text-green-600 hover:text-green-800">Voir le site</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center">
                    <div class="text-3xl mr-4">📦</div>
                    <div>
                        <p class="text-sm text-gray-600">Produits</p>
                        <p class="text-2xl font-bold text-green-600"><?php echo $stats['total_products']; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center">
                    <div class="text-3xl mr-4">🛒</div>
                    <div>
                        <p class="text-sm text-gray-600">Commandes</p>
                        <p class="text-2xl font-bold text-blue-600"><?php echo $stats['total_orders']; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center">
                    <div class="text-3xl mr-4">👥</div>
                    <div>
                        <p class="text-sm text-gray-600">Clients</p>
                        <p class="text-2xl font-bold text-purple-600"><?php echo $stats['total_customers']; ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center">
                    <div class="text-3xl mr-4">💰</div>
                    <div>
                        <p class="text-sm text-gray-600">Revenus</p>
                        <p class="text-2xl font-bold text-green-600"><?php echo number_format($stats['total_revenue'], 2); ?> DHS</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-semibold text-green-800 mb-6">Tableau de Bord</h2>
            
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-green-700 mb-4">Produits</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo number_format($product['price'], 2); ?> DHS
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo $product['stock']; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo ucfirst($product['category']); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>