<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Prediksi - Skin Cancer Detection</title>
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
            --amber: #C98A1E;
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
        }
        .container { max-width: 620px; margin: 0 auto; }

        .eyebrow {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            display: block;
            margin-bottom: 8px;
        }
        h1 {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 26px;
            margin: 0 0 20px;
        }

        /* Risk-colored result card */
        .result-card {
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 20px;
            border: 1.5px solid var(--risk-border);
            background: var(--risk-bg);
        }
        .viewfinder {
            position: relative;
            width: 152px; height: 152px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--risk-color);
            box-shadow: 0 0 0 5px var(--risk-tint);
        }
        .viewfinder img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .result-box { text-align: center; }
        .result-box .label {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .result-box .value {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            font-weight: 600;
            color: var(--ink);
            margin: 4px 0 10px;
        }
        .confidence-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            background: var(--risk-color);
            padding: 6px 14px;
            border-radius: 999px;
        }

        /* Chart card */
        .chart-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 20px;
        }
        .chart-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            margin: 0 0 20px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-family: 'IBM Plex Mono', monospace;
        }
        .bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            height: 160px;
            padding: 0 4px;
        }
        .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: flex-end;
        }
        .bar-value {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 10.5px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
            white-space: nowrap;
        }
        .bar-fill {
            width: 100%;
            max-width: 34px;
            border-radius: 6px 6px 3px 3px;
            transition: height 0.4s ease;
        }
        .bar-label {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 10px;
            font-weight: 600;
            color: var(--muted);
            margin-top: 10px;
            letter-spacing: 0.02em;
        }
        .bar-col.is-predicted .bar-label { color: var(--ink); }

        .actions {
            display: flex;
            gap: 12px;
        }
        .actions a {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: opacity 0.15s ease;
        }
        .actions a:hover { opacity: 0.85; }
        .actions a:focus-visible { outline: 2px solid var(--indigo); outline-offset: 2px; }
        .btn-primary { background: linear-gradient(120deg, var(--teal), var(--scan)); color: #fff; }
        .btn-secondary { background: var(--surface); color: var(--ink); border: 1px solid var(--line); }

        @media (max-width: 480px) {
            .result-card, .chart-card { padding: 22px 18px; }
            .bars { gap: 5px; }
            .actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    @php
        $confPct = $prediction->confidence * 100;
        if ($confPct >= 90) { $riskColor = '#2DA8A0'; $riskTint = '#E4EFEC'; $riskBg = '#F2FAF8'; $riskBorder = '#BFE0DB'; }
        elseif ($confPct >= 70) { $riskColor = '#C98A1E'; $riskTint = '#FBF1DD'; $riskBg = '#FDF8EE'; $riskBorder = '#EAD5A6'; }
        else { $riskColor = '#E85D4C'; $riskTint = '#FBEAE7'; $riskBg = '#FDF3F1'; $riskBorder = '#F2C7BE'; }

        $classColors = [
            'akiec' => '#F59E0B',
            'bcc'   => '#F97316',
            'bkl'   => '#8B5CF6',
            'df'    => '#10B981',
            'mel'   => '#DC2626',
            'nv'    => '#2DA8A0',
            'vasc'  => '#EC4899',
        ];
    @endphp
    <div class="container">
        <span class="eyebrow">Hasil Analisis</span>
        <h1>Hasil Prediksi</h1>

        <div class="result-card" style="--risk-color: {{ $riskColor }}; --risk-tint: {{ $riskTint }}; --risk-bg: {{ $riskBg }}; --risk-border: {{ $riskBorder }};">
            <div class="viewfinder">
                <img src="{{ asset('storage/' . $prediction->image_path) }}" alt="Gambar lesi kulit">
            </div>
            <div class="result-box">
                <div class="label">Kelas Terdeteksi</div>
                <div class="value">{{ $classFullName }}</div>
                <div class="confidence-pill">{{ number_format($confPct, 2) }}% confidence</div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-title">Probabilitas Semua Kelas</div>
            <div class="bars">
                @foreach ($prediction->all_probabilities as $class => $prob)
                    @php
                        $pct = $prob * 100;
                        $color = $classColors[$class] ?? '#9CA3AF';
                        $isPredicted = $class === $prediction->predicted_class;
                    @endphp
                    <div class="bar-col @if($isPredicted) is-predicted @endif">
                        <div class="bar-value">{{ number_format($pct, 1) }}%</div>
                        <div class="bar-fill" style="height: {{ max($pct, 2) }}%; background: {{ $color }}; opacity: {{ $isPredicted ? '1' : '0.45' }};"></div>
                        <div class="bar-label">{{ strtoupper($class) }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('home') }}" class="btn-secondary">Upload Lagi</a>
            <a href="{{ route('history') }}" class="btn-primary">Lihat Riwayat</a>
        </div>
    </div>
</body>
</html>