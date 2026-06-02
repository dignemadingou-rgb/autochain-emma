<x-app-layout>
<x-slot name="title">Intervention — {{ $maintenance->type_label }}</x-slot>
<style>
    .back-link { display:inline-flex; align-items:center; gap:0.5rem; color:var(--muted); text-decoration:none; font-size:0.85rem; margin-bottom:1.5rem; }
    .back-link:hover { color:var(--text); }
    .detail-grid { display:grid; grid-template-columns:1fr 320px; gap:1.5rem; }
    @media(max-width:900px){ .detail-grid { grid-template-columns:1fr; } }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; margin-bottom:1.25rem; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .panel-body { padding:1.25rem 1.5rem; }
    .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .info-item { background:rgba(255,255,255,0.02); border:1px solid var(--border); border-radius:10px; padding:0.85rem 1rem; }
    .info-label { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.35rem; }
    .info-value { font-size:0.92rem; font-weight:600; color:var(--text); }
    .hero { background:linear-gradient(135deg,rgba(245,197,24,0.1),rgba(157,80,187,0.05)); border:1px solid rgba(245,197,24,0.2); border-radius:16px; padding:1.75rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:1.25rem; }
    .hero-icon { font-size:3rem; }
    .hero-title { font-family:'Space Grotesk',sans-serif; font-size:1.4rem; font-weight:700; }
    .hero-sub { color:var(--muted); font-size:0.85rem; margin-top:4px; }
    .bc-card { background:rgba(245,197,24,0.06); border:1px solid rgba(245,197,24,0.2); border-radius:12px; padding:1rem; }
    .bc-hash { font-family:monospace; font-size:0.78rem; color:#f5c518; word-break:break-all; margin-top:6px; }
    .action-btn { display:flex; align-items:center; gap:0.6rem; padding:0.75rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all 0.2s; width:100%; margin-bottom:0.6rem; }
    .btn-back { background:rgba(157,80,187,0.1); color:#c084fc; border:1px solid rgba(157,80,187,0.2); }
    .btn-del  { background:rgba(255,68,68,0.1); color:#ff4444; border:1px solid rgba(255,68,68,0.2); }
</style>

<a href="{{ route('maintenances.index') }}" class="back-link">← Retour au registre</a>

<div class="hero">
    <div class="hero-icon">🔧</div>
    <div>
        <div class="hero-title">{{ $maintenance->type_label }}</div>
        <div class="hero-sub">{{ $maintenance->vehicle->brand }} {{ $maintenance->vehicle->model }} — {{ $maintenance->vehicle->plate }}</div>
        <div style="color:var(--muted);font-size:0.82rem;margin-top:4px">{{ $maintenance->service_date->format('d/m/Y') }} · {{ $maintenance->mechanic_name }}</div>
    </div>
    <div style="margin-left:auto;text-align:right">
        <div style="font-size:1.5rem;font-weight:800;color:#f5c518">{{ number_format($maintenance->cost,2,',',' ') }} €</div>
        <div style="font-size:0.75rem;color:var(--muted)">Coût total</div>
    </div>
</div>

<div class="detail-grid">
    <div>
        <div class="panel">
            <div class="panel-header"><div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Détails de l'intervention</div></div>
            <div class="panel-body">
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">Véhicule</div><div class="info-value">{{ $maintenance->vehicle->brand }} {{ $maintenance->vehicle->model }}</div></div>
                    <div class="info-item"><div class="info-label">Plaque</div><div class="info-value" style="font-family:monospace;color:#c084fc">{{ $maintenance->vehicle->plate }}</div></div>
                    <div class="info-item"><div class="info-label">Garagiste</div><div class="info-value">{{ $maintenance->mechanic_name }}</div></div>
                    <div class="info-item"><div class="info-label">Kilométrage</div><div class="info-value" style="font-family:monospace">{{ number_format($maintenance->mileage_at_service,0,',',' ') }} km</div></div>
                    <div class="info-item"><div class="info-label">Coût</div><div class="info-value" style="color:#f5c518">{{ number_format($maintenance->cost,2,',',' ') }} €</div></div>
                    <div class="info-item"><div class="info-label">Date</div><div class="info-value">{{ $maintenance->service_date->format('d/m/Y') }}</div></div>
                </div>
                @if($maintenance->parts_replaced)
                <div style="margin-top:1rem;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:10px;padding:0.85rem 1rem">
                    <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.35rem">Pièces remplacées</div>
                    <div style="font-size:0.9rem;color:var(--text)">{{ $maintenance->parts_replaced }}</div>
                </div>
                @endif
                <div style="margin-top:1rem;background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:10px;padding:0.85rem 1rem">
                    <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.35rem">Description</div>
                    <div style="font-size:0.9rem;color:var(--text)">{{ $maintenance->description }}</div>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="panel">
            <div class="panel-header"><div class="panel-title"><span class="panel-dot" style="background:#f5c518;box-shadow:0 0 8px #f5c518"></span> Certification Blockchain</div></div>
            <div class="panel-body">
                @if($maintenance->blockchain_hash)
                <div class="bc-card">
                    <div style="font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em">Hash On-Chain</div>
                    <div class="bc-hash">{{ $maintenance->blockchain_hash }}</div>
                    <div style="font-size:0.72rem;color:#00e676;margin-top:8px">✅ Intervention certifiée immuable</div>
                </div>
                @else
                <div style="text-align:center;padding:1.5rem;color:var(--muted);font-size:0.85rem">
                    <div style="font-size:2rem;margin-bottom:0.5rem">🔗</div>
                    Non certifiée sur la blockchain
                </div>
                @endif
            </div>
        </div>
        <div class="panel">
            <div class="panel-header"><div class="panel-title"><span class="panel-dot" style="background:#00d4ff;box-shadow:0 0 8px #00d4ff"></span> Actions</div></div>
            <div class="panel-body">
                <a href="{{ route('maintenances.index') }}" class="action-btn btn-back">← Retour au registre</a>
                <form method="POST" action="{{ route('maintenances.destroy', $maintenance) }}" onsubmit="return confirm('Supprimer cette intervention ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="action-btn btn-del">🗑 Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
