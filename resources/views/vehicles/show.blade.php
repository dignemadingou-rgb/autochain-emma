<x-app-layout>
<x-slot name="title">{{ $vehicle->brand }} {{ $vehicle->model }}</x-slot>
<style>
    .back-link { display:inline-flex; align-items:center; gap:0.5rem; color:var(--muted); text-decoration:none; font-size:0.85rem; margin-bottom:1.5rem; }
    .back-link:hover { color:var(--text); }
    .detail-grid { display:grid; grid-template-columns:1fr 380px; gap:1.5rem; }
    @media(max-width:1000px){ .detail-grid { grid-template-columns:1fr; } }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; margin-bottom:1.25rem; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .panel-body { padding:1.25rem 1.5rem; }
    .vehicle-hero {
        background:linear-gradient(135deg,rgba(157,80,187,0.15),rgba(110,48,160,0.08));
        border:1px solid rgba(157,80,187,0.25); border-radius:16px;
        padding:2rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:1.5rem;
    }
    .hero-icon { font-size:4rem; }
    .hero-name { font-family:'Space Grotesk',sans-serif; font-size:1.8rem; font-weight:700; }
    .hero-sub { color:var(--muted); font-size:0.9rem; margin-top:4px; }
    .hero-plate { margin-left:auto; font-family:monospace; font-size:1.1rem; font-weight:700; background:rgba(192,132,252,0.1); color:#c084fc; border:2px solid rgba(192,132,252,0.3); border-radius:8px; padding:6px 16px; }
    .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .info-item { background:rgba(255,255,255,0.02); border:1px solid var(--border); border-radius:10px; padding:0.85rem 1rem; }
    .info-label { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.35rem; }
    .info-value { font-size:0.92rem; font-weight:600; color:var(--text); }
    .status-badge { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:600; }
    .status-disponible  { background:rgba(0,230,118,0.12); color:#00e676; border:1px solid rgba(0,230,118,0.25); }
    .status-en_mission  { background:rgba(0,212,255,0.12); color:#00d4ff; border:1px solid rgba(0,212,255,0.25); }
    .status-en_panne    { background:rgba(255,68,68,0.12);  color:#ff4444; border:1px solid rgba(255,68,68,0.25); }
    .status-maintenance { background:rgba(245,197,24,0.12); color:#f5c518; border:1px solid rgba(245,197,24,0.25); }
    .expiry-ok      { color:#00e676; }
    .expiry-warning { color:#f5c518; }
    .expiry-danger  { color:#ff4444; }
    /* Timeline */
    .timeline { display:flex; flex-direction:column; }
    .tl-item { display:flex; gap:1rem; }
    .tl-left { display:flex; flex-direction:column; align-items:center; width:20px; flex-shrink:0; }
    .tl-dot  { width:14px; height:14px; border-radius:50%; flex-shrink:0; border:2px solid; }
    .tl-line { flex:1; width:2px; background:rgba(255,255,255,0.06); min-height:20px; }
    .tl-right { padding:0 0 1.5rem 0; flex:1; }
    .tl-event { font-size:0.88rem; font-weight:600; color:var(--text); }
    .tl-detail { font-size:0.78rem; color:var(--muted); margin-top:3px; }
    .tl-hash { font-family:monospace; font-size:0.7rem; color:var(--muted); margin-top:4px; word-break:break-all; }
    .tl-date { font-size:0.72rem; color:var(--muted); margin-top:3px; }
    .tl-badge { font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; padding:2px 8px; border-radius:20px; display:inline-flex; align-items:center; gap:4px; margin-top:4px; }
    .badge-certified   { background:rgba(0,230,118,0.1); color:#00e676; border:1px solid rgba(0,230,118,0.2); }
    .badge-uncertified { background:rgba(107,95,138,0.15); color:var(--muted); border:1px solid rgba(107,95,138,0.2); }
    .action-btn { display:flex; align-items:center; gap:0.6rem; padding:0.75rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all 0.2s; width:100%; margin-bottom:0.5rem; }
    .action-btn:hover { transform:translateX(3px); }
    .btn-edit   { background:rgba(0,212,255,0.1); color:#00d4ff; border:1px solid rgba(0,212,255,0.2); }
    .btn-delete { background:rgba(255,68,68,0.1); color:#ff4444; border:1px solid rgba(255,68,68,0.2); }
    .btn-back   { background:rgba(157,80,187,0.1); color:#c084fc; border:1px solid rgba(157,80,187,0.2); }
    .btn-transfer { background:rgba(245,197,24,0.1); color:#f5c518; border:1px solid rgba(245,197,24,0.2); }
    .btn-audit  { background:rgba(0,230,118,0.1); color:#00e676; border:1px solid rgba(0,230,118,0.2); }
    .filter-tabs { display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem; }
    .filter-tab { padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:600; cursor:pointer; border:1px solid var(--border); background:transparent; color:var(--muted); transition:all 0.2s; }
    .filter-tab.active, .filter-tab:hover { border-color:currentColor; }
</style>

<a href="{{ route('vehicles.index') }}" class="back-link">← Retour à la flotte</a>

<div class="vehicle-hero">
    <div class="hero-icon">🚗</div>
    <div>
        <div class="hero-name">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
        <div class="hero-sub">{{ $vehicle->year }} · VIN: {{ $vehicle->vin }}</div>
        <div style="margin-top:0.75rem">
            <span class="status-badge status-{{ $vehicle->status }}">● {{ $vehicle->status_label }}</span>
        </div>
    </div>
    <div class="hero-plate">{{ $vehicle->plate ?? 'N/A' }}</div>
</div>

<div class="detail-grid">
    <div>
        {{-- Infos générales --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#9d50bb;box-shadow:0 0 8px #9d50bb"></span> Informations Générales</div>
            </div>
            <div class="panel-body">
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">Marque</div><div class="info-value">{{ $vehicle->brand }}</div></div>
                    <div class="info-item"><div class="info-label">Modèle</div><div class="info-value">{{ $vehicle->model }}</div></div>
                    <div class="info-item"><div class="info-label">Année</div><div class="info-value">{{ $vehicle->year }}</div></div>
                    <div class="info-item"><div class="info-label">Kilométrage</div><div class="info-value" style="font-family:monospace">{{ number_format($vehicle->mileage,0,',',' ') }} km</div></div>
                    <div class="info-item"><div class="info-label">Chauffeur assigné</div><div class="info-value">{{ $vehicle->driver_name ?? 'Non assigné' }}</div></div>
                    <div class="info-item"><div class="info-label">Consommation moy.</div><div class="info-value">{{ $vehicle->fuel_consumption ? $vehicle->fuel_consumption.' L/100km' : '—' }}</div></div>
                </div>
            </div>
        </div>

        {{-- Documents & Dates --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Documents & Échéances</div>
            </div>
            <div class="panel-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">🛡️ Assurance expire le</div>
                        @if($vehicle->insurance_expiry)
                        @php $days = now()->diffInDays($vehicle->insurance_expiry, false); @endphp
                        <div class="info-value {{ $days < 0 ? 'expiry-danger' : ($days <= 30 ? 'expiry-warning' : 'expiry-ok') }}">
                            {{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('d/m/Y') }}
                            <span style="font-size:0.72rem;display:block;font-weight:400">{{ $days < 0 ? 'EXPIRÉ' : $days.' jours restants' }}</span>
                        </div>
                        @else <div class="info-value" style="color:var(--muted)">Non renseigné</div> @endif
                    </div>
                    <div class="info-item">
                        <div class="info-label">🔍 Contrôle technique</div>
                        @if($vehicle->technical_control_expiry)
                        @php $days2 = now()->diffInDays($vehicle->technical_control_expiry, false); @endphp
                        <div class="info-value {{ $days2 < 0 ? 'expiry-danger' : ($days2 <= 30 ? 'expiry-warning' : 'expiry-ok') }}">
                            {{ \Carbon\Carbon::parse($vehicle->technical_control_expiry)->format('d/m/Y') }}
                            <span style="font-size:0.72rem;display:block;font-weight:400">{{ $days2 < 0 ? 'EXPIRÉ' : $days2.' jours restants' }}</span>
                        </div>
                        @else <div class="info-value" style="color:var(--muted)">Non renseigné</div> @endif
                    </div>
                    <div class="info-item"><div class="info-label">🔧 Dernière maintenance</div><div class="info-value">{{ $vehicle->last_maintenance ? \Carbon\Carbon::parse($vehicle->last_maintenance)->format('d/m/Y') : '—' }}</div></div>
                    <div class="info-item"><div class="info-label">📅 Enregistré le</div><div class="info-value">{{ $vehicle->created_at->format('d/m/Y') }}</div></div>
                </div>
            </div>
        </div>

        {{-- Timeline complète --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span> Timeline complète du véhicule</div>
                <span style="font-size:0.75rem;color:var(--muted)">{{ $timeline->count() }} événement(s)</span>
            </div>
            <div class="panel-body">
                <div class="filter-tabs">
                    <button class="filter-tab active" style="color:#e8e0f5" onclick="filterTimeline('all',this)">Tout ({{ $timeline->count() }})</button>
                    <button class="filter-tab" style="color:#f5c518" onclick="filterTimeline('maintenance',this)">🔧 Maintenance ({{ $timeline->where('type','maintenance')->count() }})</button>
                    <button class="filter-tab" style="color:#00d4ff" onclick="filterTimeline('mileage',this)">📍 Km ({{ $timeline->where('type','mileage')->count() }})</button>
                    <button class="filter-tab" style="color:#00e676" onclick="filterTimeline('document',this)">📄 Docs ({{ $timeline->where('type','document')->count() }})</button>
                    <button class="filter-tab" style="color:#ff9800" onclick="filterTimeline('fuel',this)">⛽ Carburant ({{ $timeline->where('type','fuel')->count() }})</button>
                </div>
                @if($timeline->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--muted)">Aucun événement enregistré</div>
                @else
                <div class="timeline" id="timeline">
                    @foreach($timeline as $event)
                    <div class="tl-item" data-type="{{ $event['type'] }}">
                        <div class="tl-left">
                            <div class="tl-dot" style="background:{{ $event['color'] }};border-color:{{ $event['color'] }};box-shadow:0 0 6px {{ $event['color'] }}40"></div>
                            @if(!$loop->last)<div class="tl-line"></div>@endif
                        </div>
                        <div class="tl-right">
                            <div class="tl-event">{{ $event['icon'] }} {{ $event['label'] }}</div>
                            <div class="tl-detail">{{ $event['detail'] }}</div>
                            @if($event['km']) <div class="tl-detail" style="color:{{ $event['color'] }}">{{ number_format($event['km'],0,',',' ') }} km</div> @endif
                            @if(isset($event['cost'])) <div class="tl-detail">Coût : {{ number_format($event['cost'],2,',',' ') }} €</div> @endif
                            @if($event['hash'])
                            <div class="tl-hash">⛓ {{ Str::limit($event['hash'], 60) }}</div>
                            @endif
                            <div style="display:flex;align-items:center;gap:0.5rem;margin-top:4px;flex-wrap:wrap">
                                <span class="tl-badge {{ $event['certified'] ? 'badge-certified' : 'badge-uncertified' }}">
                                    {{ $event['certified'] ? '✅ Certifié on-chain' : '○ Backend uniquement' }}
                                </span>
                                <span class="tl-date">{{ \Carbon\Carbon::parse($event['date'])->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Colonne droite --}}
    <div>
        {{-- Certification Blockchain --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Certification Blockchain</div>
            </div>
            <div class="panel-body">
                @if($vehicle->blockchain_hash)
                <div style="background:rgba(245,197,24,0.06);border:1px solid rgba(245,197,24,0.2);border-radius:12px;padding:1rem;margin-bottom:1rem">
                    <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em">Hash On-Chain</div>
                    <div style="font-family:monospace;font-size:0.78rem;color:#f5c518;word-break:break-all;margin-top:6px">{{ $vehicle->blockchain_hash }}</div>
                    <div style="font-size:0.72rem;color:#00e676;margin-top:8px">✅ Données certifiées immuables</div>
                </div>
                <div style="font-size:0.8rem;color:var(--muted)">
                    <div>🔧 Maintenances certifiées : <strong style="color:#f5c518">{{ $vehicle->maintenances->whereNotNull('blockchain_hash')->count() }}</strong></div>
                    <div style="margin-top:4px">📍 Relevés km certifiés : <strong style="color:#00d4ff">{{ $vehicle->mileageLogs->whereNotNull('blockchain_hash')->count() }}</strong></div>
                </div>
                @else
                <div style="text-align:center;padding:1.5rem;color:var(--muted)">
                    <div style="font-size:2rem;margin-bottom:0.5rem">🔗</div>
                    <div style="font-size:0.85rem">Non encore certifié</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Wallet Web3 connecté --}}
        <div class="panel" id="web3-panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#c084fc;box-shadow:0 0 8px #c084fc"></span> Wallet Web3</div>
            </div>
            <div class="panel-body">
                <div id="wallet-disconnected">
                    <div style="text-align:center;padding:0.5rem 0 1rem">
                        <div style="font-size:2rem;margin-bottom:0.5rem">🦊</div>
                        <div style="font-size:0.82rem;color:var(--muted);margin-bottom:1rem">Connectez MetaMask pour signer des transactions</div>
                        <button onclick="connectWallet()" style="background:linear-gradient(135deg,#c084fc,#9d50bb);color:white;border:none;border-radius:10px;padding:0.65rem 1.25rem;font-size:0.85rem;font-weight:700;cursor:pointer;width:100%">
                            🔗 Connecter MetaMask
                        </button>
                    </div>
                </div>
                <div id="wallet-connected" style="display:none">
                    <div style="background:rgba(192,132,252,0.08);border:1px solid rgba(192,132,252,0.2);border-radius:10px;padding:0.85rem">
                        <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em">Adresse connectée</div>
                        <div id="wallet-address" style="font-family:monospace;font-size:0.78rem;color:#c084fc;margin-top:4px;word-break:break-all"></div>
                        <div id="wallet-network" style="font-size:0.72rem;color:var(--muted);margin-top:4px"></div>
                        <div style="font-size:0.72rem;color:#00e676;margin-top:4px">✅ Wallet authentifié</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><span class="panel-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span> Actions</div>
            </div>
            <div class="panel-body">
                <a href="{{ route('audit.show', $vehicle->vin) }}" class="action-btn btn-audit" target="_blank">🔍 Vue publique auditeur</a>
                @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                <a href="{{ route('vehicles.edit', $vehicle) }}" class="action-btn btn-edit">✏️ Modifier ce véhicule</a>
                @endif
                @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                <a href="{{ route('transfers.create', $vehicle) }}" class="action-btn btn-transfer">🔄 Initier un transfert</a>
                @endif
                <a href="{{ route('vehicles.index') }}" class="action-btn btn-back">← Retour à la flotte</a>
                @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
                <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Supprimer définitivement ce véhicule ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="action-btn btn-delete">🗑 Supprimer le véhicule</button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function filterTimeline(type, btn) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#timeline .tl-item').forEach(item => {
        item.style.display = (type === 'all' || item.dataset.type === type) ? 'flex' : 'none';
    });
}

async function connectWallet() {
    if (!window.ethereum) {
        alert('MetaMask non détecté. Installez l\'extension MetaMask.');
        return;
    }
    try {
        const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
        const chainId  = await window.ethereum.request({ method: 'eth_chainId' });
        showWalletConnected(accounts[0], chainId);
    } catch(e) {
        alert('Connexion refusée : ' + e.message);
    }
}

function showWalletConnected(address, chainId) {
    const networks = { '0x1':'Ethereum Mainnet','0x5':'Goerli Testnet','0x89':'Polygon','0x539':'Remix VM','0x7a69':'Hardhat' };
    document.getElementById('wallet-disconnected').style.display = 'none';
    document.getElementById('wallet-connected').style.display = 'block';
    document.getElementById('wallet-address').textContent = address;
    document.getElementById('wallet-network').textContent = '🌐 ' + (networks[chainId] || 'Réseau: ' + chainId);
}

// Auto-reconnect si déjà connecté
window.addEventListener('load', async () => {
    if (window.ethereum) {
        const accounts = await window.ethereum.request({ method: 'eth_accounts' });
        if (accounts.length > 0) {
            const chainId = await window.ethereum.request({ method: 'eth_chainId' });
            showWalletConnected(accounts[0], chainId);
        }
        window.ethereum.on('accountsChanged', accs => accs.length ? showWalletConnected(accs[0]) : location.reload());
    }
});
</script>
</x-app-layout>
