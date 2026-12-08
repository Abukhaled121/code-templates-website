// Developer My Codes JavaScript

function deleteCode(codeId, title) {
    if (confirm('Are you sure you want to delete "' + title + '"? This action cannot be undone.')) {
        window.location.href = 'delete-code.php?id=' + codeId;
    }
} 