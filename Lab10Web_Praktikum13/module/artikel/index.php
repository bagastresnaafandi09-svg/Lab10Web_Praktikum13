<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel | Praktikum 13</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 32px 16px; font-family: Arial, sans-serif;
            background: #f1f5f9; color: #1e293b;
        }
        .container {
            max-width: 900px; margin: auto; padding: 28px;
            background: #fff; border-radius: 12px;
            box-shadow: 0 5px 22px rgba(15, 23, 42, .08);
        }
        h1 { margin: 0 0 8px; color: #1d4ed8; }
        .subtitle { margin: 0 0 24px; color: #64748b; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input {
            width: 100%; padding: 13px 14px; border: 1px solid #cbd5e1;
            border-radius: 8px; font-size: 15px; outline: none;
        }
        input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px #dbeafe; }
        #status { color: #64748b; font-size: 14px; min-height: 20px; }
        article {
            padding: 18px; margin: 14px 0; border: 1px solid #e2e8f0;
            border-radius: 9px; background: #fff;
        }
        article h2 { margin: 0 0 8px; color: #2563eb; font-size: 19px; }
        article p { margin: 0; color: #475569; line-height: 1.6; }
        #pagination {
            display: flex; align-items: center; justify-content: center;
            flex-wrap: wrap; gap: 12px; margin-top: 24px;
        }
        button {
            border: 0; border-radius: 7px; padding: 11px 17px;
            background: #2563eb; color: white; cursor: pointer; font-size: 14px;
        }
        button:hover:not(:disabled) { background: #1d4ed8; }
        button:disabled { background: #94a3b8; cursor: not-allowed; }
        .empty {
            padding: 22px; text-align: center; background: #f8fafc;
            border-radius: 8px; color: #64748b;
        }
        @media (max-width: 600px) {
            body { padding: 14px 9px; }
            .container { padding: 18px; }
        }
    </style>
</head>
<body>
<main class="container">
    <h1>Daftar Artikel</h1>
    <p class="subtitle">Praktikum 13 — Pagination dan Pencarian AJAX</p>

    <label for="keyword">Cari artikel berdasarkan judul</label>
    <input type="search" id="keyword"
           placeholder="Ketik judul artikel..." autocomplete="off">

    <p id="status" aria-live="polite">Memuat data...</p>
    <section id="article-list" aria-live="polite"></section>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</main>

<script src="../../assets/js/artikel-list.js"></script>
</body>
</html>
