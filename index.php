<?php

require_once 'controller/BilletController.php';

$requestUri = $_SERVER['REQUEST_URI'];

$requestUri = strtok($requestUri, '?');

if ($requestUri === '/') {
    header("Location: /billet/1");
    exit();

} elseif (preg_match('#^/billet/(\d+)$#', $requestUri, $matches)) {
    $id = $matches[1];

    $controller = new BilletController();
    
    $controller->afficherBillet($id);

} else {
    http_response_code(404);
    echo "Erreur 404 : Page introuvable.";
}
?>