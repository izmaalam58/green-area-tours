console.log("SCRIPT LOADED");
// Functions to Open and Close the Modal
function openSignup() {
    document.getElementById("signupModal").style.display = "block";
}

function closeSignup() {
    document.getElementById("signupModal").style.display = "none";
    // Clear out any old messages or inputs when closing
    document.getElementById("signupMessage").innerText = "";
    document.getElementById("signupForm").reset();
}

// Handle Form Submission via AJAX
document.getElementById('signupForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevents the page from reloading

    const messageDiv = document.getElementById('signupMessage');
    
    // Gather form data
    const formData = new FormData(this);

    // Send data to PHP backend
    fetch('signup_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) // Expecting a JSON response from PHP
    .then(data => {
        if (data.status === 'success') {
            messageDiv.style.color = "green";
            messageDiv.innerText = data.message;
            
            // Reset the form fields
            document.getElementById('signupForm').reset();

            // Wait 2 seconds, then close the modal
            setTimeout(() => {
                closeSignup();
            }, 2000);
        } else {
            messageDiv.style.color = "red";
            messageDiv.innerText = data.message;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        messageDiv.style.color = "red";
        messageDiv.innerText = "Something went wrong. Please try again.";
    });
});

// Optional: Close modal if user clicks anywhere outside of the modal box
window.onclick = function(event) {
    const modal = document.getElementById("signupModal");
    if (event.target == modal) {
        closeSignup();
    }
}
// OPEN LOGIN
function openLogin() {
    document.getElementById("loginModal").style.display = "block";
}

// CLOSE LOGIN
function closeLogin() {
    document.getElementById("loginModal").style.display = "none";
}


// LOGIN FORM SUBMIT (AJAX)
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData();
    formData.append("email", document.getElementById("loginEmail").value);
    formData.append("password", document.getElementById("loginPassword").value);

    fetch("login.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {

        if (data.trim() === "success") {
            document.getElementById("loginMessage").innerHTML = "Login Successful 🎉";
            setTimeout(() => {
                window.location.reload(); // reload to update navbar
            }, 1000);

        } else if (data.trim() === "wrong_password") {
            document.getElementById("loginMessage").innerHTML = "Wrong Password ❌";
        } else {
            document.getElementById("loginMessage").innerHTML = "User not found ❌";
        }
    });
});

function submitBooking(event) {
    event.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let pkg = document.getElementById("package").value;
    let dest = document.getElementById("destination").value;
console.log("DEST:", dest);
    // 🔐 CHECK LOGIN STATUS
    if (document.body.dataset.loggedin !== "1") {
        showPopup("Login Required", "Please login first!", "red");
        openLogin(); // opens login popup
        return;
    }

    if(name === "" || email === "" || pkg === "" || dest === "") {
        showPopup("Error", "Please fill all fields!", "red");
    } else {
        
let formData = new FormData();
formData.append("name", name);
formData.append("email", email);
formData.append("package", pkg);
formData.append("destination", dest);


fetch("booking_process.php", {
    method: "POST",
    body: formData
})
.then(res => res.text())
.then(data => {

    if(data.trim() === "success") {
        showPopup("Success", "Booking Saved 🎉", "green");
    } else {
        showPopup("Error", "Booking Failed ❌", "red");
    }

});
    }
}

function scrollToSection(sectionId) {
    document.getElementById(sectionId).scrollIntoView({
        behavior: "smooth"
    });
}

function selectPackage(pkg) {
    document.getElementById("package").value = pkg;
    showPopup("Package Selected", pkg + " selected!");
}
function showPopup(title, message, color) {

    let btn = document.getElementById("popupBtn");

    document.getElementById("popupTitle").innerText = title;
    document.getElementById("popupText").innerText = message;

    // 🔥 ONLY BUTTON COLOR CHANGE
    btn.style.backgroundColor = color || "black";
    btn.style.color = "white";

    document.getElementById("globalPopup").style.display = "flex";

    setTimeout(() => {
        document.getElementById("globalPopup").style.display = "none";
        btn.style.color = "black"; // reset
    }, 3000);
}
function closePopup() {
    document.getElementById("globalPopup").style.display = "none";
}