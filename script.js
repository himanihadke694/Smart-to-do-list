const menuBtn = document.getElementById("menuBtn");
const navMenu = document.getElementById("navMenu");


// MOBILE MENU

menuBtn.addEventListener("click", function () {

    navMenu.classList.toggle("show");

});


// CLOSE MENU AFTER CLICK

const navLinks = document.querySelectorAll("#navMenu a");

navLinks.forEach(function (link) {

    link.addEventListener("click", function () {

        navMenu.classList.remove("show");

    });

});


// ACTIVE NAVIGATION

window.addEventListener("scroll", function () {

    const sections = document.querySelectorAll("section");

    const links = document.querySelectorAll("#navMenu a");

    let current = "";

    sections.forEach(function (section) {

        const sectionTop = section.offsetTop - 120;

        if (window.scrollY >= sectionTop) {

            current = section.getAttribute("id");

        }

    });


    links.forEach(function (link) {

        link.classList.remove("active");

        if (
            link.getAttribute("href") === "#" + current
        ) {

            link.classList.add("active");

        }

    });

});