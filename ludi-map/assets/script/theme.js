const root = document.documentElement;

const button = document.querySelector("#theme")
const buttons = document.querySelectorAll("#theme > div > button");
const systemButton = document.getElementById("system");
const lightButton = document.getElementById("light");
const darkButton = document.getElementById("dark");

const ugaLogo = document.getElementById("uga-logo");
let theme = localStorage.getItem("theme");

function systemTheme() {

    buttons.forEach(button => button.classList.remove("active"));
    
    systemButton.classList.add("active");

    root.removeAttribute("theme");

    localStorage.setItem("theme", "system");
}

function lightTheme() {

    buttons.forEach(button => button.classList.remove("active"));

    if(lightButton) {
        lightButton.classList.add("active");
    }

    root.setAttribute("theme", "light");


    localStorage.setItem("theme", "light");
}

function darkTheme() {

    buttons.forEach(button => button.classList.remove("active"));

    if(darkButton) {
        darkButton.classList.add("active");
    }

    root.setAttribute("theme", "dark");

    localStorage.setItem("theme", "dark");
}

function loadTheme() {

    if (theme == "light") {

        lightTheme();

    } else if (theme == "dark") {

        darkTheme();

    } else {

        systemTheme();
    }
}

loadTheme();
