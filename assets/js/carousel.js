let currentOffset = 0;
let currentPhotoId = null;

const img = document.getElementById('carouselImage');
const emptyState = document.getElementById('emptyState');
const title = document.getElementById('photoTitle');
const counter = document.getElementById('photoCounter');
const message = document.getElementById('message');

async function loadPhoto(offset = 0) {
    const res = await fetch(`api/photo_current.php?offset=${offset}`);
    const data = await res.json();

    if (!data.ok || data.empty) {
        img.style.display = 'none';
        emptyState.style.display = 'grid';
        title.textContent = 'Sin foto';
        counter.textContent = '0 / 0';
        currentPhotoId = null;
        currentOffset = 0;
        return;
    }

    const photo = data.photo;
    currentPhotoId = photo.id;
    currentOffset = photo.offset;

    img.src = `${photo.url}&t=${Date.now()}`;
    img.style.display = 'block';
    emptyState.style.display = 'none';
    title.textContent = photo.title;
    counter.textContent = `${photo.offset + 1} / ${photo.total}`;
}

document.getElementById('nextBtn').addEventListener('click', () => {
    loadPhoto(currentOffset + 1);
});

document.getElementById('prevBtn').addEventListener('click', () => {
    loadPhoto(currentOffset - 1);
});

document.getElementById('deleteBtn').addEventListener('click', async () => {
    if (!currentPhotoId) {
        showMessage('No hay foto para eliminar.', 'error');
        return;
    }

    if (!confirm('¿Seguro que deseas eliminar esta foto?')) return;

    const res = await fetch('api/photo_delete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: currentPhotoId })
    });

    const data = await res.json();
    showMessage(data.message, data.ok ? 'success' : 'error');
    loadPhoto(currentOffset);
});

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
        loadPhoto(0);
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

loadPhoto(0);
