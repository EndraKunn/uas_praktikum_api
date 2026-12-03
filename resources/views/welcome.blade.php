<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog UMKM — Liquid Glass API Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050816;
            --glass-bg: linear-gradient(135deg, rgba(255, 255, 255, 0.13), rgba(255, 255, 255, 0.04));
            --glass-bg-strong: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.07));
            --glass-border: rgba(255, 255, 255, 0.2);
            --glass-highlight: inset 0 1px 1px rgba(255, 255, 255, 0.42), inset 0 -1px 1px rgba(255, 255, 255, 0.06);
            --shadow: 0 24px 60px rgba(0, 0, 0, 0.48);
            --text: #f8fafc;
            --muted: rgba(226, 232, 240, 0.72);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.5;
        }

        .ambient {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            background: radial-gradient(circle at 20% 20%, #0f172a 0%, #050816 65%);
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.55;
            animation: floatOrb 18s ease-in-out infinite alternate;
        }

        .orb-1 { width: 520px; height: 520px; background: #0ea5e9; top: -140px; left: -120px; }
        .orb-2 { width: 460px; height: 460px; background: #8b5cf6; top: 28%; right: -140px; animation-delay: -5s; }
        .orb-3 { width: 420px; height: 420px; background: #10b981; bottom: -160px; left: 32%; animation-delay: -10s; }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(45px, -35px) scale(1.12); }
        }

        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(26px) saturate(180%);
            -webkit-backdrop-filter: blur(26px) saturate(180%);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-highlight), var(--shadow);
            border-radius: 24px;
        }

        .glass-soft {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25);
            border-radius: 18px;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 24px 20px 64px; }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 22px;
            margin-bottom: 26px;
            position: sticky;
            top: 16px;
            z-index: 40;
        }

        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 1.08rem; letter-spacing: -0.02em; }

        .brand-dot {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.85), rgba(167, 139, 250, 0.85));
            box-shadow: inset 0 1px 2px rgba(255,255,255,0.7), 0 8px 24px rgba(56,189,248,0.35);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: #050816;
        }

        .nav-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .btn {
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.06));
            color: var(--text);
            padding: 10px 16px;
            border-radius: 14px;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.18s ease, background 0.18s ease, border-color 0.18s ease;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.35);
        }

        .btn:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.26), rgba(255, 255, 255, 0.1));
            border-color: rgba(255, 255, 255, 0.4);
        }

        .btn-primary {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.88), rgba(139, 92, 246, 0.88));
            border-color: rgba(255, 255, 255, 0.45);
            color: #040712;
            font-weight: 700;
        }

        .btn-primary:hover { background: linear-gradient(135deg, rgba(56, 189, 248, 1), rgba(167, 139, 250, 1)); }

        .btn-danger {
            background: rgba(251, 113, 133, 0.16);
            border-color: rgba(251, 113, 133, 0.42);
            color: #fecdd3;
        }

        .btn-sm { padding: 7px 12px; font-size: 0.8rem; border-radius: 11px; }

        .input, .select, .textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(8, 13, 30, 0.48);
            color: var(--text);
            font-family: inherit;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input:focus, .select:focus, .textarea:focus {
            border-color: rgba(56, 189, 248, 0.75);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
        }

        .select option { background: #0f172a; color: #f8fafc; }

        label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--muted); margin-bottom: 6px; }

        .hero { display: grid; grid-template-columns: 1.35fr 0.95fr; gap: 22px; margin-bottom: 24px; }
        .hero-card { padding: 28px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #bae6fd;
            width: fit-content;
        }

        .hero h1 { font-size: clamp(1.7rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.15; margin-top: 12px; }
        .hero p { color: var(--muted); font-size: 0.94rem; margin-top: 10px; }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .stat-box { padding: 14px 16px; }
        .stat-label { font-size: 0.75rem; color: var(--muted); }
        .stat-val { font-size: 1.45rem; font-weight: 800; margin-top: 2px; }

        .auth-card { padding: 24px; }
        .tabs { display: flex; gap: 8px; margin-bottom: 16px; }
        .tab {
            flex: 1;
            padding: 9px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.04);
            color: var(--muted);
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .tab.active { background: var(--glass-bg-strong); color: var(--text); border-color: rgba(255,255,255,0.32); }

        .form-stack { display: flex; flex-direction: column; gap: 12px; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
        }
        .pill-tersedia { background: rgba(52, 211, 153, 0.18); border-color: rgba(52, 211, 153, 0.45); color: #a7f3d0; }
        .pill-menipis { background: rgba(251, 191, 36, 0.18); border-color: rgba(251, 191, 36, 0.45); color: #fde68a; }
        .pill-habis { background: rgba(251, 113, 133, 0.18); border-color: rgba(251, 113, 133, 0.45); color: #fecdd3; }
        .pill-role { background: rgba(167, 139, 250, 0.2); border-color: rgba(167, 139, 250, 0.45); color: #ddd6fe; }

        .section { padding: 24px; margin-bottom: 24px; }
        .section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        .section-title { font-size: 1.15rem; font-weight: 800; letter-spacing: -0.02em; }

        .category-row { display: flex; flex-wrap: wrap; gap: 10px; }
        .cat-chip { display: inline-flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 16px; cursor: pointer; transition: all 0.18s ease; }
        .cat-chip.active { background: linear-gradient(135deg, rgba(56, 189, 248, 0.28), rgba(139, 92, 246, 0.24)); border-color: rgba(56, 189, 248, 0.6); }
        .cat-del {
            border: none;
            background: rgba(251, 113, 133, 0.2);
            color: #fecdd3;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: 700;
            line-height: 1;
        }

        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 16px; }
        .product-card { padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; transition: transform 0.2s ease, border-color 0.2s ease; }
        .product-card:hover { transform: translateY(-3px); border-color: rgba(255,255,255,0.34); }
        .product-thumb {
            width: 100%;
            height: 165px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.16), rgba(167, 139, 250, 0.16));
            display: grid;
            place-items: center;
        }
        .product-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .product-thumb-empty { font-size: 0.78rem; color: var(--muted); font-weight: 600; letter-spacing: 0.03em; }
        .product-price { font-size: 1.25rem; font-weight: 800; color: #7dd3fc; }
        .product-meta { font-size: 0.8rem; color: var(--muted); display: flex; justify-content: space-between; gap: 8px; }
        .card-actions { display: flex; gap: 8px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.1); }
        .empty-state { text-align: center; padding: 36px 20px; color: var(--muted); font-size: 0.92rem; }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.68);
            backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 60;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box { width: 100%; max-width: 480px; padding: 26px; }
        .modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }

        .toast { position: fixed; right: 22px; bottom: 22px; z-index: 80; max-width: 380px; padding: 14px 18px; border-radius: 18px; display: none; font-size: 0.86rem; }
        .toast.show { display: block; animation: slideUp 0.22s ease; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        .hidden { display: none !important; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="ambient">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="container">
        <header class="navbar glass">
            <div class="brand">
                <div class="brand-dot">KU</div>
                <div>
                    <div>Katalog UMKM API</div>
                    <div style="font-size:0.72rem;font-weight:500;color:var(--muted);">Laravel 13 • Sanctum • Liquid Glass UI</div>
                </div>
            </div>
            <div class="nav-actions">
                <span id="navUserBadge" class="pill">Mode Tamu</span>
                <a href="/docs/api" target="_blank" class="btn btn-sm">Docs API (OpenAPI)</a>
                <button id="btnLogout" class="btn btn-danger btn-sm hidden" type="button">Logout</button>
            </div>
        </header>

        <section class="hero">
            <div class="hero-card glass">
                <div>
                    <span class="eyebrow">UAS Praktikum Interoperabilitas</span>
                    <h1>Kelola Katalog Produk &amp; Kategori UMKM via REST API</h1>
                    <p>Antarmuka ini mengonsumsi langsung endpoint <code>/api/register</code>, <code>/api/login</code>, <code>/api/categories</code>, dan <code>/api/products</code> dengan autentikasi Sanctum Bearer Token, validasi, serta otorisasi berbasis role &amp; kepemilikan.</p>
                </div>
                <div class="stats-grid">
                    <div class="stat-box glass-soft">
                        <div class="stat-label">Total Kategori</div>
                        <div class="stat-val" id="statCategories">0</div>
                    </div>
                    <div class="stat-box glass-soft">
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-val" id="statProducts">0</div>
                    </div>
                    <div class="stat-box glass-soft">
                        <div class="stat-label">Status Akses</div>
                        <div class="stat-val" id="statRole" style="font-size:1.1rem;padding-top:4px;">Guest</div>
                    </div>
                </div>
            </div>

            <div class="auth-card glass">
                <div id="authGuestView">
                    <div class="tabs">
                        <button class="tab active" id="tabLogin" type="button">Login</button>
                        <button class="tab" id="tabRegister" type="button">Register UMKM</button>
                    </div>

                    <form id="loginForm" class="form-stack">
                        <div>
                            <label for="loginEmail">Email</label>
                            <input class="input" id="loginEmail" type="email" placeholder="umkm@umkm.id" required>
                        </div>
                        <div>
                            <label for="loginPassword">Password</label>
                            <input class="input" id="loginPassword" type="password" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div>
                            <label for="loginMode">Mode Token Abilities</label>
                            <select class="select" id="loginMode">
                                <option value="manage">manage (read, create, update, delete)</option>
                                <option value="read">read (hanya baca)</option>
                                <option value="edit">edit (read + update)</option>
                                <option value="delete">delete (read + delete)</option>
                            </select>
                        </div>
                        <button class="btn btn-primary" type="submit" style="justify-content:center;">Masuk &amp; Ambil Token</button>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:4px;">
                            <button class="btn btn-sm" type="button" style="justify-content:center;" onclick="fillDemo('admin@umkm.id')">Demo Admin</button>
                            <button class="btn btn-sm" type="button" style="justify-content:center;" onclick="fillDemo('umkm@umkm.id')">Demo UMKM</button>
                        </div>
                    </form>

                    <form id="registerForm" class="form-stack hidden">
                        <div>
                            <label for="regName">Nama Lengkap / UMKM</label>
                            <input class="input" id="regName" type="text" placeholder="Kopi Ijen Banyuwangi" required>
                        </div>
                        <div>
                            <label for="regEmail">Email</label>
                            <input class="input" id="regEmail" type="email" placeholder="owner@umkm.id" required>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div>
                                <label for="regPassword">Password</label>
                                <input class="input" id="regPassword" type="password" required>
                            </div>
                            <div>
                                <label for="regPasswordConf">Konfirmasi</label>
                                <input class="input" id="regPasswordConf" type="password" required>
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit" style="justify-content:center;">Daftar Akun UMKM</button>
                    </form>
                </div>

                <div id="authSessionView" class="hidden form-stack">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong style="font-size:1.05rem;">Sesi Aktif</strong>
                        <span id="sessionRolePill" class="pill pill-role">umkm</span>
                    </div>
                    <div class="glass-soft" style="padding:14px;">
                        <div id="sessionName" style="font-weight:700;">-</div>
                        <div id="sessionEmail" style="font-size:0.82rem;color:var(--muted);">-</div>
                    </div>
                    <div>
                        <label>Token Abilities Aktif</label>
                        <div id="sessionAbilities" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
                    </div>
                    <button id="btnRefreshAll" class="btn" type="button" style="justify-content:center;">Muat Ulang Data API</button>
                </div>
            </div>
        </section>

        <section class="section glass">
            <div class="section-head">
                <div>
                    <div class="section-title">Kategori UMKM</div>
                    <div style="font-size:0.82rem;color:var(--muted);">Endpoint publik <code>GET /api/categories</code> • Kelola khusus <code>admin</code></div>
                </div>
                <button id="btnOpenCategoryModal" class="btn btn-sm" type="button">+ Tambah Kategori</button>
            </div>
            <div id="categoryList" class="category-row">
                <div class="empty-state">Memuat kategori...</div>
            </div>
        </section>

        <section class="section glass">
            <div class="section-head">
                <div>
                    <div class="section-title">Katalog Produk UMKM</div>
                    <div style="font-size:0.82rem;color:var(--muted);">Endpoint publik <code>GET /api/products</code> • Tambah, edit &amp; hapus khusus pemilik atau admin</div>
                </div>
                <div class="toolbar">
                    <input class="input" id="searchProduct" type="search" placeholder="Cari produk..." style="width:210px;padding:8px 12px;">
                    <button id="btnOpenProductModal" class="btn btn-primary btn-sm" type="button">+ Tambah Produk</button>
                </div>
            </div>
            <div id="productGrid" class="product-grid">
                <div class="empty-state" style="grid-column:1/-1;">Silakan login terlebih dahulu untuk mengakses katalog produk.</div>
            </div>
        </section>
    </div>

    <div id="categoryModal" class="modal-backdrop">
        <div class="modal-box glass">
            <div class="modal-head">
                <strong style="font-size:1.08rem;">Tambah Kategori</strong>
                <button class="btn btn-sm" type="button" onclick="closeModal('categoryModal')">Tutup</button>
            </div>
            <form id="categoryForm" class="form-stack">
                <div>
                    <label for="catName">Nama Kategori</label>
                    <input class="input" id="catName" required placeholder="Contoh: Kopi Lokal">
                </div>
                <div>
                    <label for="catDesc">Deskripsi</label>
                    <textarea class="textarea" id="catDesc" rows="3" placeholder="Deskripsi singkat kategori"></textarea>
                </div>
                <button class="btn btn-primary" type="submit" style="justify-content:center;">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <div id="productModal" class="modal-backdrop">
        <div class="modal-box glass">
            <div class="modal-head">
                <strong id="productModalTitle" style="font-size:1.08rem;">Tambah Produk</strong>
                <button class="btn btn-sm" type="button" onclick="closeModal('productModal')">Tutup</button>
            </div>
            <form id="productForm" class="form-stack">
                <input type="hidden" id="prodId">
                <div>
                    <label for="prodCategory">Kategori</label>
                    <select class="select" id="prodCategory" required></select>
                </div>
                <div>
                    <label for="prodName">Nama Produk</label>
                    <input class="input" id="prodName" required placeholder="Contoh: Kopi Robusta Ijen 250gr">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <label for="prodPrice">Harga (Rp)</label>
                        <input class="input" id="prodPrice" type="number" min="0" step="100" required placeholder="45000">
                    </div>
                    <div>
                        <label for="prodStock">Stok</label>
                        <input class="input" id="prodStock" type="number" min="0" required placeholder="10">
                    </div>
                </div>
                <div>
                    <label for="prodImage">URL Gambar (Opsional)</label>
                    <input class="input" id="prodImage" type="text" placeholder="https://... atau /images/kopi-ijen.svg">
                </div>
                <div>
                    <label for="prodImageFile">Atau Upload Gambar (JPG/PNG/WEBP)</label>
                    <input class="input" id="prodImageFile" type="file" accept="image/png,image/jpeg,image/webp" style="padding:8px 12px;">
                </div>
                <div>
                    <label for="prodDesc">Deskripsi</label>
                    <textarea class="textarea" id="prodDesc" rows="3" placeholder="Keterangan produk UMKM"></textarea>
                </div>
                <button class="btn btn-primary" type="submit" style="justify-content:center;">Simpan Produk</button>
            </form>
        </div>
    </div>

    <div id="toast" class="toast glass"></div>

    <script>
        const state = {
            token: localStorage.getItem('umkm_token') || '',
            user: JSON.parse(localStorage.getItem('umkm_user') || 'null'),
            abilities: JSON.parse(localStorage.getItem('umkm_abilities') || '[]'),
            categories: [],
            products: [],
            selectedCategory: 'all',
            search: ''
        };

        const el = (id) => document.getElementById(id);

        function showToast(title, message, isError) {
            const toast = el('toast');
            toast.style.borderColor = isError ? 'rgba(251, 113, 133, 0.55)' : 'rgba(52, 211, 153, 0.55)';
            const color = isError ? '#fecdd3' : '#a7f3d0';
            toast.innerHTML = '<div style="font-weight:700;margin-bottom:2px;color:' + color + '">' + title + '</div><div style="color:var(--muted)">' + message + '</div>';
            toast.classList.add('show');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 4200);
        }

        async function apiRequest(path, options) {
            options = options || {};
            const isFormData = options.body instanceof FormData;
            const headers = Object.assign(
                { 'Accept': 'application/json' },
                isFormData ? {} : { 'Content-Type': 'application/json' },
                options.headers || {}
            );
            if (state.token) {
                headers['Authorization'] = 'Bearer ' + state.token;
            }

            const res = await fetch(path, Object.assign({}, options, { headers: headers }));
            const data = await res.json().catch(function () { return {}; });

            if (!res.ok) {
                const detail = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : (data.message || 'Terjadi kesalahan pada permintaan API.');
                throw { status: res.status, message: detail };
            }
            return { status: res.status, data: data };
        }

        function saveSession(token, user, abilities) {
            state.token = token;
            state.user = user;
            state.abilities = abilities || [];
            localStorage.setItem('umkm_token', token);
            localStorage.setItem('umkm_user', JSON.stringify(user));
            localStorage.setItem('umkm_abilities', JSON.stringify(state.abilities));
            renderSession();
        }

        function clearSession() {
            state.token = '';
            state.user = null;
            state.abilities = [];
                        localStorage.removeItem('umkm_token');
            localStorage.removeItem('umkm_user');
            localStorage.removeItem('umkm_abilities');
            renderSession();
            renderProducts();
        }

        function renderSession() {
            const loggedIn = Boolean(state.token && state.user);
            el('authGuestView').classList.toggle('hidden', loggedIn);
            el('authSessionView').classList.toggle('hidden', !loggedIn);
            el('btnLogout').classList.toggle('hidden', !loggedIn);

            if (loggedIn) {
                const role = state.user.role || 'umkm';
                el('navUserBadge').textContent = state.user.name + ' • ' + role;
                el('navUserBadge').className = 'pill pill-role';
                el('statRole').textContent = role.toUpperCase();
                el('sessionName').textContent = state.user.name;
                el('sessionEmail').textContent = state.user.email;
                el('sessionRolePill').textContent = role;
                el('sessionAbilities').innerHTML = state.abilities.map(function (a) {
                    return '<span class="pill">' + a + '</span>';
                }).join('');
            } else {
                el('navUserBadge').textContent = 'Mode Tamu';
                el('navUserBadge').className = 'pill';
                el('statRole').textContent = 'Guest';
            }
        }

        function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(num || 0));
        }

        async function loadCategories() {
            try {
                const res = await apiRequest('/api/categories');
                state.categories = res.data.data || [];
                el('statCategories').textContent = state.categories.length;
                renderCategories();
                populateCategorySelect();
            } catch (err) {
                showToast('Error ' + err.status, err.message, true);
            }
        }

        function renderCategories() {
            const wrap = el('categoryList');
            const allClass = state.selectedCategory === 'all' ? 'active' : '';
            const allBtn = '<div class="cat-chip glass-soft ' + allClass + '" onclick="selectCategory(\'all\')"><span>Semua Kategori</span><span class="pill">' + state.categories.length + '</span></div>';

            if (!state.categories.length) {
                wrap.innerHTML = allBtn + '<span style="color:var(--muted);align-self:center;font-size:0.86rem;">Belum ada kategori.</span>';
                return;
            }

            wrap.innerHTML = allBtn + state.categories.map(function (cat) {
                const active = String(state.selectedCategory) === String(cat.id) ? 'active' : '';
                const count = cat.products_count !== undefined ? cat.products_count : 0;
                return '<div class="cat-chip glass-soft ' + active + '" onclick="selectCategory(\'' + cat.id + '\')">'
                    + '<span>' + cat.name + '</span>'
                    + '<span class="pill">' + count + '</span>'
                    + '<button class="cat-del" title="Hapus kategori (Admin)" onclick="event.stopPropagation(); deleteCategory(' + cat.id + ')">&times;</button>'
                    + '</div>';
            }).join('');
        }

        function populateCategorySelect() {
            const select = el('prodCategory');
            if (!state.categories.length) {
                select.innerHTML = '<option value="">Belum ada kategori</option>';
                return;
            }
            select.innerHTML = state.categories.map(function (c) {
                return '<option value="' + c.id + '">' + c.name + '</option>';
            }).join('');
        }

        function selectCategory(id) {
            state.selectedCategory = id;
            renderCategories();
            renderProducts();
        }

        async function loadProducts() {
            try {
                const res = await apiRequest('/api/products');
                state.products = res.data.data || [];
                el('statProducts').textContent = state.products.length;
                renderProducts();
            } catch (err) {
                el('productGrid').innerHTML = '<div class="empty-state" style="grid-column:1/-1;">Gagal memuat produk (' + err.status + '): ' + err.message + '</div>';
            }
        }

        function renderProducts() {
            const grid = el('productGrid');
            const filtered = state.products.filter(function (p) {
                const matchCat = state.selectedCategory === 'all' || String(p.category_id) === String(state.selectedCategory);
                const matchSearch = !state.search || p.name.toLowerCase().indexOf(state.search.toLowerCase()) !== -1;
                return matchCat && matchSearch;
            });

            if (!filtered.length) {
                grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1;">Belum ada produk yang cocok. Klik <strong>+ Tambah Produk</strong> untuk mulai mengisi katalog.</div>';
                return;
            }

            grid.innerHTML = filtered.map(function (p) {
                const thumb = p.image
                    ? '<img src="' + p.image + '" alt="' + p.name + '" loading="lazy" onerror="this.outerHTML=\'<span class=product-thumb-empty>Gambar tidak tersedia</span>\'">'
                    : '<span class="product-thumb-empty">Tanpa Gambar</span>';
                const catName = (p.category && p.category.name) ? p.category.name : 'Umum';
                const status = p.stock_status || 'tersedia';
                const ownerName = (p.user && p.user.name) ? p.user.name : '-';
                const desc = p.description || 'Produk unggulan UMKM lokal.';

                return '<article class="product-card glass-soft">'
                    + '<div>'
                    + '<div class="product-thumb">' + thumb + '</div>'
                    + '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;">'
                    + '<span class="pill">' + catName + '</span>'
                    + '<span class="pill pill-' + status + '">' + status + ' (' + p.stock + ')</span>'
                    + '</div>'
                    + '<h3 style="font-size:1.05rem;font-weight:700;margin-bottom:6px;">' + p.name + '</h3>'
                    + '<p style="font-size:0.84rem;color:var(--muted);min-height:38px;">' + desc + '</p>'
                    + '</div>'
                    + '<div>'
                    + '<div class="product-price">' + formatRupiah(p.price) + '</div>'
                    + '<div class="product-meta" style="margin-top:6px;">'
                    + '<span>Pemilik: ' + ownerName + '</span>'
                    + '<span>ID #' + p.id + '</span>'
                    + '</div>'
                    + '<div class="card-actions" style="margin-top:12px;">'
                    + '<button class="btn btn-sm" style="flex:1;justify-content:center;" onclick="openEditProduct(' + p.id + ')">Edit</button>'
                    + '<button class="btn btn-danger btn-sm" style="flex:1;justify-content:center;" onclick="deleteProduct(' + p.id + ')">Hapus</button>'
                    + '</div>'
                    + '</div>'
                    + '</article>';
            }).join('');
        }
        function fillDemo(email) {
            el('loginEmail').value = email;
            el('loginPassword').value = 'password123';
            el('loginMode').value = 'manage';
            showToast('Akun Demo Siap', 'Klik Masuk & Ambil Token untuk login sebagai ' + email, false);
        }

        function openModal(id) { el(id).classList.add('open'); }
        function closeModal(id) { el(id).classList.remove('open'); }

        function openEditProduct(id) {
            const p = state.products.find(function (item) { return item.id === id; });
            if (!p) return;
            el('productModalTitle').textContent = 'Edit Produk #' + p.id;
            el('prodId').value = p.id;
            el('prodCategory').value = p.category_id;
            el('prodName').value = p.name;
            el('prodPrice').value = Number(p.price);
            el('prodStock').value = p.stock;
            el('prodImage').value = p.image || '';
            el('prodImageFile').value = '';
            el('prodDesc').value = p.description || '';
            openModal('productModal');
        }

        async function deleteCategory(id) {
            if (!confirm('Hapus kategori ini?')) return;
            try {
                const res = await apiRequest('/api/categories/' + id, { method: 'DELETE' });
                showToast('HTTP ' + res.status, res.data.message, false);
                await loadCategories();
                await loadProducts();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Ditolak', err.message, true);
            }
        }

        async function deleteProduct(id) {
            if (!confirm('Hapus produk ini?')) return;
            try {
                const res = await apiRequest('/api/products/' + id, { method: 'DELETE' });
                showToast('HTTP ' + res.status, res.data.message, false);
                await loadCategories();
                await loadProducts();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Ditolak', err.message, true);
            }
        }

        el('tabLogin').onclick = function () {
            el('tabLogin').classList.add('active');
            el('tabRegister').classList.remove('active');
            el('loginForm').classList.remove('hidden');
            el('registerForm').classList.add('hidden');
        };

        el('tabRegister').onclick = function () {
            el('tabRegister').classList.add('active');
            el('tabLogin').classList.remove('active');
            el('registerForm').classList.remove('hidden');
            el('loginForm').classList.add('hidden');
        };

        el('loginForm').onsubmit = async function (e) {
            e.preventDefault();
            try {
                const res = await apiRequest('/api/login', {
                    method: 'POST',
                    body: JSON.stringify({
                        email: el('loginEmail').value,
                        password: el('loginPassword').value,
                        mode: el('loginMode').value
                    })
                });
                saveSession(res.data.token, res.data.user, res.data.abilities);
                showToast('HTTP ' + res.status + ' Login Berhasil', 'Token aktif dengan ' + res.data.abilities.length + ' abilities.', false);
                await loadProducts();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Login Gagal', err.message, true);
            }
        };

        el('registerForm').onsubmit = async function (e) {
            e.preventDefault();
            try {
                const res = await apiRequest('/api/register', {
                    method: 'POST',
                    body: JSON.stringify({
                        name: el('regName').value,
                        email: el('regEmail').value,
                        password: el('regPassword').value,
                        password_confirmation: el('regPasswordConf').value
                    })
                });
                showToast('HTTP ' + res.status + ' Registrasi Berhasil', 'Akun ' + res.data.user.email + ' dibuat. Silakan login.', false);
                el('loginEmail').value = el('regEmail').value;
                el('registerForm').reset();
                el('tabLogin').click();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Validasi Gagal', err.message, true);
            }
        };

        el('btnLogout').onclick = async function () {
            try { await apiRequest('/api/logout', { method: 'POST' }); } catch (_) {}
            clearSession();
            showToast('Logout Berhasil', 'Token Sanctum telah dihapus.', false);
        };

        el('btnRefreshAll').onclick = async function () {
            await loadCategories();
            await loadProducts();
            showToast('Sinkronisasi', 'Data kategori & produk diperbarui.', false);
        };

        el('btnOpenCategoryModal').onclick = function () {
            el('categoryForm').reset();
            openModal('categoryModal');
        };

        el('categoryForm').onsubmit = async function (e) {
            e.preventDefault();
            try {
                const res = await apiRequest('/api/categories', {
                    method: 'POST',
                    body: JSON.stringify({
                        name: el('catName').value,
                        description: el('catDesc').value || null
                    })
                });
                closeModal('categoryModal');
                showToast('HTTP ' + res.status, res.data.message, false);
                await loadCategories();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Ditolak', err.message, true);
            }
        };

        el('btnOpenProductModal').onclick = function () {
            el('productModalTitle').textContent = 'Tambah Produk UMKM';
            el('prodId').value = '';
            el('productForm').reset();
            populateCategorySelect();
            openModal('productModal');
        };

        el('productForm').onsubmit = async function (e) {
            e.preventDefault();
            const id = el('prodId').value;
            const file = el('prodImageFile').files[0];
            const imageUrl = el('prodImage').value.trim();

            let requestOptions;
            if (file) {
                const fd = new FormData();
                fd.append('category_id', el('prodCategory').value);
                fd.append('name', el('prodName').value);
                fd.append('price', el('prodPrice').value);
                fd.append('stock', el('prodStock').value);
                if (el('prodDesc').value) fd.append('description', el('prodDesc').value);
                fd.append('image_file', file);
                if (id) fd.append('_method', 'PUT');
                requestOptions = { method: 'POST', body: fd };
            } else {
                const payload = {
                    category_id: Number(el('prodCategory').value),
                    name: el('prodName').value,
                    price: Number(el('prodPrice').value),
                    stock: Number(el('prodStock').value),
                    image: imageUrl || null,
                    description: el('prodDesc').value || null
                };
                requestOptions = { method: id ? 'PUT' : 'POST', body: JSON.stringify(payload) };
            }

            try {
                const targetUrl = id ? ('/api/products/' + id) : '/api/products';
                const res = await apiRequest(targetUrl, requestOptions);
                closeModal('productModal');
                showToast('HTTP ' + res.status, res.data.message, false);
                await loadCategories();
                await loadProducts();
            } catch (err) {
                showToast('HTTP ' + err.status + ' Gagal', err.message, true);
            }
        };

        el('searchProduct').oninput = function (e) {
            state.search = e.target.value;
            renderProducts();
        };

        renderSession();
        loadCategories();
        loadProducts();
    </script>
</body>
</html>