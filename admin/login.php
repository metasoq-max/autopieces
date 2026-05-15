<?php
require __DIR__ . '/../includes/bootstrap.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt=$db->prepare('SELECT * FROM admins WHERE email=? LIMIT 1');$stmt->execute([$_POST['email']??'']);$admin=$stmt->fetch();
    if($admin && password_verify($_POST['password']??'', $admin['password'])){$_SESSION['admin_id']=$admin['id'];header('Location:/admin/index.php');exit;}
    $err='Identifiants invalides';
}
?><form method="post"><h1>Connexion admin</h1><?php if(!empty($err)) echo $err; ?><input name="email" type="email" required><input type="password" name="password" required><button>Se connecter</button></form>
