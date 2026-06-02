<x-app-layout>
<x-slot name="title">Tableau de bord</x-slot>
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.25rem; margin-bottom: 2rem; }
    .stat-card {
        background: var(--card); border-radius: 16px; padding: 1.5rem;
        border: 1px solid var(--border); position: relative; overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.3); }
    .stat-card::after {
        content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
        background: var(--accent-color, var(--purple));
    }
    .stat-icon { font-size: 1.8rem; margin-bottom: 0.75rem; }
    .stat-label { font-size: 0.72rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.4rem; }
    .stat-value { font-size: 2rem; font-weight: 800; font-family: 'Space Grotesk', sans-serif; }
    .stat-sub { font-size: 0.72rem; color: var(--muted); margin-top: 0.25rem; }

    .section-grid { display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem; margin-bottom: 1.5rem; }
    @media(max-width:1100px){ .section-grid { grid-template-columns: 1fr; } }

    .panel {
        background: var(--card); border-radius: 16px; border: 1px solid var(--border);
        overflow: hidden;
    }
    .panel-header {
        padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .panel-title { font-size: 0.95rem; font-weight: 700; display: flex; align-items: center; gap: 0.6rem; }
    .panel-title-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--purple); box-shadow: 0 0 8px var(--purple); }
    .panel-body { padding: 1.25rem 1.5rem; }

    /* Table */
    .fleet-table { width: 100%; border-collapse: collapse; }
    .fleet-table th {
        font-size: 0.7rem; color: var(--muted); text-transform: uppercase;
        letter-spacing: 0.08em; padding: 0 0 0.75rem; text-align: left; font-weight: 600;
    }
    .fleet-table td { padding: 0.85rem 0; border-top: 1px solid rgba(255,255,255,0.04); font-size: 0.85rem; vertical-align: middle; }
    .fleet-table tr:hover td { background: rgba(157,80,187,0.04); }

    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600;
    }
    .status-disponible  { background: rgba(0,230,118,0.12); color: #00e676; border: 1px solid rgba(0,230,118,0.25); }
    .status-en_mission  { background: rgba(0,212,255,0.12); color: #00d4ff; border: 1px solid rgba(0,212,255,0.25); }
    .status-en_panne    { background: rgba(255,68,68,0.12);  color: #ff4444; border: 1px solid rgba(255,68,68,0.25); }
    .status-maintenance { background: rgba(245,197,24,0.12); color: #f5c518; border: 1px solid rgba(245,197,24,0.25); }

    .hash-badge {
        font-family: monospace; font-size: 0.72rem;
        background: rgba(157,80,187,0.1); color: #c084fc;
        border: 1px solid rgba(157,80,187,0.2); border-radius: 6px;
        padding: 2px 8px;
    }
    .no-hash { color: var(--muted); font-size: 0.75rem; }

    .btn-detail {
        background: rgba(157,80,187,0.15); color: #c084fc;
        border: 1px solid rgba(157,80,187,0.3); border-radius: 8px;
        padding: 4px 12px; font-size: 0.75rem; font-weight: 600;
        text-decoration: none; transition: all 0.2s; cursor: pointer;
    }
    .btn-detail:hover { background: rgba(157,80,187,0.3); color: white; }

    /* Timeline blockchain */
    .timeline { display: flex; flex-direction: column; gap: 1.25rem; }
    .tl-item { display: flex; gap: 1rem; position: relative; }
    .tl-line {
        display: flex; flex-direction: column; align-items: center; flex-shrink: 0;
    }
    .tl-dot {
        width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0;
        box-shadow: 0 0 10px currentColor;
    }
    .tl-connector { flex: 1; width: 2px; background: rgba(255,255,255,0.06); margin-top: 4px; }
    .tl-content { padding-bottom: 0.5rem; }
    .tl-hash { font-family: monospace; font-size: 0.7rem; color: var(--muted); margin-bottom: 3px; }
    .tl-title { font-size: 0.88rem; font-weight: 600; color: var(--text); }
    .tl-meta { font-size: 0.7rem; margin-top: 3px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    .tl-date { font-size: 0.7rem; color: var(--muted); margin-top: 2px; }

    /* Alerts */
    .alerts-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .alert-item {
        display: flex; align-items: center; gap: 0.75rem;
        background: rgba(245,197,24,0.06); border: 1px solid rgba(245,197,24,0.2);
        border-radius: 10px; padding: 0.75rem 1rem;
    }
    .alert-item.critical { background: rgba(255,68,68,0.06); border-color: rgba(255,68,68,0.2); }
    .alert-icon { font-size: 1.2rem; }
    .alert-text { font-size: 0.82rem; }
    .alert-text strong { display: block; color: var(--text); }
    .alert-text span { color: var(--muted); font-size: 0.75rem; }

    /* Donut chart */
    .donut-wrap { display: flex; align-items: center; gap: 1.5rem; }
    .donut-svg { flex-shrink: 0; }
    .donut-legend { display: flex; flex-direction: column; gap: 0.6rem; }
    .legend-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; }
    .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    .add-btn {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: linear-gradient(135deg, var(--purple), var(--purple2));
        color: white; border: none; border-radius: 10px;
        padding: 0.6rem 1.2rem; font-size: 0.85rem; font-weight: 600;
        text-decoration: none; cursor: pointer; transition: all 0.2s;
    }
    .add-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(157,80,187,0.4); }

    .empty-state { text-align: center; padding: 3rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; }
</style>

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-card" style="--accent-color:#9d50bb">
        <div class="stat-icon">🚗</div>
        <div class="stat-label">Total Flotte</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-sub">véhicules enregistrés</div>
    </div>
    <div class="stat-card" style="--accent-color:#00e676">
        <div class="stat-icon">✅</div>
        <div class="stat-label">Disponibles</div>
        <div class="stat-value" style="color:#00e676">{{ $stats['disponible'] }}</div>
        <div class="stat-sub">prêts à partir</div>
    </div>
    <div class="stat-card" style="--accent-color:#00d4ff">
        <div class="stat-icon">🛣️</div>
        <div class="stat-label">En Mission</div>
        <div class="stat-value" style="color:#00d4ff">{{ $stats['en_mission'] }}</div>
        <div class="stat-sub">en déplacement</div>
    </div>
    <div class="stat-card" style="--accent-color:#f5c518">
        <div class="stat-icon">🔧</div>
        <div class="stat-label">Maintenance</div>
        <div class="stat-value" style="color:#f5c518">{{ $stats['maintenance'] }}</div>
        <div class="stat-sub">en atelier</div>
    </div>
    <div class="stat-card" style="--accent-color:#ff4444">
        <div class="stat-icon">🚨</div>
        <div class="stat-label">En Panne</div>
        <div class="stat-value" style="color:#ff4444">{{ $stats['en_panne'] }}</div>
        <div class="stat-sub">hors service</div>
    </div>
    <div class="stat-card" style="--accent-color:#f5c518">
        <div class="stat-icon">⚠️</div>
        <div class="stat-label">Alertes</div>
        <div class="stat-value" style="color:#f5c518">{{ $stats['alerts'] }}</div>
        <div class="stat-sub">expirations proches</div>
    </div>
    <div class="stat-card" style="--accent-color:#c084fc">
        <div class="stat-icon">🔗</div>
        <div class="stat-label">Certifiés Blockchain</div>
        <div class="stat-value" style="color:#c084fc">{{ $stats['blockchain'] }}</div>
        <div class="stat-sub">hash on-chain</div>
    </div>
</div>

{{-- FLOTTE + BLOCKCHAIN --}}
<div class="section-grid">

    {{-- Table flotte --}}
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">
                <span class="panel-title-dot"></span> Flotte en temps réel
            </div>
            @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
            <a href="{{ route('vehicles.create') }}" class="add-btn">+ Ajouter</a>
            @endif
        </div>
        <div class="panel-body" style="padding:0 1.5rem 1.5rem">
            @if($vehicles->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">🚗</div>
                <div>Aucun véhicule enregistré</div>
                @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                <a href="{{ route('vehicles.create') }}" class="add-btn" style="margin-top:1rem;display:inline-flex">+ Ajouter un véhicule</a>
                @endif
            </div>
            @else
            <table class="fleet-table">
                <thead>
                    <tr>
                        <th>Véhicule</th>
                        <th>Plaque</th>
                        <th>Chauffeur</th>
                        <th>Km</th>
                        <th>Statut</th>
                        <th>Hash</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicles as $v)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:var(--text)">{{ $v->brand }} {{ $v->model }}</div>
                            <div style="font-size:0.72rem;color:var(--muted)">{{ $v->year }}</div>
                        </td>
                        <td style="font-family:monospace;font-size:0.82rem;color:#c084fc">{{ $v->plate ?? '—' }}</td>
                        <td style="color:var(--text);font-size:0.82rem">{{ $v->driver_name ?? '<span style="color:var(--muted)">Non assigné</span>' }}</td>
                        <td style="font-family:monospace;font-size:0.82rem">{{ number_format($v->mileage, 0, ',', ' ') }} km</td>
                        <td>
                            <span class="status-badge status-{{ $v->status }}">
                                ● {{ $v->status_label }}
                            </span>
                        </td>
                        <td>
                            @if($v->blockchain_hash)
                            <span class="hash-badge">{{ substr($v->blockchain_hash, 0, 10) }}…</span>
                            @else
                            <span class="no-hash">Non certifié</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('vehicles.show', $v) }}" class="btn-detail">Détails →</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Colonne droite --}}
    <div style="display:flex;flex-direction:column;gap:1.25rem">

        {{-- Donut répartition --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-title-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span> Répartition Flotte</div>
            </div>
            <div class="panel-body">
                @php
                    $total = max($stats['total'], 1);
                    $d = round($stats['disponible']  / $total * 100);
                    $m = round($stats['en_mission']  / $total * 100);
                    $p = round($stats['en_panne']    / $total * 100);
                    $mt= round($stats['maintenance'] / $total * 100);
                    $r = 40; $circ = 2 * M_PI * $r;
                    $segs = [
                        ['pct'=>$d,  'color'=>'#00e676', 'label'=>'Disponible'],
                        ['pct'=>$m,  'color'=>'#00d4ff', 'label'=>'En Mission'],
                        ['pct'=>$p,  'color'=>'#ff4444', 'label'=>'En Panne'],
                        ['pct'=>$mt, 'color'=>'#f5c518', 'label'=>'Maintenance'],
                    ];
                    $offset = 0;
                @endphp
                <div class="donut-wrap">
                    <svg class="donut-svg" width="100" height="100" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="{{ $r }}" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="16"/>
                        @foreach($segs as $seg)
                        @if($seg['pct'] > 0)
                        <circle cx="50" cy="50" r="{{ $r }}" fill="none"
                            stroke="{{ $seg['color'] }}" stroke-width="16"
                            stroke-dasharray="{{ $circ * $seg['pct'] / 100 }} {{ $circ }}"
                            stroke-dashoffset="{{ -$circ * $offset / 100 }}"
                            transform="rotate(-90 50 50)"/>
                        @php $offset += $seg['pct']; @endphp
                        @endif
                        @endforeach
                        <text x="50" y="46" text-anchor="middle" fill="white" font-size="14" font-weight="800" font-family="Space Grotesk">{{ $stats['total'] }}</text>
                        <text x="50" y="58" text-anchor="middle" fill="#6b5f8a" font-size="7">véhicules</text>
                    </svg>
                    <div class="donut-legend">
                        @foreach($segs as $seg)
                        <div class="legend-item">
                            <div class="legend-dot" style="background:{{ $seg['color'] }}"></div>
                            <span style="color:var(--muted)">{{ $seg['label'] }}</span>
                            <span style="margin-left:auto;font-weight:700;color:{{ $seg['color'] }}">{{ $seg['pct'] }}%</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Alertes --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-title-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Alertes Actives</div>
            </div>
            <div class="panel-body">
                @if($alerts->isEmpty())
                <div style="text-align:center;color:var(--muted);padding:1rem;font-size:0.85rem">
                    ✅ Aucune alerte active
                </div>
                @else
                <div class="alerts-list">
                    @foreach($alerts as $v)
                    @if($v->isInsuranceExpiringSoon())
                    <div class="alert-item {{ now()->diffInDays($v->insurance_expiry, false) < 0 ? 'critical' : '' }}">
                        <span class="alert-icon">🛡️</span>
                        <div class="alert-text">
                            <strong>{{ $v->brand }} {{ $v->model }}</strong>
                            <span>Assurance expire le {{ \Carbon\Carbon::parse($v->insurance_expiry)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    @endif
                    @if($v->isTechnicalControlExpiringSoon())
                    <div class="alert-item {{ now()->diffInDays($v->technical_control_expiry, false) < 0 ? 'critical' : '' }}">
                        <span class="alert-icon">🔍</span>
                        <div class="alert-text">
                            <strong>{{ $v->brand }} {{ $v->model }}</strong>
                            <span>Contrôle technique le {{ \Carbon\Carbon::parse($v->technical_control_expiry)->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Timeline Blockchain --}}
<div class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <span class="panel-title-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span>
            Historique Blockchain — Dernières Certifications
        </div>
        <span style="font-size:0.75rem;color:var(--muted)">Données immuables on-chain</span>
    </div>
    <div class="panel-body">
        @php $certified = $vehicles->whereNotNull('blockchain_hash'); @endphp
        @if($certified->isEmpty())
        <div class="empty-state"><div class="empty-icon">🔗</div><div>Aucun véhicule certifié blockchain</div></div>
        @else
        <div class="timeline">
            @foreach($certified as $v)
            <div class="tl-item">
                <div class="tl-line">
                    <div class="tl-dot" style="background:{{ $loop->even ? '#9d50bb' : '#f5c518' }};color:{{ $loop->even ? '#9d50bb' : '#f5c518' }}"></div>
                    @if(!$loop->last)<div class="tl-connector"></div>@endif
                </div>
                <div class="tl-content">
                    <div class="tl-hash">{{ $v->blockchain_hash }}</div>
                    <div class="tl-title">{{ $v->brand }} {{ $v->model }} — {{ $v->plate }}</div>
                    <div class="tl-meta" style="color:{{ $loop->even ? '#9d50bb' : '#f5c518' }}">
                        Enregistrement certifié · {{ $v->mileage ? number_format($v->mileage,0,',',' ').' km' : '' }}
                    </div>
                    <div class="tl-date">{{ $v->created_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

</x-app-layout>
