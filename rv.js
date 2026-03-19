document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("registrationForm");
    if (!form) return;

    const fields = [
        "student_number","full_name","gender","birthdate",
        "department","course","year_level","section",
        "student_status","email","password","confirm_password" // added confirm_password
    ];

    // Step-by-step validation
    function validateField(name) {
        const input = document.getElementById(name);
        const error = document.getElementById(name + "Error");
        const value = input.value.trim();

        if(name === "student_number") {
            if(value === "") return error.textContent="Student number is required", false;
            if(!/^[0-9]+$/.test(value)) return error.textContent="Numbers only", false;
        }

        if(name === "full_name" && value === "") return error.textContent="Full name is required", false;
        if(["gender","year_level","student_status"].includes(name) && value === "") 
            return error.textContent="Please select an option", false;
        if(name === "birthdate" && value === "") return error.textContent="Birthdate is required", false;

        if(name === "email") {
            if(value === "") return error.textContent="Email is required", false;
            if(!value.includes("@")) return error.textContent="Invalid email", false;
        }

        // Password validation
        if(name === "password") {
            if(value==="") return error.textContent="Password is required", false;
            if(value.length<6) return error.textContent="Minimum 6 characters", false;
            if(!/[A-Z]/.test(value)) return error.textContent="Must include 1 uppercase letter", false;
            if(!/[a-z]/.test(value)) return error.textContent="Must include 1 lowercase letter", false;
            if(!/[0-9]/.test(value)) return error.textContent="Must include 1 number", false;
        }

        // Confirm Password validation
        if(name === "confirm_password") {
            const passVal = document.getElementById("password").value.trim();
            if(value === "") return error.textContent="Confirm your password", false;
            if(value !== passVal) return error.textContent="Passwords do not match", false;
        }

        error.textContent = "";
        return true;
    }

    // Real-time validation
    fields.forEach(f => {
        const input = document.getElementById(f);
        if(input) input.addEventListener("input", () => validateField(f));
    });

    // Submit validation
    form.addEventListener("submit", function(e){
        let isValid = true;
        fields.forEach(f => { if(!validateField(f)) isValid=false; });
        if(!isValid) e.preventDefault();
    });

    // Password toggle
    const regPass = document.getElementById("password");
    const regToggle = document.getElementById("togglePassword");
    if(regPass && regToggle){
        regToggle.addEventListener("click", () => {
            if(regPass.type==="password"){ 
                regPass.type="text"; 
                regToggle.classList.replace("fa-eye","fa-eye-slash"); 
            } else { 
                regPass.type="password"; 
                regToggle.classList.replace("fa-eye-slash","fa-eye"); 
            }
        });
    }

    // Confirm Password toggle
    const confirmPass = document.getElementById("confirm_password");
    const confirmToggle = document.getElementById("toggleConfirmPassword");
    if(confirmPass && confirmToggle){
        confirmToggle.addEventListener("click", () => {
            if(confirmPass.type==="password"){ 
                confirmPass.type="text"; 
                confirmToggle.classList.replace("fa-eye","fa-eye-slash"); 
            } else { 
                confirmPass.type="password"; 
                confirmToggle.classList.replace("fa-eye-slash","fa-eye"); 
            }
        });
    }

});