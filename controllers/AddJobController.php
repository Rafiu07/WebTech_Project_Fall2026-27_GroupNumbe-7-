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

function validateTitle(string $Title): string
{
    if ($Title == "") {
        return "Title Required";
    }
    if (strlen($Title) < 3 || strlen($Title) > 100) {
        return "Title must be 3-100 characters";
    }
    return "";
}

function validateJobDescription(string $Description): string
{
    if ($Description == "") {
        return "Description Required";
    }
    if (strlen($Description) < 10 || strlen($Description) > 1000) {
        return "Description must be 10-1000 characters";
    }
    return "";
}

function validateLocation(string $Location): string
{
    if ($Location == "") {
        return "Location Required";
    }
    if (strlen($Location) < 2 || strlen($Location) > 100) {
        return "Location must be 2-100 characters";
    }
    return "";
}

function validateRequiredHours(string $RequiredHours): string
{
    if ($RequiredHours == "") {
        return "Required Hours Required";
    }
    if (strlen($RequiredHours) < 2 || strlen($RequiredHours) > 50) {
        return "Required hours must be 2-50 characters";
    }
    return "";
}

function validateVacancies(string $Vacancies): string
{
    if ($Vacancies == "") {
        return "Number of Vacancies Required";
    }
    if (!preg_match("/^[0-9]+$/", $Vacancies) || (int)$Vacancies < 1 || (int)$Vacancies > 100) {
        return "Number of vacancies must be a whole number from 1 to 100";
    }
    return "";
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

$Title = "";
$JobDescription = "";
$Location = "";
$RequiredHours = "";
$Vacancies = "";
$TitleError = "";
$JobDescriptionError = "";
$LocationError = "";
$RequiredHoursError = "";
$VacanciesError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Title = trim($_POST["title"] ?? "");
    $JobDescription = trim($_POST["description"] ?? "");
    $Location = trim($_POST["location"] ?? "");
    $RequiredHours = trim($_POST["requiredHours"] ?? "");
    $Vacancies = trim($_POST["vacancies"] ?? "");

    $TitleError = validateTitle($Title);
    $JobDescriptionError = validateJobDescription($JobDescription);
    $LocationError = validateLocation($Location);
    $RequiredHoursError = validateRequiredHours($RequiredHours);
    $VacanciesError = validateVacancies($Vacancies);

    if ($TitleError == "" && $JobDescriptionError == "" && $LocationError == "" && $RequiredHoursError == "" && $VacanciesError == "") {
        if ($db->createJob($OrganizationId, $Title, $JobDescription, $Location, $RequiredHours, $Vacancies)) {
            header("Location: dashO.php");
            exit();
        }
    }
}
