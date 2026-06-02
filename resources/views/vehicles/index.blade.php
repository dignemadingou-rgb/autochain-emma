<x-app-layout>
<x-slot name="title">Ma Flotte Automobile</x-slot>
<style>
    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; }
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; }
    .page-heading span { background:linear-gradient(135deg,#9d50bb,#00d4ff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .add-btn {
        display:inline-flex; align-items:center; gap:0.5rem;
        background:linear-gradient(135deg,#9d50bb,#6e30a0); color:white;
        border:none; border-radius:12px; padding:0.7rem 1.4rem;
        font-size:0.88rem; font-weight:600; text-decoration:none; cursor:pointer;
        transition:all 0.2s;
    }
    .add-btn:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(157,80,187,0.4); }

    .filters { display:flex; gap:0.75rem; margin-bottom:1.5rem; flex-wrap:wrap; }
    .filter-btn {
        padding:0.45rem 1rem; border-radius:20px; font-size:0.8rem; font-weight:600;
        border:1px solid var(--border); background:transparent; color:var(--muted);
        cursor:pointer; transition:all 0.2s; text-decoration:none;
    }
    .filter-btn:hover, .filter-btn.active { border-color:var(--purple); color:#c084fc; background:rgba(157,80,187,0.1); }
    .filter-btn.f-green.active  { border-color:#00e676; color:#00e676; background:rgba(0,230,118,0.1); }
    .filter-btn.f-cyan.active   { border-color:#00d4ff; color:#00d4ff; background:rgba(0,212,255,0.1); }
    .filter-btn.f-red.active    { border-color:#ff4444; color:#ff4444; background:rgba(255,68,68,0.1); }
    .filter-btn.f-yellow.active { border-color:#f5c518; color:#f5c518; background:rgba(245,197,24,0.1); }

    .vehicles-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:1.25rem; }
    .vehicle-card {
        background:var(--card); border:1px solid var(--border); border-radius:16px;
        overflow:hidden; transition:all 0.25s; position:relative;
    }
    .vehicle-card:hover { transform:translateY(-4px); box-shadow:0 16px 40px rgba(0,0,0,0.4); border-color:rgba(157,80,187,0.4); }
    .card-top {
        padding:1.25rem 1.25rem 1rem;
        background:linear-gradient(135deg,rgba(157,80,187,0.08),rgba(110,48,160,0.04));
        border-bottom:1px solid var(--border);
        display:flex; align-items:flex-start; justify-content:space-between;
    }
    .car-icon {
        width:52px; height:52px; border-radius:12px;
        background:linear-gradient(135deg,rgba(157,80,187,0.2),rgba(110,48,160,0.1));
        display:flex; align-items:center; justify-content:center; font-size:1.6rem;
        border:1px solid rgba(157,80,187,0.2);
    }
    .car-name { font-size:1rem; font-weight:700; color:var(--text); }
    .car-year { font-size:0.75rem; color:var(--muted); margin-top:2px; }
    .car-plate {
        font-family:monospace; font-size:0.8rem; font-weight:700;
        background:rgba(192,132,252,0.1); color:#c084fc;
        border:1px solid rgba(192,132,252,0.2); border-radius:6px;
        padding:3px 10px;
    }
    .card-body { padding:1rem 1.25rem; }
    .card-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem; }
    .card-row-label { font-size:0.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .card-row-value { font-size:0.82rem; font-weight:600; color:var(--text); }
    .status-badge {
        display:inline-flex; align-items:center; gap:5px;
        padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:600;
    }
    .status-disponible  { background:rgba(0,230,118,0.12); color:#00e676; border:1px solid rgba(0,230,118,0.25); }
    .status-en_mission  { background:rgba(0,212,255,0.12); color:#00d4ff; border:1px solid rgba(0,212,255,0.25); }
    .status-en_panne    { background:rgba(255,68,68,0.12);  color:#ff4444; border:1px solid rgba(255,68,68,0.25); }
    .status-maintenance { background:rgba(245,197,24,0.12); color:#f5c518; border:1px solid rgba(245,197,24,0.25); }
    .hash-chip {
        font-family:monospace; font-size:0.7rem;
        background:rgba(157,80,187,0.1); color:#c084fc;
        border:1px solid rgba(157,80,187,0.2); border-radius:6px; padding:2px 8px;
    }
    .alert-chip {
        font-size:0.68rem; background:rgba(245,197,24,0.1); color:#f5c518;
        border:1px solid rgba(245,197,24,0.2); border-radius:6px; padding:2px 8px;
    }
    .card-footer {
        padding:0.85rem 1.25rem; border-top:1px solid var(--border);
        display:flex; gap:0.5rem;
    }
    .btn-sm {
        flex:1; padding:0.5rem; border-radius:8px; font-size:0.78rem; font-weight:600;
        text-align:center; text-decoration:none; cursor:pointer; border:none;
        transition:all 0.2s;
    }
    .btn-view { background:rgba(157,80,187,0.15); color:#c084fc; border:1px solid rgba(157,80,187,0.25); }
    .btn-view:hover { background:rgba(157,80,187,0.3); color:white; }
    .btn-edit { background:rgba(0,212,255,0.1); color:#00d4ff; border:1px solid rgba(0,212,255,0.2); }
    .btn-edit:hover { background:rgba(0,212,255,0.25); color:white; }
    .btn-del  { background:rgba(255,68,68,0.1); color:#ff4444; border:1px solid rgba(255,68,68,0.2); }
    .btn-del:hover { background:rgba(255,68,68,0.25); color:white; }

    .empty-state { text-align:center; padding:4rem; color:var(--muted); }
    .empty-icon { font-size:4rem; margin-bottom:1rem; }
    .count-badge {
        background:rgba(157,80,187,0.15); color:#c084fc;
        border:1px solid rgba(157,80,187,0.25); border-radius:20px;
        padding:3px 12px; font-size:0.78rem; font-weight:700;
    }
</style>

<div class="page-header">
    <div>
        <div class="page-heading">Ma <span>Flotte Automobile</span></div>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px">{{ $vehicles->count() }} véhicule(s) enregistré(s)</div>
    </div>
    @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
    <a href="{{ route('vehicles.create') }}" class="add-btn">＋ Nouveau Véhicule</a>
    @endif
</div>

<div class="filters">
    <a href="{{ route('vehicles.index') }}" class="filter-btn active">🚗 Tous ({{ $vehicles->count() }})</a>
    <a href="#" class="filter-btn f-green" onclick="filterCards('disponible',this)">✅ Disponibles ({{ $vehicles->where('status','disponible')->count() }})</a>
    <a href="#" class="filter-btn f-cyan"  onclick="filterCards('en_mission',this)">🛣️ En Mission ({{ $vehicles->where('status','en_mission')->count() }})</a>
    <a href="#" class="filter-btn f-yellow" onclick="filterCards('maintenance',this)">🔧 Maintenance ({{ $vehicles->where('status','maintenance')->count() }})</a>
    <a href="#" class="filter-btn f-red"   onclick="filterCards('en_panne',this)">🚨 En Panne ({{ $vehicles->where('status','en_panne')->count() }})</a>
</div>

@if($vehicles->isEmpty())
<div class="empty-state">
    <div class="empty-icon">🚗</div>
    <div style="font-size:1.1rem;font-weight:600;color:var(--text);margin-bottom:0.5rem">Aucun véhicule dans la flotte</div>
    <div style="margin-bottom:1.5rem">Commencez par ajouter votre premier véhicule</div>
    <a href="{{ route('vehicles.create') }}" class="add-btn">＋ Ajouter un véhicule</a>
</div>
@else
<div class="vehicles-grid" id="vehiclesGrid">
    @foreach($vehicles as $v)
    <div class="vehicle-card" data-status="{{ $v->status }}">
        <div class="card-top">
            <div style="display:flex;align-items:center;gap:0.85rem">
                <div class="car-icon">🚗</div>
                <div>
                    <div class="car-name">{{ $v->brand }} {{ $v->model }}</div>
                    <div class="car-year">{{ $v->year }} · VIN: {{ substr($v->vin, -8) }}</div>
                </div>
            </div>
            <div class="car-plate">{{ $v->plate ?? 'N/A' }}</div>
        </div>
        <div class="card-body">
            <div class="card-row">
                <span class="card-row-label">Statut</span>
                <span class="status-badge status-{{ $v->status }}">● {{ $v->status_label }}</span>
            </div>
            <div class="card-row">
                <span class="card-row-label">Chauffeur</span>
                <span class="card-row-value">{{ $v->driver_name ?? '—' }}</span>
            </div>
            <div class="card-row">
                <span class="card-row-label">Kilométrage</span>
                <span class="card-row-value" style="font-family:monospace">{{ number_format($v->mileage,0,',',' ') }} km</span>
            </div>
            <div class="card-row">
                <span class="card-row-label">Consommation</span>
                <span class="card-row-value">{{ $v->fuel_consumption ? $v->fuel_consumption.' L/100' : '—' }}</span>
            </div>
            <div class="card-row">
                <span class="card-row-label">Blockchain</span>
                @if($v->blockchain_hash)
                <span class="hash-chip">{{ substr($v->blockchain_hash,0,12) }}…</span>
                @else
                <span style="color:var(--muted);font-size:0.75rem">Non certifié</span>
                @endif
            </div>
            @if($v->isInsuranceExpiringSoon() || $v->isTechnicalControlExpiringSoon())
            <div style="margin-top:0.5rem">
                @if($v->isInsuranceExpiringSoon())
                <span class="alert-chip">⚠️ Assurance expire bientôt</span>
                @endif
                @if($v->isTechnicalControlExpiringSoon())
                <span class="alert-chip">⚠️ CT expire bientôt</span>
                @endif
            </div>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('vehicles.show', $v) }}" class="btn-sm btn-view">👁 Détails</a>
            @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
            <a href="{{ route('vehicles.edit', $v) }}" class="btn-sm btn-edit">✏️ Modifier</a>
            <form method="POST" action="{{ route('vehicles.destroy', $v) }}" onsubmit="return confirm('Supprimer ce véhicule ?')" style="flex:1">
                @csrf @method('DELETE')
                <button type="submit" class="btn-sm btn-del" style="width:100%">🗑 Suppr.</button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

<script>
function filterCards(status, btn) {
    event.preventDefault();
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.vehicle-card').forEach(card => {
        card.style.display = (status === 'all' || card.dataset.status === status) ? '' : 'none';
    });
}
</script>
</x-app-layout>
