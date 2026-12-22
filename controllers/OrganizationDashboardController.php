<?php
require_once __DIR__ . "/../models/Database.php";
session_start();

if (empty($_SESSION["loged_in"])) {
    header("Location: logIn.php");
    exit();
}

if ($_SESSION["role"] != "organization") {
    if ($_SESSION["role"] == "admin") {
        header("Location: adminDashboard.php");
        exit();
    }
    if ($_SESSION["role"] == "volunteer") {
        header("Location: dashV.php");
        exit();
    }
    header("Location: logIn.php");
    exit();
}

$OrganizationId = $_SESSION["user_id"];
$db = new Database();
$Organization = $db->getOrganizationById($OrganizationId);

if (!$Organization) {
    $_SESSION = [];
    session_destroy();
    header("Location: logIn.php");
    exit();
}

$Name = $Organization->name;
$Username = $Organization->username;
$Jobs = $db->getJobsByOrganization($OrganizationId);
