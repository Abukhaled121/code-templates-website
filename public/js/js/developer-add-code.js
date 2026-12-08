// Developer Add Code JavaScript

// Auto-resize code textarea
document.addEventListener('DOMContentLoaded', function() {
    const codeTextarea = document.getElementById('code');
    const descriptionTextarea = document.getElementById('description');
    
    if (codeTextarea) {
        codeTextarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(200, this.scrollHeight) + 'px';
        });
    }
    
    if (descriptionTextarea) {
        descriptionTextarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(120, this.scrollHeight) + 'px';
        });
    }
}); 