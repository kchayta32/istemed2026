<?php
/**
 * Youth Innovation Project #3 - Registration System
 * PHP Framework Version
 * Main Entry Point
 */

// Configuration
require_once 'config/config.php';

// Start session
session_start();

// Simple Router
$page = $_GET['page'] ?? 'register';

// Include header
include 'views/partials/header.php';

// Route to appropriate page
switch ($page) {
    case 'home':
        include 'views/home.php';
        break;
    case 'register':
        include 'controllers/RegistrationController.php';
        $controller = new RegistrationController();
        $controller->showForm();
        break;
    case 'submit':
        include 'controllers/RegistrationController.php';
        $controller = new RegistrationController();
        $controller->processRegistration();
        break;
    case 'success':
        include 'views/success.php';
        break;
    case 'author':
        include 'controllers/AuthorController.php';
        $controller = new AuthorController();
        $controller->showForm();
        break;
    case 'author-submit':
        include 'controllers/AuthorController.php';
        $controller = new AuthorController();
        $controller->processRegistration();
        break;
    case 'author-success':
        include 'views/author-success.php';
        break;
    default:
        include 'views/home.php';
        break;
}

// Include footer
include 'views/partials/footer.php';
