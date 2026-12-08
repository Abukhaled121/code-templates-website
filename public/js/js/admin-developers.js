// Admin - Manage Developers Modal Logic
function editDeveloper(id, first_name, last_name, email, mobile) {
  document.getElementById("editId").value = id;
  document.getElementById("editFirstName").value = first_name;
  document.getElementById("editLastName").value = last_name;
  document.getElementById("editEmail").value = email;
  document.getElementById("editMobile").value = mobile;
  document.getElementById("editModal").style.display = "block";
  document.body.style.overflow = "hidden";
}
function closeModal() {
  document.getElementById("editModal").style.display = "none";
  document.body.style.overflow = "auto";
}
// Close modal on outside click
window.onclick = function (event) {
  var modal = document.getElementById("editModal");
  if (event.target == modal) {
    closeModal();
  }
};
