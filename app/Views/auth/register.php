<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $success = "Account created successfully!";
}
?>

<div class="backdrop-blur-xl bg-white/10 p-8 rounded-2xl shadow-lg w-96 border border-white/20 animate-[fadeIn_0.6s_ease-out]">
    <h2 class="text-3xl text-center font-bold text-white mb-6">Register</h2>
<?php if (!empty($success)) : ?>
    <div class="bg-green-600/40 text-white px-4 py-3 rounded mb-4">
        <?= $success ?>
</div>
<?php endif; ?>
<form action="" method="POST" class="space-y-4">
<div>
    <label class="block text-gray-200 mb-1">Name</label>
    <input type="text" name="name" required
        class="w-full px-4 py-2 bg-black/30 border border-gray-500 rounded-lg text-white">
</div>

<div>
<label class="block text-gray-200 mb-1">Email</label>
    <input type="email" name="email" required class="w-full px-4 py-2 bg-black/30 border border-gray-500 rounded-lg text-white">
</div>
<div>
    <label class="block text-gray-200 mb-1">Password</label>
    <input type="password" name="password" requiredclass="w-full px-4 py-2 bg-black/30 border border-gray-500 rounded-lg text-white">
</div>
<button type="submit"class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">Register</button>
</form>

<p class="mt-4 text-gray-300 text-center">Already have an account?<a href="/login" class="text-indigo-300 font-semibold">Login</a></p>
</div>

