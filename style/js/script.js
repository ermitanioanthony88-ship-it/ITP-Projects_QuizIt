const roleSelect = document.getElementById("role");
const sectionBox = document.getElementById("sectionBox");

if (roleSelect && sectionBox) {
    function showSectionField() {
        sectionBox.style.display = roleSelect.value === "student" ? "block" : "none";
    }

    roleSelect.addEventListener("change", showSectionField);
    showSectionField();
}

document.addEventListener("click", function (event) {
    const toggle = event.target.closest("[data-password-toggle]");
    if (!toggle) {
        return;
    }

    const passwordField = toggle.closest(".password-field");
    const passwordInput = passwordField && passwordField.querySelector("input");
    if (!passwordInput) {
        return;
    }

    const passwordIsVisible = passwordInput.type === "password";
    passwordInput.type = passwordIsVisible ? "text" : "password";
    toggle.setAttribute("aria-label", passwordIsVisible ? "Hide password" : "Show password");
    toggle.setAttribute("aria-pressed", passwordIsVisible ? "true" : "false");
});

document.addEventListener("change", function (event) {
    const selectedInput = event.target;
    if (!selectedInput.matches(".choice input[type='radio']")) {
        return;
    }

    const questionCard = selectedInput.closest(".quiz-card");
    if (!questionCard) {
        return;
    }

    questionCard.querySelectorAll(".choice").forEach(function (choice) {
        const radio = choice.querySelector("input[type='radio']");
        choice.classList.toggle("is-selected", radio.checked);
    });
});

document.addEventListener("click", async function (event) {
    const copyButton = event.target.closest("[data-copy-quiz-id]");
    if (!copyButton) {
        return;
    }

    const feedback = copyButton.parentElement.querySelector(".copy-feedback");
    try {
        if (!navigator.clipboard || !navigator.clipboard.writeText) {
            throw new Error("Clipboard access is unavailable.");
        }

        await navigator.clipboard.writeText(copyButton.dataset.copyQuizId);
        feedback.textContent = "Quiz ID copied.";
        feedback.className = "copy-feedback is-success";
    } catch (error) {
        feedback.textContent = "Copy failed. Select the Quiz ID and copy it manually.";
        feedback.className = "copy-feedback is-error";
    }
});
