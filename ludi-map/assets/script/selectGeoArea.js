const selectContainer = document.getElementsByClassName("departement")[0];
let selectElement = selectContainer.getElementsByTagName("select")[0];
const numberOfOptions = selectElement.length;

// Création d'une div pour l'élément sélectionné, la div "selected"
let selectedItem = document.createElement("DIV");
selectedItem.setAttribute("class", "selected");
selectedItem.innerHTML = selectElement.options[selectElement.selectedIndex].innerHTML;
selectContainer.appendChild(selectedItem);
// Création d'une div pour contenir les options
let optionList = document.createElement("DIV");
optionList.setAttribute("class", "items hide");
// Création d'une div pour chaque option du menu select original
for (let i = 0; i < numberOfOptions; i++) {
    let optionElement = document.createElement("DIV");
    optionElement.innerHTML = selectElement.options[i].innerHTML;
    // Met à jour la div "selected", l'input region et le menu select original quand une option est sélectionnée
    optionElement.addEventListener("click", function() {
        let selectedOption = this.parentNode.getElementsByClassName("selected")[0];
        let i = 0;

        while (i < numberOfOptions && selectElement.options[i].innerHTML != this.innerHTML) {
            i++;
        }
        if (selectElement.options[i].innerHTML == this.innerHTML) {
            selectElement.selectedIndex = i;
            selectedItem.innerHTML = this.innerHTML;
            
            if (selectedOption) {
                selectedOption.removeAttribute("class");
            }
            
            this.setAttribute("class", "selected");
        }
        selectedItem.click();
    });
    optionList.appendChild(optionElement);
}
selectContainer.appendChild(optionList);

// Fait apparaître ou disparaître la liste des options lorsque la div "selected" est cliquée
selectedItem.addEventListener("click", function() {
    optionList.classList.toggle("hide");
    // Ajout la classe "active" pour changer le sens de la flèche
    this.classList.toggle("active");
});

// Ajout de la class "selected" à l'option sélectionné au chargement de la page
let selectedOption = optionList.getElementsByTagName("div")[selectElement.selectedIndex];

if (selectedOption) {
    selectedOption.setAttribute("class", "selected");
}
