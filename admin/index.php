<?php require __DIR__.'/../includes/bootstrap.php'; if(empty($_SESSION['admin_id'])){header('Location:/admin/login.php');exit;} 
$totalProducts = $db->query('SELECT COUNT(*) c FROM products')->fetch()['c'] ?? 0;
$totalOrders = $db->query('SELECT COUNT(*) c FROM orders')->fetch()['c'] ?? 0;
$totalSales = $db->query("SELECT COALESCE(SUM(total),0) s FROM orders WHERE status!='annulee'")->fetch()['s'] ?? 0;
?><h1>Tableau de bord</h1><p>Produits: <?= (int)$totalProducts ?></p><p>Commandes: <?= (int)$totalOrders ?></p><p>Ventes: <?= Helpers::currency((float)$totalSales) ?></p>
