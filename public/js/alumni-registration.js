document.addEventListener("DOMContentLoaded", () => {
  const phases = document.querySelectorAll(".form-phase");
  const form = document.getElementById("registrationForm");
  let currentPhase = 0;

  /*** Utility Functions ***/
  function showPhase(index) {
    phases.forEach((phase, i) => {
      phase.style.display = i === index ? "block" : "none";
    });
    clearPhaseErrors();
  }

  function clearPhaseErrors() {
    const errorBox = form.querySelector(".error-container");
    if (errorBox) errorBox.remove();

    // Remove borders only for the current phase
    phases[currentPhase].querySelectorAll("input, select").forEach(input => {
      input.style.border = "";
    });
  }

  function showSingleError(message, input) {
    clearPhaseErrors();

    if (!message) return;

    // Highlight the field
    input.style.borderBottom = "1px solid red";
    input.scrollIntoView({ behavior: "smooth", block: "center" });

    // Display the error box
    const errorBox = document.createElement("div");
    errorBox.className = "error-container alert alert-danger mt-3";
    errorBox.textContent = message;
    form.insertBefore(errorBox, phases[currentPhase]);
  }

  /*** Validation Function ***/
  function validateField(input) {
    const value = input.value.trim();
    const name = input.name.replace(/_/g, " ");
    const capitalize = str => str.charAt(0).toUpperCase() + str.slice(1);

    // Required field
    if (input.required && value === "") {
      return `${capitalize(name)} is required`;
    }

    // Detect double spaces between words
    if (/\s{2,}/.test(value)) {
      return `Remove extra spaces in ${name}`;
    }

    // Name validation
    if (input.name === "name" && value !== "") {
      const namePattern = /^[A-Za-z\s]+$/;
      if (!namePattern.test(value)) return `Use letters only for ${name}`;
      if (value === value.toUpperCase() && value.length > 1)
        return `Avoid all caps in ${name}`;
    }

    // Email format check
    if (input.type === "email" && value !== "") {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(value)) return `Enter a valid email`;
    }

    // Password confirmation
    if (input.name === "password_confirmation") {
      const password = form.querySelector("#password").value;
      if (password !== value) return `Passwords don’t match`;
    }

    return null;
  }

  function validatePhase(phase) {
    const inputs = phase.querySelectorAll("input, select");
    for (const input of inputs) {
      const errorMsg = validateField(input);
      if (errorMsg) {
        showSingleError(errorMsg, input);
        return false; // stop after first error
      }
    }
    clearPhaseErrors(); // if valid
    return true;
  }

  /*** Navigation Buttons ***/
  document.querySelectorAll(".next-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      if (!validatePhase(phases[currentPhase])) return;

      currentPhase++;
      if (currentPhase >= phases.length) currentPhase = phases.length - 1;
      showPhase(currentPhase);
    });
  });

  document.querySelectorAll(".prev-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      currentPhase--;
      if (currentPhase < 0) currentPhase = 0;
      showPhase(currentPhase);
    });
  });

  /*** Form Submit ***/
  form.addEventListener("submit", e => {
    let allValid = true;
    phases.forEach(phase => {
      if (!validatePhase(phase)) allValid = false;
    });

    if (!allValid) {
      e.preventDefault();
      alert("Please fix the errors before submitting.");
    }
  });

  /*** Auto-capitalize name field ***/
  form.querySelectorAll("input[name='name']")
    .forEach(input => {
      input.addEventListener("blur", () => {
        input.value = input.value.trim().replace(/\b\w/g, c => c.toUpperCase());
      });
    });

  /*** Initial Phase Display ***/
  showPhase(currentPhase);
});
