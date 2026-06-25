document.addEventListener('DOMContentLoaded', function() {

    const btn = document.getElementById('showIssueFormBtn');
    const form = document.getElementById('issueForm');

    if (btn && form) {
        btn.addEventListener('click', function() {
            form.style.display = 'block';
        });
    }

});