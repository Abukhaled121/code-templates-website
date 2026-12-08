// Admin Common JavaScript Functions

// Common functions for admin pages
document.addEventListener("DOMContentLoaded", function () {
  // Enhanced form validation for admin forms
  const adminForms = document.querySelectorAll("form[data-validate]");
  adminForms.forEach((form) => {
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

  // Real-time validation feedback for admin forms
  const adminInputs = document.querySelectorAll("input, textarea, select");
  adminInputs.forEach((input) => {
    input.addEventListener("blur", function () {
      if (this.hasAttribute("required") && !this.value.trim()) {
        this.classList.add("error");
      } else {
        this.classList.remove("error");
      }
    });

    input.addEventListener("input", function () {
      if (this.classList.contains("error") && this.value.trim()) {
        this.classList.remove("error");
      }
    });
  });
});

// Common admin modal functions
function showAdminModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "block";
    document.body.style.overflow = "hidden";
  }
}

function hideAdminModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
}

// Common admin confirmation function
function confirmAdminAction(message) {
  return confirm(message || "Are you sure you want to perform this action?");
}

// Common admin delete function
function deleteAdminItem(id, name, action) {
  if (
    confirmAdminAction(
      `Are you sure you want to delete "${name}"? This action cannot be undone.`
    )
  ) {
    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
            <input type="hidden" name="action" value="${action}">
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        `;
    document.body.appendChild(form);
    form.submit();
  }
}
