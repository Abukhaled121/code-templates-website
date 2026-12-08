// Developer View Code JavaScript

function copyCode() {
    const codeContent = document.getElementById('code-content').textContent;
    navigator.clipboard.writeText(codeContent).then(() => {
        const btn = document.getElementById('copy-btn');
        const originalText = btn.textContent;
        btn.textContent = 'Copied!';
        btn.style.backgroundColor = '#28a745';
        
        setTimeout(() => {
            btn.textContent = originalText;
            btn.style.backgroundColor = '';
        }, 2000);
    }).catch(err => {
        alert('Failed to copy code. Please select and copy manually.');
    });
}

function shareCode() {
    const url = window.location.href;
    const title = document.querySelector('h1').textContent;
    
    if (navigator.share) {
        navigator.share({
            title: title,
            url: url
        });
    } else {
        // Fallback: copy URL to clipboard
        navigator.clipboard.writeText(url).then(() => {
            alert('URL copied to clipboard!');
        });
    }
}

function deleteCode(codeId) {
    if (confirm('Are you sure you want to delete this code template? This action cannot be undone.')) {
        window.location.href = 'delete-code.php?id=' + codeId;
    }
} 