<?php
require_once __DIR__ . "/../models/Database.php";

function validateName(string $Name): string
{
    if ($Name == "") {
        return "Name Required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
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

function validateSkills(string $Skills): string
{
    if ($Skills == "") {
        return "Skills Required";
    }
    if ($Skills != "technical" && $Skills != "media" && $Skills != "management" && $Skills != "logistics") {
        return "Select a valid skill";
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

$volunteerName = "";
$username = "";
$volunteerEmail = "";
$volunteerPhone = "";
$volunteerAddress = "";
$skills = "";

$NameError = "";
$UsernameError = "";
$EmailError = "";
$PhoneError = "";
$AddressError = "";
$SkillsError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $volunteerName = trim($_POST["volunteerName"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $volunteerEmail = trim($_POST["volunteerEmail"] ?? "");
    $volunteerPhone = trim($_POST["volunteerPhone"] ?? "");
    $volunteerAddress = trim($_POST["volunteerAddress"] ?? "");
    $skills = trim($_POST["skills"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    $NameError = validateName($volunteerName);
    $UsernameError = validateUserName($username);
    $EmailError = validateEmail($volunteerEmail);
    $PhoneError = validatePhone($volunteerPhone);
    $AddressError = validateAddress($volunteerAddress);
    $SkillsError = validateSkills($skills);
    $PasswordError = validatePassword($password);
    $ConfirmPasswordError = validateConfirmPassword($password, $confirmPassword);

    if ($NameError == "" && $UsernameError == "" && $EmailError == "" && $PhoneError == "" && $AddressError == "" && $SkillsError == "" && $PasswordError == "" && $ConfirmPasswordError == "") {
        $db = new Database();

        if ($db->usernameExists($username)) {
            $UsernameError = "Username Already Exists";
        }

        if ($db->volunteerEmailExists($volunteerEmail)) {
            $EmailError = "Email Already Exists";
        }

        if ($UsernameError == "" && $EmailError == "") {
            if ($db->createVolunteer($volunteerName, $username, $volunteerEmail, $volunteerPhone, $volunteerAddress, $skills, $password)) {
                header("Location: logIn.php");
                exit();
            }
        }
    }
}
