<x-app-layout>
<x-slot name="title">Certifications Blockchain</x-slot>
<style>
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; margin-bottom:0.25rem; }
    .page-heading span { background:linear-gradient(135deg,#00e676,#00d4ff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

    .tabs { display:flex; gap:0.5rem; margin-bottom:1.5rem; }
    .tab-btn { padding:0.55rem 1.25rem; border-radius:20px; font-size:0.85rem; font-weight:600; border:1px solid var(--border); background:transparent; color:var(--muted); cursor:pointer; transition:all 0.2s; }
    .tab-btn.active { border-color:#00e676; color:#00e676; background:rgba(0,230,118,0.1); }
    .tab-content { display:none; }
    .tab-content.active { display:block; }

    .cert-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:1.25rem; }
    .cert-card {
        background:var(--card); border:1px solid var(--border); border-radius:16px;
        overflow:hidden; transition:all 0.25s;
    }
    .cert-card:hover { transform:translateY(-3px); box-shadow:0 12px 30px rgba(0,0,0,0.4); border-color:rgba(0,230,118,0.3); }
    .cert-top {
        padding:1.25rem; background:linear-gradient(135deg,rgba(0,230,118,0.08),rgba(0,212,255,0.04));
        border-bottom:1px solid var(--border);
        display:flex; align-items:center; gap:0.85rem;
    }
    .cert-icon { font-size:2rem; }
    .cert-name { font-size:0.95rem; font-weight:700; }
    .cert-sub { font-size:0.75rem; color:var(--muted); margin-top:2px; }
    .cert-body { padding:1rem 1.25rem; }
    .cert-hash {
        font-family:monospace; font-size:0.72rem; color:#f5c518;
        background:rgba(245,197,24,0.08); border:1px solid rgba(245,197,24,0.2);
        border-radius:8px; padding:6px 10px; word-break:break-all; margin-bottom:0.75rem;
    }
    .cert-row { display:flex; justify-content:space-between; font-size:0.8rem; margin-bottom:0.4rem; }
    .cert-row-label { color:var(--muted); }
    .cert-row-value { font-weight:600; color:var(--text); }
    .cert-footer {
        padding:0.85rem 1.25rem; border-top:1px solid var(--border);
        display:flex; align-items:center; justify-content:space-between;
    }
    .verified-badge { display:inline-flex; align-items:center; gap:5px; font-size:0.72rem; font-weight:700; color:#00e676; }
    .btn-view { padding:5px 14px; border-radius:8px; font-size:0.78rem; font-weight:600; text-decoration:none; background:rgba(0,230,118,0.1); color:#00e676; border:1px solid rgba(0,230,118,0.2); transition:all 0.2s; }
    .btn-view:hover { background:rgba(0,230,118,0.2); }

    .empty-state { text-align:center; padding:3rem; color:var(--muted); }
    .empty-icon { font-size:3rem; margin-bottom:0.75rem; }

    .info-banner {
        background:rgba(0,230,118,0.06); border:1px solid rgba(0,230,118,0.2);
        border-radius:12px; padding:1rem 1.25rem; font-size:0.82rem; color:#00e676;
        margin-bottom:1.5rem; display:flex; align-items:flex-start; gap:0.75rem;
    }
</style>

<div class="page-heading">Certifications <span>Blockchain</span></div>
<div style="color:var(--muted);font-size:0.85rem;margin-bottom:1.5rem">Véhicules et maintenances dont l'authenticité est prouvée on-chain</div>

<div class="info-banner">
    <span style="font-size:1.2rem">🔐</span>
    <div>
        <strong>Principe RGPD respecté</strong> — Aucune donnée nominative n'est stockée sur la blockchain.
        Seuls les identifiants techniques (hash, VIN, kilométrage) y figurent.
        Les données personnelles restent exclusivement dans la base Laravel.
    </div>
</div>

<div class="tabs">
    <button class="tab-btn active" onclick="switchTab('vehicles', this)">Vehicules ({{ $vehicles->count() }})</button>
    <button class="tab-btn" onclick="switchTab('maintenances', this)">Maintenances ({{ $maintenances->count() }})</button>
</div>

{{-- Véhicules certifiés --}}
<div class="tab-content active" id="tab-vehicles">
    @if($vehicles->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🚗</div>
        <div style="font-size:1rem;font-weight:600;color:var(--text);margin-bottom:0.5rem">Aucun véhicule certifié</div>
        <div>Ajoutez un hash Remix lors de l'enregistrement d'un véhicule</div>
    </div>
    @else
    <div class="cert-grid">
        @foreach($vehicles as $v)
        <div class="cert-card">
            <div class="cert-top">
                <div class="cert-icon">🚗</div>
                <div>
                    <div class="cert-name">{{ $v->brand }} {{ $v->model }}</div>
                    <div class="cert-sub">{{ $v->year }} · {{ $v->plate }}</div>
                </div>
            </div>
            <div class="cert-body">
                <div class="cert-hash">{{ $v->blockchain_hash }}</div>
                <div class="cert-row">
                    <span class="cert-row-label">VIN</span>
                    <span class="cert-row-value" style="font-family:monospace;font-size:0.75rem">{{ substr($v->vin,-10) }}</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Kilométrage certifié</span>
                    <span class="cert-row-value">{{ number_format($v->mileage,0,',',' ') }} km</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Statut</span>
                    <span class="cert-row-value">{{ $v->status_label }}</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Enregistré le</span>
                    <span class="cert-row-value">{{ $v->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="cert-footer">
                <div class="verified-badge">Certifie on-chain</div>
                <a href="{{ route('vehicles.show', $v) }}" class="btn-view">Voir details</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- Maintenances certifiées --}}
<div class="tab-content" id="tab-maintenances">
    @if($maintenances->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🔧</div>
        <div style="font-size:1rem;font-weight:600;color:var(--text);margin-bottom:0.5rem">Aucune maintenance certifiée</div>
        <div>Ajoutez un hash Remix lors de l'enregistrement d'une intervention</div>
    </div>
    @else
    <div class="cert-grid">
        @foreach($maintenances as $m)
        <div class="cert-card">
            <div class="cert-top">
                <div class="cert-icon">🔧</div>
                <div>
                    <div class="cert-name">{{ $m->type }}</div>
                    <div class="cert-sub">{{ $m->vehicle->brand }} {{ $m->vehicle->model }} · {{ $m->vehicle->plate }}</div>
                </div>
            </div>
            <div class="cert-body">
                <div class="cert-hash">{{ $m->blockchain_hash }}</div>
                <div class="cert-row">
                    <span class="cert-row-label">Garagiste</span>
                    <span class="cert-row-value">{{ $m->mechanic_name }}</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Km lors de l'intervention</span>
                    <span class="cert-row-value">{{ number_format($m->mileage_at_service,0,',',' ') }} km</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Cout</span>
                    <span class="cert-row-value">{{ number_format($m->cost,2,',',' ') }} EUR</span>
                </div>
                <div class="cert-row">
                    <span class="cert-row-label">Date</span>
                    <span class="cert-row-value">{{ $m->service_date->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="cert-footer">
                <div class="verified-badge">Certifie on-chain</div>
                <a href="{{ route('maintenances.show', $m) }}" class="btn-view">Voir details</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + name).classList.add('active');
}
</script>
</x-app-layout>
