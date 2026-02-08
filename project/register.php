<?php
include('../config/connect.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';

    $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
    $level = 'user'; 

    // Cek apakah email/user sudah ada
    $check_stmt = $db->prepare("SELECT id_user FROM user WHERE email = ? OR username = ?");
    $check_stmt->bind_param("ss", $email, $username);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows > 0) {
        $message = 'Username/Email sudah terdaftar!';
    } else {
        // PERBAIKAN: Gunakan 4 tanda tanya saja sesuai kolom
        $insert_stmt = $db->prepare("INSERT INTO user (username, email, password, level) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $level);
        
        if ($insert_stmt->execute()) {
            header("Location: login.php?pesan=registrasi_berhasil");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maluku Trip - Daftar</title>
    <style>
        /* CSS Disederhanakan dari kode Anda */
        * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
        }
        body { 
        font-family: sans-serif; 
        height: 100vh; 
        overflow: hidden; 
        }
        .background { 
        position: fixed; 
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%; 
        background-image: url('bg.jpg'); 
        background-size: cover; 
        z-index: -1; 
        }
        .background::before { 
        content: ''; 
        position: absolute; 
        width: 100%; 
        height: 100%; 
        background: rgba(0, 0, 0, 0.1); 
        }
        .container { 
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 100vh; 
        padding: 20px; 
        }
        .register-card { 
        background: rgba(255, 255, 255, 0.95); 
        backdrop-filter: blur(10px); 
        border-radius: 24px; 
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); 
        padding: 48px 40px; 
        width: 100%; 
        max-width: 440px; 
        animation: slideUp 0.6s ease-out;
        }
        
        .logo-container { 
        display: flex; 
        justify-content: center; 
        margin-bottom: 24px; 
        }
        .logo { 
        width: 100px; 
        height: 100px; 
        border-radius: 50%; 
        background-image: url('bg.jpg'); 
        background-size: cover;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3); 
        border: 4px solid white; 
        }
        h1 { 
        text-align: center; 
        color: #1f2937; 
        font-size: 32px; 
        margin-bottom: 32px; 
        }
        .form-group { 
        margin-bottom: 24px; 
        transition: transform 0.3s ease; 
        }
        label { 
        display: block; 
        color: #4b5563; 
        font-size: 14px; 
        margin-bottom: 8px; 
        }
        input { 
        width: 100%; padding: 14px 16px; 
        border: 2px solid #e5e7eb; 
        border-radius: 12px; 
        font-size: 16px; 
        transition: all 0.3s ease; 
        background: white; 
        }
        input:focus { 
        outline: none; 
        border-color: #3b82f6; 
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
         }
        .register-btn { 
        width: 100%; 
        padding: 16px; 
        background: #10b981; 
        color: white; 
        border: none; 
        border-radius: 12px; 
        font-size: 16px; 
        font-weight: 600; 
        cursor: pointer; 
        transition: all 0.3s ease; 
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); 
        margin-top: 8px; 
        }
        .register-btn:hover { 
        background: #059669; 
        transform: translateY(-2px); 
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5); 
        }
        .register-link { 
        text-align: center; 
        margin-top: 24px; 
        color: #6b7280; 
        font-size: 14px; 
        }
        .register-link a { 
        color: #3b82f6; 
        text-decoration: none; 
            font-weight: 600; 
        }
        
        /* Style untuk pesan sukses/error */
        .alert { padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 15px; }
        .alert.success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .alert.error { background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }
    </style>
</head>
<body>
    <div class="background"></div>
    
    <div class="container">
        <div class="register-card">
            <div class="logo-container">
                <div class="logo"></div>
            </div>
            
            <h1>DAFTAR AKUN BARU</h1>
            
            <?php if (!empty($message)) : ?>
                <div class="alert <?= $message_type; ?>">
                    <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan Username" required 
                        value="<?= isset($username) ? htmlspecialchars($username) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan Email" required 
                        value="<?= isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan Password" required>
                </div>
                
                <button type="submit" class="register-btn">DAFTAR</button>
                <div class="register-link"> 
                sudah punya akun? <a href="login.php">login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Efek transisi input saat focus/blur
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateX(4px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateX(0)';
            });
        });
    </script>
</body>
</html>