
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let password = $("#password").val();
        let confirmPassword = $("#confirmPassword").val();

        let mobile = $("input[name='mobile']").val();

        $("#message").text("");

        if (password.length < 8) {
            event.preventDefault();

            $("#message").text(
                "Password must contain at least 8 characters."
            );

            return;
        }

        if (password !== confirmPassword) {
            event.preventDefault();

            $("#message").text(
                "Passwords do not match!"
            );

            return;
        }

        if (!/^[0-9]{10}$/.test(mobile)) {
            event.preventDefault();

            $("#message").text(
                "Please enter a valid 10-digit mobile number."
            );

            return;
        }

    });

    $("#registrationForm").on("reset", function () {
        $("#message").text("");
    });

});

