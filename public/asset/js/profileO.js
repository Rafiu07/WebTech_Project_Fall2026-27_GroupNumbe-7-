function validateOrganizationProfile() {
    var Name = document.getElementById("name").value.trim();
    var Email = document.getElementById("email").value.trim();
    var Phone = document.getElementById("phone").value.trim();
    var Address = document.getElementById("address").value.trim();
    var Description = document.getElementById("description").value.trim();

    var NameError = "";
    var EmailError = "";
    var PhoneError = "";
    var AddressError = "";
    var DescriptionError = "";
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Name == "") {
        NameError = "Organization Name Required";
    } else if (Name.length < 3 || Name.length > 100) {
        NameError = "Organization name must be 3-100 characters";
    } else if (!/^[a-zA-Z0-9 &.,'-]+$/.test(Name)) {
        NameError = "Organization name can contain only letters, numbers, spaces and & . , ' -";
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

    document.getElementById("NameError").innerHTML = NameError;
    document.getElementById("EmailError").innerHTML = EmailError;
    document.getElementById("PhoneError").innerHTML = PhoneError;
    document.getElementById("AddressError").innerHTML = AddressError;
    document.getElementById("DescriptionError").innerHTML = DescriptionError;

    if (NameError != "" || EmailError != "" || PhoneError != "" || AddressError != "" || DescriptionError != "") {
        return false;
    }
    return true;
}

function validateOrganizationPassword() {
    var CurrentPassword = document.getElementById("currentPassword").value;
    var NewPassword = document.getElementById("newPassword").value;
    var NewPasswordAgain = document.getElementById("newPasswordAgain").value;

    var CurrentPasswordError = "";
    var NewPasswordError = "";
    var NewPasswordAgainError = "";

    if (CurrentPassword == "") {
        CurrentPasswordError = "Current Password Is Required";
    }

    if (NewPassword == "") {
        NewPasswordError = "New Password Is Required";
    } else if (NewPassword.length < 8) {
        NewPasswordError = "Password Must be at least 8 characters";
    } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(NewPassword)) {
        NewPasswordError = "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }

    if (NewPasswordAgain == "") {
        NewPasswordAgainError = "New Password Again Is Required";
    } else if (NewPassword != NewPasswordAgain) {
        NewPasswordAgainError = "Passwords do not match";
    }

    document.getElementById("CurrentPasswordError").innerHTML = CurrentPasswordError;
    document.getElementById("NewPasswordError").innerHTML = NewPasswordError;
    document.getElementById("NewPasswordAgainError").innerHTML = NewPasswordAgainError;

    if (CurrentPasswordError != "" || NewPasswordError != "" || NewPasswordAgainError != "") {
        return false;
    }
    return true;
}
