<x-app-layout>
<x-slot name="title">Registre On-Chain</x-slot>
<style>
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; margin-bottom:0.25rem; }
    .page-heading span { background:linear-gradient(135deg,#f5c518,#9d50bb); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

    .remix-banner {
        background: linear-gradient(135deg, rgba(245,197,24,0.1), rgba(157,80,187,0.08));
        border: 1px solid rgba(245,197,24,0.3);
        border-radius: 16px; padding: 1.25rem 1.5rem;
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;
    }
    .remix-info { display: flex; align-items: center; gap: 1rem; }
    .remix-icon { font-size: 2.5rem; }
    .remix-title { font-size: 1rem; font-weight: 700; color: #f5c518; }
    .remix-sub { font-size: 0.8rem; color: var(--muted); margin-top: 2px; }
    .remix-btn {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: linear-gradient(135deg, #f5c518, #e6a800);
        color: #0d0a1a; border: none; border-radius: 10px;
        padding: 0.65rem 1.25rem; font-size: 0.85rem; font-weight: 700;
        text-decoration: none; cursor: pointer; transition: all 0.2s;
    }
    .remix-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245,197,24,0.4); }

    .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1rem; margin-bottom: 1.75rem; }
    @media(max-width:800px){ .stats-grid { grid-template-columns: repeat(2,1fr); } }
    .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 1.25rem; text-align: center; }
    .stat-icon { font-size: 1.6rem; margin-bottom: 0.5rem; }
    .stat-value { font-size: 1.8rem; font-weight: 800; font-family: 'Space Grotesk',sans-serif; }
    .stat-label { font-size: 0.72rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; margin-top: 4px; }

    .panel { background: var(--card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; margin-bottom: 1.5rem; }
    .panel-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .panel-title { font-size: 0.92rem; font-weight: 700; display: flex; align-items: center; gap: 0.6rem; }
    .panel-dot { width: 8px; height: 8px; border-radius: 50%; }
    .panel-count { font-size: 0.75rem; color: var(--muted); background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2px 10px; }

    .timeline { padding: 1.25rem 1.5rem; display: flex; flex-direction: column; gap: 0; }
    .tl-item { display: flex; gap: 1rem; }
    .tl-left { display: flex; flex-direction: column; align-items: center; width: 18px; flex-shrink: 0; }
    .tl-dot { width: 14px; height: 14px; border-radius: 50%; flex-shrink: 0; border: 2px solid; }
    .tl-line { flex: 1; width: 2px; background: rgba(255,255,255,0.05); min-height: 24px; }
    .tl-right { padding-bottom: 1.25rem; flex: 1; }
    .tl-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
    .tl-title { font-size: 0.9rem; font-weight: 600; color: var(--text); }
    .tl-vehicle { font-size: 0.75rem; color: var(--muted); margin-top: 2px; }
    .tl-hash {
        font-family: monospace; font-size: 0.72rem;
        background: rgba(245,197,24,0.08); color: #f5c518;
        border: 1px solid rgba(245,197,24,0.2); border-radius: 8px;
        padding: 4px 10px; word-break: break-all; margin-top: 6px;
        display: flex; align-items: center; gap: 0.5rem;
    }
    .tl-hash-copy { cursor: pointer; opacity: 0.6; font-size: 0.8rem; flex-shrink: 0; transition: opacity 0.2s; }
    .tl-hash-copy:hover { opacity: 1; }
    .tl-meta { display: flex; align-items: center; gap: 0.75rem; margin-top: 6px; flex-wrap: wrap; }
    .tl-badge { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; padding: 2px 8px; border-radius: 20px; }
    .badge-vehicle     { background: rgba(157,80,187,0.15); color: #c084fc; border: 1px solid rgba(157,80,187,0.25); }
    .badge-maintenance { background: rgba(245,197,24,0.12); color: #f5c518; border: 1px solid rgba(245,197,24,0.2); }
    .badge-mileage     { background: rgba(0,212,255,0.12); color: #00d4ff; border: 1px solid rgba(0,212,255,0.2); }
    .tl-date { font-size: 0.72rem; color: var(--muted); }
    .tl-certified { font-size: 0.72rem; color: #00e676; }

    .empty-state { text-align: center; padding: 3rem; color: var(--muted); }
    .empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }

    .contract-card {
        background: linear-gradient(135deg, rgba(157,80,187,0.1), rgba(0,212,255,0.05));
        border: 1px solid rgba(157,80,187,0.25); border-radius: 14px;
        padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;
    }
    .contract-title { font-size: 0.85rem; font-weight: 700; color: #c084fc; margin-bottom: 0.75rem; }
    .contract-info { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    @media(max-width:600px){ .contract-info { grid-template-columns: 1fr; } }
    .contract-item { background: rgba(255,255,255,0.03); border-radius: 8px; padding: 0.6rem 0.85rem; }
    .contract-item-label { font-size: 0.68rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; }
    .contract-item-value { font-size: 0.82rem; font-weight: 600; color: var(--text); font-family: monospace; margin-top: 2px; word-break: break-all; }
</style>

<div class="page-heading">Registre <span>On-Chain</span></div>
<div style="color:var(--muted);font-size:0.85rem;margin-bottom:1.75rem">Toutes les preuves enregistrées sur la blockchain via Remix IDE</div>

{{-- Bannière Remix --}}
<div class="remix-banner">
    <div class="remix-info">
        <div class="remix-icon">⛓</div>
        <div>
            <div class="remix-title">Smart Contract AutoChain — autochain.sol</div>
            <div class="remix-sub">Deploye sur Remix Desktop · Hash de deploiement : <span style="font-family:monospace;color:#f5c518">0xd48...150af</span></div>
        </div>
    </div>
    <div style="display:flex;gap:0.75rem;flex-wrap:wrap">
        <button onclick="document.getElementById('hashModal').style.display='flex'" class="remix-btn" style="background:linear-gradient(135deg,#9d50bb,#6e30a0);color:white">
            + Ajouter un Hash
        </button>
        <button onclick="openRemix()" class="remix-btn" title="Ouvrir Remix Desktop">
            Ouvrir Remix IDE
        </button>
    </div>
</div>

{{-- Modal ajout hash --}}
<div id="hashModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:999;align-items:center;justify-content:center;padding:1rem">
    <div style="background:#1a1230;border:1px solid rgba(157,80,187,0.3);border-radius:20px;padding:2rem;width:100%;max-width:500px">
        <div style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:700;margin-bottom:1.25rem">Enregistrer un Hash Blockchain</div>
        <p style="font-size:0.85rem;color:#6b5f8a;margin-bottom:1.25rem">Copiez le hash de transaction depuis Remix Desktop et collez-le ici pour certifier un vehicule ou une maintenance.</p>
        <div style="display:flex;flex-direction:column;gap:0.75rem">
            <a href="{{ route('vehicles.create') }}" style="display:flex;align-items:center;gap:0.75rem;padding:0.85rem 1rem;background:rgba(157,80,187,0.1);border:1px solid rgba(157,80,187,0.25);border-radius:12px;text-decoration:none;color:#c084fc;font-weight:600;font-size:0.88rem;transition:all 0.2s">
                <span style="font-size:1.3rem">🚗</span> Certifier un nouveau vehicule
            </a>
            <a href="{{ route('maintenances.create') }}" style="display:flex;align-items:center;gap:0.75rem;padding:0.85rem 1rem;background:rgba(245,197,24,0.08);border:1px solid rgba(245,197,24,0.2);border-radius:12px;text-decoration:none;color:#f5c518;font-weight:600;font-size:0.88rem;transition:all 0.2s">
                <span style="font-size:1.3rem">🔧</span> Certifier une maintenance
            </a>
        </div>
        <button onclick="document.getElementById('hashModal').style.display='none'" style="margin-top:1.25rem;width:100%;padding:0.7rem;background:transparent;border:1px solid rgba(255,255,255,0.1);border-radius:10px;color:#6b5f8a;cursor:pointer;font-family:'Inter',sans-serif">Fermer</button>
    </div>
</div>

{{-- Infos contrat --}}
<div class="contract-card">
    <div class="contract-title">Informations du Smart Contract</div>
    <div class="contract-info">
        <div class="contract-item">
            <div class="contract-item-label">Nom du contrat</div>
            <div class="contract-item-value">autochain.sol</div>
        </div>
        <div class="contract-item">
            <div class="contract-item-label">Langage</div>
            <div class="contract-item-value">Solidity</div>
        </div>
        <div class="contract-item">
            <div class="contract-item-label">Environnement</div>
            <div class="contract-item-value">Remix VM / Testnet</div>
        </div>
        <div class="contract-item">
            <div class="contract-item-label">Principe RGPD</div>
            <div class="contract-item-value">Seuls les hash techniques sont on-chain</div>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🔗</div>
        <div class="stat-value" style="color:#f5c518">{{ $stats['total_hashes'] }}</div>
        <div class="stat-label">Hash total on-chain</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🚗</div>
        <div class="stat-value" style="color:#c084fc">{{ $stats['vehicles'] }}</div>
        <div class="stat-label">Véhicules certifiés</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔧</div>
        <div class="stat-value" style="color:#f5c518">{{ $stats['maintenances'] }}</div>
        <div class="stat-label">Maintenances certifiées</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📍</div>
        <div class="stat-value" style="color:#00d4ff">{{ $stats['mileage_logs'] }}</div>
        <div class="stat-label">Relevés km certifiés</div>
    </div>
</div>

{{-- Timeline complète --}}
<div class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span>
            Timeline Blockchain — Toutes les transactions
        </div>
        <span class="panel-count">{{ $stats['total_hashes'] }} entrée(s)</span>
    </div>

    @if($stats['total_hashes'] === 0)
    <div class="empty-state">
        <div class="empty-icon">🔗</div>
        <div style="font-size:1rem;font-weight:600;color:var(--text);margin-bottom:0.5rem">Aucun hash enregistré</div>
        <div style="font-size:0.85rem">Ajoutez des hash depuis Remix IDE lors de l'enregistrement des véhicules ou maintenances</div>
    </div>
    @else
    <div class="timeline">
        {{-- Véhicules --}}
        @foreach($vehicles as $v)
        <div class="tl-item">
            <div class="tl-left">
                <div class="tl-dot" style="background:#9d50bb;border-color:#9d50bb;box-shadow:0 0 8px #9d50bb"></div>
                @if(!$loop->last || $maintenances->count() || $mileageLogs->count())
                <div class="tl-line"></div>
                @endif
            </div>
            <div class="tl-right">
                <div class="tl-header">
                    <div>
                        <div class="tl-title">{{ $v->brand }} {{ $v->model }}</div>
                        <div class="tl-vehicle">{{ $v->plate }} · VIN: {{ substr($v->vin,-8) }}</div>
                    </div>
                </div>
                <div class="tl-hash">
                    <span style="flex:1">{{ $v->blockchain_hash }}</span>
                    <span class="tl-hash-copy" onclick="copyHash('{{ $v->blockchain_hash }}', this)" title="Copier">📋</span>
                </div>
                <div class="tl-meta">
                    <span class="tl-badge badge-vehicle">Enregistrement Vehicule</span>
                    <span class="tl-certified">Certifie on-chain</span>
                    <span class="tl-date">{{ $v->created_at->format('d/m/Y a H:i') }}</span>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Maintenances --}}
        @foreach($maintenances as $m)
        <div class="tl-item">
            <div class="tl-left">
                <div class="tl-dot" style="background:#f5c518;border-color:#f5c518;box-shadow:0 0 8px #f5c518"></div>
                @if(!$loop->last || $mileageLogs->count())
                <div class="tl-line"></div>
                @endif
            </div>
            <div class="tl-right">
                <div class="tl-header">
                    <div>
                        <div class="tl-title">{{ $m->type }} — {{ $m->vehicle->brand }} {{ $m->vehicle->model }}</div>
                        <div class="tl-vehicle">{{ $m->vehicle->plate }} · {{ $m->mechanic_name }}</div>
                    </div>
                </div>
                <div class="tl-hash">
                    <span style="flex:1">{{ $m->blockchain_hash }}</span>
                    <span class="tl-hash-copy" onclick="copyHash('{{ $m->blockchain_hash }}', this)" title="Copier">📋</span>
                </div>
                <div class="tl-meta">
                    <span class="tl-badge badge-maintenance">Maintenance</span>
                    <span class="tl-certified">Certifie on-chain</span>
                    <span class="tl-date">{{ $m->service_date->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
        @endforeach

        {{-- Relevés km --}}
        @foreach($mileageLogs as $ml)
        <div class="tl-item">
            <div class="tl-left">
                <div class="tl-dot" style="background:#00d4ff;border-color:#00d4ff;box-shadow:0 0 8px #00d4ff"></div>
                @if(!$loop->last)<div class="tl-line"></div>@endif
            </div>
            <div class="tl-right">
                <div class="tl-header">
                    <div>
                        <div class="tl-title">{{ $ml->reason_label }} — {{ $ml->vehicle->brand }} {{ $ml->vehicle->model }}</div>
                        <div class="tl-vehicle">{{ $ml->vehicle->plate }} · {{ number_format($ml->mileage,0,',',' ') }} km</div>
                    </div>
                </div>
                <div class="tl-hash">
                    <span style="flex:1">{{ $ml->blockchain_hash }}</span>
                    <span class="tl-hash-copy" onclick="copyHash('{{ $ml->blockchain_hash }}', this)" title="Copier">📋</span>
                </div>
                <div class="tl-meta">
                    <span class="tl-badge badge-mileage">Releve Kilometrique</span>
                    <span class="tl-certified">Certifie on-chain</span>
                    <span class="tl-date">{{ $ml->recorded_at->format('d/m/Y a H:i') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<script>
const REMIX_URL = 'https://remix.ethereum.org/#code=Ly8gU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IE1JVA0KcHJhZ21hIHNvbGlkaXR5IF4wLjguMDsNCg0KY29udHJhY3QgQXV0b0NoYWluIHsNCiAgICBzdHJ1Y3QgTWFpbnRlbmFuY2Ugew0KICAgICAgICBzdHJpbmcgdHlwZUludGVydmVudGlvbjsNCiAgICAgICAgc3RyaW5nIHBpZWNlc0NoYW5nZWVzOw0KICAgICAgICB1aW50MjU2IGRhdGU7DQogICAgICAgIGFkZHJlc3MgZ2FyYWdpc3RlOw0KICAgICAgICBzdHJpbmcgZG9jdW1lbnRIYXNoOw0KICAgIH0NCg0KICAgIHN0cnVjdCBWZWhpY3VsZSB7DQogICAgICAgIHN0cmluZyB2aW47DQogICAgICAgIHVpbnQyNTYga2lsb21ldHJhZ2U7DQogICAgICAgIGFkZHJlc3MgY2hhdWZmZXVyQWN0dWVsOw0KICAgICAgICBib29sIGV4aXN0ZTsNCiAgICAgICAgTWFpbnRlbmFuY2VbXSBoaXN0b3JpcXVlOw0KICAgIH0NCg0KICAgIG1hcHBpbmcoc3RyaW5nID0+IFZlaGljdWxlKSBwdWJsaWMgZmxvdHRlOw0KICAgIGFkZHJlc3MgcHVibGljIGFkbWluOw0KDQogICAgZXZlbnQgS2lsb21ldHJhZ2VNaXNBSm91cihzdHJpbmcgdmluLCB1aW50MjU2IG5vdXZlYXVLbSk7DQogICAgZXZlbnQgTWFpbnRlbmFuY2VDZXJ0aWZpZWUoc3RyaW5nIHZpbiwgc3RyaW5nIGludGVydmVudGlvbik7DQoNCiAgICBjb25zdHJ1Y3RvcigpIHsNCiAgICAgICAgYWRtaW4gPSBtc2cuc2VuZGVyOw0KICAgIH0NCg0KICAgIGZ1bmN0aW9uIGVucmVnaXN0cmVyVmVoaWN1bGUoc3RyaW5nIG1lbW9yeSBfdmluLCB1aW50MjU2IF9rbUluaXRpYWwpIHB1YmxpYyB7DQogICAgICAgIHJlcXVpcmUobXNnLnNlbmRlciA9PSBhZG1pbiwgIlNldWwgbCdhZG1pbiBwZXV0IGZhaXJlIGNlbGEiKTsNCiAgICAgICAgcmVxdWlyZSghZmxvdHRlW192aW5dLmV4aXN0ZSwgIlZlaGljdWxlIGRlamEgZW5yZWdpc3RyZSIpOw0KICAgICAgICBWZWhpY3VsZSBzdG9yYWdlIHYgPSBmbG90dGVbX3Zpbl07DQogICAgICAgIHYudmluID0gX3ZpbjsNCiAgICAgICAgdi5raWxvbWV0cmFnZSA9IF9rbUluaXRpYWw7DQogICAgICAgIHYuZXhpc3RlID0gdHJ1ZTsNCiAgICB9DQoNCiAgICBmdW5jdGlvbiB1cGRhdGVLaWxvbWV0cmFnZShzdHJpbmcgbWVtb3J5IF92aW4sIHVpbnQyNTYgX25vdXZlYXVLbSkgcHVibGljIHsNCiAgICAgICAgcmVxdWlyZShmbG90dGVbX3Zpbl0uZXhpc3RlLCAiVmVoaWN1bGUgaW5jb25udSIpOw0KICAgICAgICByZXF1aXJlKF9ub3V2ZWF1S20gPj0gZmxvdHRlW192aW5dLmtpbG9tZXRyYWdlLCAiRnJhdWRlIDogS00gaW5mZXJpZXVyIGF1IHByZWNlZGVudCIpOw0KICAgICAgICBmbG90dGVbX3Zpbl0ua2lsb21ldHJhZ2UgPSBfbm91dmVhdUttOw0KICAgICAgICBlbWl0IEtpbG9tZXRyYWdlTWlzQUpvdXIoX3ZpbiwgX25vdXZlYXVLbSk7DQogICAgfQ0KDQogICAgZnVuY3Rpb24gYWpvdXRlck1haW50ZW5hbmNlKHN0cmluZyBtZW1vcnkgX3Zpbiwgc3RyaW5nIG1lbW9yeSBfdHlwZSwgc3RyaW5nIG1lbW9yeSBfcGllY2VzLCBzdHJpbmcgbWVtb3J5IF9oYXNoKSBwdWJsaWMgew0KICAgICAgICByZXF1aXJlKGZsb3R0ZVtfdmluXS5leGlzdGUsICJWZWhpY3VsZSBpbmNvbm51Iik7DQogICAgICAgIGZsb3R0ZVtfdmluXS5oaXN0b3JpcXVlLnB1c2goTWFpbnRlbmFuY2Uoe3R5cGVJbnRlcnZlbnRpb246IF90eXBlLCBwaWVjZXNDaGFuZ2VlczogX3BpZWNlcywgZGF0ZTogYmxvY2sudGltZXN0YW1wLCBnYXJhZ2lzdGU6IG1zZy5zZW5kZXIsIGRvY3VtZW50SGFzaDogX2hhc2h9KSk7DQogICAgICAgIGVtaXQgTWFpbnRlbmFuY2VDZXJ0aWZpZWUoX3ZpbiwgX3R5cGUpOw0KICAgIH0NCg0KICAgIGZ1bmN0aW9uIGdldEhpc3RvcmlxdWUoc3RyaW5nIG1lbW9yeSBfdmluKSBwdWJsaWMgdmlldyByZXR1cm5zIChNYWludGVuYW5jZVtdIG1lbW9yeSkgew0KICAgICAgICByZXR1cm4gZmxvdHRlW192aW5dLmhpc3RvcmlxdWU7DQogICAgfQ0KfQ==';

function openRemix() {
    window.open(REMIX_URL, '_blank');
}

function copyHash(hash, el) {
    navigator.clipboard.writeText(hash).then(() => {
        el.textContent = 'OK';
        setTimeout(() => el.textContent = 'Copier', 1500);
    });
}
</script>
</x-app-layout>
