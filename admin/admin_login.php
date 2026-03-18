<?php
require_once __DIR__ . '/config.php';

// Zaten giriş yapılmışsa içeri at
if (isLoggedIn()) {
    echo '<script>window.location.href="admin_index.php";</script>';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (!empty($username) && !empty($password)) {
        try {
            // MySQL üzerinden admin_users tablosuna sorgu atıyoruz
            $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ? AND is_active = 1 LIMIT 1");
            $stmt->execute([$username, $password]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // MySQL'den gelen verilerle oturum başlat
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = $user;
                
                // Son giriş tarihini güncelle
                $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
                
                // JavaScript ile admin paneline fırlat
                echo '<script>window.location.href="admin_index.php";</script>';
                exit;
            } else {
                $error = 'Kullanıcı adı veya şifre hatalı!';
            }
        } catch(Exception $e) {
            $error = 'Veritabanı bağlantı hatası!';
        }
    } else {
        $error = 'Lütfen tüm alanları doldurun!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>KOAK | Admin Girişi</title>
    <style>
        body { font-family: sans-serif; background: #0f172a; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-box { background: #1e293b; padding: 40px; border-radius: 12px; width: 320px; box-shadow: 0 20px 40px rgba(0,0,0,0.4); text-align: center; }
        h2 { color: white; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 6px; border: 1px solid #334155; background: #0f172a; color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #4f6ef7; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .error { color: #f87171; background: #450a0a; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>YÖNETİM PANELİ</h2>
        <?php if($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required autofocus>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">GİRİŞ YAP</button>
        </form>
    </div>
</body>
</html>