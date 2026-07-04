<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - IwakMart</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',sans-serif;line-height:1.7;color:#2d3748;background:linear-gradient(135deg,#e3f2fd,#f0f8ff,#e8eaf6);min-height:100vh}
        .header{background:linear-gradient(135deg,#1565C0,#0D47A1,#002171);color:#fff;padding:40px 20px;text-align:center;box-shadow:0 4px 20px rgba(13,71,161,0.3)}
        .header h1{font-size:28px;font-weight:700;margin-bottom:6px}
        .header p{opacity:.85;font-size:14px}
        .header-logo{height:48px;margin-bottom:12px;display:inline-block;filter:drop-shadow(0 4px 8px rgba(0,0,0,0.15))}
        .container{max-width:780px;margin:-20px auto 40px;padding:0 16px}
        .card{background:#fff;border-radius:16px;padding:32px;box-shadow:0 4px 24px rgba(0,0,0,.06);margin-bottom:16px}
        .nav{display:flex;gap:12px;justify-content:center;margin-bottom:20px;flex-wrap:wrap}
        .nav a{display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;transition:.2s}
        .nav a.active{background:#1565C0;color:#fff;box-shadow:0 4px 12px rgba(21,101,192,.3)}
        .nav a:not(.active){background:#e3f2fd;color:#1565C0;border:1px solid #bbdefb}
        .nav a:not(.active):hover{background:#bbdefb}
        h2{color:#0D47A1;font-size:18px;font-weight:700;margin:28px 0 12px;padding-bottom:8px;border-bottom:2px solid #e3f2fd}
        h2:first-child{margin-top:0}
        p{margin-bottom:14px;font-size:15px}
        ul,ol{margin:0 0 16px 20px}
        ul li,ol li{margin-bottom:10px;font-size:14px;line-height:1.6}
        ul li strong,ol li strong{color:#1565C0}
        .upd{display:inline-block;background:#e8f5e9;color:#2e7d32;padding:4px 12px;border-radius:6px;font-size:12px;font-weight:600;margin-bottom:16px}
        .footer{text-align:center;padding:24px;color:#90a4ae;font-size:13px}
        @media(max-width:600px){.header h1{font-size:22px}.card{padding:20px}}
    </style>
</head>
<body>
<div class="header">
    <img src="{{ asset('images/logo-iwakmart.png') }}" alt="IwakMart Logo" class="header-logo">
    <h1>Syarat & Ketentuan</h1>
    <p>Platform Marketplace Ikan & Hasil Perikanan</p>
</div>
<div class="container">
    <div class="nav">
        <a href="/privacy-policy">🔒 Kebijakan Privasi</a>
        <a href="/terms-conditions" class="active">📋 Syarat & Ketentuan</a>
    </div>
    <div class="card">
        <span class="upd">📅 Terakhir diperbarui: {{ \Carbon\Carbon::parse($data['last_updated'])->translatedFormat('d F Y') }}</span>

        @foreach($data['sections'] as $index => $section)
            @if($index === 0)
                <p>{{ $section['content'] }}</p>
            @else
                <h2>{{ $section['heading'] }}</h2>
                @if(isset($section['content']))
                    <p>{{ $section['content'] }}</p>
                @endif
                @if(isset($section['items']))
                    <ul>
                        @foreach($section['items'] as $item)
                            @php
                                $parts = explode(':', $item, 2);
                                $formattedItem = count($parts) > 1 
                                    ? '<strong>' . htmlspecialchars($parts[0]) . ':</strong>' . htmlspecialchars($parts[1]) 
                                    : htmlspecialchars($item);
                                
                                if (strpos($formattedItem, 'iwakmart.official@gmail.com') !== false && strpos($formattedItem, 'href') === false) {
                                    $formattedItem = str_replace('iwakmart.official@gmail.com', '<a href="mailto:iwakmart.official@gmail.com" style="color:#1565C0">iwakmart.official@gmail.com</a>', $formattedItem);
                                }
                            @endphp
                            <li>{!! $formattedItem !!}</li>
                        @endforeach
                    </ul>
                @endif
            @endif
        @endforeach
    </div>
</div>
<div class="footer"><p>&copy; 2026 IwakMart. Hak Cipta Dilindungi Undang-Undang.</p></div>
</body>
</html>
