<?php
$lock = __DIR__ . '/installed.lock';
if (file_exists($lock)) { die('Installation déjà verrouillée.'); }
$errors=[];
$okVersion = version_compare(PHP_VERSION, '8.1.0', '>=');
$required=['pdo','pdo_mysql','mbstring','json'];
foreach($required as $ext){ if(!extension_loaded($ext)) $errors[]="Extension manquante: $ext"; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $host=$_POST['db_host']??''; $name=$_POST['db_name']??''; $user=$_POST['db_user']??''; $pass=$_POST['db_pass']??'';
    $adminEmail=$_POST['admin_email']??''; $adminPass=password_hash($_POST['admin_password']??'', PASSWORD_DEFAULT);
    try{
        $pdo=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$name`;
CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),email VARCHAR(120) UNIQUE,password VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,first_name VARCHAR(120),last_name VARCHAR(120),email VARCHAR(150) UNIQUE,password VARCHAR(255),phone VARCHAR(60),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(130),slug VARCHAR(160),seo_title VARCHAR(160),seo_description TEXT,image VARCHAR(255));
CREATE TABLE brands(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(130),slug VARCHAR(160));
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(180),slug VARCHAR(200),sku VARCHAR(90),brand_id INT,category_id INT,price DECIMAL(10,2),old_price DECIMAL(10,2) NULL,stock_qty INT DEFAULT 0,short_description TEXT,full_description LONGTEXT,technical_details LONGTEXT,compatibility_info LONGTEXT,installation_advice LONGTEXT,warranty_info TEXT,seo_title VARCHAR(180),seo_description TEXT,seo_keywords VARCHAR(255),is_active TINYINT DEFAULT 1,is_featured TINYINT DEFAULT 0,is_promo TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE product_images(id INT AUTO_INCREMENT PRIMARY KEY,product_id INT,image_path VARCHAR(255),alt_text VARCHAR(190));
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,order_number VARCHAR(60),status VARCHAR(50),total DECIMAL(10,2),first_name VARCHAR(100),last_name VARCHAR(100),email VARCHAR(160),phone VARCHAR(70),address TEXT,city VARCHAR(100),postal_code VARCHAR(20),country VARCHAR(80),delivery_method VARCHAR(120),payment_method VARCHAR(120),order_notes TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE order_items(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT,product_id INT,product_name VARCHAR(190),price DECIMAL(10,2),qty INT);
CREATE TABLE coupons(id INT AUTO_INCREMENT PRIMARY KEY,code VARCHAR(60),type VARCHAR(20),value DECIMAL(10,2),active TINYINT DEFAULT 1);
CREATE TABLE reviews(id INT AUTO_INCREMENT PRIMARY KEY,product_id INT,user_name VARCHAR(120),rating INT,comment TEXT,status TINYINT DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE blog_posts(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(190),slug VARCHAR(220),excerpt TEXT,content LONGTEXT,seo_title VARCHAR(190),seo_description TEXT,status TINYINT DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE settings(id INT AUTO_INCREMENT PRIMARY KEY,setting_key VARCHAR(120) UNIQUE,setting_value TEXT);
CREATE TABLE banners(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(190),image VARCHAR(255),link_url VARCHAR(255),position_name VARCHAR(80),active TINYINT DEFAULT 1);
CREATE TABLE pages(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(190),slug VARCHAR(190),content LONGTEXT,seo_title VARCHAR(190),seo_description TEXT);
CREATE TABLE wishlist(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,product_id INT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE newsletter_subscribers(id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(160) UNIQUE,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);");
        $stmt=$pdo->prepare('INSERT INTO admins(name,email,password) VALUES(?,?,?)');
        $stmt->execute(['Administrateur',$adminEmail,$adminPass]);
        foreach(['Freinage','Filtres','Batteries','Éclairage','Suspension','Huiles & lubrifiants','Accessoires auto','Diagnostic OBD','Entretien voiture'] as $cat){
            $slug=strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$cat)),'-'));
            $pdo->prepare('INSERT INTO categories(name,slug,seo_title,seo_description) VALUES(?,?,?,?)')->execute([$cat,$slug,"$cat AutoPieces Express","Achetez $cat en ligne avec livraison rapide en France."]);
        }
        $config="<?php\nreturn ".var_export(['db_host'=>$host,'db_name'=>$name,'db_user'=>$user,'db_pass'=>$pass,'base_url'=>'','installed'=>true],true).";\n";
        file_put_contents(__DIR__.'/../config/config.php',$config);
        file_put_contents($lock,'installed '.date('c'));
        echo 'Installation terminée. <a href="/admin/login.php">Accéder à l\'admin</a>'; exit;
    }catch(Throwable $e){ $errors[]=$e->getMessage(); }
}
?><!doctype html><html lang="fr"><body><h1>Installation AutoPieces Express</h1><?php if(!$okVersion) echo '<p>PHP 8.1+ requis</p>'; foreach($errors as $e) echo '<p>'.$e.'</p>'; ?><form method="post"><input name="db_host" placeholder="Hôte" required><input name="db_name" placeholder="Base" required><input name="db_user" placeholder="Utilisateur" required><input name="db_pass" placeholder="Mot de passe"><input type="email" name="admin_email" placeholder="Email admin" required><input type="password" name="admin_password" placeholder="Mot de passe admin" required><button>Installer</button></form></body></html>
