<?php
session_start();
require_once '../koneksi.php';

$message = '';
$message_type = ''; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi input
    if (empty($fullName) || empty($whatsapp) || empty($email) || empty($password)) {
        $message = 'Semua field wajib diisi!';
        $message_type = 'error';
    } else {
        // Handle upload file identitas
        $foto_identitas = null;
        if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['file_upload']['tmp_name'];
            $fileName = $_FILES['file_upload']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            if (in_array($fileExtension, $allowedExtensions)) {
                // Buat folder uploads jika belum ada
                $uploadDestDir = 'uploads/';
                if (!is_dir($uploadDestDir)) {
                    mkdir($uploadDestDir, 0777, true);
                }
                
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $dest_path = $uploadDestDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $foto_identitas = $dest_path;
                } else {
                    $message = 'Gagal menyimpan file identitas.';
                    $message_type = 'error';
                }
            } else {
                $message = 'Ekstensi file tidak diizinkan. Gunakan JPG atau PNG.';
                $message_type = 'error';
            }
        } else {
            $message = 'Foto identitas wajib diunggah!';
            $message_type = 'error';
        }

        if (empty($message)) {
            // Cek apakah email sudah terdaftar
            $stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $message = 'Alamat email sudah terdaftar!';
                $message_type = 'error';
            } else {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Simpan ke database
                try {
                    $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, whatsapp, email, password, foto_identitas, role) VALUES (?, ?, ?, ?, ?, 'pelanggan')");
                    $stmt->execute([$fullName, $whatsapp, $email, $hashedPassword, $foto_identitas]);

                    $_SESSION['success_msg'] = 'Pendaftaran berhasil! Silakan masuk.';
                    header("Location: login.php");
                    exit();
                } catch (PDOException $e) {
                    $message = 'Terjadi kesalahan database: ' . $e->getMessage();
                    $message_type = 'error';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Daftar - Alaska Outdoor</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="../js/tailwind-config.js"></script>
<style>
        .mountain-pattern {
            background-color: #f8f9fa;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='20' viewBox='0 0 100 20' xmlns='http://www/w3/2000/svg'%3E%3Cpath d='M21.184 20c.357-.13.72-.264 1.088-.402l1.768-.661C33.64 15.347 39.647 14 50 14c10.271 0 15.362 1.222 24.629 4.928.955.383 1.869.74 2.75 1.072h6.225c-2.51-.73-5.139-1.691-8.233-2.928C65.888 13.278 60.562 12 50 12c-10.626 0-16.855 1.397-26.66 5.063l-1.767.662c-2.475.923-4.66 1.674-6.724 2.275h6.335zm0-20C13.258 2.892 8.077 4 0 4V2c5.744 0 9.951-.574 14.85-2h6.334zM42.184 0C32.066 0 25.855 1.397 16.05 5.063l-1.767.662C11.808 6.648 9.623 7.399 7.559 8h6.335c1.427-.478 2.924-1.011 4.512-1.605l1.768-.662C29.64 2.348 35.647 1 46 1c10.362 0 15.362 1.222 24.629 4.928C80.173 9.672 85.499 11 96 11v2c-10.626 0-16.855-1.397-26.66-5.063l-1.767-.662c-2.475-.923-4.66-1.674-6.724-2.275h6.335c1.427.478 2.924 1.011 4.512 1.605l1.768.662c9.46 3.543 15.467 4.88 25.833 4.88v2c-10.362 0-15.362-1.222-24.629-4.928l-1.768-.662C62.64 5.348 56.647 4 46.334 4c-1.385 0-2.738.03-4.15.086z' fill='%23c2c9bb' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-lg min-h-screen flex flex-col antialiased mountain-pattern">
<!-- Header / Nav Shell suppressed due to linear/transactional intent -->
<main class="flex-grow flex items-center justify-center p-margin-mobile md:p-margin-desktop relative z-10">
<div class="w-full max-w-[560px] bg-surface-container-lowest rounded-xl shadow-[0_8px_30px_rgb(94,94,94,0.1)] overflow-hidden border border-surface-container-highest">
<div class="p-8 md:p-12">
<!-- Branding -->
<div class="flex flex-col items-center mb-8">
<img alt="Alaska Outdoor Logo" class="w-20 h-20 rounded-md object-cover mb-4" src="https://lh3.googleusercontent.com/aida/AP1WRLtYqEPmZvrnAsaHA5D6PFOgA95qnDDVWolS8mpRxTdwBK52_U2tT42QgEnIHqIVgJrdaQ_JP1_vv3R42VWjC3jLl1acv77yh6Z0QdbE95G0xEOcQKQjIEOOQL23OTtfacDU3CjBRJTnKVyrKrCNqEb1YiYhouCNM2TSst1LuP3fZIW1pQdYjyeduqvEOxf632oK_if0KTWHATZkjWbNTap598igoIfveJZeTQEzQ6tJFM3sI7ZKFDsgSCBE"/>
<h1 class="font-headline-md text-headline-md text-primary text-center">Buat Akun</h1>
<p class="font-body-md text-body-md text-secondary text-center mt-2">Bergabunglah dengan Alaska Outdoor untuk petualangan Anda berikutnya.</p>
</div>

<!-- Alert Banner -->
<?php if (!empty($message)): ?>
    <div class="p-4 mb-6 rounded-lg text-sm <?php echo $message_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<!-- Registration Form -->
<form action="signin.php" method="POST" enctype="multipart/form-data" class="space-y-6">
<!-- Personal Details Section -->
<div class="space-y-4">
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wide" for="fullName">Nama Lengkap</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary" style="font-variation-settings: 'FILL' 0;">person</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" id="fullName" name="fullName" placeholder="John Doe" required type="text" value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wide" for="whatsapp">Nomor WhatsApp</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary" style="font-variation-settings: 'FILL' 0;">call</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" id="whatsapp" name="whatsapp" placeholder="+62..." required type="tel" value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>"/>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wide" for="email">Alamat Email</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary" style="font-variation-settings: 'FILL' 0;">mail</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" id="email" name="email" placeholder="john@example.com" required type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"/>
</div>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1 uppercase tracking-wide" for="password">Kata Sandi</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 transform -translate-y-1/2 text-secondary" style="font-variation-settings: 'FILL' 0;">lock</span>
<input class="w-full pl-10 pr-12 py-3 bg-surface border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" id="password" name="password" placeholder="••••••••" required type="password"/>
<button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password', 'eye-icon-signin')">
<span class="material-symbols-outlined text-secondary" id="eye-icon-signin">visibility</span>
</button>
</div>
</div>
</div>
<hr class="border-surface-variant"/>
<!-- ID Verification Section -->
<div class="bg-surface-container-low p-4 rounded-lg border border-outline-variant/50">
<div class="flex items-start gap-3 mb-3">
<span class="material-symbols-outlined text-primary mt-0.5" style="font-variation-settings: 'FILL' 1;">badge</span>
<div>
<h3 class="font-headline-md text-[16px] leading-[24px] text-on-surface">Verifikasi Identitas</h3>
<p class="font-body-sm text-[14px] text-secondary">Unggah foto KTM atau KTP yang jelas. Ini adalah persyaratan wajib untuk penyewaan alat.</p>
</div>
</div>
<div class="mt-4 flex justify-center px-6 pt-5 pb-6 border-2 border-outline-variant border-dashed rounded-lg bg-surface-container-lowest hover:border-primary transition-colors cursor-pointer" onclick="document.getElementById('file-upload').click()">
<div class="space-y-1 text-center">
<span class="material-symbols-outlined text-4xl text-outline mb-2" style="font-variation-settings: 'FILL' 0;">add_photo_alternate</span>
<div class="flex text-body-md text-secondary justify-center">
<label class="relative cursor-pointer bg-surface-container-lowest rounded-md font-medium text-primary hover:text-primary-container focus-within:outline-none" for="file-upload">
<span>Unggah file</span>
<input class="sr-only" id="file-upload" name="file_upload" required type="file" onchange="previewImage(event)"/>
</label>
<p class="pl-1">atau seret dan lepas</p>
</div>
<p class="font-label-sm text-[12px] text-secondary-fixed-dim">PNG, JPG up to 5MB</p>
<img id="image-preview" src="#" alt="Preview" class="hidden mt-4 mx-auto max-h-40 rounded-lg object-contain shadow-sm border border-outline-variant/30" />
</div>
</div>
</div>
<!-- Terms -->
<div class="flex items-center">
<input class="h-4 w-4 text-primary focus:ring-primary border-outline-variant rounded bg-surface" id="terms" name="terms" required type="checkbox"/>
<label class="ml-2 block font-body-md text-body-md text-secondary" for="terms">
                            Saya setuju dengan <a class="text-primary hover:underline" href="#">Syarat dan Ketentuan</a> serta <a class="text-primary hover:underline" href="#">Kebijakan Privasi</a>.
                        </label>
</div>
<!-- Submit Action -->
<div>
<button class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm font-headline-md text-[16px] text-on-primary bg-primary hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors shadow-[0_4px_12px_rgb(21,66,18,0.2)]" type="submit">
                            Daftar
                            <span class="material-symbols-outlined ml-2" style="font-variation-settings: 'FILL' 0;">arrow_forward</span>
</button>
</div>
</form>
<!-- Footer Link -->
<div class="mt-8 text-center">
<p class="font-body-md text-body-md text-secondary">
                        Sudah punya akun? 
                        <a class="font-headline-md text-[16px] text-primary hover:underline" href="login.php">Masuk</a>
</p>
</div>
</div>
<!-- Decorative Bottom Edge -->
<div class="h-2 bg-primary w-full"></div>
</div>
</main>
<!-- Footer Output from Shared Components -->
<footer class="bg-surface-container-low dark:bg-inverse-surface w-full py-8 px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-4">
<div class="font-headline-md text-headline-md text-primary">Alaska Outdoor</div>
<div class="font-label-sm text-label-sm text-secondary dark:text-secondary-fixed">
            © 2024 Alaska Outdoor. Petualangan menanti.
        </div>
<nav class="flex gap-4">
<a class="text-secondary-fixed-dim font-label-sm text-label-sm hover:text-on-secondary-container transition-colors opacity-80 hover:opacity-100" href="#">Ketentuan</a>
<a class="text-secondary-fixed-dim font-label-sm text-label-sm hover:text-on-secondary-container transition-colors opacity-80 hover:opacity-100" href="#">Privasi</a>
<a class="text-secondary-fixed-dim font-label-sm text-label-sm hover:text-on-secondary-container transition-colors opacity-80 hover:opacity-100" href="#">Bantuan</a>
</nav>
</footer>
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

function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('image-preview');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    if (event.target.files && event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}
</script>
</body></html>
