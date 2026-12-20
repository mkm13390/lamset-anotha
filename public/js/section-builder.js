(() => {
    const list = document.getElementById('section-cards');
    const form = document.getElementById('section-form');
    if (!list || !form) return;
    let dragged = null;
    const reindex = () => [...list.children].forEach((card, i) => card.querySelectorAll('[data-field]').forEach(input => { input.name = `cards[${i}][${input.dataset.field}]`; }));
    document.getElementById('add-section').addEventListener('click', () => {
        if (list.children.length >= 30) return;
        const card = document.getElementById('section-template').content.firstElementChild.cloneNode(true);
        card.querySelector('[data-field="id"]').value = `card-${Date.now()}-${Math.random().toString(36).slice(2, 10)}`;
        list.append(card); reindex(); card.querySelector('[data-field="name"]').focus();
    });
    list.addEventListener('click', e => {
        const button = e.target.closest('[data-move]'); if (!button) return;
        const card = button.closest('[data-section-card]');
        if (button.dataset.move === 'delete') card.remove();
        if (button.dataset.move === 'up' && card.previousElementSibling) list.insertBefore(card, card.previousElementSibling);
        if (button.dataset.move === 'down' && card.nextElementSibling) list.insertBefore(card.nextElementSibling, card);
        reindex();
    });
    list.addEventListener('dragstart', e => {
        if (!e.target.closest('[data-move="drag"]')) { e.preventDefault(); return; }
        dragged = e.target.closest('[data-section-card]'); dragged.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', dragged.querySelector('[data-field="id"]').value);
    });
    list.addEventListener('dragover', e => { if (dragged) e.preventDefault(); });
    list.addEventListener('drop', e => {
        if (!dragged) return; e.preventDefault();
        const target = e.target.closest('[data-section-card]');
        if (target && target !== dragged) {
            const after = e.clientY > target.getBoundingClientRect().top + target.offsetHeight / 2;
            list.insertBefore(dragged, after ? target.nextSibling : target);
        }
        reindex();
    });
    list.addEventListener('dragend', () => { dragged?.classList.remove('dragging'); dragged = null; });
    list.addEventListener('change', e => {
        if (e.target.dataset.field !== 'image_upload') return;
        const preview = e.target.closest('[data-section-card]').querySelector('.preview');
        const file = e.target.files[0]; if (!file) return;
        if (file.size > 4194304 || !['image/jpeg','image/png','image/webp'].includes(file.type)) { e.target.value = ''; alert('اختاري صورة JPG أو PNG أو WebP بحجم لا يتجاوز 4 MB.'); return; }
        if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
        preview.dataset.objectUrl = URL.createObjectURL(file); preview.src = preview.dataset.objectUrl; preview.hidden = false;
    });
    form.addEventListener('submit', reindex);
})();
