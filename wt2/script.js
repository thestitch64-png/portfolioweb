$(document).ready(function () {

    $("#regForm").submit(function () {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let course = $("#course").val();

        if (name === "" || email === "" || phone === "" || course === "") {
            alert("Please fill all required fields!");
            return false;
        }

        if (!/^\d{10}$/.test(phone)) {
            alert("Phone must be 10 digits!");
            return false;
        }

        return true; // submit form
    });

});
