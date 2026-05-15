<?php
require __DIR__ . '/../includes/bootstrap.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt=$db->prepare('SELECT * FROM admins WHERE email=? LIMIT 1');$stmt->execute([$_POST['email']??'']);$admin=$stmt->fetch();
    if($admin && password_verify($_POST['password']??'', $admin['password'])){$_SESSION['admin_id']=$admin['id'];header('Location:/admin/index.php');exit;}
    $err='Identifiants invalides';
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Connexion admin</title><link rel="stylesheet" href="/assets/css/admin.css"></head><body class="admin-login-body"><main class="admin-login-card"><h1>AutoPieces Express</h1><p>Connexion à l’espace administrateur</p><?php if(!empty($err)) echo '<div class="alert">'.$err.'</div>'; ?><form method="post"><input name="email" type="email" placeholder="Email administrateur" required><input type="password" name="password" placeholder="Mot de passe" required><button>Se connecter</button></form></main></body></html>
