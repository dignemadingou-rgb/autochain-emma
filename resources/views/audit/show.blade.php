<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique — {{ $vehicle->brand }} {{ $vehicle->model }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#080612;--surface:#110d22;--card:#1a1230;--border:rgba(157,80,187,0.2);--text:#e8e0f5;--muted:#6b5f8a}
        body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh}
        .topbar{background:rgba(17,13,34,0.95);border-bottom:1px solid var(--border);padding:1rem 2rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;backdrop-filter:blur(20px)}
        .logo{font-family:'Space Grotesk',sans-serif;font-size:1.1rem;font-weight:700;background:linear-gradient(135deg,#9d50bb,#00d4ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .public-badge{display:inline-flex;align-items:center;gap:5px;background:rgba(0,230,118,0.1);border:1px solid rgba(0,230,118,0.2);border-radius:20px;padding:4px 12px;font-size:0.72rem;color:#00e676;font-weight:600}
        .content{max-width:900px;margin:0 auto;padding:2rem}
        .hero{background:linear-gradient(135deg,rgba(157,80,187,0.12),rgba(0,212,255,0.05));border:1px solid rgba(157,80,187,0.25);border-radius:16px;padding:2rem;margin-bottom:1.75rem;display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap}
        .hero-icon{font-size:3.5rem}
        .hero-title{font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:700}
        .hero-sub{color:var(--muted);font-size:0.88rem;margin-top:4px}
        .hero-plate{margin-left:auto;font-family:monospace;font-size:1.1rem;font-weight:700;background:rgba(192,132,252,0.1);color:#c084fc;border:2px solid rgba(192,132,252,0.3);border-radius:8px;padding:6px 16px}
        .panel{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:1.25rem}
        .panel-header{padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
        .panel-title{font-size:0.92rem;font-weight:700;display:flex;align-items:center;gap:0.6rem}
        .panel-dot{width:8px;height:8px;border-radius:50%}
        .panel-body{padding:1.25rem 1.5rem}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0.85rem}
        @media(max-width:600px){.info-grid{grid-template-columns:1fr}}
        .info-item{background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:10px;padding:0.75rem 1rem}
        .info-label{font-size:0.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.3rem}
        .info-value{font-size:0.88rem;font-weight:600}
        .timeline{display:flex;flex-direction:column}
        .tl-item{display:flex;gap:1rem}
        .tl-left{display:flex;flex-direction:column;align-items:center;width:20px;flex-shrink:0}
        .tl-dot{width:14px;height:14px;border-radius:50%;flex-shrink:0;border:2px solid}
        .tl-line{flex:1;width:2px;background:rgba(255,255,255,0.05);min-height:20px}
        .tl-right{padding:0 0 1.5rem 0;flex:1}
        .tl-event{font-size:0.88rem;font-weight:600}
        .tl-detail{font-size:0.78rem;color:var(--muted);margin-top:3px}
        .tl-hash{font-family:monospace;font-size:0.7rem;color:var(--muted);margin-top:4px;word-break:break-all;background:rgba(245,197,24,0.05);border:1px solid rgba(245,197,24,0.1);border-radius:6px;padding:4px 8px}
        .badge-cert{display:inline-flex;align-items:center;gap:4px;background:rgba(0,230,118,0.1);border:1px solid rgba(0,230,118,0.2);border-radius:20px;padding:2px 8px;font-size:0.68rem;color:#00e676;font-weight:700;margin-top:4px}
        .badge-uncert{display:inline-flex;align-items:center;gap:4px;background:rgba(107,95,138,0.1);border:1px solid rgba(107,95,138,0.2);border-radius:20px;padding:2px 8px;font-size:0.68rem;color:var(--muted);font-weight:700;margin-top:4px}
        .tl-date{font-size:0.72rem;color:var(--muted);margin-top:3px}
        .empty{text-align:center;padding:2.5rem;color:var(--muted);font-size:0.88rem}
        .blockchain-verified{background:linear-gradient(135deg,rgba(0,230,118,0.08),rgba(157,80,187,0.05));border:1px solid rgba(0,230,118,0.2);border-radius:12px;padding:1rem 1.25rem;display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem}
        .status-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600}
        .status-disponible{background:rgba(0,230,118,0.12);color:#00e676;border:1px solid rgba(0,230,118,0.25)}
        .status-en_mission{background:rgba(0,212,255,0.12);color:#00d4ff;border:1px solid rgba(0,212,255,0.25)}
        .status-en_panne{background:rgba(255,68,68,0.12);color:#ff4444;border:1px solid rgba(255,68,68,0.25)}
        .status-maintenance{background:rgba(245,197,24,0.12);color:#f5c518;border:1px solid rgba(245,197,24,0.25)}
        .back-link{color:var(--muted);text-decoration:none;font-size:0.82rem;display:inline-flex;align-items:center;gap:0.4rem;margin-bottom:1.5rem;transition:color 0.2s}
        .back-link:hover{color:var(--text)}
    </style>
</head>
<body>
<div class="topbar">
    <div class="logo">⛓ AutoChain Emma+</div>
    <div class="public-badge">🔍 Mode Audit — Lecture seule</div>
</div>

<div class="content">
    <a href="{{ route('audit.search') }}" class="back-link">← Nouvelle recherche</a>

    <div class="hero">
        <div class="hero-icon">🚗</div>
        <div>
            <div class="hero-title">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
            <div class="hero-sub">{{ $vehicle->year }} · VIN: {{ $vehicle->vin }}</div>
            <div style="margin-top:0.75rem">
                <span class="status-badge status-{{ $vehicle->status }}">● {{ match($vehicle->status) { 'disponible'=>'Disponible','en_mission'=>'En Mission','en_panne'=>'En Panne','maintenance'=>'Maintenance',default=>$vehicle->status } }}</span>
            </div>
        </div>
        <div class="hero-plate">{{ $vehicle->plate ?? 'N/A' }}</div>
    </div>

    {{-- Certification blockchain du véhicule --}}
    @if($vehicle->blockchain_hash)
    <div class="blockchain-verified">
        <div style="font-size:2rem">✅</div>
        <div>
            <div style="font-weight:700;font-size:0.92rem;color:#00e676">Véhicule certifié sur la Blockchain</div>
            <div style="font-family:monospace;font-size:0.75rem;color:var(--muted);margin-top:3px">Hash : {{ $vehicle->blockchain_hash }}</div>
        </div>
    </div>
    @endif

    {{-- Infos générales --}}
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><span class="panel-dot" style="background:#9d50bb;box-shadow:0 0 8px #9d50bb"></span> Informations générales</div>
        </div>
        <div class="panel-body">
            <div class="info-grid">
                <div class="info-item"><div class="info-label">Kilométrage actuel</div><div class="info-value" style="font-family:monospace;color:#00d4ff">{{ number_format($vehicle->mileage,0,',',' ') }} km</div></div>
                <div class="info-item"><div class="info-label">Année</div><div class="info-value">{{ $vehicle->year }}</div></div>
                <div class="info-item"><div class="info-label">Maintenances certifiées</div><div class="info-value" style="color:#f5c518">{{ $vehicle->maintenances->whereNotNull('blockchain_hash')->count() }} / {{ $vehicle->maintenances->count() }}</div></div>
                <div class="info-item"><div class="info-label">Relevés km certifiés</div><div class="info-value" style="color:#00d4ff">{{ $vehicle->mileageLogs->whereNotNull('blockchain_hash')->count() }} / {{ $vehicle->mileageLogs->count() }}</div></div>
            </div>
        </div>
    </div>

    {{-- Timeline certifiée --}}
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Historique certifié</div>
            <span style="font-size:0.75rem;color:var(--muted)">{{ $timeline->count() }} événement(s)</span>
        </div>
        <div class="panel-body">
            @if($timeline->isEmpty())
            <div class="empty">
                <div style="font-size:2.5rem;margin-bottom:0.75rem">📋</div>
                Aucun historique certifié disponible pour ce véhicule.
            </div>
            @else
            <div class="timeline">
                @foreach($timeline as $event)
                @php
                    $color = match($event['type']) {
                        'maintenance' => '#f5c518',
                        'mileage'     => '#00d4ff',
                        default       => '#9d50bb',
                    };
                    $icon = match($event['type']) {
                        'maintenance' => '🔧',
                        'mileage'     => '📍',
                        default       => '📋',
                    };
                @endphp
                <div class="tl-item">
                    <div class="tl-left">
                        <div class="tl-dot" style="background:{{ $color }};border-color:{{ $color }};box-shadow:0 0 6px {{ $color }}40"></div>
                        @if(!$loop->last)<div class="tl-line"></div>@endif
                    </div>
                    <div class="tl-right">
                        <div class="tl-event">{{ $icon }} {{ $event['label'] }}</div>
                        <div class="tl-detail">{{ $event['detail'] }}</div>
                        @if($event['km']) <div class="tl-detail" style="color:{{ $color }}">{{ number_format($event['km'],0,',',' ') }} km</div> @endif
                        @if($event['hash'])
                        <div class="tl-hash">⛓ {{ $event['hash'] }}</div>
                        @endif
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-top:4px;flex-wrap:wrap">
                            @if($event['certified'])
                            <span class="badge-cert">✅ Certifié on-chain</span>
                            @else
                            <span class="badge-uncert">○ Non certifié</span>
                            @endif
                            <span class="tl-date">{{ \Carbon\Carbon::parse($event['date'])->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div style="text-align:center;color:var(--muted);font-size:0.78rem;margin-top:1rem;padding-bottom:2rem">
        AutoChain Emma+ · Données certifiées immuables · Accès public en lecture seule
    </div>
</div>
</body>
</html>
