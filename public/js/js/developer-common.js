// Developer Common JavaScript Functions

// Common functions for developer pages
document.addEventListener("DOMContentLoaded", function () {
  // Auto-resize textareas for code and description
  const textareas = document.querySelectorAll("textarea");
  textareas.forEach((textarea) => {
    textarea.addEventListener("input", function () {
      this.style.height = "auto";
      const minHeight = this.classList.contains("code-input") ? 200 : 120;
      this.style.height = Math.max(minHeight, this.scrollHeight) + "px";
    });

    // Initialize height on page load
    const minHeight = textarea.classList.contains("code-input") ? 200 : 120;
    textarea.style.height = Math.max(minHeight, textarea.scrollHeight) + "px";
  });

  // Enhanced form validation for developer forms
  const developerForms = document.querySelectorAll("form[data-validate]");
  developerForms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      const requiredFields = form.querySelectorAll("[required]");
      let isValid = true;

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          isValid = false;
          field.classList.add("error");
        } else {
          field.classList.remove("error");
        }
      });

      if (!isValid) {
        e.preventDefault();
        alert("Please fill in all required fields.");
      }
    });
  });
});

// Common delete confirmation function
function confirmDelete(message) {
  return confirm(
    message ||
      "Are you sure you want to delete this item? This action cannot be undone."
  );
}

// Common modal functions
function showModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "block";
    document.body.style.overflow = "hidden";
  }
}

function hideModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
}
