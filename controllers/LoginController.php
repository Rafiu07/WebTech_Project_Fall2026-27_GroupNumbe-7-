<?php
require_once __DIR__ . "/../models/Database.php";
session_start();

if (!empty($_SESSION["loged_in"])) {
    if ($_SESSION["role"] == "admin") {
        header("Location: adminDashboard.php");
        exit();
    }
    if ($_SESSION["role"] == "organization") {
        header("Location: dashO.php");
        exit();
    }
    if ($_SESSION["role"] == "volunteer") {
        header("Location: dashV.php");
        exit();
    }
}

function validateLoginUsername(string $Username): string
{
    if ($Username == "") {
        return "Username Is Required";
    }
    return "";
}

function validateLoginPassword(string $Password): string
{
    if ($Password == "") {
        return "Password Is Required";
    }
    return "";
}

$Username = "";
$password = "";
$UsernameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

if (isset($_COOKIE["remember_user"])) {
    $Username = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Username = trim($_POST["Username"] ?? "");
    $password = $_POST["password"] ?? "";
    $Remember = isset($_POST["rememberMe"]);

    $UsernameError = validateLoginUsername($Username);
    $PasswordError = validateLoginPassword($password);

    if ($UsernameError == "" && $PasswordError == "") {
        $db = new Database();
        $user = false;
        $role = "";

        $admin = $db->getAdminByUsername($Username);
        if ($admin) {
            $user = $admin;
            $role = "admin";
        }

        if (!$user) {
            $organization = $db->getOrganizationByUsername($Username);
            if ($organization) {
                $user = $organization;
                $role = "organization";
            }
        }

        if (!$user) {
            $volunteer = $db->getVolunteerByUsername($Username);
            if ($volunteer) {
                $user = $volunteer;
                $role = "volunteer";
            }
        }

        if ($user && password_verify($password, $user->password)) {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["user_id"] = $user->id;
            $_SESSION["username"] = $Username;
            $_SESSION["role"] = $role;

            if ($Remember) {
                setcookie("remember_user", $Username, time() + 3600, "/");
            } else {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            if ($role == "admin") {
                header("Location: adminDashboard.php");
                exit();
            }
            if ($role == "organization") {
                header("Location: dashO.php");
                exit();
            }
            header("Location: dashV.php");
            exit();
        } else {
            $Message = "Invalid Username or Password";
        }
    }
}
