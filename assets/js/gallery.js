const photoList = document.getElementById('photoList');
const message = document.getElementById('message');

async function loadPhotos() {
    const res = await fetch('api/photos_list.php');
    const data = await res.json();

    if (!data.ok || data.photos.length === 0) {
        photoList.innerHTML = '<div class="empty-list">No hay fotos subidas.</div>';
        return;
    }

    photoList.innerHTML = data.photos.map(photo => `
        <article class="photo-item">
            <img src="${photo.url}&t=${Date.now()}" alt="${escapeHtml(photo.title)}">
            <div>
                <h3>${escapeHtml(photo.title)}</h3>
                <p>Subida: ${escapeHtml(photo.created_at)}</p>
                <button class="danger" onclick="deletePhoto('${photo.id}')">Eliminar</button>
            </div>
        </article>
    `).join('');
}

async function deletePhoto(id) {
    if (!confirm('¿Seguro que deseas eliminar esta foto?')) return;

    const res = await fetch('api/photo_delete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });

    const data = await res.json();
    showMessage(data.message, data.ok ? 'success' : 'error');
    loadPhotos();
}

document.getElementById('uploadForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);

    const res = await fetch('api/photo_upload.php', {
        method: 'POST',
        body: formData
    });

    const data = await res.json();
    showMessage(data.message, data.ok ? 'success' : 'error');

    if (data.ok) {
        e.target.reset();
        loadPhotos();
    }
});

function showMessage(text, type) {
    message.className = `alert ${type}`;
    message.textContent = text;
    setTimeout(() => {
        message.className = '';
        message.textContent = '';
    }, 3500);
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

loadPhotos();
