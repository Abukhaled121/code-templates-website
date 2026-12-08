// Admin - Manage Categories Modal Logic
function editCategory(id, name) {
  document.getElementById("editId").value = id;
  document.getElementById("editName").value = name;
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
