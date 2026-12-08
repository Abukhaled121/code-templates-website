// Common JavaScript Functions

// Generic modal close function
function closeModal() {
  const modal = document.getElementById("editModal");
  if (modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
}

// Close modal when clicking outside
window.onclick = function (event) {
  const modal = document.getElementById("editModal");
  if (event.target == modal) {
    closeModal();
  }
};

// Generic confirmation function
function confirmAction(message) {
  return confirm(message);
}

// Generic form submission with confirmation
function submitFormWithConfirmation(formElement, message) {
  if (confirmAction(message)) {
    formElement.submit();
  }
}
