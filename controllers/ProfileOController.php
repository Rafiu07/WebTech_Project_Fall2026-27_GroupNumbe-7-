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

function validateOrganizationName(string $Name): string
{
    if ($Name == "") {
        return "Organization Name Required";
    }
    if (strlen($Name) < 3 || strlen($Name) > 100) {
        return "Organization name must be 3-100 characters";
    }
    if (!preg_match("/^[a-zA-Z0-9 &.,'-]+$/", $Name)) {
        return "Organization name can contain only letters, numbers, spaces and & . , ' -";
    }
    return "";
}

function validateEmail(string $Email): string
{
    if ($Email == "") {
        return "Email Is Required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePhone(string $Phone): string
{
    if ($Phone == "") {
        return "Phone Number Required";
    }
    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone)) {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateAddress(string $Address): string
{
    if ($Address == "") {
        return "Address Required";
    }
    if (strlen($Address) < 10 || strlen($Address) > 255) {
        return "Address must be 10-255 characters";
    }
    return "";
}

function validateDescription(string $Description): string
{
    if ($Description == "") {
        return "Description Required";
    }
    if (strlen($Description) < 10 || strlen($Description) > 500) {
        return "Description must be 10-500 characters";
    }
    return "";
}

function validateCurrentPassword(string $CurrentPassword): string
{
    if ($CurrentPassword == "") {
        return "Current Password Is Required";
    }
    return "";
}

function validateNewPassword(string $Password): string
{
    if ($Password == "") {
        return "New Password Is Required";
    }
    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateNewPasswordAgain(string $Password, string $ConfirmPassword): string
{
    if ($ConfirmPassword == "") {
        return "New Password Again Is Required";
    }
    if ($Password != $ConfirmPassword) {
        return "Passwords do not match";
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

$Name = $Organization->name;
$Username = $Organization->username;
$Email = $Organization->email;
$Phone = $Organization->phone;
$Address = $Organization->address;
$Description = $Organization->description;

$NameError = "";
$EmailError = "";
$PhoneError = "";
$AddressError = "";
$DescriptionError = "";
$CurrentPasswordError = "";
$NewPasswordError = "";
$NewPasswordAgainError = "";
$ProfileMessage = "";
$PasswordMessage = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    if (isset($_POST["updateProfile"])) {
        $Name = trim($_POST["name"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");
        $Address = trim($_POST["address"] ?? "");
        $Description = trim($_POST["description"] ?? "");

        $NameError = validateOrganizationName($Name);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $AddressError = validateAddress($Address);
        $DescriptionError = validateDescription($Description);

        if ($EmailError == "" && $db->organizationEmailExists($Email, $OrganizationId)) {
            $EmailError = "Email Already Exists";
        }

        if ($NameError == "" && $EmailError == "" && $PhoneError == "" && $AddressError == "" && $DescriptionError == "") {
            $db->updateOrganization($OrganizationId, $Name, $Email, $Phone, $Address, $Description);
            $Organization = $db->getOrganizationById($OrganizationId);
            $ProfileMessage = "Profile updated";
        }
    }

    if (isset($_POST["changePassword"])) {
        $CurrentPassword = $_POST["currentPassword"] ?? "";
        $NewPassword = $_POST["newPassword"] ?? "";
        $NewPasswordAgain = $_POST["newPasswordAgain"] ?? "";

        $CurrentPasswordError = validateCurrentPassword($CurrentPassword);
        $NewPasswordError = validateNewPassword($NewPassword);
        $NewPasswordAgainError = validateNewPasswordAgain($NewPassword, $NewPasswordAgain);

        if ($CurrentPasswordError == "" && !password_verify($CurrentPassword, $Organization->password)) {
            $CurrentPasswordError = "Current password is incorrect";
        }

        if ($CurrentPasswordError == "" && $NewPasswordError == "" && $NewPasswordAgainError == "") {
            $db->updateOrganizationPassword($OrganizationId, $NewPassword);
            $PasswordMessage = "Password changed";
        }
    }
}
