<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JIEBOOTH | NexGen Digital Photobooth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="fixed top-0 w-full z-[100] bg-white/80 backdrop-blur-md border-b border-slate-100 px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2 font-black text-2xl tracking-tighter italic text-indigo-600">
            <i data-lucide="aperture"></i> JIEBOOTH
        </div>
        <div class="flex gap-4">
            <a href="galeri.php" class="p-2 text-slate-500 hover:text-indigo-600 transition">
                <i data-lucide="image"></i>
            </a>
            <button onclick="location.reload()" class="p-2 hover:bg-slate-100 rounded-full transition">
                <i data-lucide="refresh-cw" class="w-5 h-5 text-slate-500"></i>
            </button>
        </div>
    </nav>

    <main class="pt-20">
        <section id="page-home" class="page active flex-col items-center justify-center text-center p-6">
            <div class="max-w-3xl animate-in relative z-10">
                <h1 class="text-6xl md:text-8xl font-black mb-6 leading-tight tracking-tighter text-slate-900">
                    SAY <span class="text-indigo-600">CHEESE!</span>
                </h1>
                <p class="text-xl text-slate-500 mb-10">
                    Ambil foto sepuasnya, pilih yang terbaik, dan simpan kenangan serumu.
                </p>
                <button onclick="showPage('camera')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-12 py-5 rounded-2xl text-xl font-bold shadow-2xl shadow-indigo-200 transition-all flex items-center gap-3 mx-auto">
                    Mulai Pemotretan <i data-lucide="camera"></i>
                </button>
            </div>
        </section>

        <section id="page-camera" class="page hidden flex-col items-center justify-center bg-zinc-950 text-white p-4 min-h-screen">
            <div class="w-full max-w-2xl flex flex-col items-center">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl font-bold tracking-tight">Area Pemotretan</h2>
                    <p class="text-zinc-500 text-sm">Berikan gaya terbaikmu!</p>
                </div>

                <div class="relative w-full aspect-[4/3] bg-zinc-900 rounded-[2.5rem] overflow-hidden border-4 border-zinc-800 shadow-2xl">
                    <video id="video-feed" autoplay playsinline class="w-full h-full object-cover -scale-x-100"></video>
                    <div id="countdown" class="absolute inset-0 flex items-center justify-center text-[10rem] font-black hidden bg-black/40 z-10"></div>
                    <div id="flash" class="absolute inset-0 bg-white opacity-0 pointer-events-none transition-opacity z-20"></div>
                </div>
                
                <div class="mt-8 flex flex-col items-center gap-6 w-full">
                    <div class="flex items-center gap-12">
                        <button onclick="showPage('home')" class="text-zinc-500 hover:text-white transition flex flex-col items-center gap-1">
                            <i data-lucide="x-circle"></i><span class="text-[10px] font-bold uppercase">Batal</span>
                        </button>
                        <button onclick="takeSnapshot()" class="bg-white p-6 rounded-full hover:scale-110 active:scale-95 transition-all shadow-xl group border-4 border-indigo-500">
                            <i data-lucide="aperture" class="w-10 h-10 text-indigo-600 group-hover:rotate-90 transition-transform duration-500"></i>
                        </button>
                        <div class="text-zinc-500 flex flex-col items-center gap-1">
                            <span id="photo-count" class="text-xl font-black text-white">0</span>
                            <span class="text-[10px] font-bold uppercase">Foto</span>
                        </div>
                    </div>
                    
                    <div id="mini-previews" class="flex gap-2 overflow-x-auto p-2 min-h-[80px] bg-zinc-900/50 rounded-2xl border border-zinc-800"></div>
                    
                    <button id="btn-to-selection" onclick="showPage('selection')" class="hidden bg-indigo-600 hover:bg-indigo-700 px-10 py-4 rounded-xl font-black text-lg shadow-lg">
                        Lanjut Pilih Foto <i data-lucide="arrow-right" class="inline ml-2"></i>
                    </button>
                </div>
            </div>
        </section>

        <section id="page-selection" class="page hidden flex-col p-6">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-black italic uppercase">Pilih Favorit</h2>
                <p class="text-slate-500">Pilih 3 atau 4 foto untuk dicetak</p>
            </div>
            <div id="selection-grid" class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-6xl w-full mx-auto mb-32"></div>
            <div class="fixed bottom-0 left-0 w-full bg-white/90 backdrop-blur-md border-t p-6 flex justify-center gap-4 z-[100]">
                <button onclick="showPage('camera')" class="text-slate-500 font-bold px-6 border border-slate-200 rounded-xl hover:bg-slate-50">Tambah Foto</button>
                <button id="btn-to-style" disabled onclick="showPage('style')" class="bg-indigo-600 disabled:opacity-30 text-white px-16 py-4 rounded-2xl font-black shadow-xl">
                    Edit Layout (<span id="count-label">0</span>)
                </button>
            </div>
        </section>

        <section id="page-style" class="page pt-28 p-4 md:p-6 bg-slate-50">
    <div class="flex flex-col lg:flex-row gap-8 w-full max-w-6xl mx-auto items-start">
        
        <div class="w-full lg:flex-1 flex justify-center lg:sticky lg:top-28 h-fit">
            <canvas id="finalCanvas" class="shadow-2xl rounded-xl max-w-full h-auto bg-white"></canvas>
        </div>

        <div class="w-full lg:w-96 space-y-4 pb-20">
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-3">1. Pilih Layout</h3>
                <div class="grid grid-cols-2 gap-2">
                    <button onclick="setLayout('classic')" id="btn-classic" class="layout-btn border-2 border-indigo-600 bg-indigo-50 p-2 rounded-xl font-bold text-xs text-indigo-600 active-layout">Classic Strip (3)</button>
                    <button onclick="setLayout('grid')" id="btn-grid" class="layout-btn border-2 border-slate-100 p-2 rounded-xl font-bold text-xs text-slate-400">Grid Square (4)</button>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-3">2. Pilih Bingkai (PNG)</h3>
                <div class="grid grid-cols-3 gap-2">
                    <button onclick="setFrame('none', this)" class="frame-btn border-2 p-2 rounded-xl text-[10px] font-bold h-12 active border-indigo-600">POLOS</button>
                    <button onclick="setFrame('frames/bg1.jpg', this)" class="frame-btn border-2 p-1 rounded-xl h-12 border-slate-100"><img src="frames/bg1.jpg" class="w-full h-full object-contain"></button>
                    <button onclick="setFrame('frames/bg2.jpg', this)" class="frame-btn border-2 p-1 rounded-xl h-12 border-slate-100"><img src="frames/bg2.jpg" class="w-full h-full object-contain"></button>
                    <button onclick="setFrame('frames/bg3.jpg', this)" class="frame-btn border-2 p-1 rounded-xl h-12 border-slate-100"><img src="frames/bg3.jpg" class="w-full h-full object-contain"></button>
                    <button onclick="setFrame('frames/bg4.jpeg', this)" class="frame-btn border-2 p-1 rounded-xl h-12 border-slate-100"><img src="frames/bg4.jpeg" class="w-full h-full object-contain"></button>
                    <button onclick="setFrame('frames/bg6.jpg', this)" class="frame-btn border-2 p-1 rounded-xl h-12 border-slate-100"><img src="frames/bg6.jpg" class="w-full h-full object-contain"></button>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-3">3. Warna Background</h3>
                <div class="flex flex-wrap gap-2">
                    <button onclick="setTheme('#ffffff')" class="w-8 h-8 rounded-full border-2 border-slate-200 bg-white"></button>
                    <button onclick="setTheme('#ffdae9')" class="w-8 h-8 rounded-full border-2 border-slate-200 bg-[#ffdae9]"></button>
                    <button onclick="setTheme('#18181b')" class="w-8 h-8 rounded-full border-2 border-slate-200 bg-zinc-900"></button>
                    <button onclick="setTheme('#d1fae5')" class="w-8 h-8 rounded-full border-2 border-slate-200 bg-emerald-100"></button>
                    <button onclick="setTheme('#e93991')" class="w-8 h-8 rounded-full border-2 border-slate-200 bg-[#e93991]"></button>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-400 text-[10px] uppercase tracking-widest mb-3">4. Isi Teks (Pesan)</h3>
                <input type="text" id="custom-text" oninput="updateText(this.value)" placeholder="Ketik sesuatu..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none font-medium">
            </div>

            <button onclick="saveCanvasToFolder()" class="w-full bg-indigo-600 text-white py-5 rounded-3xl font-black text-xl shadow-xl hover:bg-indigo-700 flex items-center justify-center gap-3">
                <i data-lucide="download"></i> SIMPAN KE GALERI
            </button>
        </div>
    </div>
</section>

    <canvas id="capture-canvas" class="hidden"></canvas>

    <script src="script.js"></script>
</body>
</html>