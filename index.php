<?php
require __DIR__ . '/includes/bootstrap.php';
$page = trim($_GET['page'] ?? '', '/');
$map = [
 ''=>'home','boutique'=>'shop','produit'=>'product','categorie'=>'category','panier'=>'cart','commande'=>'checkout','confirmation'=>'order-confirmation','connexion'=>'auth','compte'=>'account','historique-commandes'=>'order-history','wishlist'=>'wishlist','contact'=>'contact','qui-sommes-nous'=>'about','livraison'=>'shipping','retours-remboursements'=>'returns','cgv'=>'terms','politique-confidentialite'=>'privacy','faq'=>'faq','blog'=>'blog','article'=>'blog-article'
];
$key = $map[$page] ?? 'home';
$file = __DIR__ . '/pages/' . $key . '.php';
if (!file_exists($file)) { http_response_code(404); $file = __DIR__ . '/pages/home.php'; }
include $file;
