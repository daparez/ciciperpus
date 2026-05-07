<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusApp - Sistem Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    <nav class="fixed top-0 w-full h-16 bg-white border-b border-gray-200 z-30 flex items-center justify-between px-8">
        <div class="md:hidden font-bold text-blue-600">PerpusApp</div> <div class="hidden md:block"></div> <div class="flex items-center gap-4 ml-auto">
            <span class="text-sm text-gray-500">Halo, <b class="text-gray-800"><?= $_SESSION['nama']; ?></b></span>
<a href="../../logout.php" class="bg-red-50 text-red-600 px-4 py-1.5 rounded-lg text-xs font-bold border border-red-100 hover:bg-red-100 transition">
    Keluar
</a>
        </div>
    </nav>