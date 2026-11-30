// Blueprint
const articles = document.querySelectorAll('article#two-columns');
// console.log(articles);
// const container = document.getElementById("blueprints");
// console.log(container);

// Boucle
articles.forEach((data, index) => {
    const valueInput = data.querySelector(".blueprint-value");
    const targetInput = data.querySelector(".blueprint-target");
    const missingInput = data.querySelector(".blueprint-missing");
    // console.log(valueInput, targetInput, missingInput);

    function update() {
        let value  = Math.max(0, Math.floor(Number(valueInput.value) || 0));
        let target = Math.max(1, Math.floor(Number(targetInput.value) || 1));
        const missing = value - target;
        const percent = Math.ceil((value / target) * 100);
        value = Math.min(value, target);
        valueInput.value = value;
        targetInput.value = target;
        valueInput.max = target;
        missingInput.value = missing;
        data.querySelector(".percent").textContent = percent.toFixed(1).replace(".", ",") + "%";
    }

    // Bouton +
    data.querySelector(".plus").addEventListener("click", () => {
        valueInput.value = Math.min(
            Number(valueInput.value) + 1,
            Number(targetInput.value)
        );
        update();
    });
    // Bouton -
    data.querySelector(".minus").addEventListener("click", () => {
        valueInput.value = Math.max(
            Number(valueInput.value) - 1,
            0
        );
        update();
    });

    // Saisie manuelle
    valueInput.addEventListener("input", update);
    valueInput.addEventListener("change", update);

    // Modification de l'objectif
    targetInput.addEventListener("input", update);
    targetInput.addEventListener("change", update);

    // Initialisation
    update();
});
