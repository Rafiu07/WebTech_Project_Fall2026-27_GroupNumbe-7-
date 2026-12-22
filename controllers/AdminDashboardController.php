<?php
require_once __DIR__ . "/../models/Database.php";
session_start();

if (empty($_SESSION["loged_in"])) {
    header("Location: logIn.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    if ($_SESSION["role"] == "organization") {
        header("Location: dashO.php");
        exit();
    }
    if ($_SESSION["role"] == "volunteer") {
        header("Location: dashV.php");
        exit();
    }
    header("Location: logIn.php");
    exit();
}

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["deleteOrganization"])) {
    $organizationId = (int)($_POST["organizationId"] ?? 0);
    if ($organizationId > 0) {
        $db->deleteOrganization($organizationId);
    }
    header("Location: adminDashboard.php");
    exit();
}

$Organizations = $db->getAllOrganizations();
$AdminUsername = $_SESSION["username"];
