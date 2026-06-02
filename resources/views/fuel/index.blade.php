<x-app-layout>
<x-slot name="title">Suivi Carburant</x-slot>
<style>
    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; }
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; }
    .page-heading span { background:linear-gradient(135deg,#00d4ff,#00e676); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .main-grid { display:grid; grid-template-columns:1fr 360px; gap:1.5rem; }
    @media(max-width:1000px){ .main-grid { grid-template-columns:1fr; } }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; margin-bottom:1.25rem; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .panel-body { padding:1.25rem 1.5rem; }
    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem; }
    .stat-mini { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:1rem 1.25rem; }
    .stat-mini-label { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .stat-mini-value { font-size:1.4rem; font-weight:800; margin-top:4px; }
    .form-group { display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1rem; }
    .form-label { font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .form-input, .form-select { background:rgba(255,255,255,0.03); border:1px solid var(--border); border-radius:10px; padding:0.75rem 1rem; color:var(--text); font-size:0.9rem; font-family:'Inter',sans-serif; outline:none; transition:all 0.25s; width:100%; }
    .form-input:focus, .form-select:focus { border-color:#00d4ff; background:rgba(0,212,255,0.05); box-shadow:0 0 0 3px rgba(0,212,255,0.1); }
    .form-input::placeholder { color:var(--muted); }
    .form-select option { background:#1a1230; }
    .btn-submit { width:100%; background:linear-gradient(135deg,#00d4ff,#0099bb); color:white; border:none; border-radius:10px; padding:0.8rem; font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,212,255,0.3); }
    .table { width:100%; border-collapse:collapse; }
    .table th { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; padding:0 1.5rem 0.75rem; text-align:left; font-weight:600; }
    .table td { padding:0.85rem 1.5rem; border-top:1px solid rgba(255,255,255,0.04); font-size:0.85rem; vertical-align:middle; }
    .table tr:hover td { background:rgba(0,212,255,0.03); }
    .btn-del { padding:4px 10px; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; border:1px solid rgba(255,68,68,0.2); background:rgba(255,68,68,0.1); color:#ff4444; transition:all 0.2s; }
    .btn-del:hover { background:rgba(255,68,68,0.25); }
    .empty-state { text-align:center; padding:3rem; color:var(--muted); }
    .vehicle-conso { display:flex; align-items:center; justify-content:space-between; padding:0.75rem 0; border-bottom:1px solid rgba(255,255,255,0.04); }
    .vehicle-conso:last-child { border-bottom:none; }
    .conso-bar-wrap { flex:1; margin:0 1rem; height:6px; background:rgba(255,255,255,0.06); border-radius:3px; overflow:hidden; }
    .conso-bar { height:100%; border-radius:3px; background:linear-gradient(90deg,#00d4ff,#00e676); }
</style>

<div class="page-header">
    <div>
        <div class="page-heading">Suivi <span>Carburant</span></div>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px">{{ $logs->count() }} plein(s) enregistré(s)</div>
    </div>
</div>

<div class="stats-row">
    <div class="stat-mini">
        <div class="stat-mini-label">Coût total carburant</div>
        <div class="stat-mini-value" style="color:#00d4ff">{{ number_format($stats['total_cost'],2,',',' ') }} €</div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-label">Litres consommés</div>
        <div class="stat-mini-value" style="color:#00e676">{{ number_format($stats['total_liters'],1,',',' ') }} L</div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-label">Moy. par plein</div>
        <div class="stat-mini-value" style="color:#f5c518">{{ $stats['avg_per_fill'] }} L</div>
    </div>
</div>

<div class="main-grid">
    {{-- Liste des pleins --}}
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><span class="panel-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span> Historique des pleins</div>
        </div>
        @if($logs->isEmpty())
        <div class="empty-state"><div style="font-size:3rem">⛽</div><div style="margin-top:0.5rem">Aucun plein enregistré</div></div>
        @else
        <table class="table">
            <thead><tr>
                <th>Date</th><th>Véhicule</th><th>Litres</th><th>Prix/L</th><th>Total</th><th>Km</th><th>Station</th><th></th>
            </tr></thead>
            <tbody>
            @foreach($logs as $log)
            <tr>
                <td style="font-family:monospace;color:var(--muted)">{{ $log->fill_date->format('d/m/Y') }}</td>
                <td>
                    <div style="font-weight:600">{{ $log->vehicle->brand }} {{ $log->vehicle->model }}</div>
                    <div style="font-size:0.72rem;color:var(--muted)">{{ $log->vehicle->plate }}</div>
                </td>
                <td style="color:#00d4ff;font-weight:600">{{ $log->liters }} L</td>
                <td style="color:var(--muted)">{{ $log->price_per_liter }} €</td>
                <td style="color:#f5c518;font-weight:600">{{ number_format($log->total_cost,2,',',' ') }} €</td>
                <td style="font-family:monospace">{{ number_format($log->mileage_at_fill,0,',',' ') }}</td>
                <td style="color:var(--muted)">{{ $log->station ?? '—' }}</td>
                <td>
                    @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                    <form method="POST" action="{{ route('fuel.destroy', $log) }}" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-del">🗑</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Formulaire + Consommation par véhicule --}}
    <div>
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#00e676;box-shadow:0 0 8px #00e676"></span> Enregistrer un plein</div>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('fuel.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Véhicule *</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">— Sélectionner —</option>
                            @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id')==$v->id ? 'selected':'' }}>{{ $v->brand }} {{ $v->model }} — {{ $v->plate }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Litres *</label>
                        <input type="number" name="liters" class="form-input" placeholder="45.5" value="{{ old('liters') }}" step="0.1" min="0.1" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prix par litre (€) *</label>
                        <input type="number" name="price_per_liter" class="form-input" placeholder="1.85" value="{{ old('price_per_liter') }}" step="0.001" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kilométrage au plein *</label>
                        <input type="number" name="mileage_at_fill" class="form-input" placeholder="87450" value="{{ old('mileage_at_fill') }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Station service</label>
                        <input type="text" name="station" class="form-input" placeholder="Total, BP…" value="{{ old('station') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date *</label>
                        <input type="date" name="fill_date" class="form-input" value="{{ old('fill_date', date('Y-m-d')) }}" required>
                    </div>
                    <button type="submit" class="btn-submit">⛽ Enregistrer le plein</button>
                </form>
            </div>
        </div>
        @endif

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Consommation par véhicule</div>
            </div>
            <div class="panel-body">
                @php $maxConso = $vehicles->max('fuel_consumption') ?: 1; @endphp
                @foreach($vehicles->where('fuel_consumption', '>', 0) as $v)
                <div class="vehicle-conso">
                    <div style="min-width:120px">
                        <div style="font-size:0.82rem;font-weight:600">{{ $v->brand }} {{ $v->model }}</div>
                        <div style="font-size:0.7rem;color:var(--muted)">{{ $v->plate }}</div>
                    </div>
                    <div class="conso-bar-wrap">
                        <div class="conso-bar" style="width:{{ min(100, $v->fuel_consumption / $maxConso * 100) }}%"></div>
                    </div>
                    <div style="font-size:0.85rem;font-weight:700;color:#00d4ff;min-width:60px;text-align:right">{{ $v->fuel_consumption }} L/100</div>
                </div>
                @endforeach
                @if($vehicles->where('fuel_consumption', '>', 0)->isEmpty())
                <div style="text-align:center;color:var(--muted);font-size:0.85rem;padding:1rem">Aucune donnée de consommation</div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-app-layout>
