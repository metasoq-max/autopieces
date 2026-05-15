<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$base = (($_SERVER['REQUEST_SCHEME'] ?? 'https').'://'.($_SERVER['HTTP_HOST'] ?? 'localhost'));
$urls=['/','/boutique','/blog','/contact','/livraison'];
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">";
foreach($urls as $u){echo '<url><loc>'.$base.$u.'</loc></url>';}
if ($db) {
 foreach($db->query('SELECT slug FROM products WHERE is_active=1 LIMIT 500') as $p){ echo '<url><loc>'.$base.'/produit?slug='.$p['slug'].'</loc></url>';}
 foreach($db->query('SELECT slug FROM blog_posts WHERE status=1 LIMIT 500') as $p){ echo '<url><loc>'.$base.'/article?slug='.$p['slug'].'</loc></url>';}
}
echo '</urlset>';
