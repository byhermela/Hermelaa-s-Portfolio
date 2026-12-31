function checkForm() {
    var name = document.getElementById("visitor-name").value;
    var email = document.getElementById("visitor-email").value;
    var topic = document.getElementById("message-topic").value;
    var message = document.getElementById("visitor-message").value;

    if (name == "" || email == "" || topic == "" || message == "") {
        alert("Please fill in all the fields.");
        return false;
    }
    else {
        alert("Thank you for your message!");
        return true;
    }
}
// Show or hide business services
function showServices(button) {

    var services = button.nextElementSibling;

    if (services.hidden) {
        services.hidden = false;
        button.textContent = "Hide Services";
    }
    else {
        services.hidden = true;
        button.textContent = "Our Services";
    }

}