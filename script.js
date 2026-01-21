lucide.createIcons();

let allPhotos = [];
let selectedPhotos = [];
let currentLayout = 'classic';
let currentFrame = 'none';
let currentTheme = '#ffffff';
let customTextValue = "";
const video = document.getElementById('video-feed');

function showPage(pageId) {
    document.querySelectorAll('.page').forEach(p => {
        p.classList.add('hidden');
        p.classList.remove('active', 'flex');
    });

    const target = document.getElementById('page-' + pageId);
    if (target) {
        target.classList.remove('hidden');
        target.classList.add('active', 'flex');
        window.scrollTo(0, 0);

        if (pageId === 'camera') initCamera();
        else stopCamera();
        
        if (pageId === 'selection') renderSelection();
        if (pageId === 'style') renderFinal();
    }
}

function initCamera() {
    navigator.mediaDevices.getUserMedia({ video: { aspectRatio: 4/3, width: 1280 } })
        .then(s => video.srcObject = s)
        .catch(() => alert("Kamera tidak tersedia"));
}

function stopCamera() {
    if (video.srcObject) {
        video.srcObject.getTracks().forEach(t => t.stop());
        video.srcObject = null;
    }
}

async function takeSnapshot() {
    const countEl = document.getElementById('countdown');
    countEl.classList.remove('hidden');
    for (let i = 3; i > 0; i--) {
        countEl.innerText = i;
        await new Promise(r => setTimeout(r, 800));
    }
    countEl.classList.add('hidden');

    const canvas = document.getElementById('capture-canvas');
    canvas.width = 800; canvas.height = 600;
    const ctx = canvas.getContext('2d');
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, 0, 0, 800, 600);
    
    const data = canvas.toDataURL('image/png');
    allPhotos.push(data);
    
    // Update UI
    document.getElementById('photo-count').innerText = allPhotos.length;
    renderMiniPreviews();
    document.getElementById('btn-to-selection').classList.remove('hidden');
    
    // Flash effect
    const f = document.getElementById('flash');
    f.style.opacity = '1';
    setTimeout(() => f.style.opacity = '0', 100);
}

function renderMiniPreviews() {
    const container = document.getElementById('mini-previews');
    container.innerHTML = allPhotos.map(src => `<img src="${src}" class="w-16 h-12 object-cover rounded-lg border-2 border-white shadow">`).join('');
}

function renderSelection() {
    const grid = document.getElementById('selection-grid');
    grid.innerHTML = '';
    allPhotos.forEach((src, idx) => {
        const div = document.createElement('div');
        div.className = "photo-item aspect-square rounded-2xl overflow-hidden shadow-sm";
        div.innerHTML = `<img src="${src}" class="w-full h-full object-cover">`;
        div.onclick = () => {
            if (selectedPhotos.includes(src)) {
                selectedPhotos = selectedPhotos.filter(s => s !== src);
                div.classList.remove('selected');
            } else if (selectedPhotos.length < 4) {
                selectedPhotos.push(src);
                div.classList.add('selected');
            }
            updateSelectionUI();
        };
        grid.appendChild(div);
    });
}

function updateSelectionUI() {
    const count = selectedPhotos.length;
    document.getElementById('count-label').innerText = count;
    document.getElementById('btn-to-style').disabled = count < 3;
}

// FUNGSI SIMPAN (PENTING)
function saveToFolder(base64Image) {
    fetch('save.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ image: base64Image })
    })
    .catch(err => console.error("Server error:", err));
}

async function saveCanvasToFolder() {
    const canvas = document.getElementById('finalCanvas');
    const dataURL = canvas.toDataURL('image/png');

    try {
        const response = await fetch('save.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image: dataURL })
        });
        const result = await response.json();
        if(result.status === 'success') {
            alert("Berhasil disimpan ke Galeri!");
            window.location.href = 'galeri.php';
        }
    } catch (e) {
        alert("Gagal menyimpan ke galeri.");
    }
}

/**
 * Logika Editor (Canvas Rendering)
 */
function setLayout(l) {
    currentLayout = l;
    document.querySelectorAll('.layout-btn').forEach(b => {
        b.classList.remove('border-indigo-600', 'bg-indigo-50', 'text-indigo-600');
        b.classList.add('border-slate-100', 'text-slate-400');
    });
    const activeBtn = document.getElementById('btn-' + l);
    activeBtn.classList.add('border-indigo-600', 'bg-indigo-50', 'text-indigo-600');
    activeBtn.classList.remove('border-slate-100', 'text-slate-400');
    renderFinal();
}

// function setFrame(f) {
//     currentFrame = f;
//     renderFinal();
// }
function setFrame(framePath, element) {
    currentFrame = framePath;

    // Hapus kelas 'active' dan 'border-indigo-600' dari semua tombol bingkai
    document.querySelectorAll('.frame-btn').forEach(btn => {
        btn.classList.remove('active', 'border-indigo-600');
        btn.classList.add('border-slate-100'); // Kembalikan ke border standar
    });

    // Tambahkan kelas aktif ke tombol yang baru diklik
    if (element) {
        element.classList.add('active', 'border-indigo-600');
        element.classList.remove('border-slate-100');
    }

    renderFinal();
}

function setTheme(c) {
    currentTheme = c;
    renderFinal();
}

function updateText(val) {
    customTextValue = val;
    renderFinal();
}

// Fungsi Inti Menggambar ke Canvas
async function renderFinal() {
    const canvas = document.getElementById('finalCanvas');
    const ctx = canvas.getContext('2d');

    // Pengaturan Border & Radius
    const borderWidth = 6;
    const borderColor = "#ffffff";
    const borderRadius = 20;

    // 1. Tentukan Ukuran Canvas
    if (currentLayout === 'classic') {
        canvas.width = 400; canvas.height = 1000;
    } else {
        canvas.width = 600; canvas.height = 800;
    }

    // --- LAYER 1: BACKGROUND WARNA POLOS ---
    ctx.fillStyle = currentTheme;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // --- LAYER 2: BACKGROUND GAMBAR (BERMOTIF) ---
    if (currentFrame !== 'none') {
        try {
            const fImg = new Image();
            fImg.src = currentFrame;
            // Gunakan Promise agar kita menunggu gambar benar-benar termuat
            await new Promise((resolve, reject) => {
                fImg.onload = resolve;
                fImg.onerror = reject;
            });
            ctx.drawImage(fImg, 0, 0, canvas.width, canvas.height);
        } catch (e) { 
            console.warn("Gagal memuat motif background:", e); 
        }
    }

    // --- LAYER 3: FOTO USER ---
    let positions = [];
    if (currentLayout === 'classic') {
        for (let i = 0; i < 3; i++) positions.push({ x: 35, y: 45 + (i * 300), w: 330, h: 248 });
    } else {
        positions = [{ x: 35, y: 45, w: 260, h: 260 }, { x: 305, y: 45, w: 260, h: 260 },
                     { x: 35, y: 315, w: 260, h: 260 }, { x: 305, y: 315, w: 260, h: 260 }];
    }

    for (let i = 0; i < positions.length; i++) {
        if (!selectedPhotos[i]) continue;
        const img = new Image();
        img.src = selectedPhotos[i];
        try {
            await new Promise((resolve, reject) => {
                img.onload = resolve;
                img.onerror = reject;
            });

            const { x, y, w, h } = positions[i];
            ctx.save();
            drawRoundedPath(ctx, x, y, w, h, borderRadius);
            ctx.clip();
            ctx.drawImage(img, x, y, w, h);
            ctx.restore();

            // Border
            ctx.strokeStyle = borderColor;
            ctx.lineWidth = borderWidth;
            drawRoundedPath(ctx, x, y, w, h, borderRadius);
            ctx.stroke();
        } catch (e) { console.warn("Gagal memuat foto user"); }
    }

    // --- LAYER 4: TEKS (Paling Atas) ---
    if (customTextValue !== "") {
        // Logika warna teks
        ctx.fillStyle = (currentTheme === '#18181b') ? '#ffffff' : '#4f46e5';
        ctx.font = "italic 32px 'Pacifico', cursive";
        ctx.textAlign = "center";
        ctx.textBaseline = "middle"; // Agar posisi vertikal lebih stabil
        ctx.fillText(customTextValue, canvas.width / 2, canvas.height - 70);
    }
}

// FUNGSI PEMBANTU: Membuat jalur kotak melengkung
function drawRoundedPath(ctx, x, y, width, height, radius) {
    ctx.beginPath();
    ctx.moveTo(x + radius, y);
    ctx.lineTo(x + width - radius, y);
    ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
    ctx.lineTo(x + width, y + height - radius);
    ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    ctx.lineTo(x + radius, y + height);
    ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
    ctx.lineTo(x, y + radius);
    ctx.quadraticCurveTo(x, y, x + radius, y);
    ctx.closePath();
}

/**
 * Simpan Gambar ke Perangkat
 */
function downloadFinal() {
    const canvas = document.getElementById('finalCanvas');
    const a = document.createElement('a');
    a.download = `snapstudio_${Date.now()}.png`;
    a.href = canvas.toDataURL('image/png');
    a.click();
}