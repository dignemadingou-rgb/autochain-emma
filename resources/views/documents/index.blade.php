<x-app-layout>
<x-slot name="title">Gestion Documentaire</x-slot>
<style>
    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; }
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; }
    .page-heading span { background:linear-gradient(135deg,#ff4d8d,#9d50bb); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .main-grid { display:grid; grid-template-columns:1fr 360px; gap:1.5rem; }
    @media(max-width:1000px){ .main-grid { grid-template-columns:1fr; } }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; margin-bottom:1.25rem; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .panel-body { padding:1.25rem 1.5rem; }
    .doc-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1rem; padding:1.25rem 1.5rem; }
    .doc-card { background:rgba(255,255,255,0.02); border:1px solid var(--border); border-radius:12px; padding:1rem; transition:all 0.2s; }
    .doc-card:hover { border-color:rgba(157,80,187,0.4); transform:translateY(-2px); }
    .doc-icon { font-size:2rem; margin-bottom:0.5rem; }
    .doc-type { font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#c084fc; margin-bottom:0.25rem; }
    .doc-name { font-size:0.9rem; font-weight:600; color:var(--text); margin-bottom:0.25rem; }
    .doc-vehicle { font-size:0.75rem; color:var(--muted); margin-bottom:0.5rem; }
    .doc-hash { font-family:monospace; font-size:0.65rem; color:var(--muted); background:rgba(255,255,255,0.03); border-radius:6px; padding:3px 8px; margin-bottom:0.75rem; word-break:break-all; }
    .doc-expiry-ok      { font-size:0.72rem; color:#00e676; }
    .doc-expiry-warning { font-size:0.72rem; color:#f5c518; }
    .doc-expiry-danger  { font-size:0.72rem; color:#ff4444; }
    .doc-actions { display:flex; gap:0.4rem; flex-wrap:wrap; }
    .btn-xs { padding:4px 10px; border-radius:7px; font-size:0.72rem; font-weight:600; text-decoration:none; cursor:pointer; border:none; transition:all 0.2s; }
    .btn-dl     { background:rgba(0,212,255,0.1); color:#00d4ff; border:1px solid rgba(0,212,255,0.2); }
    .btn-verify { background:rgba(0,230,118,0.1); color:#00e676; border:1px solid rgba(0,230,118,0.2); }
    .btn-del    { background:rgba(255,68,68,0.1); color:#ff4444; border:1px solid rgba(255,68,68,0.2); }
    .form-group { display:flex; flex-direction:column; gap:0.4rem; margin-bottom:1rem; }
    .form-label { font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.06em; }
    .form-input, .form-select { background:rgba(255,255,255,0.03); border:1px solid var(--border); border-radius:10px; padding:0.75rem 1rem; color:var(--text); font-size:0.9rem; font-family:'Inter',sans-serif; outline:none; transition:all 0.25s; width:100%; }
    .form-input:focus, .form-select:focus { border-color:#ff4d8d; background:rgba(255,77,141,0.04); box-shadow:0 0 0 3px rgba(255,77,141,0.1); }
    .form-input::placeholder { color:var(--muted); }
    .form-select option { background:#1a1230; }
    .file-input { background:rgba(255,255,255,0.03); border:2px dashed rgba(157,80,187,0.3); border-radius:10px; padding:1.5rem; text-align:center; cursor:pointer; transition:all 0.2s; color:var(--muted); font-size:0.85rem; }
    .file-input:hover { border-color:var(--purple); color:var(--text); }
    .btn-submit { width:100%; background:linear-gradient(135deg,#ff4d8d,#9d50bb); color:white; border:none; border-radius:10px; padding:0.8rem; font-size:0.9rem; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Inter',sans-serif; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(255,77,141,0.3); }
    .integrity-note { background:rgba(0,230,118,0.06); border:1px solid rgba(0,230,118,0.2); border-radius:10px; padding:0.85rem 1rem; font-size:0.8rem; color:#00e676; margin-top:0.5rem; }
    .empty-state { text-align:center; padding:3rem; color:var(--muted); }
</style>

<div class="page-header">
    <div>
        <div class="page-heading">Gestion <span>Documentaire</span></div>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px">{{ $documents->count() }} document(s) stocké(s) · Intégrité SHA256</div>
    </div>
</div>

<div class="main-grid">
    {{-- Documents --}}
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title"><span class="panel-dot" style="background:#ff4d8d;box-shadow:0 0 8px #ff4d8d"></span> Documents stockés</div>
        </div>
        @if($documents->isEmpty())
        <div class="empty-state"><div style="font-size:3rem">📁</div><div style="margin-top:0.5rem">Aucun document uploadé</div></div>
        @else
        <div class="doc-grid">
            @foreach($documents as $doc)
            <div class="doc-card">
                <div class="doc-icon">
                    {{ match($doc->type) { 'carte_grise'=>'📋', 'assurance'=>'🛡️', 'facture'=>'🧾', 'controle_technique'=>'🔍', default=>'📄' } }}
                </div>
                <div class="doc-type">{{ $doc->type_label }}</div>
                <div class="doc-name">{{ $doc->name }}</div>
                <div class="doc-vehicle">{{ $doc->vehicle->brand }} {{ $doc->vehicle->model }} — {{ $doc->vehicle->plate }}</div>
                <div class="doc-hash">SHA256: {{ substr($doc->file_hash,0,20) }}…</div>
                @if($doc->expiry_date)
                @php $days = now()->diffInDays($doc->expiry_date, false); @endphp
                <div class="{{ $days < 0 ? 'doc-expiry-danger' : ($days <= 30 ? 'doc-expiry-warning' : 'doc-expiry-ok') }}" style="margin-bottom:0.75rem">
                    {{ $days < 0 ? '❌ Expiré' : ($days <= 30 ? '⚠️ Expire dans '.$days.'j' : '✅ Valide jusqu\'au') }}
                    {{ \Carbon\Carbon::parse($doc->expiry_date)->format('d/m/Y') }}
                </div>
                @endif
                <div class="doc-actions">
                    <a href="{{ route('documents.download', $doc) }}" class="btn-xs btn-dl">⬇ Télécharger</a>
                    <a href="{{ route('documents.verify', $doc) }}" class="btn-xs btn-verify">🔐 Vérifier</a>
                    @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Supprimer ?')" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-xs btn-del">🗑</button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Upload --}}
    <div>
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#ff4d8d;box-shadow:0 0 8px #ff4d8d"></span> Uploader un document</div>
            </div>
            <div class="panel-body">
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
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
                        <label class="form-label">Type de document *</label>
                        <select name="type" class="form-select" required>
                            <option value="">— Type —</option>
                            <option value="carte_grise"        {{ old('type')=='carte_grise'        ? 'selected':'' }}>📋 Carte Grise</option>
                            <option value="assurance"          {{ old('type')=='assurance'          ? 'selected':'' }}>🛡️ Assurance</option>
                            <option value="facture"            {{ old('type')=='facture'            ? 'selected':'' }}>🧾 Facture</option>
                            <option value="controle_technique" {{ old('type')=='controle_technique' ? 'selected':'' }}>🔍 Contrôle Technique</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom du document *</label>
                        <input type="text" name="name" class="form-input" placeholder="Assurance 2025…" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date d'expiration</label>
                        <input type="date" name="expiry_date" class="form-input" value="{{ old('expiry_date') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fichier (PDF, JPG, PNG — max 10Mo) *</label>
                        <label class="file-input">
                            <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required style="display:none" onchange="this.parentElement.textContent = this.files[0]?.name || 'Choisir un fichier'">
                            📎 Cliquer pour choisir un fichier
                        </label>
                    </div>
                    <button type="submit" class="btn-submit">📁 Uploader le document</button>
                </form>
                @endif
                <div class="integrity-note">
                    🔐 Un hash SHA256 sera automatiquement calculé et stocké pour garantir l'intégrité du document.
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
