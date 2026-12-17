const roleSelect = document.getElementById("role");
const sectionBox = document.getElementById("sectionBox");

document.querySelectorAll("textarea[data-auto-resize]").forEach(function (textarea) {
    function resizeTextarea() {
        textarea.style.height = "auto";
        textarea.style.height = textarea.scrollHeight + 2 + "px";
    }

    textarea.addEventListener("input", resizeTextarea);
    window.addEventListener("resize", resizeTextarea);
    resizeTextarea();
});

if (roleSelect && sectionBox) {
    function showSectionField() {
        sectionBox.style.display = roleSelect.value === "student" ? "block" : "none";
    }

    roleSelect.addEventListener("change", showSectionField);
    showSectionField();
}

document.querySelectorAll("[data-prefix-select]").forEach(function (container) {
    const select = container.querySelector("select");
    if (!select) {
        return;
    }

    const trigger = container.querySelector("[data-prefix-trigger]");
    const valueElement = container.querySelector("[data-prefix-value]");
    const listbox = container.querySelector('[role="listbox"]');
    const errorMessage = container.querySelector(".prefix-select-error");
    const label = document.getElementById(select.id + "-label");

    if (!trigger || !valueElement || !listbox || !errorMessage || !label) {
        return;
    }

    const isRequired = select.required;
    Array.from(select.options).forEach(function (option, index) {
        if (option.hidden) {
            return;
        }

        const listboxOption = document.createElement("div");
        listboxOption.className = "prefix-select-option";
        listboxOption.id = select.id + "-option-" + index;
        listboxOption.setAttribute("role", "option");
        listboxOption.setAttribute("aria-selected", "false");
        listboxOption.dataset.value = option.value;
        listboxOption.textContent = option.textContent;
        listbox.appendChild(listboxOption);
    });

    const options = Array.from(listbox.querySelectorAll('[role="option"]'));
    let activeIndex = -1;

    function syncSelection() {
        const selectedOption = select.options[select.selectedIndex];
        const placeholderOption = select.querySelector("option[hidden]");
        const hasValue = Boolean(selectedOption && selectedOption.value !== "");

        valueElement.textContent = selectedOption
            ? selectedOption.textContent
            : (placeholderOption ? placeholderOption.textContent : "");
        trigger.dataset.placeholder = String(!hasValue);
        options.forEach(function (option, index) {
            const isSelected = option.dataset.value === select.value;
            option.setAttribute("aria-selected", String(isSelected));
            option.classList.toggle("is-selected", isSelected);
            if (isSelected) {
                activeIndex = index;
            }
        });
    }

    function setActiveOption(index) {
        activeIndex = (index + options.length) % options.length;
        options.forEach(function (option, optionIndex) {
            option.classList.toggle("is-active", optionIndex === activeIndex);
        });
        trigger.setAttribute("aria-activedescendant", options[activeIndex].id);
        options[activeIndex].scrollIntoView({ block: "nearest" });
    }

    function openListbox(index) {
        listbox.hidden = false;
        trigger.setAttribute("aria-expanded", "true");
        setActiveOption(index);
    }

    function closeListbox() {
        listbox.hidden = true;
        trigger.setAttribute("aria-expanded", "false");
        trigger.removeAttribute("aria-activedescendant");
        options.forEach(function (option) {
            option.classList.remove("is-active");
        });
        activeIndex = -1;
    }

    function chooseOption(option) {
        select.value = option.dataset.value;
        select.dispatchEvent(new Event("change", { bubbles: true }));
        closeListbox();
        trigger.focus();
    }

    function clearValidationError() {
        errorMessage.hidden = true;
        trigger.removeAttribute("aria-invalid");
        trigger.removeAttribute("aria-describedby");
    }

    trigger.addEventListener("click", function () {
        if (trigger.getAttribute("aria-expanded") === "true") {
            closeListbox();
            return;
        }

        const selectedIndex = options.findIndex(function (option) {
            return option.dataset.value === select.value;
        });
        openListbox(selectedIndex >= 0 ? selectedIndex : 0);
    });

    trigger.addEventListener("keydown", function (event) {
        const isOpen = trigger.getAttribute("aria-expanded") === "true";

        if (event.key === "Escape" && isOpen) {
            event.preventDefault();
            closeListbox();
        } else if (event.key === "Tab") {
            closeListbox();
        } else if (event.key === "ArrowDown" || event.key === "ArrowUp") {
            event.preventDefault();
            const direction = event.key === "ArrowDown" ? 1 : -1;
            if (isOpen) {
                setActiveOption(activeIndex + direction);
            } else {
                const selectedIndex = options.findIndex(function (option) {
                    return option.dataset.value === select.value;
                });
                const startIndex = selectedIndex >= 0
                    ? selectedIndex
                    : (direction > 0 ? -1 : 0);
                openListbox(startIndex + direction);
            }
        } else if (event.key === "Home" || event.key === "End") {
            event.preventDefault();
            if (!isOpen) {
                openListbox(event.key === "Home" ? 0 : options.length - 1);
            } else {
                setActiveOption(event.key === "Home" ? 0 : options.length - 1);
            }
        } else if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            if (isOpen && activeIndex >= 0) {
                chooseOption(options[activeIndex]);
            } else if (!isOpen) {
                const selectedIndex = options.findIndex(function (option) {
                    return option.dataset.value === select.value;
                });
                openListbox(selectedIndex >= 0 ? selectedIndex : 0);
            }
        }
    });

    options.forEach(function (option) {
        option.addEventListener("click", function () {
            chooseOption(option);
        });
    });

    select.addEventListener("change", function () {
        syncSelection();
        if (select.value !== "") {
            clearValidationError();
        }
    });
    select.classList.add("is-customized");
    select.tabIndex = -1;
    select.setAttribute("aria-hidden", "true");
    select.required = false;
    select.hidden = true;
    trigger.hidden = false;
    label.htmlFor = trigger.id;
    syncSelection();

    const form = select.closest("form");
    if (form) {
        form.addEventListener("submit", function (event) {
            if (isRequired && select.value === "") {
                event.preventDefault();
                errorMessage.hidden = false;
                trigger.setAttribute("aria-invalid", "true");
                trigger.setAttribute("aria-describedby", errorMessage.id);
                closeListbox();
                trigger.focus();
            }
        });
        form.addEventListener("reset", function () {
            window.setTimeout(function () {
                syncSelection();
                clearValidationError();
            }, 0);
        });
    }

    document.addEventListener("click", function (event) {
        if (!container.contains(event.target)) {
            closeListbox();
        }
    });
});


// Rotating words animation Here
const rotatingWord = document.querySelector(".rotating-word");
const rotatingWords = ["Engaging", "Interactive", "Inspiring", "Fun"];

if (rotatingWord && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    let wordIndex = 0;

    window.setInterval(function () {
        rotatingWord.classList.add("is-changing");

        window.setTimeout(function () {
            wordIndex = (wordIndex + 1) % rotatingWords.length;
            rotatingWord.textContent = rotatingWords[wordIndex];
            rotatingWord.classList.remove("is-changing");
        }, 220);
    }, 3500);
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
