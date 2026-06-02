<x-app-layout>
<x-slot name="title">Alertes & Notifications</x-slot>
<style>
    .page-heading{font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:700;margin-bottom:0.25rem}
    .page-heading span{background:linear-gradient(135deg,#ff4444,#f5c518);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1rem;margin-bottom:1.75rem}
    .stat-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:1.1rem;display:flex;align-items:center;gap:0.85rem}
    .stat-icon-wrap{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
    .stat-value{font-size:1.5rem;font-weight:800;font-family:'Space Grotesk',sans-serif}
    .stat-label{font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em}
    .filter-bar{display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:1.25rem}
    .filter-btn{padding:5px 14px;border-radius:20px;font-size:0.78rem;font-weight:600;cursor:pointer;border:1px solid var(--border);background:transparent;color:var(--muted);transition:all 0.2s;font-family:'Inter',sans-serif}
    .filter-btn.active,.filter-btn:hover{border-color:currentColor}
    .alerts-list{display:flex;flex-direction:column;gap:0.85rem}
    .alert-card{background:var(--card);border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1.25rem;flex-wrap:wrap;border-left:4px solid;transition:all 0.2s}
    .alert-card:hover{transform:translateX(3px)}
    .alert-card.critical{border-color:#ff4444;background:rgba(255,68,68,0.05)}
    .alert-card.warning{border-color:#f5c518;background:rgba(245,197,24,0.04)}
    .alert-icon{font-size:1.8rem;flex-shrink:0}
    .alert-body{flex:1;min-width:200px}
    .alert-title{font-size:0.95rem;font-weight:700;color:var(--text)}
    .alert-vehicle{font-size:0.8rem;color:var(--muted);margin-top:3px}
    .alert-msg{font-size:0.82rem;margin-top:5px}
    .alert-msg.critical{color:#ff4444}
    .alert-msg.warning{color:#f5c518}
    .alert-date{font-size:0.75rem;color:var(--muted);font-family:monospace;margin-top:3px}
    .level-badge{padding:3px 12px;border-radius:20px;font-size:0.72rem;font-weight:700;text-transform:uppercase;flex-shrink:0}
    .level-critical{background:rgba(255,68,68,0.15);color:#ff4444;border:1px solid rgba(255,68,68,0.3)}
    .level-warning{background:rgba(245,197,24,0.12);color:#f5c518;border:1px solid rgba(245,197,24,0.25)}
    .btn-detail{padding:6px 14px;border-radius:8px;font-size:0.78rem;font-weight:600;text-decoration:none;background:rgba(157,80,187,0.12);color:#c084fc;border:1px solid rgba(157,80,187,0.25);transition:all 0.2s;flex-shrink:0}
    .btn-detail:hover{background:rgba(157,80,187,0.25)}
    .empty-state{text-align:center;padding:4rem;color:var(--muted)}
    .panel{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden}
    .panel-header{padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .panel-title{font-size:0.92rem;font-weight:700;display:flex;align-items:center;gap:0.6rem}
    .panel-dot{width:8px;height:8px;border-radius:50%}
    .panel-body{padding:1.5rem}
</style>

<div class="page-heading">Alertes & <span>Notifications</span></div>
<div style="color:var(--muted);font-size:0.85rem;margin-bottom:1.75rem">Surveillance automatique des échéances, expirations et kilométrage</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(255,68,68,0.12)">🚨</div>
        <div><div class="stat-value" style="color:#ff4444">{{ $stats['critical'] }}</div><div class="stat-label">Critiques</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(245,197,24,0.12)">⚠️</div>
        <div><div class="stat-value" style="color:#f5c518">{{ $stats['warning'] }}</div><div class="stat-label">Avertissements</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(0,212,255,0.12)">🛡️</div>
        <div><div class="stat-value" style="color:#00d4ff">{{ $stats['assurance'] }}</div><div class="stat-label">Assurances</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(0,230,118,0.12)">🔍</div>
        <div><div class="stat-value" style="color:#00e676">{{ $stats['controle'] }}</div><div class="stat-label">Contrôles tech.</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(157,80,187,0.12)">🔧</div>
        <div><div class="stat-value" style="color:#c084fc">{{ $stats['maintenance'] }}</div><div class="stat-label">Maintenances</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap" style="background:rgba(255,152,0,0.12)">🛢️</div>
        <div><div class="stat-value" style="color:#ff9800">{{ $stats['vidange'] }}</div><div class="stat-label">Vidanges km</div></div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <span class="panel-dot" style="background:#ff4444;box-shadow:0 0 8px #ff4444"></span>
            Alertes actives — triées par urgence
        </div>
        <span style="font-size:0.75rem;color:var(--muted)">{{ $stats['total'] }} alerte(s)</span>
    </div>
    <div class="panel-body">
        @if(empty($alerts))
        <div class="empty-state">
            <div style="font-size:3.5rem;margin-bottom:1rem">✅</div>
            <div style="font-size:1.1rem;font-weight:600;color:var(--text);margin-bottom:0.5rem">Aucune alerte active</div>
            <div style="font-size:0.85rem">Tous les véhicules, documents et échéances sont à jour</div>
        </div>
        @else
        <div class="filter-bar">
            <button class="filter-btn active" style="color:#e8e0f5" onclick="filterAlerts('all',this)">Tout ({{ $stats['total'] }})</button>
            <button class="filter-btn" style="color:#ff4444" onclick="filterAlerts('critical',this)">🚨 Critiques ({{ $stats['critical'] }})</button>
            <button class="filter-btn" style="color:#00d4ff" onclick="filterAlerts('assurance',this)">🛡️ Assurances</button>
            <button class="filter-btn" style="color:#00e676" onclick="filterAlerts('controle',this)">🔍 Contrôle tech.</button>
            <button class="filter-btn" style="color:#c084fc" onclick="filterAlerts('maintenance',this)">🔧 Maintenance</button>
            <button class="filter-btn" style="color:#ff9800" onclick="filterAlerts('vidange_km',this)">🛢️ Vidange km</button>
        </div>
        <div class="alerts-list" id="alerts-list">
            @foreach($alerts as $alert)
            <div class="alert-card {{ $alert['level'] }}" data-type="{{ $alert['type'] }}" data-level="{{ $alert['level'] }}">
                <div class="alert-icon">{{ $alert['icon'] }}</div>
                <div class="alert-body">
                    <div class="alert-title">{{ $alert['vehicle']->brand }} {{ $alert['vehicle']->model }}</div>
                    <div class="alert-vehicle">{{ $alert['vehicle']->plate }} · {{ $alert['vehicle']->driver_name ?? 'Non assigné' }}</div>
                    <div class="alert-msg {{ $alert['level'] }}">{{ $alert['message'] }}</div>
                    @if($alert['date'])
                    <div class="alert-date">Échéance : {{ \Carbon\Carbon::parse($alert['date'])->format('d/m/Y') }}</div>
                    @endif
                    @if(isset($alert['km']))
                    <div class="alert-date">Km parcourus depuis dernière vidange : {{ number_format($alert['km'], 0, ',', ' ') }} km / 15 000 km</div>
                    @endif
                </div>
                <span class="level-badge level-{{ $alert['level'] }}">{{ $alert['level'] === 'critical' ? 'Critique' : 'Attention' }}</span>
                <a href="{{ route('vehicles.show', $alert['vehicle']) }}" class="btn-detail">Voir →</a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<script>
function filterAlerts(filter, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#alerts-list .alert-card').forEach(card => {
        const show = filter === 'all'
            || card.dataset.type  === filter
            || card.dataset.level === filter;
        card.style.display = show ? 'flex' : 'none';
    });
}
</script>
</x-app-layout>
