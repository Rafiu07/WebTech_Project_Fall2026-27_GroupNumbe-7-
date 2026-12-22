function validateOrganization() {
    var Name = document.getElementById("name").value.trim();
    var Username = document.getElementById("username").value.trim();
    var Email = document.getElementById("email").value.trim();
    var Phone = document.getElementById("phone").value.trim();
    var Address = document.getElementById("address").value.trim();
    var Description = document.getElementById("description").value.trim();
    var Password = document.getElementById("password").value;
    var ConfirmPassword = document.getElementById("confirmPassword").value;

    var NameError = "";
    var UsernameError = "";
    var EmailError = "";
    var PhoneError = "";
    var AddressError = "";
    var DescriptionError = "";
    var PasswordError = "";
    var ConfirmPasswordError = "";
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Name == "") {
        NameError = "Organization Name Required";
    } else if (Name.length < 3 || Name.length > 100) {
        NameError = "Organization name must be 3-100 characters";
    } else if (!/^[a-zA-Z0-9 &.,'-]+$/.test(Name)) {
        NameError = "Organization name can contain only letters, numbers, spaces and & . , ' -";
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

    if (Description == "") {
        DescriptionError = "Description Required";
    } else if (Description.length < 10 || Description.length > 500) {
        DescriptionError = "Description must be 10-500 characters";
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
    document.getElementById("DescriptionError").innerHTML = DescriptionError;
    document.getElementById("PasswordError").innerHTML = PasswordError;
    document.getElementById("ConfirmPasswordError").innerHTML = ConfirmPasswordError;

    if (NameError != "" || UsernameError != "" || EmailError != "" || PhoneError != "" || AddressError != "" || DescriptionError != "" || PasswordError != "" || ConfirmPasswordError != "") {
        return false;
    }
    return true;
}
