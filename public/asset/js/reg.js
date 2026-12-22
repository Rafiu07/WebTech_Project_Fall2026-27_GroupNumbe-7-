function collect_reg_data() {
    var Name = document.getElementById("volunteerName").value.trim();
    var Username = document.getElementById("username").value.trim();
    var Email = document.getElementById("volunteerEmail").value.trim();
    var Phone = document.getElementById("volunteerPhone").value.trim();
    var Address = document.getElementById("volunteerAddress").value.trim();
    var Skills = document.getElementById("skills").value;
    var Password = document.getElementById("password").value;
    var ConfirmPassword = document.getElementById("confirmPassword").value;

    var NameError = "";
    var UsernameError = "";
    var EmailError = "";
    var PhoneError = "";
    var AddressError = "";
    var SkillsError = "";
    var PasswordError = "";
    var ConfirmPasswordError = "";
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Name == "") {
        NameError = "Name Required";
    } else if (!/^[a-zA-Z][a-zA-Z .]{2,49}$/.test(Name)) {
        NameError = "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }

    if (Username == "") {
        UsernameError = "Username Is Required";
    } else if (!/^[a-zA-Z0-9_]{4,20}$/.test(Username)) {
        UsernameError = "Username Must be 4-20 characters (letters, numbers, underscore)";
    }

    if (Email == "") {
        EmailError = "Email Is Required";
    } else if (!emailPattern.test(Email)) {
        EmailError = "Enter a Valid Email Address";
    }

    if (Phone == "") {
        PhoneError = "Phone Number Required";
    } else if (!/^(?:\+88|88)?01[3-9]\d{8}$/.test(Phone)) {
        PhoneError = "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }

    if (Address == "") {
        AddressError = "Address Required";
    } else if (Address.length < 10 || Address.length > 255) {
        AddressError = "Address must be 10-255 characters";
    }

    if (Skills == "") {
        SkillsError = "Skills Required";
    } else if (Skills != "technical" && Skills != "media" && Skills != "management" && Skills != "logistics") {
        SkillsError = "Select a valid skill";
    }

    if (Password == "") {
        PasswordError = "Password Is Required";
    } else if (Password.length < 8) {
        PasswordError = "Password Must be at least 8 characters";
    } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(Password)) {
        PasswordError = "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }

    if (ConfirmPassword == "") {
        ConfirmPasswordError = "Confirm Password Is Required";
    } else if (Password != ConfirmPassword) {
        ConfirmPasswordError = "Passwords do not match";
    }

    document.getElementById("NameError").innerHTML = NameError;
    document.getElementById("UsernameError").innerHTML = UsernameError;
    document.getElementById("EmailError").innerHTML = EmailError;
    document.getElementById("PhoneError").innerHTML = PhoneError;
    document.getElementById("AddressError").innerHTML = AddressError;
    document.getElementById("SkillsError").innerHTML = SkillsError;
    document.getElementById("PasswordError").innerHTML = PasswordError;
    document.getElementById("ConfirmPasswordError").innerHTML = ConfirmPasswordError;

    if (NameError != "" || UsernameError != "" || EmailError != "" || PhoneError != "" || AddressError != "" || SkillsError != "" || PasswordError != "" || ConfirmPasswordError != "") {
        return false;
    }
    return true;
}
