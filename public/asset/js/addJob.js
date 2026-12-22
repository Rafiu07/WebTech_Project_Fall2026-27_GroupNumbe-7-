function validateJob() {
    var Title = document.getElementById("title").value.trim();
    var Description = document.getElementById("description").value.trim();
    var Location = document.getElementById("location").value.trim();
    var RequiredHours = document.getElementById("requiredHours").value.trim();
    var Vacancies = document.getElementById("vacancies").value.trim();

    var TitleError = "";
    var JobDescriptionError = "";
    var LocationError = "";
    var RequiredHoursError = "";
    var VacanciesError = "";

    if (Title == "") {
        TitleError = "Title Required";
    } else if (Title.length < 3 || Title.length > 100) {
        TitleError = "Title must be 3-100 characters";
    }

    if (Description == "") {
        JobDescriptionError = "Description Required";
    } else if (Description.length < 10 || Description.length > 1000) {
        JobDescriptionError = "Description must be 10-1000 characters";
    }

    if (Location == "") {
        LocationError = "Location Required";
    } else if (Location.length < 2 || Location.length > 100) {
        LocationError = "Location must be 2-100 characters";
    }

    if (RequiredHours == "") {
        RequiredHoursError = "Required Hours Required";
    } else if (RequiredHours.length < 2 || RequiredHours.length > 50) {
        RequiredHoursError = "Required hours must be 2-50 characters";
    }

    if (Vacancies == "") {
        VacanciesError = "Number of Vacancies Required";
    } else if (!/^[0-9]+$/.test(Vacancies) || parseInt(Vacancies, 10) < 1 || parseInt(Vacancies, 10) > 100) {
        VacanciesError = "Number of vacancies must be a whole number from 1 to 100";
    }

    document.getElementById("TitleError").innerHTML = TitleError;
    document.getElementById("JobDescriptionError").innerHTML = JobDescriptionError;
    document.getElementById("LocationError").innerHTML = LocationError;
    document.getElementById("RequiredHoursError").innerHTML = RequiredHoursError;
    document.getElementById("VacanciesError").innerHTML = VacanciesError;

    if (TitleError != "" || JobDescriptionError != "" || LocationError != "" || RequiredHoursError != "" || VacanciesError != "") {
        return false;
    }
    return true;
}
