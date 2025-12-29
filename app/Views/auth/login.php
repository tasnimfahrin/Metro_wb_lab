<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($email === "test@example.com" && $password === "123456") {
        $_SESSION["user"] = $email;
        header("Location: /dashboard");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<div class="backdrop-blur-xl bg-white/10 p-8 rounded-2xl shadow-lg w-96 border border-white/20 animate-[fadeIn_0.6s_ease-out]">
<h2 class="text-3xl text-center font-bold text-white mb-6">Login</h2>

<?php if (!empty($error)) : ?>
    <div class="bg-red-600/40 text-white px-4 py-3 rounded mb-4">
        <?= $error ?>
    </div>
<?php endif; ?>
<form action="" method="POST" class="space-y-4">
<div>
    <label class="block text-gray-200 mb-1">Email</label>
    <input type="email" name="email" requiredclass="w-full px-4 py-2 bg-black/30 border border-gray-500 rounded-lg text-white">
</div>
<div>
    <label class="block text-gray-200 mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-4 py-2 bg-black/30 border border-gray-500 rounded-lg text-white">
</div>
<button type="submit"
    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
    Login
</button>
</form>

<p class="mt-4 text-gray-300 text-center">
    Don't have an account?
    <a href="/register" class="text-indigo-300 font-semibold">Register</a>
</p>
</div>
