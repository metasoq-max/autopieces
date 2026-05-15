<?php $title = $title ?? 'AutoPieces Express - Pièces auto en ligne'; ?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Security::e($title) ?></title>
<meta name="description" content="Pièces auto en ligne avec livraison rapide en France. Freinage, filtres, batteries et accessoires automobiles testés.">
<link rel="canonical" href="<?= Security::e((($_SERVER['REQUEST_SCHEME'] ?? 'https') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/'))) ?>">
<meta property="og:title" content="<?= Security::e($title) ?>"><meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@600;700;800&display=swap">
<link rel="stylesheet" href="/assets/css/style.css">
<script defer src="/assets/js/app.js"></script></head><body>
<header class="topbar"><div class="container nav"><a class="logo" href="/">AutoPieces <span>Express</span></a><nav><a href="/boutique">Boutique</a><a href="/blog">Blog</a><a href="/livraison">Livraison</a><a href="/contact">Contact</a></nav><a class="btn" href="/panier">Panier</a></div></header>
