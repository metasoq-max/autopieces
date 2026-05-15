<?php $title = $title ?? 'AutoPieces Express - Pièces auto premium'; ?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Security::e($title) ?></title>
<meta name="description" content="Pièces auto premium en ligne: freinage, filtres, batteries, éclairage. Livraison rapide partout en France.">
<link rel="canonical" href="<?= Security::e((($_SERVER['REQUEST_SCHEME'] ?? 'https').'://'.($_SERVER['HTTP_HOST'] ?? 'localhost').($_SERVER['REQUEST_URI'] ?? '/'))) ?>">
<meta property="og:title" content="<?= Security::e($title) ?>"><meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/assets/css/admin.css">
<script defer src="/assets/js/app.js"></script>
</head>
<body>
<header class="site-header" id="siteHeader">
  <div class="container nav-wrap">
    <a class="logo" href="/"><span>AutoPieces</span> Express</a>
    <button class="burger" id="burger" aria-label="Menu">☰</button>
    <nav class="main-nav" id="mainNav">
      <a href="/" class="active">Accueil</a><a href="/boutique">Boutique</a><a href="/blog">Blog</a><a href="/livraison">Livraison</a><a href="/contact">Contact</a>
    </nav>
    <div class="nav-icons"><a href="/boutique" title="Recherche">⌕</a><a href="/compte" title="Compte">◉</a><a href="/panier" title="Panier">🛒</a></div>
  </div>
</header>
