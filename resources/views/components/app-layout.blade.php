<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoChain Emma+</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #080612; --surface: #110d22; --card: #1a1230;
            --border: rgba(157,80,187,0.2); --purple: #9d50bb; --purple2: #6e30a0;
            --cyan: #00d4ff; --gold: #f5c518; --pink: #ff4d8d; --green: #00e676;
            --red: #ff4444; --text: #e8e0f5; --muted: #6b5f8a; --sidebar-w: 260px;
        }
        body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; overflow-x: hidden; }
        html { overflow-y: scroll; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w); min-height: 100vh; background: var(--surface);
            border-right: 1px solid var(--border); display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; z-index: 100; height: 100vh;
            box-shadow: 4px 0 30px rgba(0,0,0,0.4); overflow-y: auto;
        }
        .sidebar-logo {
            padding: 1.75rem 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .brand {
            font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; font-weight: 700;
            background: linear-gradient(135deg, #9d50bb, #00d4ff);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .sidebar-logo .brand-sub { font-size: 0.7rem; color: var(--muted); margin-top: 2px; letter-spacing: 0.05em; }
        .chain-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(0,230,118,0.1); border: 1px solid rgba(0,230,118,0.3);
            border-radius: 20px; padding: 3px 10px; font-size: 0.65rem; color: #00e676;
            margin-top: 8px;
        }
        .chain-dot { width: 6px; height: 6px; border-radius: 50%; background: #00e676; animation: blink 2s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        .sidebar-nav { flex: 1; padding: 1.25rem 0.75rem; overflow-y: auto; }
        .nav-section-label {
            font-size: 0.65rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.12em;
            padding: 0.5rem 0.75rem; margin-top: 0.5rem;
        }
        .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.7rem 0.75rem; border-radius: 10px; margin-bottom: 2px;
            color: var(--muted); text-decoration: none; font-size: 0.88rem; font-weight: 500;
            transition: all 0.2s; position: relative;
        }
        .nav-item:hover { background: rgba(157,80,187,0.1); color: var(--text); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(157,80,187,0.2), rgba(110,48,160,0.15));
            color: #c084fc; border: 1px solid rgba(157,80,187,0.25);
        }
        .nav-item.active::before {
            content: ''; position: absolute; left: 0; top: 20%; height: 60%;
            width: 3px; background: var(--purple); border-radius: 0 3px 3px 0;
        }
        .nav-icon { font-size: 1.1rem; width: 22px; text-align: center; }
        .nav-badge {
            margin-left: auto; background: var(--pink); color: white;
            font-size: 0.65rem; font-weight: 700; padding: 2px 7px; border-radius: 20px;
        }

        .sidebar-user {
            padding: 1rem 1.25rem; border-top: 1px solid var(--border);
            display: flex; align-items: center; gap: 0.75rem;
        }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, var(--purple), var(--purple2));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9rem; flex-shrink: 0;
        }
        .user-name { font-size: 0.85rem; font-weight: 600; color: var(--text); }
        .user-role { font-size: 0.7rem; color: var(--muted); }
        .logout-btn {
            margin-left: auto; background: none; border: none; cursor: pointer;
            color: var(--muted); font-size: 1.1rem; padding: 4px; border-radius: 6px;
            transition: all 0.2s;
        }
        .logout-btn:hover { color: var(--pink); background: rgba(255,77,141,0.1); }

        /* ── MAIN ── */
        .main { margin-left: var(--sidebar-w); flex: 1; min-height: 100vh; display: flex; flex-direction: column; overflow-y: auto; }
        .topbar {
            background: rgba(17,13,34,0.8); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border); padding: 1rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 1.1rem; font-weight: 600; color: var(--text); }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-time { font-size: 0.8rem; color: var(--muted); font-family: monospace; }
        .alert-bell {
            position: relative; background: rgba(245,197,24,0.1);
            border: 1px solid rgba(245,197,24,0.3); border-radius: 8px;
            padding: 6px 10px; font-size: 1rem; cursor: pointer; color: var(--gold);
        }
        .alert-count {
            position: absolute; top: -6px; right: -6px;
            background: var(--pink); color: white; font-size: 0.6rem;
            font-weight: 700; width: 16px; height: 16px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .page-content { padding: 2rem; flex: 1; }

        /* ── FLASH ── */
        .flash-success {
            background: rgba(0,230,118,0.1); border: 1px solid rgba(0,230,118,0.3);
            border-radius: 12px; padding: 0.85rem 1.25rem; color: #00e676;
            font-size: 0.88rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;
        }
        .flash-error {
            background: rgba(255,68,68,0.1); border: 1px solid rgba(255,68,68,0.3);
            border-radius: 12px; padding: 0.85rem 1.25rem; color: var(--red);
            font-size: 0.88rem; margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="brand">⛓ AutoChain Emma+</div>
        <div class="brand-sub">Gestion de parc certifiée</div>
        <div class="chain-badge"><span class="chain-dot"></span> Blockchain Active</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">📊</span> Tableau de bord
        </a>
        <a href="{{ route('vehicles.index') }}" class="nav-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
            <span class="nav-icon">🚗</span> Ma Flotte
        </a>

        <div class="nav-section-label">Blockchain</div>
        <a href="{{ route('blockchain.registre') }}" class="nav-item {{ request()->routeIs('blockchain.registre') ? 'active' : '' }}">
            <span class="nav-icon">🔗</span> Registre On-chain
        </a>
        <a href="{{ route('blockchain.certifications') }}" class="nav-item {{ request()->routeIs('blockchain.certifications') ? 'active' : '' }}">
            <span class="nav-icon">📜</span> Certifications
        </a>

        <div class="nav-section-label">Gestion</div>
        <a href="{{ route('alerts.index') }}" class="nav-item {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
            <span class="nav-icon">⚠️</span> Alertes
            @php $alertCount = \App\Models\Vehicle::all()->filter(fn($v) => $v->isInsuranceExpiringSoon() || $v->isTechnicalControlExpiringSoon())->count(); @endphp
            @if($alertCount > 0)
            <span class="nav-badge">{{ $alertCount }}</span>
            @endif
        </a>
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
        <a href="{{ route('drivers.index') }}" class="nav-item {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
            <span class="nav-icon">🧑</span> Chauffeurs
        </a>
        @endif
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire','garagiste']))
        <a href="{{ route('maintenances.index') }}" class="nav-item {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
            <span class="nav-icon">🔧</span> Maintenance
        </a>
        @endif
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
        <a href="{{ route('fuel.index') }}" class="nav-item {{ request()->routeIs('fuel.*') ? 'active' : '' }}">
            <span class="nav-icon">⛽</span> Carburant
        </a>
        @endif
        <a href="{{ route('documents.index') }}" class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
            <span class="nav-icon">📁</span> Documents
        </a>
        @if(in_array(auth()->user()->role, ['super_admin','gestionnaire']))
        <a href="{{ route('transfers.index') }}" class="nav-item {{ request()->routeIs('transfers.*') ? 'active' : '' }}">
            <span class="nav-icon">🔄</span> Transferts
        </a>
        @endif

        <div class="nav-section-label">Public</div>
        <a href="{{ route('audit.search') }}" class="nav-item {{ request()->routeIs('audit.*') ? 'active' : '' }}" target="_blank">
            <span class="nav-icon">🔍</span> Audit Acheteur
        </a>

        @if(auth()->user()->role === 'super_admin')
        <div class="nav-section-label">Administration</div>
        <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="nav-icon">👥</span> Utilisateurs
        </a>
        @endif
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" title="Déconnexion">🚪</button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <div class="topbar-title">{{ $title ?? 'AutoChain Emma+' }}</div>
        <div class="topbar-right">
            <div class="topbar-time" id="clock"></div>
            @php $ac = \App\Models\Vehicle::all()->filter(fn($v) => $v->isInsuranceExpiringSoon() || $v->isTechnicalControlExpiringSoon())->count(); @endphp
            <div class="alert-bell" onclick="window.location='{{ route('alerts.index') }}'" style="cursor:pointer">🔔 @if($ac > 0)<span class="alert-count">{{ $ac }}</span>@endif</div>
            {{-- Bouton Wallet Web3 --}}
            <div id="topbar-wallet">
                <button onclick="topbarConnectWallet()" id="btn-connect-wallet"
                    style="display:flex;align-items:center;gap:0.5rem;background:rgba(192,132,252,0.1);border:1px solid rgba(192,132,252,0.3);color:#c084fc;border-radius:8px;padding:6px 12px;font-size:0.78rem;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.2s">
                    🦊 <span id="wallet-btn-label">Connecter Wallet</span>
                </button>
            </div>
        </div>
    </header>

    <div class="page-content">
        @if(session('success'))
        <div class="flash-success">✅ {{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="flash-error">
            @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
        </div>
        @endif

        {{ $slot }}
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleTimeString('fr-FR') + ' — ' + now.toLocaleDateString('fr-FR');
    }
    updateClock(); setInterval(updateClock, 1000);

    // ── Web3 Wallet (MetaMask) — global ─────────────────────────────────────────
    const NETWORKS = {
        '0x1':'Ethereum Mainnet','0x5':'Goerli','0x89':'Polygon',
        '0x539':'Remix VM','0x7a69':'Hardhat','0xaa36a7':'Sepolia'
    };

    async function topbarConnectWallet() {
        if (!window.ethereum) {
            alert('MetaMask non détecté. Installez l\'extension MetaMask depuis metamask.io');
            return;
        }
        try {
            const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
            const chainId  = await window.ethereum.request({ method: 'eth_chainId' });
            updateWalletUI(accounts[0], chainId);
            // Stocker en session pour les formulaires
            sessionStorage.setItem('walletAddress', accounts[0]);
            sessionStorage.setItem('walletChainId', chainId);
        } catch(e) {
            if (e.code === 4001) alert('Connexion refusée par l\'utilisateur.');
            else alert('Erreur : ' + e.message);
        }
    }

    function updateWalletUI(address, chainId) {
        const short   = address.slice(0,6) + '...' + address.slice(-4);
        const network = NETWORKS[chainId] || 'Réseau ' + chainId;
        const btn     = document.getElementById('btn-connect-wallet');
        const lbl     = document.getElementById('wallet-btn-label');
        if (btn && lbl) {
            btn.style.background    = 'rgba(0,230,118,0.1)';
            btn.style.borderColor   = 'rgba(0,230,118,0.3)';
            btn.style.color         = '#00e676';
            lbl.textContent         = short + ' — ' + network;
            btn.title               = address;
        }
        // Remplir tous les champs wallet cachés dans la page
        document.querySelectorAll('.wallet-address-field').forEach(f => f.value = address);
        document.querySelectorAll('.wallet-network-field').forEach(f => f.value = chainId);
        // Dispatcher un event pour les pages qui écoutent
        window.dispatchEvent(new CustomEvent('walletConnected', { detail: { address, chainId } }));
    }

    // Auto-reconnect au chargement
    window.addEventListener('load', async () => {
        if (window.ethereum) {
            const accounts = await window.ethereum.request({ method: 'eth_accounts' });
            if (accounts.length > 0) {
                const chainId = await window.ethereum.request({ method: 'eth_chainId' });
                updateWalletUI(accounts[0], chainId);
                sessionStorage.setItem('walletAddress', accounts[0]);
            }
            window.ethereum.on('accountsChanged', accs => {
                if (accs.length) updateWalletUI(accs[0], sessionStorage.getItem('walletChainId') || '0x1');
                else location.reload();
            });
            window.ethereum.on('chainChanged', () => location.reload());
        }
    });
</script>
</body>
</html>
