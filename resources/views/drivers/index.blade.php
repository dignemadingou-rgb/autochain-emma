<x-app-layout>
<x-slot name="title">Gestion des Chauffeurs</x-slot>
<style>
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; margin-bottom:0.25rem; }
    .page-heading span { background:linear-gradient(135deg,#00d4ff,#9d50bb); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

    .main-grid { display:grid; grid-template-columns:1fr 380px; gap:1.5rem; }
    @media(max-width:1000px){ .main-grid { grid-template-columns:1fr; } }

    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.75rem; }
    .stat-card { background:var(--card); border:1px solid var(--border); border-radius:14px; padding:1.25rem; text-align:center; }
    .stat-value { font-size:1.6rem; font-weight:800; font-family:'Space Grotesk',sans-serif; margin-bottom:4px; }
    .stat-label { font-size:0.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }

    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; margin-bottom:1.25rem; }
    .panel-header { padding:1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .panel-body { padding:1.25rem 1.5rem; }

    .driver-card {
        background:rgba(255,255,255,0.02); border:1px solid var(--border);
        border-radius:12px; padding:1rem 1.25rem; margin-bottom:0.75rem;
        display:flex; align-items:center; gap:1rem; transition:all 0.2s;
    }
    .driver-card:hover { border-color:rgba(0,212,255,0.3); background:rgba(0,212,255,0.03); }
    .driver-avatar {
        width:44px; height:44px; border-radius:12px; flex-shrink:0;
        background:linear-gradient(135deg,#00d4ff,#0099bb);
        display:flex; align-items:center; justify-content:center;
        font-weight:700; font-size:1rem; color:white;
    }
    .driver-name { font-size:0.92rem; font-weight:600; color:var(--text); }
    .driver-email { font-size:0.75rem; color:var(--muted); margin-top:2px; }
    .driver-vehicle { font-size:0.78rem; color:#00d4ff; margin-top:3px; }
    .status-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }

    .assigned-list { display:flex; flex-direction:column; gap:0.75rem; }
    .assigned-item {
        background:rgba(255,255,255,0.02); border:1px solid var(--border);
        border-radius:10px; padding:0.85rem 1rem;
        display:flex; align-items:center; justify-content:space-between; gap:1rem;
    }
    .assigned-vehicle { font-size:0.85rem; font-weight:600; color:var(--text); }
    .assigned-driver  { font-size:0.75rem; color:var(--muted); margin-top:2px; }
    .btn-unassign { padding:4px 12px; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; border:1px solid rgba(255,68,68,0.2); background:rgba(255,68,68,0.1); color:#ff4444; transition:all 0.2s; }
    .btn-unassign:hover { background:rgba(255,68,68,0.25); }

    .form-group { display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1rem; }
    .form-label { font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .form-input, .form-select { background:rgba(255,255,255,0.03); border:1px solid var(--border); border-radius:10px; padding:0.75rem 1rem; color:var(--text); font-size:0.9rem; font-family:'Inter',sans-serif; outline:none; transition:all 0.25s; width:100%; }
    .form-input:focus, .form-select:focus { border-color:#00d4ff; background:rgba(0,212,255,0.05); box-shadow:0 0 0 3px rgba(0,212,255,0.1); }
    .form-input::placeholder { color:var(--muted); }
    .form-select option { background:#1a1230; }
    .btn-submit { width:100%; background:linear-gradient(135deg,#00d4ff,#0099bb); color:white; border:none; border-radius:10px; padding:0.8rem; font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,212,255,0.3); }
    .empty-state { text-align:center; padding:2rem; color:var(--muted); font-size:0.85rem; }
</style>

<div class="page-heading">Gestion des <span>Chauffeurs</span></div>
<div style="color:var(--muted);font-size:0.85rem;margin-bottom:1.75rem">Affectation et suivi des chauffeurs de la flotte</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-value" style="color:#00d4ff">{{ $stats['total'] }}</div>
        <div class="stat-label">Chauffeurs enregistres</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#00e676">{{ $stats['en_mission'] }}</div>
        <div class="stat-label">En mission</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#c084fc">{{ $vehicles->whereNotNull('driver_name')->count() }}</div>
        <div class="stat-label">Vehicules assignes</div>
    </div>
</div>

<div class="main-grid">
    <div>
        {{-- Liste chauffeurs --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <span class="panel-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span>
                    Chauffeurs enregistres
                </div>
                <span style="font-size:0.75rem;color:var(--muted)">{{ $drivers->count() }} chauffeur(s)</span>
            </div>
            <div class="panel-body">
                @if($drivers->isEmpty())
                <div class="empty-state">
                    <div style="font-size:2.5rem;margin-bottom:0.5rem">🧑</div>
                    <div>Aucun chauffeur enregistre</div>
                    <div style="margin-top:0.5rem;font-size:0.78rem">Inscrivez des utilisateurs avec le role Chauffeur</div>
                </div>
                @else
                @foreach($drivers as $driver)
                @php $assignedVehicle = $vehicles->firstWhere('driver_name', $driver->name); @endphp
                <div class="driver-card">
                    <div class="driver-avatar">{{ strtoupper(substr($driver->name,0,2)) }}</div>
                    <div style="flex:1">
                        <div class="driver-name">{{ $driver->name }}</div>
                        <div class="driver-email">{{ $driver->email }}</div>
                        @if($assignedVehicle)
                        <div class="driver-vehicle">
                            Vehicule : {{ $assignedVehicle->brand }} {{ $assignedVehicle->model }} — {{ $assignedVehicle->plate }}
                        </div>
                        @else
                        <div style="font-size:0.75rem;color:var(--muted);margin-top:3px">Aucun vehicule assigne</div>
                        @endif
                    </div>
                    <div style="display:flex;align-items:center;gap:0.5rem">
                        <div class="status-dot" style="background:{{ $assignedVehicle ? '#00d4ff' : '#6b5f8a' }}"></div>
                        <span style="font-size:0.75rem;color:{{ $assignedVehicle ? '#00d4ff' : 'var(--muted)' }}">
                            {{ $assignedVehicle ? 'En mission' : 'Disponible' }}
                        </span>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>

        {{-- Véhicules assignés --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <span class="panel-dot" style="background:#00e676;box-shadow:0 0 8px #00e676"></span>
                    Vehicules avec chauffeur assigne
                </div>
            </div>
            <div class="panel-body">
                @php $assigned = $vehicles->whereNotNull('driver_name'); @endphp
                @if($assigned->isEmpty())
                <div class="empty-state">Aucun vehicule assigne pour le moment</div>
                @else
                <div class="assigned-list">
                    @foreach($assigned as $v)
                    <div class="assigned-item">
                        <div>
                            <div class="assigned-vehicle">{{ $v->brand }} {{ $v->model }} — {{ $v->plate }}</div>
                            <div class="assigned-driver">Chauffeur : {{ $v->driver_name }}</div>
                        </div>
                        <form method="POST" action="{{ route('drivers.unassign', $v) }}" onsubmit="return confirm('Desaffecter ce chauffeur ?')">
                            @csrf
                            <button type="submit" class="btn-unassign">Desaffecter</button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Formulaire affectation --}}
    <div>
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <span class="panel-dot" style="background:#9d50bb;box-shadow:0 0 8px #9d50bb"></span>
                    Affecter un chauffeur
                </div>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('drivers.assign') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Vehicule *</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">— Selectionner —</option>
                            @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id')==$v->id ? 'selected':'' }}>
                                {{ $v->brand }} {{ $v->model }} — {{ $v->plate }}
                                {{ $v->driver_name ? '(Actuel: '.$v->driver_name.')' : '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom du chauffeur *</label>
                        <input type="text" name="driver_name" class="form-input" placeholder="Nom complet du chauffeur" value="{{ old('driver_name') }}" required>
                        @if($drivers->count())
                        <div style="margin-top:0.5rem;display:flex;flex-wrap:wrap;gap:0.4rem">
                            @foreach($drivers as $d)
                            <button type="button" onclick="document.querySelector('[name=driver_name]').value='{{ $d->name }}'"
                                style="padding:3px 10px;border-radius:20px;font-size:0.72rem;background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.2);cursor:pointer">
                                {{ $d->name }}
                            </button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label class="form-label">Statut du vehicule *</label>
                        <select name="status" class="form-select" required>
                            <option value="en_mission" {{ old('status')=='en_mission' ? 'selected':'' }}>En Mission</option>
                            <option value="disponible" {{ old('status')=='disponible' ? 'selected':'' }}>Disponible</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">Affecter le chauffeur</button>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span>
                    Vehicules disponibles
                </div>
            </div>
            <div class="panel-body">
                @php $available = $vehicles->where('status','disponible'); @endphp
                @if($available->isEmpty())
                <div class="empty-state">Aucun vehicule disponible</div>
                @else
                @foreach($available as $v)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:0.6rem 0;border-bottom:1px solid rgba(255,255,255,0.04)">
                    <div>
                        <div style="font-size:0.85rem;font-weight:600">{{ $v->brand }} {{ $v->model }}</div>
                        <div style="font-size:0.72rem;color:var(--muted)">{{ $v->plate }}</div>
                    </div>
                    <span style="font-size:0.72rem;color:#00e676;background:rgba(0,230,118,0.1);border:1px solid rgba(0,230,118,0.2);border-radius:20px;padding:2px 10px">Libre</span>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
</x-app-layout>
