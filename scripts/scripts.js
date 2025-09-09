// Vérification du formulaire d'inscription
document.addEventListener("DOMContentLoaded", function() {
    const registerForm = document.querySelector(".register-form form");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirm-password");
    const submitButton = registerForm.querySelector(".btn");
    const errorMessage = document.createElement("p");

    errorMessage.style.color = "red";
    errorMessage.style.fontSize = "14px";
    errorMessage.style.marginTop = "-10px";
    confirmPasswordInput.insertAdjacentElement("afterend", errorMessage);

    // Vérification en temps réel
    confirmPasswordInput.addEventListener("input", function() {
        if (passwordInput.value !== confirmPasswordInput.value) {
            errorMessage.textContent = "Les mots de passe ne correspondent pas.";
            submitButton.disabled = true;
            submitButton.style.backgroundColor = "#ddd"; // Griser le bouton
        } else {
            errorMessage.textContent = "";
            submitButton.disabled = false;
            submitButton.style.backgroundColor = "#222"; // Remettre la couleur d'origine
        }
    });

    // Vérification avant soumission
    registerForm.addEventListener("submit", function(event) {
        if (passwordInput.value !== confirmPasswordInput.value) {
            event.preventDefault();
            alert("Les mots de passe ne correspondent pas !");
        }
    });
});

