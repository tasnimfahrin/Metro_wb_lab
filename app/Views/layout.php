<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'AuthBoard' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a, #000000);
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-200">
    <div class="w-full min-h-screen flex flex-col">
        
        <header class="p-8 text-center">
            <h1 class="text-4xl font-extrabold text-white tracking-tight drop-shadow-2xl">
                AuthBoard
            </h1>
        </header>

        <main class="flex-1 flex justify-center items-center px-4">
            <div class="w-full max-w-4xl">
                <?= $content ?>
            </div>
        </main>

        <footer class="p-6 text-center text-gray-500 text-xs uppercase tracking-widest">
            &copy; <?= date('Y') ?> AuthBoard - Educational Project
        </footer>
    </div>
</body>
</html>