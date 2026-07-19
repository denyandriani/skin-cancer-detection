<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Prediksi - Skin Cancer Detection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #10201D;
            --paper: #F3F6F4;
            --surface: #FFFFFF;
            --teal: #1B4B47;
            --teal-tint: #E4EFEC;
            --scan: #2DA8A0;
            --coral: #E85D4C;
            --coral-tint: #FBEAE7;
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
            padding: 48px 20px;
        }
        .container { max-width: 760px; margin: 0 auto; }

        .nav { margin-bottom: 8px; }
        .nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        .nav a:hover { color: var(--teal); }
        .nav a:focus-visible { outline: 2px solid var(--scan); outline-offset: 3px; border-radius: 4px; }

        .eyebrow {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            display: block;
            margin: 20px 0 8px;
        }
        h1 {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 28px;
            margin: 0 0 20px;
        }

        .status {
            background: var(--teal-tint);
            color: var(--teal);
            border: 1px solid #C7DEDA;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 14px 20px;
            font-size: 14px;
        }
        th {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 500;
            border-bottom: 1px solid var(--line);
        }
        th.action-col, td.action-col { text-align: right; width: 56px; }
        tbody tr { border-bottom: 1px solid var(--line); transition: background 0.15s ease; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--teal-tint); }
        tbody tr:hover .delete-btn { opacity: 1; }

        .thumb-frame {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--line);
        }
        .thumb-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .badge {
            font-family: 'IBM Plex Mono', monospace;
            color: #fff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
        }

        .conf-value { font-family: 'IBM Plex Mono', monospace; }

        .date-cell { color: var(--muted); font-size: 13px; }

        .delete-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            opacity: 0.55;
            transition: opacity 0.15s ease, background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .delete-btn:hover {
            opacity: 1;
            background: var(--coral-tint);
            color: var(--coral);
            border-color: #F2C7BE;
        }
        .delete-btn:focus-visible {
            opacity: 1;
            outline: 2px solid var(--scan);
            outline-offset: 2px;
        }

        .empty {
            text-align: center;
            padding: 64px 20px;
            color: var(--muted);
        }
        .empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            border-radius: 50%;
            border: 2px dashed var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .empty p { margin: 0; font-size: 14px; }
        .empty a {
            display: inline-block;
            margin-top: 16px;
            color: var(--teal);
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
        }

        .pagination { margin-top: 20px; font-size: 13px; }

        @media (max-width: 600px) {
            th:nth-child(4), td:nth-child(4) { display: none; }
            th, td { padding: 12px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('home') }}">&larr; Kembali ke Upload</a>
        </div>

        <span class="eyebrow">Log Klasifikasi</span>
        <h1>Riwayat Prediksi</h1>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <div class="card">
            @if ($predictions->isEmpty())
                <div class="empty">
                    <div class="empty-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 16V4M12 4L7 9M12 4l5 5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <p>Belum ada riwayat prediksi.</p>
                    <a href="{{ route('home') }}">Upload gambar pertama &rarr;</a>
                </div>
            @else
                @php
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
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Kelas</th>
                            <th>Confidence</th>
                            <th>Tanggal</th>
                            <th class="action-col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($predictions as $prediction)
                            <tr>
                                <td>
                                    <div class="thumb-frame">
                                        <img src="{{ asset('storage/' . $prediction->image_path) }}" alt="thumbnail">
                                    </div>
                                </td>
                                <td><span class="badge" style="background: {{ $classColors[$prediction->predicted_class] ?? '#9CA3AF' }};">{{ strtoupper($prediction->predicted_class) }}</span></td>
                                <td class="conf-value">{{ number_format($prediction->confidence * 100, 2) }}%</td>
                                <td class="date-cell">{{ $prediction->created_at->format('d M Y, H:i') }}</td>
                                <td class="action-col">
                                    <form action="{{ route('history.destroy', $prediction) }}" method="POST"
                                          onsubmit="return confirm('Hapus riwayat prediksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn" title="Hapus riwayat ini" aria-label="Hapus riwayat ini">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="pagination">
            {{ $predictions->links() }}
        </div>
    </div>
</body>
</html>