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

function validateUserName(string $UserName): string
{
    if ($UserName == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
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

function validatePassword(string $Password): string
{
    if ($Password == "") {
        return "Password Is Required";
    }
    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword(string $Password, string $ConfirmPassword): string
{
    if ($ConfirmPassword == "") {
        return "Confirm Password Is Required";
    }
    if ($Password != $ConfirmPassword) {
        return "Passwords do not match";
    }
    return "";
}

$Name = "";
$Username = "";
$Email = "";
$Phone = "";
$Address = "";
$Description = "";

$NameError = "";
$UsernameError = "";
$EmailError = "";
$PhoneError = "";
$AddressError = "";
$DescriptionError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["name"] ?? "");
    $Username = trim($_POST["username"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $Address = trim($_POST["address"] ?? "");
    $Description = trim($_POST["description"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";

    $NameError = validateOrganizationName($Name);
    $UsernameError = validateUserName($Username);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $AddressError = validateAddress($Address);
    $DescriptionError = validateDescription($Description);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

    if ($NameError == "" && $UsernameError == "" && $EmailError == "" && $PhoneError == "" && $AddressError == "" && $DescriptionError == "" && $PasswordError == "" && $ConfirmPasswordError == "") {
        if ($db->usernameExists($Username)) {
            $UsernameError = "Username Already Exists";
        }
        if ($db->organizationEmailExists($Email)) {
            $EmailError = "Email Already Exists";
        }
        if ($UsernameError == "" && $EmailError == "") {
            if ($db->createOrganization($Name, $Username, $Email, $Phone, $Address, $Description, $Password)) {
                header("Location: adminDashboard.php");
                exit();
            }
        }
    }
}

$AdminUsername = $_SESSION["username"];
