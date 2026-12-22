<?php
require_once __DIR__ . "/../models/Database.php";
session_start();

if (empty($_SESSION["loged_in"])) {
    header("Location: logIn.php");
    exit();
}

if ($_SESSION["role"] != "volunteer") {
    if ($_SESSION["role"] == "admin") {
        header("Location: adminDashboard.php");
        exit();
    }
    if ($_SESSION["role"] == "organization") {
        header("Location: dashO.php");
        exit();
    }
    header("Location: logIn.php");
    exit();
}

$VolunteerId = $_SESSION["user_id"];
$db = new Database();
$Volunteer = $db->getVolunteerById($VolunteerId);

if (!$Volunteer) {
    $_SESSION = [];
    session_destroy();
    header("Location: logIn.php");
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $action = $_POST["action"] ?? "";
    $applicationId = (int)($_POST["applicationId"] ?? 0);
    if ($action == "cancel") {
        $application = $db->getApplicationForVolunteer($applicationId, $VolunteerId);
        if ($application && $application->status == "pending") {
            $db->cancelApplication($applicationId, $VolunteerId);
        }
    }
    header("Location: applicationsV.php");
    exit();
}

$Applications = $db->getApplicationsByVolunteer($VolunteerId);
