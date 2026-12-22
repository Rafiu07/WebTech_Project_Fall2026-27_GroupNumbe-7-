function collect_login_data() {
    var Username = document.getElementById("Username").value.trim();
    var password = document.getElementById("password").value;
    var UsernameError = "";
    var PasswordError = "";

    if (Username == "") {
        UsernameError = "Username Is Required";
    }
    if (password == "") {
        PasswordError = "Password Is Required";
    }

    document.getElementById("UsernameError").innerHTML = UsernameError;
    document.getElementById("PasswordError").innerHTML = PasswordError;

    if (UsernameError != "" || PasswordError != "") {
        return false;
    }
    return true;
}
