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

function validateMessage(string $Message): string
{
    if (strlen($Message) > 500) {
        return "Message must be 500 characters or less";
    }
    return "";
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
$CvFile = $Volunteer->cv_file;
$Message = "";
$MessageError = "";
$ApplyError = "";
$Job = false;
$JobId = 0;
$ShowApplication = false;

if (isset($_GET["job"])) {
    $ShowApplication = true;
    $JobId = (int)$_GET["job"];
    $Job = $db->getJobById($JobId);
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["apply"])) {
    $ShowApplication = true;
    $JobId = (int)($_POST["jobId"] ?? 0);
    $Job = $db->getJobById($JobId);
    $Message = trim($_POST["message"] ?? "");
    $MessageError = validateMessage($Message);

    if (!$Job) {
        $ApplyError = "Job not found";
    } else if ($CvFile == "" || $CvFile == null) {
        $ApplyError = "Please upload your CV on your profile first";
    } else {
        $existing = $db->getApplicationByJobAndVolunteer($JobId, $VolunteerId);
        if ($existing && ($existing->status == "pending" || $existing->status == "approved")) {
            $ApplyError = "You already have an application for this job";
        } else if ($db->countApprovedApplications($JobId) >= $Job->vacancies) {
            $ApplyError = "All vacancies for this job are filled";
        } else if ($MessageError == "") {
            if ($existing) {
                $db->reapplyApplication($existing->id, $Message, $CvFile);
            } else {
                $db->createApplication($JobId, $VolunteerId, $Message, $CvFile);
            }
            header("Location: applicationsV.php");
            exit();
        }
    }
}

$Vacancies = $db->getAllJobs();
