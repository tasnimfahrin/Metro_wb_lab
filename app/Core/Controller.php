<?php
namespace App\Core;

abstract class Controller {

protected function view($path, $data = []) {

extract($data);

ob_start();
include __DIR__ . '/../Views/' . $path;
$content = ob_get_clean();

include __DIR__ . '/../Views/layout.php';
}
}
