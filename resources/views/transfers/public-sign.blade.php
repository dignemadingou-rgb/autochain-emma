<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signature Acheteur — AutoChain Emma+</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#080612;--card:#1a1230;--border:rgba(157,80,187,0.2);--text:#e8e0f5;--muted:#6b5f8a}
        body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
        .logo{font-family:'Space Grotesk',sans-serif;font-size:1.5rem;font-weight:700;background:linear-gradient(135deg,#9d50bb,#00d4ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;text-align:center;margin-bottom:2rem}
        .card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:540px}
        .card-title{font-size:1.1rem;font-weight:700;margin-bottom:1.5rem;text-align:center}
        .vehicle-info{background:rgba(157,80,187,0.08);border:1px solid rgba(157,80,187,0.2);border-radius:12px;padding:1.1rem 1.25rem;margin-bottom:1.5rem}
        .vi-label{font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px}
        .vi-value{font-size:0.95rem;font-weight:600}
        .steps{display:flex;flex-direction:column;gap:0.75rem;margin-bottom:1.75rem}
        .step{display:flex;align-items:center;gap:0.75rem;padding:0.75rem 1rem;border-radius:10px;border:1px solid var(--border)}
        .step.done{border-color:rgba(0,230,118,0.3);background:rgba(0,230,118,0.05)}
        .step.active{border-color:rgba(0,212,255,0.3);background:rgba(0,212,255,0.05)}
        .step.waiting{opacity:0.5}
        .step-num{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;flex-shrink:0}
        .step-text{font-size:0.85rem;font-weight:600}
        .step-sub{font-size:0.75rem;color:var(--muted);margin-top:2px}
        .btn{width:100%;border:none;border-radius:12px;padding:1rem;font-size:0.95rem;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.2s;margin-bottom:0.75rem}
        .btn-metamask{background:linear-gradient(135deg,#e2761b,#cd6116);color:white}
        .btn-metamask:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(226,118,27,0.4)}
        .btn-sign{background:linear-gradient(135deg,#9d50bb,#6e30a0);color:white}
        .btn-sign:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(157,80,187,0.4);display:none}
        .btn-confirm{background:linear-gradient(135deg,#00e676,#00a854);color:#0d1a0d;display:none}
        .btn-confirm:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,230,118,0.4)}
        .wallet-box{background:rgba(192,132,252,0.06);border:1px solid rgba(192,132,252,0.2);border-radius:10px;padding:0.85rem 1rem;margin-bottom:1rem;display:none}
        .wallet-addr{font-family:monospace;font-size:0.82rem;color:#c084fc;word-break:break-all}
        .sig-box{background:rgba(0,230,118,0.05);border:1px solid rgba(0,230,118,0.2);border-radius:10px;padding:0.85rem 1rem;margin-bottom:1rem;display:none}
        .sig-value{font-family:monospace;font-size:0.72rem;color:#00e676;word-break:break-all}
        .success-banner{background:rgba(0,230,118,0.1);border:1px solid rgba(0,230,118,0.3);border-radius:12px;padding:1.25rem;text-align:center;display:none}
        .error-msg{background:rgba(255,68,68,0.1);border:1px solid rgba(255,68,68,0.2);border-radius:10px;padding:0.75rem 1rem;color:#ff6666;font-size:0.85rem;margin-bottom:1rem;display:none}
        .completed-banner{background:rgba(0,230,118,0.08);border:1px solid rgba(0,230,118,0.25);border-radius:12px;padding:1.5rem;text-align:center}
    </style>
</head>
<body>
<div style="width:100%;max-width:540px">
    <div class="logo">⛓ AutoChain Emma+</div>

    <div class="card">
        <div class="card-title">🔐 Signature Acheteur — Transfert de Propriété</div>

        @if($transfer->status === 'completed')
        <div class="completed-banner">
            <div style="font-size:2.5rem;margin-bottom:0.75rem">✅</div>
            <div style="font-size:1rem;font-weight:700;color:#00e676">Transfert déjà finalisé</div>
            <div style="font-size:0.82rem;color:var(--muted);margin-top:0.5rem">Ce transfert a été complété avec succès.</div>
        </div>

        @elseif($transfer->status !== 'admin_approved')
        <div style="text-align:center;padding:1.5rem;color:var(--muted)">
            <div style="font-size:2rem;margin-bottom:0.75rem">⏳</div>
            <div style="font-size:0.9rem;font-weight:600">En attente d'approbation admin</div>
            <div style="font-size:0.82rem;margin-top:0.5rem">L'administrateur n'a pas encore approuvé ce transfert.</div>
        </div>

        @else
        {{-- Infos véhicule --}}
        <div class="vehicle-info">
            <div class="vi-label">Véhicule concerné</div>
            <div class="vi-value">{{ $transfer->vehicle->brand }} {{ $transfer->vehicle->model }} — {{ $transfer->vehicle->plate }}</div>
            <div style="font-size:0.78rem;color:var(--muted);margin-top:4px">VIN : {{ $transfer->vehicle->vin }}</div>
            @if($transfer->price)<div style="font-size:0.88rem;color:#f5c518;margin-top:4px;font-weight:700">Prix : {{ number_format($transfer->price,2,',',' ') }} €</div>@endif
        </div>

        {{-- Étapes --}}
        <div class="steps">
            <div class="step done">
                <div class="step-num" style="background:rgba(0,230,118,0.2);color:#00e676">✓</div>
                <div><div class="step-text">Demande initiée</div><div class="step-sub">Par {{ $transfer->requestedBy->name }}</div></div>
            </div>
            <div class="step done">
                <div class="step-num" style="background:rgba(0,230,118,0.2);color:#00e676">✓</div>
                <div><div class="step-text">Admin a approuvé et signé</div><div class="step-sub" style="font-family:monospace;font-size:0.7rem">{{ Str::limit($transfer->admin_signature, 30) }}</div></div>
            </div>
            <div class="step active">
                <div class="step-num" style="background:rgba(0,212,255,0.2);color:#00d4ff">3</div>
                <div><div class="step-text">Votre signature (acheteur)</div><div class="step-sub">Connectez MetaMask et signez</div></div>
            </div>
        </div>

        <div id="error-msg" class="error-msg"></div>
        <div id="wallet-box" class="wallet-box">
            <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:4px">Wallet connecté</div>
            <div class="wallet-addr" id="wallet-addr-display"></div>
        </div>
        <div id="sig-box" class="sig-box">
            <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:4px">Votre signature</div>
            <div class="sig-value" id="sig-display"></div>
        </div>

        <button class="btn btn-metamask" id="btn-connect" onclick="connectAndSign()">🦊 Connecter MetaMask & Signer</button>

        <form method="POST" action="{{ route('transfers.buyer-sign', $transfer) }}" id="sign-form">
            @csrf
            <input type="hidden" name="buyer_signature" id="buyer_signature_input">
            <input type="hidden" name="blockchain_tx_hash" id="blockchain_tx_hash_input">
            <button type="submit" class="btn btn-confirm" id="btn-confirm">✅ Confirmer le transfert</button>
        </form>

        <div id="success-banner" class="success-banner">
            <div style="font-size:2rem;margin-bottom:0.5rem">🎉</div>
            <div style="font-weight:700;color:#00e676">Transfert confirmé !</div>
            <div style="font-size:0.82rem;color:var(--muted);margin-top:0.5rem">La double signature a été enregistrée.</div>
        </div>
        @endif
    </div>

    <div style="text-align:center;color:var(--muted);font-size:0.75rem;margin-top:1.5rem">AutoChain Emma+ · Transfert sécurisé par double signature blockchain</div>
</div>

<script>
let walletAddress = null;
let signature     = null;

async function connectAndSign() {
    const btn = document.getElementById('btn-connect');
    if (!window.ethereum) {
        showError('MetaMask non détecté. Installez l\'extension sur metamask.io');
        return;
    }
    try {
        btn.textContent = '⏳ Connexion...';
        btn.disabled    = true;

        const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
        walletAddress   = accounts[0];

        document.getElementById('wallet-addr-display').textContent = walletAddress;
        document.getElementById('wallet-box').style.display = 'block';

        // Message à signer
        const message = `AutoChain Emma+ — Achat véhicule: {{ $transfer->vehicle->vin }} — Transfer ID: {{ $transfer->id }} — Acheteur: {{ $transfer->buyer_email }} — ${new Date().toISOString()}`;

        btn.textContent = '✍️ Signature en cours...';
        signature = await window.ethereum.request({
            method: 'personal_sign',
            params: [message, walletAddress],
        });

        document.getElementById('sig-display').textContent    = signature;
        document.getElementById('sig-box').style.display      = 'block';
        document.getElementById('buyer_signature_input').value = signature;
        document.getElementById('blockchain_tx_hash_input').value = signature.slice(0, 66);

        btn.style.display                                     = 'none';
        document.getElementById('btn-confirm').style.display  = 'block';

    } catch(e) {
        btn.textContent = '🦊 Connecter MetaMask & Signer';
        btn.disabled    = false;
        if (e.code !== 4001) showError('Erreur : ' + e.message);
    }
}

function showError(msg) {
    const el = document.getElementById('error-msg');
    el.textContent   = msg;
    el.style.display = 'block';
}
</script>
</body>
</html>
