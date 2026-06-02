<x-app-layout>
<x-slot name="title">Registre de Maintenance</x-slot>
<style>
    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; }
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; }
    .page-heading span { background:linear-gradient(135deg,#f5c518,#ff4d8d); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .add-btn { display:inline-flex; align-items:center; gap:0.5rem; background:linear-gradient(135deg,#9d50bb,#6e30a0); color:white; border:none; border-radius:12px; padding:0.7rem 1.4rem; font-size:0.88rem; font-weight:600; text-decoration:none; cursor:pointer; transition:all 0.2s; }
    .add-btn:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(157,80,187,0.4); }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .table { width:100%; border-collapse:collapse; }
    .table th { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; padding:0 1.5rem 0.75rem; text-align:left; font-weight:600; }
    .table td { padding:0.9rem 1.5rem; border-top:1px solid rgba(255,255,255,0.04); font-size:0.85rem; vertical-align:middle; }
    .table tr:hover td { background:rgba(157,80,187,0.04); }
    .type-badge { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; background:rgba(157,80,187,0.12); color:#c084fc; border:1px solid rgba(157,80,187,0.25); }
    .hash-chip { font-family:monospace; font-size:0.7rem; background:rgba(245,197,24,0.1); color:#f5c518; border:1px solid rgba(245,197,24,0.2); border-radius:6px; padding:2px 8px; }
    .btn-sm { padding:4px 12px; border-radius:8px; font-size:0.75rem; font-weight:600; text-decoration:none; cursor:pointer; border:none; transition:all 0.2s; }
    .btn-view { background:rgba(157,80,187,0.15); color:#c084fc; border:1px solid rgba(157,80,187,0.25); }
    .btn-del  { background:rgba(255,68,68,0.1); color:#ff4444; border:1px solid rgba(255,68,68,0.2); }
    .btn-del:hover { background:rgba(255,68,68,0.25); }
    .empty-state { text-align:center; padding:3rem; color:var(--muted); }
    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem; }
    .stat-mini { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:1rem 1.25rem; }
    .stat-mini-label { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .stat-mini-value { font-size:1.4rem; font-weight:800; margin-top:4px; }
</style>

<div class="page-header">
    <div>
        <div class="page-heading">Registre de <span>Maintenance</span></div>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px">{{ $maintenances->count() }} intervention(s) enregistrée(s)</div>
    </div>
    @if(in_array(auth()->user()->role, ['super_admin','gestionnaire','garagiste']))
    <a href="{{ route('maintenances.create') }}" class="add-btn">＋ Nouvelle Intervention</a>
    @endif
</div>

<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-label">Total interventions</div>
        <div class="stat-mini-value" style="color:#c084fc">{{ $maintenances->count() }}</div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-label">Coût total</div>
        <div class="stat-mini-value" style="color:#f5c518">{{ number_format($maintenances->sum('cost'),2,',',' ') }} €</div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-label">Certifiées blockchain</div>
        <div class="stat-mini-value" style="color:#00e676">{{ $maintenances->whereNotNull('blockchain_hash')->count() }}</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Historique des interventions</div>
    </div>
    @if($maintenances->isEmpty())
    <div class="empty-state"><div style="font-size:3rem">🔧</div><div style="margin-top:0.5rem">Aucune intervention enregistrée</div></div>
    @else
    <table class="table">
        <thead><tr>
            <th>Date</th><th>Véhicule</th><th>Type</th><th>Garagiste</th><th>Km</th><th>Coût</th><th>Hash</th><th></th>
        </tr></thead>
        <tbody>
        @foreach($maintenances as $m)
        <tr>
            <td style="font-family:monospace;color:var(--muted)">{{ $m->service_date->format('d/m/Y') }}</td>
            <td>
                <div style="font-weight:600">{{ $m->vehicle->brand }} {{ $m->vehicle->model }}</div>
                <div style="font-size:0.72rem;color:var(--muted)">{{ $m->vehicle->plate }}</div>
            </td>
            <td><span class="type-badge">{{ $m->type_label }}</span></td>
            <td style="color:var(--text)">{{ $m->mechanic_name }}</td>
            <td style="font-family:monospace">{{ number_format($m->mileage_at_service,0,',',' ') }} km</td>
            <td style="color:#f5c518;font-weight:600">{{ number_format($m->cost,2,',',' ') }} €</td>
            <td>
                @if($m->blockchain_hash)
                <span class="hash-chip">{{ substr($m->blockchain_hash,0,10) }}…</span>
                @else <span style="color:var(--muted);font-size:0.75rem">—</span> @endif
            </td>
            <td style="display:flex;gap:0.4rem">
                <a href="{{ route('maintenances.show', $m) }}" class="btn-sm btn-view">👁</a>
                @if(in_array(auth()->user()->role, ['super_admin','gestionnaire','garagiste']))
                <form method="POST" action="{{ route('maintenances.destroy', $m) }}" onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-sm btn-del">🗑</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</div>
</x-app-layout>
