<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dianora Panel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/dianora_favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #111111;
            color: #e5e7eb;
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0;
        }
        .ust-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #262626;
        }
        .ust-bar img { height: 32px; filter: brightness(0) invert(1); }
        .kullanici { display: flex; align-items: center; gap: .75rem; color: #a3a3a3; font-size: .9rem; }
        .btn-cikis {
            background: transparent;
            border: 1px solid #333;
            color: #d4d4d4;
            border-radius: 10px;
            padding: .4rem .85rem;
            font-size: .85rem;
        }
        .btn-cikis:hover { border-color: #555; color: #fff; }
        .icerik { max-width: 960px; margin: 0 auto; padding: 2.5rem 1.5rem; }
        .icerik h1 { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: .25rem; }
        .icerik .alt { color: #8a8a8a; margin-bottom: 2rem; }
        .kartlar { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1rem; }
        .kart {
            display: flex;
            flex-direction: column;
            gap: .75rem;
            padding: 1.5rem;
            background: #1e1e1e;
            border: 1px solid #333;
            border-radius: 18px;
            color: inherit;
            text-decoration: none;
            transition: transform .2s, border-color .2s;
        }
        a.kart:hover { transform: translateY(-3px); border-color: #555; color: inherit; }
        .kart .ikon {
            width: 46px; height: 46px;
            display: grid; place-items: center;
            border-radius: 12px;
            background: #2d2d2d;
            color: #fff;
            font-size: 1.15rem;
        }
        .kart .ad { font-weight: 600; color: #fff; font-size: 1.05rem; }
        .kart .aciklama { color: #8a8a8a; font-size: .875rem; line-height: 1.4; }
        .kart.pasif { opacity: .45; cursor: default; }
        .etiket { align-self: flex-start; font-size: .7rem; padding: .15rem .5rem; border-radius: 999px; background: #2d2d2d; color: #a3a3a3; }
    </style>
</head>
<body>
    <header class="ust-bar">
        <img src="{{ asset('images/logo.png') }}" alt="Dianora">
        <div class="kullanici">
            <span><i class="fa-regular fa-user me-1"></i>{{ session('hesap_adi', 'Kullanıcı') }}</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-cikis"><i class="fa-solid fa-arrow-right-from-bracket me-1"></i>Çıkış</button>
            </form>
        </div>
    </header>

    <main class="icerik">
        <h1>Hoş geldin</h1>
        <p class="alt">Açmak istediğin uygulamayı seç. Tek giriş tüm uygulamalarda geçerli.</p>

        <div class="kartlar">
            @foreach ($uygulamalar as $u)
                @if (!empty($u['yakinda']))
                    <div class="kart pasif">
                        <div class="ikon"><i class="{{ $u['ikon'] }}"></i></div>
                        <div class="ad">{{ $u['ad'] }}</div>
                        <div class="aciklama">{{ $u['aciklama'] }}</div>
                        <span class="etiket">Yakında</span>
                    </div>
                @else
                    <a class="kart" href="{{ $u['url'] }}">
                        <div class="ikon"><i class="{{ $u['ikon'] }}"></i></div>
                        <div class="ad">{{ $u['ad'] }}</div>
                        <div class="aciklama">{{ $u['aciklama'] }}</div>
                    </a>
                @endif
                        @endforeach

            <a class="kart" href="https://siparis.dianorapanel.com/gift-card">
                <div class="ikon"><i class="fa-solid fa-gift"></i></div>
                <div class="ad">Hediye Kartı</div>
                <div class="aciklama">105×105 mm hediye kartı notu hazırla ve yazdır</div>
            </a>
        </div>
    </main>
</body>
</html>
