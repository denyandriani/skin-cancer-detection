<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Skin Cancer Detection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #10201D;
            --paper: #F3F6F4;
            --surface: #FFFFFF;
            --teal: #1B4B47;
            --teal-tint: #E4EFEC;
            --scan: #2DA8A0;
            --indigo: #4F46E5;
            --coral: #E85D4C;
            --line: #D9E3E0;
            --muted: #5B6D68;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            margin: 0;
            padding: 40px 20px 60px;
            min-height: 100vh;
        }
        .container { max-width: 620px; margin: 0 auto; }

        /* Hero banner */
        .hero {
            background: linear-gradient(120deg, #163C39 0%, #1B4B47 35%, #2DA8A0 75%, #4F46E5 130%);
            border-radius: 20px;
            padding: 32px 32px 28px;
            color: #F3F6F4;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -40%; right: -10%;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.14), transparent 70%);
        }
        .hero-title {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 26px;
            margin: 0 0 6px;
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }
        .hero-title svg { flex-shrink: 0; }
        .hero-subtitle {
            font-size: 14px;
            color: rgba(243, 246, 244, 0.85);
            margin: 0;
            position: relative;
            max-width: 44ch;
        }

        .feature-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        .feature-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            padding: 7px 12px;
            border-radius: 999px;
        }
        .feature-chip .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .nav {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 8px;
        }
        .nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav a:hover { color: var(--teal); }
        .nav a:focus-visible { outline: 2px solid var(--scan); outline-offset: 3px; border-radius: 4px; }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 32px;
        }

        .viewfinder {
            position: relative;
            width: 168px;
            height: 168px;
            margin: 4px auto 24px;
            border-radius: 50%;
            border: 2px dashed var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s ease;
            overflow: hidden;
            cursor: pointer;
        }
        .viewfinder:hover, .viewfinder.has-file {
            border-color: var(--scan);
            border-style: solid;
        }
        .viewfinder::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--scan), transparent);
            animation: scan 3.2s linear infinite;
            opacity: 0.7;
        }
        @keyframes scan {
            0% { top: 0; left: -100%; }
            50% { top: 100%; }
            100% { top: 0; left: 100%; }
        }
        .viewfinder-icon { width: 40px; height: 40px; color: var(--muted); z-index: 1; pointer-events: none; }
        .viewfinder.has-file .viewfinder-icon { display: none; }
        .viewfinder img.preview {
            width: 100%; height: 100%; object-fit: cover; display: none;
        }
        .viewfinder.has-file img.preview { display: block; }

        .upload-hint { text-align: center; font-size: 13px; color: var(--muted); margin: 0 0 22px; }
        .upload-hint strong { color: var(--ink); font-weight: 600; }

        input[type="file"] {
            position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0);
        }

        button {
            background: linear-gradient(120deg, var(--teal), var(--scan));
            color: #fff;
            border: none;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
            transition: filter 0.15s ease, transform 0.1s ease;
        }
        button:hover { filter: brightness(1.06); }
        button:active { transform: scale(0.99); }
        button:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }

        .error {
            background: #FBEAE7; color: #A8351F; border: 1px solid #F2C7BE;
            padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 20px;
        }

        .classes-note { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; margin-top: 22px; }
        .classes-note span {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 10px;
            font-weight: 600;
            color: #fff;
            padding: 3px 9px;
            border-radius: 999px;
        }

        @media (max-width: 480px) {
            .card { padding: 26px 20px; }
            .hero { padding: 26px 22px 22px; }
            .hero-title { font-size: 21px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('history') }}">Riwayat Prediksi &rarr;</a>
        </div>

        <div class="hero">
            <h1 class="hero-title">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="8" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>
                    <path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke-linecap="round"/>
                </svg>
                Deteksi Skin Cancer
            </h1>
            <p class="hero-subtitle">Upload gambar lesi kulit untuk klasifikasi otomatis menggunakan model CNN yang dilatih pada dataset HAM10000.</p>
        </div>

        <div class="feature-strip">
            <span class="feature-chip"><span class="dot" style="background:#2DA8A0"></span>Klasifikasi 7 kelas</span>
            <span class="feature-chip"><span class="dot" style="background:#4F46E5"></span>Confidence score</span>
            <span class="feature-chip"><span class="dot" style="background:#F59E0B"></span>Riwayat tersimpan</span>
        </div>

        <div class="card">
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('predict') }}" method="POST" enctype="multipart/form-data" id="predict-form">
                @csrf

                <label for="image-input" style="display:block;">
                    <div class="viewfinder" id="viewfinder">
                        <svg class="viewfinder-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 16V4M12 4L7 9M12 4l5 5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <img class="preview" id="preview-img" alt="Pratinjau gambar">
                    </div>
                </label>
                <p class="upload-hint" id="upload-hint">Klik lingkaran di atas untuk <strong>pilih gambar</strong></p>

                <input type="file" name="image" id="image-input" accept="image/*" required>

                <button type="submit">Prediksi Sekarang</button>
            </form>

            <div class="classes-note">
                <span style="background:#F59E0B">AKIEC</span>
                <span style="background:#F97316">BCC</span>
                <span style="background:#8B5CF6">BKL</span>
                <span style="background:#10B981">DF</span>
                <span style="background:#DC2626">MEL</span>
                <span style="background:#2DA8A0">NV</span>
                <span style="background:#EC4899">VASC</span>
            </div>
        </div>
    </div>

    <script>
        const input = document.getElementById('image-input');
        const viewfinder = document.getElementById('viewfinder');
        const previewImg = document.getElementById('preview-img');
        const hint = document.getElementById('upload-hint');

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                viewfinder.classList.add('has-file');
                hint.innerHTML = '<strong>' + file.name + '</strong> dipilih';
            }
        });
    </script>
</body>
</html>