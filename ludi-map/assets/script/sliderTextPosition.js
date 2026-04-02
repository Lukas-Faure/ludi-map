let timeTextSlider = document.getElementById("sliderTempsValeur");
const timeSliderWidth = document.getElementById("sliderTemps").offsetWidth;

let monumentTextSlider = document.getElementById("sliderLieuxValeur");
const monumentSliderWidth = document.getElementById("sliderLieux").offsetWidth;

const rightPadding = window.getComputedStyle(timeTextSlider.parentElement).getPropertyValue("padding-right");

timeTextSlider.style.right = "calc(" + rightPadding + " + " + (timeSliderWidth / 2) + "px)";

monumentTextSlider.style.right = "calc(" + rightPadding + " + " + (monumentSliderWidth / 2) + "px)";
