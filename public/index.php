<?php
// public/index.php

require_once __DIR__ . '/../app/Controllers/AchatController.php';

$action = $_GET['action'] ?? 'index';

$controller = new AchatController();

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            header('Location: /gestion_courses/public/?action=create');
        }
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
