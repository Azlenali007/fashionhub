<?php
/**
 * FashionHub Web Installer - Step 1: Welcome
 */
session_start();
if (file_exists(__DIR__ . '/../storage/installed.lock')) {
    die("<!DOCTYPE html><html><head><script src='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4'></script></head><body class='bg-gray-50 flex items-center justify-center min-h-screen'><div class='bg-white p-8 rounded-3xl shadow-lg text-center max-w-md'><h1 class='text-2xl font-bold text-red-600 mb-2'>Already Installed</h1><p class='text-gray-600 text-sm mb-4'>FashionHub is already installed on this server. To reinstall, please remove storage/installed.lock.</p><a href='../index.php' class='bg-purple-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold'>Go to Website</a></div></body></html>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install FashionHub - Web Installer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 font-['Poppins',sans-serif] text-gray-800">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-purple-600 text-white rounded-2xl mx-auto flex items-center justify-center text-2xl font-bold mb-3 shadow-md">🛍️</div>
                <h1 class="text-3xl font-extrabold text-gray-900">FashionHub Installer</h1>
                <p class="text-gray-500 text-sm mt-1">Professional E-Commerce Reselling Setup Wizard</p>
            </div>

            <div class="space-y-4 text-sm text-gray-600 mb-8 leading-relaxed">
                <p>Welcome to the FashionHub installation wizard. This wizard will guide you through setting up your MySQL database, checking server requirements, and creating your secure admin account.</p>
                <p class="font-semibold text-purple-700">Before starting, please ensure you have your cPanel MySQL database name, username, and password ready.</p>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-400 font-medium">Step 1 of 5</span>
                <a href="requirements.php" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md transition">
                    Start Installation ➔
                </a>
            </div>
        </div>
    </div>
</body>
</html>
