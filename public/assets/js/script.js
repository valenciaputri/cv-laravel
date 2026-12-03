
// =========================================
// MOBILE MENU
// =========================================

const menuIcon = document.getElementById("menu-icon");
const navLinks = document.querySelector(".nav-links");

if (menuIcon && navLinks) {

    menuIcon.addEventListener("click", function () {

        navLinks.classList.toggle("active");

        if (navLinks.classList.contains("active")) {
            menuIcon.classList.remove("fa-bars");
            menuIcon.classList.add("fa-xmark");
        } else {
            menuIcon.classList.remove("fa-xmark");
            menuIcon.classList.add("fa-bars");
        }

    });

}


// =========================================
// CLOSE MOBILE MENU
// =========================================

const navItems = document.querySelectorAll(".nav-links a");

navItems.forEach(function (item) {

    item.addEventListener("click", function () {

        if (navLinks && menuIcon) {

            navLinks.classList.remove("active");

            menuIcon.classList.remove("fa-xmark");
            menuIcon.classList.add("fa-bars");

        }

    });

});


// =========================================
// FUNCTION BUATAN SENDIRI
// =========================================

function showMessage(message) {
    alert(message);
}


// =========================================
// DARK / LIGHT MODE
// =========================================

const themeToggle = document.getElementById("theme-toggle");

if (themeToggle) {

    themeToggle.addEventListener("click", function () {

        document.body.classList.toggle("dark-mode");

        const icon = themeToggle.querySelector("i");

        if (icon) {

            if (document.body.classList.contains("dark-mode")) {
                icon.classList.remove("fa-moon");
                icon.classList.add("fa-sun");
            } else {
                icon.classList.remove("fa-sun");
                icon.classList.add("fa-moon");
            }

        }

    });

}


// =========================================
// SKILL HIGHLIGHT
// =========================================

const skillCards = document.querySelectorAll(".skill-card");

skillCards.forEach(function (card) {

    card.addEventListener("click", function () {

        card.classList.toggle("skill-active");

    });

});


// =========================================
// EXPERIENCE ACCORDION
// =========================================

const experienceCards =
    document.querySelectorAll(".experience-card");

experienceCards.forEach(function (card) {

    card.addEventListener("click", function () {

        card.classList.toggle("active");

    });

});


// =========================================
// CONTACT FORM VALIDATION
// =========================================

const contactForm = document.getElementById("contact-form");

if (contactForm) {

    contactForm.addEventListener("submit", function (event) {

        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");
        const messageInput = document.getElementById("message");

        const name = nameInput ? nameInput.value.trim() : "";
        const email = emailInput ? emailInput.value.trim() : "";
        const message = messageInput ? messageInput.value.trim() : "";


        if (name === "") {

            event.preventDefault();
            showMessage("Please enter your name.");
            return;

        }


        if (email === "") {

            event.preventDefault();
            showMessage("Please enter your email.");
            return;

        }


        if (!email.includes("@")) {

            event.preventDefault();
            showMessage("Please enter a valid email address.");
            return;

        }


        if (message === "") {

            event.preventDefault();
            showMessage("Please enter your message.");
            return;

        }

        // Jika semua data valid, formulir akan dikirim
        // ke index.php untuk diproses dan disimpan ke database.

    });

}
