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

$VolunteerName = $Volunteer->name;
$Username = $Volunteer->username;
$statApplied = $db->countApplicationsByVolunteer($VolunteerId);
$statApproved = $db->countApprovedByVolunteer($VolunteerId);
$statPending = $db->countPendingByVolunteer($VolunteerId);
$statVacancies = $db->countJobs();
$Vacancies = $db->getAllJobs();
$Applications = $db->getApplicationsByVolunteer($VolunteerId);
