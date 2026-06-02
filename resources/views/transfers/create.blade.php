<x-app-layout>
<x-slot name="title">Initier un Transfert</x-slot>
<style>
    .back-link{display:inline-flex;align-items:center;gap:0.5rem;color:var(--muted);text-decoration:none;font-size:0.85rem;margin-bottom:1.5rem}
    .back-link:hover{color:var(--text)}
    .panel{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden;max-width:580px}
    .panel-header{padding:1.1rem 1.5rem;border-bottom:1px solid var(--border)}
    .panel-title{font-size:0.92rem;font-weight:700;display:flex;align-items:center;gap:0.6rem}
    .panel-dot{width:8px;height:8px;border-radius:50%}
    .panel-body{padding:1.5rem}
    .form-group{display:flex;flex-direction:column;gap:0.4rem;margin-bottom:1rem}
    .form-label{font-size:0.78rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em}
    .form-input,.form-textarea{background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:0.75rem 1rem;color:var(--text);font-size:0.9rem;font-family:'Inter',sans-serif;outline:none;transition:all 0.25s;width:100%}
    .form-input:focus,.form-textarea:focus{border-color:#f5c518;box-shadow:0 0 0 3px rgba(245,197,24,0.1)}
    .form-input::placeholder,.form-textarea::placeholder{color:var(--muted)}
    .form-textarea{resize:vertical;min-height:80px}
    .btn-submit{width:100%;background:linear-gradient(135deg,#f5c518,#e6a800);color:#0d0a1a;border:none;border-radius:10px;padding:0.85rem;font-size:0.92rem;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.2s}
    .btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(245,197,24,0.35)}
    .vehicle-badge{background:rgba(157,80,187,0.08);border:1px solid rgba(157,80,187,0.2);border-radius:10px;padding:0.85rem 1rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.75rem}
    .warning-box{background:rgba(255,68,68,0.06);border:1px solid rgba(255,68,68,0.2);border-radius:10px;padding:0.85rem 1rem;margin-bottom:1.25rem;font-size:0.82rem;color:#ff9999}
</style>

<a href="{{ route('vehicles.show', $vehicle) }}" class="back-link">← Retour au véhicule</a>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span>
            Initier un transfert de propriété
        </div>
    </div>
    <div class="panel-body">
        <div class="vehicle-badge">
            <span style="font-size:1.5rem">🚗</span>
            <div>
                <div style="font-weight:700;font-size:0.92rem">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                <div style="font-size:0.78rem;color:var(--muted)">{{ $vehicle->plate }} · VIN: {{ $vehicle->vin }}</div>
            </div>
        </div>
        <div class="warning-box">
            ⚠️ Ce transfert nécessitera la <strong>signature de l'admin</strong> puis la <strong>signature de l'acheteur</strong> via leur wallet MetaMask.
        </div>
        <form method="POST" action="{{ route('transfers.store', $vehicle) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nom de l'acheteur *</label>
                <input type="text" name="buyer_name" class="form-input" placeholder="Nom complet" value="{{ old('buyer_name') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email de l'acheteur *</label>
                <input type="email" name="buyer_email" class="form-input" placeholder="email@exemple.com" value="{{ old('buyer_email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Prix de vente (€)</label>
                <input type="number" name="price" class="form-input" placeholder="0.00" step="0.01" min="0" value="{{ old('price') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-textarea" placeholder="Conditions particulières...">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn-submit">🔄 Créer la demande de transfert</button>
        </form>
    </div>
</div>
</x-app-layout>
