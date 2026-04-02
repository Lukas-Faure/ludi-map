const accountButton = document.querySelector("#account + label");
const accountButtonWidth = accountButton.offsetWidth;
const themeButton = document.getElementById("theme");

themeButton.style.right = "calc(" + accountButtonWidth + "px + 0.9375rem)";
