window.addEventListener('click', (event) => {
    // if (!event.target.closest("div > #burger-menu")) {
    //     document.getElementById("burger-menu").checked = false;
    // }
    if (!event.target.closest("#theme")) {
        document.getElementById("themeButton").checked = false;
    }
    if (!event.target.closest(".drop-downContainer:has(> #account)")) {
        document.getElementById("account").checked = false;
    }
    if (document.getElementsByClassName("departement")[0] && !event.target.closest(".departement")) {
        document.querySelector(".departement > .items").classList.add("hide");
    }
});
