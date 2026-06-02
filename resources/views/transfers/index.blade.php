<x-app-layout>
<x-slot name="title">Transferts de Véhicules</x-slot>
<style>
    .page-heading{font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:700;margin-bottom:0.25rem}
    .page-heading span{background:linear-gradient(135deg,#f5c518,#9d50bb);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .panel{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-bottom:1.25rem}
    .panel-header{padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .panel-title{font-size:0.92rem;font-weight:700;display:flex;align-items:center;gap:0.6rem}
    .panel-dot{width:8px;height:8px;border-radius:50%}
    .panel-body{padding:1.25rem 1.5rem}
    .transfer-card{background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:12px;padding:1.25rem;margin-bottom:1rem;transition:border-color 0.2s}
    .transfer-card:hover{border-color:rgba(245,197,24,0.3)}
    .transfer-header{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:0.75rem}
    .transfer-vehicle{font-size:0.95rem;font-weight:700;color:var(--text)}
    .transfer-buyer{font-size:0.82rem;color:var(--muted);margin-top:3px}
    .status-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:0.72rem;font-weight:700;flex-shrink:0}
    .status-pending        {background:rgba(245,197,24,0.1);color:#f5c518;border:1px solid rgba(245,197,24,0.25)}
    .status-admin_approved {background:rgba(0,212,255,0.1);color:#00d4ff;border:1px solid rgba(0,212,255,0.25)}
    .status-completed      {background:rgba(0,230,118,0.1);color:#00e676;border:1px solid rgba(0,230,118,0.25)}
    .status-rejected       {background:rgba(255,68,68,0.1);color:#ff4444;border:1px solid rgba(255,68,68,0.25)}
    .signatures-row{display:flex;gap:1rem;flex-wrap:wrap;margin-top:0.75rem}
    .sig-item{flex:1;min-width:200px;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:8px;padding:0.6rem 0.85rem}
    .sig-label{font-size:0.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:3px}
    .sig-value{font-family:monospace;font-size:0.75rem;color:#c084fc;word-break:break-all}
    .sig-empty{font-size:0.75rem;color:var(--muted);font-style:italic}
    .actions-row{display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.85rem}
    .btn-sm{padding:5px 14px;border-radius:8px;font-size:0.78rem;font-weight:600;cursor:pointer;border:none;font-family:'Inter',sans-serif;transition:all 0.2s}
    .btn-approve{background:rgba(0,230,118,0.1);color:#00e676;border:1px solid rgba(0,230,118,0.2)}
    .btn-approve:hover{background:rgba(0,230,118,0.2)}
    .btn-reject{background:rgba(255,68,68,0.1);color:#ff4444;border:1px solid rgba(255,68,68,0.2)}
    .btn-reject:hover{background:rgba(255,68,68,0.2)}
    .btn-copy{background:rgba(157,80,187,0.1);color:#c084fc;border:1px solid rgba(157,80,187,0.2)}
    .form-input{background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:6px 10px;color:var(--text);font-size:0.82rem;font-family:monospace;outline:none;transition:all 0.2s;width:100%;margin-top:4px}
    .form-input:focus{border-color:#00e676;box-shadow:0 0 0 3px rgba(0,230,118,0.1)}
    .empty-state{text-align:center;padding:3rem;color:var(--muted)}
    .hash-step{display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;padding:0.5rem 0;border-bottom:1px solid rgba(255,255,255,0.04)}
    .step-num{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0}
</style>

<div class="page-heading">Transferts de <span>Propriété</span></div>
<div style="color:var(--muted);font-size:0.85rem;margin-bottom:1.75rem">Double validation requise — Signature admin + signature acheteur</div>

{{-- Explication --}}
<div style="background:rgba(245,197,24,0.06);border:1px solid rgba(245,197,24,0.2);border-radius:14px;padding:1.25rem 1.5rem;margin-bottom:1.75rem">
    <div style="font-size:0.88rem;font-weight:700;color:#f5c518;margin-bottom:0.5rem">⛓ Comment fonctionne le transfert ?</div>
    <div style="display:flex;flex-direction:column;gap:0.35rem">
        <div class="hash-step"><span class="step-num" style="background:rgba(245,197,24,0.2);color:#f5c518">1</span> Le gestionnaire initie la demande de transfert</div>
        <div class="hash-step"><span class="step-num" style="background:rgba(0,212,255,0.2);color:#00d4ff">2</span> L'admin signe avec son wallet MetaMask (signature cryptographique)</div>
        <div class="hash-step"><span class="step-num" style="background:rgba(0,230,118,0.2);color:#00e676">3</span> L'acheteur reçoit un lien et signe avec son propre wallet</div>
        <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;padding:0.5rem 0"><span class="step-num" style="background:rgba(157,80,187,0.2);color:#c084fc">✓</span> Transfert finalisé — double signature enregistrée</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Transferts en cours</div>
        <span style="font-size:0.75rem;color:var(--muted)">{{ $transfers->count() }} transfert(s)</span>
    </div>
    <div class="panel-body">
        @if($transfers->isEmpty())
        <div class="empty-state">
            <div style="font-size:2.5rem;margin-bottom:0.75rem">🔄</div>
            <div>Aucun transfert en cours</div>
            <div style="font-size:0.78rem;margin-top:0.5rem">Initiez un transfert depuis la fiche d'un véhicule</div>
        </div>
        @else
        @foreach($transfers as $t)
        <div class="transfer-card">
            <div class="transfer-header">
                <div>
                    <div class="transfer-vehicle">🚗 {{ $t->vehicle->brand }} {{ $t->vehicle->model }} — {{ $t->vehicle->plate }}</div>
                    <div class="transfer-buyer">Acheteur : {{ $t->buyer_name }} ({{ $t->buyer_email }})</div>
                    @if($t->price) <div style="font-size:0.82rem;color:#f5c518;margin-top:2px">Prix : {{ number_format($t->price,2,',',' ') }} €</div> @endif
                    <div style="font-size:0.72rem;color:var(--muted);margin-top:2px">Demandé par {{ $t->requestedBy->name }} le {{ $t->created_at->format('d/m/Y') }}</div>
                </div>
                <span class="status-badge status-{{ $t->status }}">{{ $t->status_label }}</span>
            </div>

            {{-- Signatures --}}
            <div class="signatures-row">
                <div class="sig-item">
                    <div class="sig-label">Signature Admin</div>
                    @if($t->admin_signature)
                    <div class="sig-value">{{ Str::limit($t->admin_signature, 40) }}</div>
                    <div style="font-size:0.68rem;color:#00e676;margin-top:3px">✅ Signé</div>
                    @else
                    <div class="sig-empty">En attente...</div>
                    @endif
                </div>
                <div class="sig-item">
                    <div class="sig-label">Signature Acheteur</div>
                    @if($t->buyer_signature)
                    <div class="sig-value">{{ Str::limit($t->buyer_signature, 40) }}</div>
                    <div style="font-size:0.68rem;color:#00e676;margin-top:3px">✅ Signé</div>
                    @else
                    <div class="sig-empty">En attente...</div>
                    @endif
                </div>
                @if($t->blockchain_tx_hash)
                <div class="sig-item">
                    <div class="sig-label">Hash Blockchain</div>
                    <div class="sig-value">{{ Str::limit($t->blockchain_tx_hash, 40) }}</div>
                </div>
                @endif
            </div>

            {{-- Actions admin --}}
            @if(auth()->user()->role === 'super_admin' && $t->status === 'pending')
            <form method="POST" action="{{ route('transfers.approve', $t) }}" id="approve-form-{{ $t->id }}" class="actions-row" style="flex-direction:column;align-items:flex-start;gap:0.5rem">
                @csrf
                <div style="font-size:0.78rem;color:var(--muted);font-weight:600">Votre signature wallet (MetaMask) :</div>
                <div style="display:flex;gap:0.5rem;width:100%">
                    <input type="text" name="admin_signature" id="sig-input-{{ $t->id }}" class="form-input" placeholder="0x... — cliquez 'Signer' pour auto-remplir" required>
                    <button type="button" onclick="signTransfer({{ $t->id }}, '{{ $t->vehicle->vin }}')" class="btn-sm btn-copy" style="flex-shrink:0">🦊 Signer</button>
                </div>
                <div style="display:flex;gap:0.5rem">
                    <button type="submit" class="btn-sm btn-approve">✅ Approuver</button>
                    <button type="button" class="btn-sm btn-reject" onclick="event.preventDefault();document.getElementById('reject-{{ $t->id }}').submit()">✗ Rejeter</button>
                </div>
            </form>
            <form id="reject-{{ $t->id }}" method="POST" action="{{ route('transfers.reject', $t) }}" style="display:none">@csrf</form>
            @endif

            {{-- Lien acheteur --}}
            @if($t->status === 'admin_approved')
            <div class="actions-row" style="flex-direction:column;align-items:flex-start">
                <div style="font-size:0.78rem;color:var(--muted)">Lien à envoyer à l'acheteur :</div>
                <div style="display:flex;gap:0.5rem;width:100%">
                    <input type="text" class="form-input" value="{{ route('transfers.public-sign', $t) }}" readonly id="buyer-link-{{ $t->id }}">
                    <button class="btn-sm btn-copy" onclick="copyText('buyer-link-{{ $t->id }}', this)">📋 Copier</button>
                </div>
            </div>
            @endif
        </div>
        @endforeach
        @endif
    </div>
</div>

<script>
async function signTransfer(transferId, vin) {
    if (!window.ethereum) { alert('MetaMask requis pour signer.'); return; }
    try {
        const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
        const message  = `AutoChain Emma+ — Approbation transfert véhicule VIN:${vin} — ID:${transferId} — ${new Date().toISOString()}`;
        const signature = await window.ethereum.request({
            method: 'personal_sign',
            params: [message, accounts[0]],
        });
        document.getElementById('sig-input-' + transferId).value = signature;
        alert('✅ Signature générée ! Cliquez "Approuver" pour valider.');
    } catch(e) {
        if (e.code !== 4001) alert('Erreur : ' + e.message);
    }
}

function copyText(inputId, btn) {
    const input = document.getElementById(inputId);
    navigator.clipboard.writeText(input.value).then(() => {
        btn.textContent = '✅ Copié';
        setTimeout(() => btn.textContent = '📋 Copier', 2000);
    });
}
</script>
</x-app-layout>
