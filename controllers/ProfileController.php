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

$VolunteerId = $_SESSION["user_id"];
$db = new Database();
$Volunteer = $db->getVolunteerById($VolunteerId);

if (!$Volunteer) {
    $_SESSION = [];
    session_destroy();
    header("Location: logIn.php");
    exit();
}

$Name = $Volunteer->name;
$Username = $Volunteer->username;
$Email = $Volunteer->email;
$Phone = $Volunteer->phone;
$Address = $Volunteer->address;
$Skills = $Volunteer->skills;
$CvFile = $Volunteer->cv_file;

$NameError = "";
$EmailError = "";
$PhoneError = "";
$AddressError = "";
$SkillsError = "";
$CvError = "";
$CurrentPasswordError = "";
$NewPasswordError = "";
$NewPasswordAgainError = "";
$ProfileMessage = "";
$PasswordMessage = "";
$CvMessage = "";

$UploadFolder = __DIR__ . "/../uploads/cv/";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    if (isset($_POST["deleteAccount"])) {
        $cvFiles = glob($UploadFolder . $VolunteerId . "_*.pdf");
        if ($cvFiles) {
            foreach ($cvFiles as $cvPath) {
                if (file_exists($cvPath)) {
                    unlink($cvPath);
                }
            }
        }
        if ($CvFile != "") {
            $oldPath = $UploadFolder . basename($CvFile);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        $db->deleteVolunteer($VolunteerId);
        $_SESSION = [];
        session_destroy();
        header("Location: logIn.php");
        exit();
    }

    if (isset($_POST["updateProfile"])) {
        $Name = trim($_POST["name"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");
        $Address = trim($_POST["address"] ?? "");
        $Skills = trim($_POST["skills"] ?? "");

        $NameError = validateName($Name);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $AddressError = validateAddress($Address);
        $SkillsError = validateSkills($Skills);

        if ($EmailError == "" && $db->volunteerEmailExists($Email, $VolunteerId)) {
            $EmailError = "Email Already Exists";
        }

        if ($NameError == "" && $EmailError == "" && $PhoneError == "" && $AddressError == "" && $SkillsError == "") {
            $db->updateVolunteer($VolunteerId, $Name, $Email, $Phone, $Address, $Skills);
            $ProfileMessage = "Profile updated";
        }
    }

    if (isset($_POST["uploadCV"])) {
        if (!isset($_FILES["cvFile"]) || $_FILES["cvFile"]["error"] == UPLOAD_ERR_NO_FILE) {
            $CvError = "Please choose a PDF CV";
        } else if ($_FILES["cvFile"]["error"] == UPLOAD_ERR_INI_SIZE || $_FILES["cvFile"]["error"] == UPLOAD_ERR_FORM_SIZE) {
            $CvError = "CV file must be 2 MB or less";
        } else if ($_FILES["cvFile"]["error"] != UPLOAD_ERR_OK) {
            $CvError = "CV upload failed";
        } else {
            $cvName = $_FILES["cvFile"]["name"];
            $cvExtension = strtolower(pathinfo($cvName, PATHINFO_EXTENSION));
            if ($cvExtension != "pdf") {
                $CvError = "Only PDF files are accepted";
            } else if ($_FILES["cvFile"]["size"] > 2 * 1024 * 1024) {
                $CvError = "CV file must be 2 MB or less";
            } else {
                if (!is_dir($UploadFolder)) {
                    mkdir($UploadFolder, 0777, true);
                }
                $newFileName = $VolunteerId . "_" . time() . "_" . uniqid() . ".pdf";
                if (move_uploaded_file($_FILES["cvFile"]["tmp_name"], $UploadFolder . $newFileName)) {
                    if ($CvFile != "" && !$db->applicationUsesCV($CvFile)) {
                        $oldPath = $UploadFolder . basename($CvFile);
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $db->updateVolunteerCV($VolunteerId, $newFileName);
                    $CvFile = $newFileName;
                    $CvMessage = "CV uploaded";
                } else {
                    $CvError = "CV upload failed";
                }
            }
        }
    }

    if (isset($_POST["changePassword"])) {
        $CurrentPassword = $_POST["currentPassword"] ?? "";
        $NewPassword = $_POST["newPassword"] ?? "";
        $NewPasswordAgain = $_POST["newPasswordAgain"] ?? "";

        $CurrentPasswordError = validateCurrentPassword($CurrentPassword);
        $NewPasswordError = validateNewPassword($NewPassword);
        $NewPasswordAgainError = validateNewPasswordAgain($NewPassword, $NewPasswordAgain);

        if ($CurrentPasswordError == "" && !password_verify($CurrentPassword, $Volunteer->password)) {
            $CurrentPasswordError = "Current password is incorrect";
        }

        if ($CurrentPasswordError == "" && $NewPasswordError == "" && $NewPasswordAgainError == "") {
            $db->updateVolunteerPassword($VolunteerId, $NewPassword);
            $PasswordMessage = "Password changed";
        }
    }
}
