function welcomeAlert() {
    alert("Welcome to the website of Pratham Padwal!");
}

function showEducationMessage() {
    alert("Currently studying at Poornima University!");
}

function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    if (name == "") {
        alert("Name cannot be empty");
        return false;
    }
    if (!email.includes("@")) {
        alert("Invalid Email format");
        return false;
    }
    return true;
}