<x-app-layout>
<x-slot name="title">Nouvelle Intervention</x-slot>
<style>
    .back-link { display:inline-flex; align-items:center; gap:0.5rem; color:var(--muted); text-decoration:none; font-size:0.85rem; margin-bottom:1.5rem; transition:color 0.2s; }
    .back-link:hover { color:var(--text); }
    .form-card { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; max-width:800px; }
    .form-header { padding:1.5rem 2rem; border-bottom:1px solid var(--border); background:linear-gradient(135deg,rgba(245,197,24,0.08),rgba(157,80,187,0.04)); }
    .form-title { font-family:'Space Grotesk',sans-serif; font-size:1.3rem; font-weight:700; }
    .form-title span { background:linear-gradient(135deg,#f5c518,#ff4d8d); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .form-body { padding:2rem; }
    .form-section { margin-bottom:1.75rem; }
    .section-label { font-size:0.72rem; font-weight:700; color:var(--purple); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem; }
    .section-label::after { content:''; flex:1; height:1px; background:var(--border); }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    @media(max-width:640px){ .form-grid { grid-template-columns:1fr; } }
    .form-group { display:flex; flex-direction:column; gap:0.4rem; }
    .form-label { font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .form-input, .form-select, .form-textarea {
        background:rgba(255,255,255,0.03); border:1px solid var(--border);
        border-radius:10px; padding:0.75rem 1rem; color:var(--text);
        font-size:0.9rem; font-family:'Inter',sans-serif; outline:none; transition:all 0.25s;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { border-color:#f5c518; background:rgba(245,197,24,0.04); box-shadow:0 0 0 3px rgba(245,197,24,0.1); }
    .form-input::placeholder, .form-textarea::placeholder { color:var(--muted); }
    .form-textarea { resize:vertical; min-height:80px; }
    .form-select option { background:#1a1230; }
    .form-footer { padding:1.5rem 2rem; border-top:1px solid var(--border); display:flex; gap:1rem; justify-content:flex-end; }
    .btn-submit { background:linear-gradient(135deg,#f5c518,#e6a800); color:#0d0a1a; border:none; border-radius:10px; padding:0.8rem 2rem; font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(245,197,24,0.4); }
    .btn-cancel { background:transparent; color:var(--muted); border:1px solid var(--border); border-radius:10px; padding:0.8rem 1.5rem; font-size:0.9rem; font-weight:600; cursor:pointer; text-decoration:none; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-cancel:hover { border-color:var(--purple); color:var(--text); }
</style>

<a href="{{ route('maintenances.index') }}" class="back-link">← Retour au registre</a>

<div class="form-card">
    <div class="form-header">
        <div class="form-title">🔧 Enregistrer une <span>Intervention</span></div>
        <div style="color:var(--muted);font-size:0.82rem;margin-top:4px">Certifiable sur la blockchain via hash Remix</div>
    </div>
    <form method="POST" action="{{ route('maintenances.store') }}">
        @csrf
        <div class="form-body">
            <div class="form-section">
                <div class="section-label">🚗 Véhicule concerné</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Véhicule *</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">— Sélectionner —</option>
                            @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ (old('vehicle_id', $selected) == $v->id) ? 'selected' : '' }}>
                                {{ $v->brand }} {{ $v->model }} — {{ $v->plate }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type d'intervention *</label>
                        <select name="type" class="form-select" required>
                            <option value="">— Type —</option>
                            <option value="vidange"     {{ old('type')=='vidange'     ? 'selected':'' }}>🛢️ Vidange & Filtres</option>
                            <option value="freins"      {{ old('type')=='freins'      ? 'selected':'' }}>🔴 Freins</option>
                            <option value="pneus"       {{ old('type')=='pneus'       ? 'selected':'' }}>⚫ Pneus</option>
                            <option value="revision"    {{ old('type')=='revision'    ? 'selected':'' }}>🔧 Révision Générale</option>
                            <option value="carrosserie" {{ old('type')=='carrosserie' ? 'selected':'' }}>🚗 Carrosserie</option>
                            <option value="autre"       {{ old('type')=='autre'       ? 'selected':'' }}>🔩 Autre</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-section">
                <div class="section-label">📋 Détails de l'intervention</div>
                <div class="form-group" style="margin-bottom:1rem">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-textarea" placeholder="Détail des travaux effectués…" required>{{ old('description') }}</textarea>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nom du garagiste *</label>
                        <input type="text" name="mechanic_name" class="form-input" placeholder="Garage Central…" value="{{ old('mechanic_name') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pièces remplacées</label>
                        <input type="text" name="parts_replaced" class="form-input" placeholder="Filtre huile, courroie…" value="{{ old('parts_replaced') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kilométrage lors de l'intervention *</label>
                        <input type="number" name="mileage_at_service" class="form-input" placeholder="87450" value="{{ old('mileage_at_service') }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Coût total (€) *</label>
                        <input type="number" name="cost" class="form-input" placeholder="250.00" value="{{ old('cost') }}" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date d'intervention *</label>
                        <input type="date" name="service_date" class="form-input" value="{{ old('service_date', date('Y-m-d')) }}" required>
                    </div>
                </div>
            </div>
            <div class="form-section">
                <div class="section-label">🔗 Certification Blockchain</div>
                <div class="form-group">
                    <label class="form-label">Hash Blockchain (Remix IDE)</label>
                    <input type="text" name="blockchain_hash" class="form-input" placeholder="0x…" value="{{ old('blockchain_hash') }}" style="font-family:monospace">
                </div>
            </div>
        </div>
        <div class="form-footer">
            <a href="{{ route('maintenances.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-submit">🔧 Enregistrer l'intervention</button>
        </div>
    </form>
</div>
</x-app-layout>
