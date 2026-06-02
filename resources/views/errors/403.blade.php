<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Accès refusé</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{background:#080612;color:#e8e0f5;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
        .card{text-align:center;max-width:480px}
        .code{font-family:'Space Grotesk',sans-serif;font-size:6rem;font-weight:700;background:linear-gradient(135deg,#ff4444,#9d50bb);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
        .title{font-size:1.4rem;font-weight:700;margin:1rem 0 0.5rem}
        .msg{color:#6b5f8a;font-size:0.9rem;margin-bottom:2rem}
        .role-badge{display:inline-flex;align-items:center;gap:0.5rem;background:rgba(255,68,68,0.1);border:1px solid rgba(255,68,68,0.25);border-radius:10px;padding:0.6rem 1rem;font-size:0.82rem;color:#ff6666;margin-bottom:1.75rem}
        .btn{display:inline-flex;align-items:center;gap:0.5rem;background:linear-gradient(135deg,#9d50bb,#6e30a0);color:white;border:none;border-radius:10px;padding:0.75rem 1.5rem;font-size:0.9rem;font-weight:700;text-decoration:none;cursor:pointer;transition:all 0.2s;font-family:'Inter',sans-serif}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(157,80,187,0.4)}
        .btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.1);color:#6b5f8a;margin-left:0.75rem}
        .btn-ghost:hover{background:rgba(255,255,255,0.05);box-shadow:none;color:#e8e0f5}
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size:4rem;margin-bottom:1rem">🔒</div>
        <div class="code">403</div>
        <div class="title">Accès refusé</div>
        <div class="msg">Vous n'avez pas les permissions nécessaires pour accéder à cette ressource.</div>
        <div class="role-badge">
            ⚠️ Votre rôle : <strong>{{ auth()->check() ? ucfirst(str_replace('_',' ', auth()->user()->role)) : 'Non connecté' }}</strong>
        </div>
        <div>
            <a href="{{ url()->previous() }}" class="btn">← Retour</a>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost">🏠 Tableau de bord</a>
        </div>
    </div>
</body>
</html>
