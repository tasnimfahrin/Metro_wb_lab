<?php
use App\Core\Session;
$title = 'Dashboard | AuthBoard';
ob_start();
?>

<?php if (Session::get('success')): ?>
    <div class="message success">
        <?= htmlspecialchars(Session::get('success')) ?>
        <?php Session::remove('success'); ?>
    </div>
<?php endif; ?>

<?php if (Session::get('error')): ?>
    <div class="message error">
        <?= htmlspecialchars(Session::get('error')) ?>
        <?php Session::remove('error'); ?>
    </div>
<?php endif; ?>

<h2>Welcome, <?php echo  htmlspecialchars($user['name']) ?></h2>
<p>Your email: <?= htmlspecialchars($user['email']) ?></p>

<form action="/create-post" method="POST" enctype="multipart/form-data" class="space-y-4 mt-6">
    <textarea name="content" rows="4" placeholder="Write your status..." class="w-full p-2 border border-gray-300 rounded-md"></textarea>

    <input type="file" name="image" class="w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2" />

    <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded-md">Post</button>
</form>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>

