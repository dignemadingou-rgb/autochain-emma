<x-app-layout>
<x-slot name="title">Nouveau Véhicule</x-slot>
<style>
    .back-link { display:inline-flex; align-items:center; gap:0.5rem; color:var(--muted); text-decoration:none; font-size:0.85rem; margin-bottom:1.5rem; transition:color 0.2s; }
    .back-link:hover { color:var(--text); }
    .form-card { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; max-width:860px; }
    .form-header { padding:1.5rem 2rem; border-bottom:1px solid var(--border); background:linear-gradient(135deg,rgba(157,80,187,0.1),rgba(110,48,160,0.05)); }
    .form-title { font-family:'Space Grotesk',sans-serif; font-size:1.3rem; font-weight:700; }
    .form-title span { background:linear-gradient(135deg,#9d50bb,#00d4ff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .form-body { padding:2rem; }
    .form-section { margin-bottom:2rem; }
    .section-label {
        font-size:0.72rem; font-weight:700; color:var(--purple); text-transform:uppercase;
        letter-spacing:0.1em; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;
    }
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
    .form-input:focus, .form-select:focus { border-color:var(--purple); background:rgba(157,80,187,0.06); box-shadow:0 0 0 3px rgba(157,80,187,0.12); }
    .form-input::placeholder { color:var(--muted); }
    .form-select option { background:#1a1230; }
    .form-footer { padding:1.5rem 2rem; border-top:1px solid var(--border); display:flex; gap:1rem; justify-content:flex-end; }
    .btn-submit {
        background:linear-gradient(135deg,#9d50bb,#6e30a0); color:white;
        border:none; border-radius:10px; padding:0.8rem 2rem;
        font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s;
        font-family:'Inter',sans-serif;
    }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(157,80,187,0.4); }
    .btn-cancel {
        background:transparent; color:var(--muted); border:1px solid var(--border);
        border-radius:10px; padding:0.8rem 1.5rem; font-size:0.9rem; font-weight:600;
        cursor:pointer; text-decoration:none; transition:all 0.2s; font-family:'Inter',sans-serif;
    }
    .btn-cancel:hover { border-color:var(--purple); color:var(--text); }
    .blockchain-note {
        background:rgba(245,197,24,0.06); border:1px solid rgba(245,197,24,0.2);
        border-radius:10px; padding:0.85rem 1rem; font-size:0.8rem; color:#f5c518;
        margin-top:0.5rem;
    }
</style>

<a href="{{ route('vehicles.index') }}" class="back-link">← Retour à la flotte</a>

<div class="form-card">
    <div class="form-header">
        <div class="form-title">🚗 Enregistrer un <span>Nouveau Véhicule</span></div>
        <div style="color:var(--muted);font-size:0.82rem;margin-top:4px">Les données seront liées à la blockchain via le hash Remix</div>
    </div>

    <form method="POST" action="{{ route('vehicles.store') }}">
        @csrf
        <div class="form-body">

            <div class="form-section">
                <div class="section-label">🚗 Identification du véhicule</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Marque *</label>
                        <input type="text" name="brand" class="form-input" placeholder="Toyota, Renault…" value="{{ old('brand') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modèle *</label>
                        <input type="text" name="model" class="form-input" placeholder="Hilux, Master…" value="{{ old('model') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Année *</label>
                        <input type="number" name="year" class="form-input" placeholder="{{ date('Y') }}" value="{{ old('year') }}" min="1990" max="{{ date('Y')+1 }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Plaque d'immatriculation *</label>
                        <input type="text" name="plate" class="form-input" placeholder="AB-123-CD" value="{{ old('plate') }}" required>
                    </div>
                </div>
                <div class="form-group" style="margin-top:1rem">
                    <label class="form-label">Numéro VIN (châssis) *</label>
                    <input type="text" name="vin" class="form-input" placeholder="VF1RFD00X56789001" value="{{ old('vin') }}" required style="font-family:monospace">
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">📊 État opérationnel</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Statut *</label>
                        <select name="status" class="form-select" required>
                            <option value="">— Choisir —</option>
                            <option value="disponible"  {{ old('status')=='disponible'  ? 'selected':'' }}>✅ Disponible</option>
                            <option value="en_mission"  {{ old('status')=='en_mission'  ? 'selected':'' }}>🛣️ En Mission</option>
                            <option value="maintenance" {{ old('status')=='maintenance' ? 'selected':'' }}>🔧 Maintenance</option>
                            <option value="en_panne"    {{ old('status')=='en_panne'    ? 'selected':'' }}>🚨 En Panne</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kilométrage actuel *</label>
                        <input type="number" name="mileage" class="form-input" placeholder="87450" value="{{ old('mileage',0) }}" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Chauffeur assigné</label>
                        <input type="text" name="driver_name" class="form-input" placeholder="Nom du chauffeur" value="{{ old('driver_name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Consommation moy. (L/100km)</label>
                        <input type="number" name="fuel_consumption" class="form-input" placeholder="8.5" value="{{ old('fuel_consumption') }}" step="0.1" min="0">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">📅 Documents & Échéances</div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label">Expiration Assurance</label>
                        <input type="date" name="insurance_expiry" class="form-input" value="{{ old('insurance_expiry') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contrôle Technique</label>
                        <input type="date" name="technical_control_expiry" class="form-input" value="{{ old('technical_control_expiry') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Dernière Maintenance</label>
                        <input type="date" name="last_maintenance" class="form-input" value="{{ old('last_maintenance') }}">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-label">🔗 Certification Blockchain</div>
                <div class="form-group">
                    <label class="form-label">Hash Blockchain (depuis Remix IDE)</label>
                    <input type="text" name="blockchain_hash" class="form-input" placeholder="0x8a3f2e4b1c9d7a6f5e2b3c4d5e6f7a8b9c0d1e2f" value="{{ old('blockchain_hash') }}" style="font-family:monospace">
                </div>
                <div class="blockchain-note">
                    ⛓ Collez ici le hash de transaction obtenu depuis votre Smart Contract Remix. Ce hash certifie l'enregistrement du véhicule de manière immuable sur la blockchain.
                </div>
            </div>

        </div>
        <div class="form-footer">
            <a href="{{ route('vehicles.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-submit">⛓ Enregistrer le véhicule</button>
        </div>
    </form>
</div>
</x-app-layout>
