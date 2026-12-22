function validateVolunteerProfile() {
    var Name = document.getElementById("name").value.trim();
    var Email = document.getElementById("email").value.trim();
    var Phone = document.getElementById("phone").value.trim();
    var Address = document.getElementById("address").value.trim();
    var Skills = document.getElementById("skills").value;

    var NameError = "";
    var EmailError = "";
    var PhoneError = "";
    var AddressError = "";
    var SkillsError = "";
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Name == "") {
        NameError = "Name Required";
    } else if (!/^[a-zA-Z][a-zA-Z .]{2,49}$/.test(Name)) {
        NameError = "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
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

    document.getElementById("NameError").innerHTML = NameError;
    document.getElementById("EmailError").innerHTML = EmailError;
    document.getElementById("PhoneError").innerHTML = PhoneError;
    document.getElementById("AddressError").innerHTML = AddressError;
    document.getElementById("SkillsError").innerHTML = SkillsError;

    if (NameError != "" || EmailError != "" || PhoneError != "" || AddressError != "" || SkillsError != "") {
        return false;
    }
    return true;
}

function validateCV() {
    var fileInput = document.getElementById("cvFile");
    var CvError = "";

    if (fileInput.files.length == 0) {
        CvError = "Please choose a PDF CV";
    } else {
        var file = fileInput.files[0];
        var fileName = file.name.toLowerCase();
        if (fileName.slice(-4) != ".pdf") {
            CvError = "Only PDF files are accepted";
        } else if (file.size > 2 * 1024 * 1024) {
            CvError = "CV file must be 2 MB or less";
        }
    }

    document.getElementById("CvError").innerHTML = CvError;

    if (CvError != "") {
        return false;
    }
    return true;
}

function validateVolunteerPassword() {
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
