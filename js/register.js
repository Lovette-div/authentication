$(document).ready(function () {
    $('#register-form').submit(function (e) {
        e.preventDefault();

        let name = $('#name').val().trim();
        let email = $('#email').val().trim();
        let password = $('#password').val();
        let country = $('#country').val();
        let city = $('#city').val().trim();
        let contact = $('#contact').val().trim();
        let role = $('#role').val() || 2; // default 2 = customer

        // Regex rules
        const nameRegex = /^[a-zA-Z\s'\.]{2,100}$/;   // excludes hyphen
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,150}$/;
        const cityRegex = /^[a-zA-Z\s]{2,30}$/;
        const contactRegex = /^\d{6,15}$/; // numbers only, 6–15

        // Validate Full Name
        if (!nameRegex.test(name)) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Full name must be 2–100 letters, spaces, apostrophes, or periods (no hyphens).',
            });
            return;
        }

        // Validate Email
        if (!emailRegex.test(email)) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please enter a valid email address.',
            });
            return;
        }

        // Validate Password
        if (!passwordRegex.test(password)) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Password must be at least 6 characters and include uppercase, lowercase, and a number.',
            });
            return;
        }

        // Validate Country
        if (!country) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please select your country.',
            });
            return;
        }

        // Validate City
        if (!cityRegex.test(city)) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'City must be 2–30 letters only.',
            });
            return;
        }

        // Validate Contact
        if (!contactRegex.test(contact)) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Contact number must be digits only (6–15 digits).',
            });
            return;
        }

        // Ajax request
        $.ajax({
            url: '../actions/register_customer_action.php',
            type: 'POST',
            dataType: 'json',
            data: {
                name: name,
                email: email,
                password: password,
                country: country,
                city: city,
                contact: contact,
                user_role: role
            },
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'login.php?registered=1';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.errors ? response.errors.join(', ') : response.message,
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'An error occurred! Please try again later.',
                });
            }
        });
    });
});
