let zoneGeographique = document.querySelector(".zoneGeographique");
const departementSelectHeight = document.querySelector(".departement > .selected").offsetHeight;
const borderWidth = getComputedStyle(document.querySelector(".departement"), null).getPropertyValue("border-width");

zoneGeographique.style.height = "calc(" + (zoneGeographique.offsetHeight + departementSelectHeight) + "px + 2 * " + borderWidth + ")";
