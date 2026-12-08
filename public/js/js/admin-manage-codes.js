// Admin Manage Codes JavaScript

// Admin - Manage Codes Modal Logic
function editCode(
  id,
  title,
  language_id,
  category_id,
  developer_id,
  description,
  code,
  date
) {
  console.log("editCode called with:", {
    id,
    title,
    language_id,
    category_id,
    developer_id,
    description,
    code: code ? code.substring(0, 50) + "..." : null,
    date,
  });

  try {
    document.getElementById("editId").value = id;
    document.getElementById("editTitle").value = title;
    document.getElementById("editLanguage").value = language_id;
    document.getElementById("editCategory").value = category_id;
    document.getElementById("editDeveloper").value = developer_id || "";
    document.getElementById("editDescription").value = description;
    document.getElementById("editCode").value = code;
    document.getElementById("editDate").value = date;
    document.getElementById("editModal").style.display = "block";
    document.body.style.overflow = "hidden";
    console.log("Modal should be visible now");
  } catch (error) {
    console.error("Error in editCode:", error);
  }
}

// Function that reads data attributes from the button element
function editCodeFromData(id) {
  console.log("editCodeFromData called with id:", id);

  const button = event.target;
  console.log("Button element:", button);

  if (!button) {
    console.error("Button element not found!");
    return;
  }

  const title = button.getAttribute("data-title");
  const language_id = button.getAttribute("data-language");
  const category_id = button.getAttribute("data-category");
  const developer_id = button.getAttribute("data-developer");
  const description = button.getAttribute("data-description");
  const code = button.getAttribute("data-code");
  const date = button.getAttribute("data-date");

  console.log("Data attributes:", {
    title,
    language_id,
    category_id,
    developer_id,
    description,
    code: code ? code.substring(0, 50) + "..." : null,
    date,
  });

  try {
    document.getElementById("editId").value = id;
    document.getElementById("editTitle").value = title;
    document.getElementById("editLanguage").value = language_id;
    document.getElementById("editCategory").value = category_id;
    document.getElementById("editDeveloper").value = developer_id || "";
    document.getElementById("editDescription").value = description;
    document.getElementById("editCode").value = code;
    document.getElementById("editDate").value = date;
    document.getElementById("editModal").style.display = "block";
    document.body.style.overflow = "hidden";
    console.log("Modal should be visible now");
  } catch (error) {
    console.error("Error in editCodeFromData:", error);
  }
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
