<x-app-layout>
<x-slot name="title">Modifier — {{ $vehicle->brand }} {{ $vehicle->model }}</x-slot>
<style>
    .back-link { display:inline-flex; align-items:center; gap:0.5rem; color:var(--muted); text-decoration:none; font-size:0.85rem; margin-bottom:1.5rem; transition:color 0.2s; }
    .back-link:hover { color:var(--text); }
    .form-card { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; max-width:860px; }
    .form-header { padding:1.5rem 2rem; border-bottom:1px solid var(--border); background:linear-gradient(135deg,rgba(0,212,255,0.08),rgba(110,48,160,0.04)); }
    .form-title { font-family:'Space Grotesk',sans-serif; font-size:1.3rem; font-weight:700; }
    .form-title span { background:linear-gradient(135deg,#00d4ff,#9d50bb); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .form-body { padding:2rem; }
    .form-section { margin-bottom:2rem; }
    .section-label { font-size:0.72rem; font-weight:700; color:var(--purple); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem; }
    .section-label::after { content:''; flex:1; height:1px; background:var(--border); }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .form-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; }
    @media(max-width:640px){ .form-grid,.form-grid-3 { grid-template-columns:1fr; } }
    .form-group { display:flex; flex-direction:column; gap:0.4rem; }
    .form-label { font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .form-input, .form-select {
        background:rgba(255,255,255,0.03); border:1px solid var(--border);
        border-radius:10px; padding:0.75rem 1rem; color:var(--text);
        font-size:0.9rem; font-family:'Inter',sans-serif; outline:none; transition:all 0.25s;
    }
    .form-input:focus, .form-select:focus { border-color:var(--cyan); background:rgba(0,212,255,0.05); box-shadow:0 0 0 3px rgba(0,212,255,0.1); }
    .form-input::placeholder { color:var(--muted); }
    .form-select option { background:#1a1230; }
    .vin-display { font-family:monospace; font-size:0.85rem; color:#c084fc; background:rgba(192,132,252,0.08); border:1px solid rgba(192,132,252,0.2); border-radius:10px; padding:0.75rem 1rem; }
    .form-footer { padding:1.5rem 2rem; border-top:1px solid var(--border); display:flex; gap:1rem; justify-content:flex-end; }
    .btn-submit { background:linear-gradient(135deg,#00d4ff,#0099bb); color:white; border:none; border-radius:10px; padding:0.8rem 2rem; font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(0,212,255,0.3); }
    .btn-cancel { background:transparent; color:var(--muted); border:1px solid var(--border); border-radius:10px; padding:0.8rem 1.5rem; font-size:0.9rem; font-weight:600; cursor:pointer; text-decoration:none; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-cancel:hover { border-color:var(--purple); color:var(--text); }
</style>

<a href="{{ route('vehicles.show', $vehicle) }}" class="back-link">← Retour aux détails</a>

<div class="form-card">
    <div class="form-header">
        <div class="form-title">✏️ Modifier <span>{{ $vehicle->brand }} {{ $vehicle->model }}</span></div>
        <div style="color:var(--muted);font-size:0.82rem;margin-top:4px">VIN : {{ $vehicle->vin }}</div>
    </div>

    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
        @csrf @method('PUT')
        <div class="form-body">

            <div class="form-section">
                <div class="section-label">🚗 Identification</div>
                <div class="form-group" style="margin-bottom:1rem">
                    <label class="form-label">Numéro VIN (non modifiable)</label>
                    <div class="vin-display">{{ $vehicle->vin }}</div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Marque *</label>
                        <input type="text" name="brand" class="form-input" value="{{ old('brand', $vehicle->brand) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modèle *</label>
                        <input type="text" name="model" class="form-input" value="{{ old('model', $vehicle->model) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Année *</label>
                        <input type="number" name="year" class="form-input" value="{{ old('year', $vehicle->year) }}" min="1990" max="{{ date('Y')+1 }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Plaque *</label>
                        <input type="text" name="plate" class="form-input" value="{{ old('plate', $vehicle->plate) }}" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">📊 État opérationnel</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Statut *</label>
                        <select name="status" class="form-select" required>
                            <option value="disponible"  {{ old('status',$vehicle->status)=='disponible'  ? 'selected':'' }}>✅ Disponible</option>
                            <option value="en_mission"  {{ old('status',$vehicle->status)=='en_mission'  ? 'selected':'' }}>🛣️ En Mission</option>
                            <option value="maintenance" {{ old('status',$vehicle->status)=='maintenance' ? 'selected':'' }}>🔧 Maintenance</option>
                            <option value="en_panne"    {{ old('status',$vehicle->status)=='en_panne'    ? 'selected':'' }}>🚨 En Panne</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kilométrage *</label>
                        <input type="number" name="mileage" class="form-input" value="{{ old('mileage', $vehicle->mileage) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chauffeur assigné</label>
                        <input type="text" name="driver_name" class="form-input" value="{{ old('driver_name', $vehicle->driver_name) }}" placeholder="Nom du chauffeur">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Consommation (L/100km)</label>
                        <input type="number" name="fuel_consumption" class="form-input" value="{{ old('fuel_consumption', $vehicle->fuel_consumption) }}" step="0.1" min="0">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">📅 Documents & Échéances</div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label">Expiration Assurance</label>
                        <input type="date" name="insurance_expiry" class="form-input" value="{{ old('insurance_expiry', $vehicle->insurance_expiry ? \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contrôle Technique</label>
                        <input type="date" name="technical_control_expiry" class="form-input" value="{{ old('technical_control_expiry', $vehicle->technical_control_expiry ? \Carbon\Carbon::parse($vehicle->technical_control_expiry)->format('Y-m-d') : '') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dernière Maintenance</label>
                        <input type="date" name="last_maintenance" class="form-input" value="{{ old('last_maintenance', $vehicle->last_maintenance ? \Carbon\Carbon::parse($vehicle->last_maintenance)->format('Y-m-d') : '') }}">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">🔗 Certification Blockchain</div>
                <div class="form-group">
                    <label class="form-label">Hash Blockchain (Remix IDE)</label>
                    <input type="text" name="blockchain_hash" class="form-input" value="{{ old('blockchain_hash', $vehicle->blockchain_hash) }}" placeholder="0x…" style="font-family:monospace">
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer les modifications</button>
        </div>
    </form>
</div>
</x-app-layout>
