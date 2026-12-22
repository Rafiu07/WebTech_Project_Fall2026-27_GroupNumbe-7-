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

$ApplicationMessage = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $applicationId = (int)($_POST["applicationId"] ?? 0);
    $action = $_POST["action"] ?? "";
    $application = $db->getApplicationForOrganization($applicationId, $OrganizationId);

    if ($application) {
        if ($action == "approve" && $application->status == "pending") {
            $approvedCount = $db->countApprovedApplications($application->job_id);
            if ($approvedCount >= $application->vacancies) {
                $ApplicationMessage = "All vacancies for this job are filled";
            } else {
                $db->updateApplicationStatus($application->id, "approved");
            }
        }

        if ($action == "reject" && $application->status == "pending") {
            $db->updateApplicationStatus($application->id, "rejected");
        }

        if ($action == "remove" && $application->status == "approved") {
            $db->updateApplicationStatus($application->id, "removed");
        }
    }
}

$Applications = $db->getApplicationsByOrganization($OrganizationId);
