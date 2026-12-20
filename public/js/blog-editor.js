(() => {
    const body = document.getElementById('blog-body');
    const count = document.getElementById('blog-word-count');
    const title = document.getElementById('meta-title');
    const description = document.getElementById('meta-description');
    function refresh() {
        if (body && count) {
            const words = body.value.trim() ? body.value.trim().split(/\s+/).length : 0;
            count.textContent = words + ' words · ' + body.value.length.toLocaleString() + ' / 100,000 characters';
        }
        if (title) document.getElementById('title-count').textContent = title.value.length + ' / 60 characters';
        if (description) document.getElementById('description-count').textContent = description.value.length + ' / 160 characters';
    }
    [body, title, description].forEach(el => el?.addEventListener('input', refresh));
    refresh();
})();
