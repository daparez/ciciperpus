<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-sm">
        <div class="bg-white rounded-2xl shadow-xl p-10">
            <h2 class="text-center text-3xl font-extrabold text-gray-900 mb-2">Login</h2>
            <p class="text-center text-sm text-gray-500 mb-8">Akses Panel Petugas</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-50 text-red-500 text-xs p-3 rounded-lg border border-red-100 mb-6 text-center italic">
                    Username atau password salah!
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST" class="space-y-5">
                <div>
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wide">Username</label>
                    <input type="text" name="username" required class="w-full px-0 py-2 border-b-2 border-gray-100 focus:border-blue-500 outline-none transition bg-transparent">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wide">Password</label>
                    <input type="password" name="password" required class="w-full px-0 py-2 border-b-2 border-gray-100 focus:border-blue-500 outline-none transition bg-transparent">
                </div>
                <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg transition transform active:scale-95">
                    Masuk Sekarang
                </button>
            </form>
        </div>
    </div>
</body>
</html>