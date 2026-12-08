// Admin Manage Languages JavaScript

function editLanguage(id, name, description) {
  document.getElementById("editId").value = id;
  document.getElementById("editName").value = name;
  document.getElementById("editDescription").value = description;
  document.getElementById("editModal").style.display = "block";
}

function closeModal() {
  document.getElementById("editModal").style.display = "none";
}

function deleteLanguage(id, name) {
  if (
    confirm(
      'Are you sure you want to delete "' +
        name +
        '"? This action cannot be undone.'
    )
  ) {
    const form = document.createElement("form");
    form.method = "POST";
    form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
        `;
    document.body.appendChild(form);
    form.submit();
  }
}
