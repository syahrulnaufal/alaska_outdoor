<?php
session_start();
require_once '../koneksi.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$message = '';
$message_type = '';

if (isset($_SESSION['success_msg'])) {
    $message = $_SESSION['success_msg'];
    $message_type = 'success';
    unset($_SESSION['success_msg']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Email dan password wajib diisi!';
        $message_type = 'error';
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['foto_identitas'] = $user['foto_identitas'];

                // Redirect to profile page
                header("Location: profile.php");
                exit();
            } else {
                $message = 'Alamat email atau kata sandi salah!';
                $message_type = 'error';
            }
        } catch (PDOException $e) {
            $message = 'Terjadi kesalahan database: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Alaska Outdoor - Sign In</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="../js/tailwind-config.js"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bg-pattern {
            background-color: #f8f9fa;
            background-image: radial-gradient(#d9dadb 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-background min-h-screen flex items-center justify-center p-margin-mobile md:p-margin-desktop bg-pattern antialiased">
<!-- Auth Container -->
<main class="w-full max-w-[440px] bg-surface-container-lowest rounded-xl shadow-lg border border-outline-variant/30 overflow-hidden relative z-10 transition-transform duration-300 hover:-translate-y-1">
<!-- Subtle top accent -->
<div class="h-1 w-full bg-primary-container"></div>
<div class="p-8 sm:p-10 flex flex-col items-center">
<!-- Logo -->
<div class="mb-8 w-20 h-20 rounded-lg overflow-hidden border border-outline-variant shadow-sm flex items-center justify-center bg-primary text-white">
  <span class="material-symbols-outlined text-5xl" style="font-variation-settings: 'FILL' 1;">landscape</span>
</div>
<!-- Heading -->
<div class="text-center mb-8">
<a href="login.php" class="block group">
    <h1 class="font-headline-md text-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors">
        Masuk
    </h1>
</a>
<p class="font-body-md text-body-md text-on-surface-variant">Selamat datang kembali di alam bebas.</p>
</div>

<!-- Alert Banner -->
<?php if (!empty($message)): ?>
    <div class="w-full p-4 mb-6 rounded-lg text-sm <?php echo $message_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Form -->
<form action="login.php" class="w-full space-y-6" method="POST">
<!-- Email Input -->
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-2" for="email">Alamat Email</label>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-[20px]" data-icon="mail">mail</span>
</div>
<input class="block w-full pl-10 pr-3 py-3 border border-outline-variant rounded-lg bg-surface focus:ring-2 focus:ring-primary focus:border-primary font-body-md text-body-md text-on-surface transition-colors placeholder-outline" id="email" name="email" placeholder="explorer@example.com" required="" type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"/>
</div>
</div>
<!-- Password Input -->
<div>
<div class="flex justify-between items-center mb-2">
<label class="block font-label-sm text-label-sm text-on-surface-variant" for="password">Kata Sandi</label>
<a class="font-label-sm text-label-sm text-primary hover:text-primary-container transition-colors focus:outline-none focus:underline" href="#">Lupa Kata Sandi?</a>
</div>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-[20px]" data-icon="lock">lock</span>
</div>
<input class="block w-full pl-10 pr-10 py-3 border border-outline-variant rounded-lg bg-surface focus:ring-2 focus:ring-primary focus:border-primary font-body-md text-body-md text-on-surface transition-colors placeholder-outline" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password', 'eye-icon-login')">
<span class="material-symbols-outlined text-outline text-[20px]" id="eye-icon-login">visibility</span>
</button>
</div>
</div>
<!-- Sign In Button -->
<button class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm font-label-sm text-label-sm text-on-primary bg-primary hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors uppercase tracking-wider mt-4" type="submit">
                    MASUK
                </button>
</form>
<!-- Divider -->
<div class="mt-8 mb-6 w-full relative">
<div aria-hidden="true" class="absolute inset-0 flex items-center">
<div class="w-full border-t border-outline-variant"></div>
</div>
<div class="relative flex justify-center">
<span class="px-3 bg-surface-container-lowest font-label-sm text-label-sm text-on-surface-variant uppercase">ATAU LANJUTKAN DENGAN</span>
</div>
</div>
<!-- Social Login -->
<button class="w-full flex items-center justify-center gap-3 py-3 px-4 border border-outline-variant rounded-lg bg-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-container transition-colors font-body-md text-body-md text-on-surface shadow-sm" type="button">
<svg class="w-5 h-5" fill="none" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M22.56 12.25C22.56 11.47 22.49 10.72 22.37 10H12V14.26H17.92C17.66 15.63 16.88 16.78 15.72 17.56V20.33H19.28C21.36 18.41 22.56 15.59 22.56 12.25Z" fill="#4285F4"></path>
<path d="M12 23C14.97 23 17.46 22.02 19.28 20.33L15.72 17.56C14.73 18.22 13.48 18.63 12 18.63C9.13 18.63 6.7 16.69 5.82 14.11H2.15V16.96C3.96 20.55 7.69 23 12 23Z" fill="#34A853"></path>
<path d="M5.82 14.11C5.59 13.45 5.46 12.74 5.46 12C5.46 11.26 5.59 10.55 5.82 9.89V7.04H2.15C1.4 8.53 1 10.22 1 12C1 13.78 1.4 15.47 2.15 16.96L5.82 14.11Z" fill="#FBBC05"></path>
<path d="M12 5.38C13.62 5.38 15.06 5.94 16.2 7.02L19.36 3.86C17.45 2.08 14.97 1 12 1C7.69 1 3.96 3.45 2.15 7.04L5.82 9.89C6.7 7.31 9.13 5.38 12 5.38Z" fill="#EA4335"></path>
</svg>
                Masuk dengan Google
            </button>
<!-- Sign Up Link -->
<div class="mt-8 text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
                    Belum punya akun? 
                    <a class="font-label-sm text-label-sm text-primary hover:text-primary-container focus:outline-none focus:underline transition-colors ml-1 uppercase" href="signin.php">DAFTAR SEKARANG</a>
</p>
</div>
</div>
</main>
<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
</body>
</html>