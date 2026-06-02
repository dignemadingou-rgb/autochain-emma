<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoChain Emma+ — Vérification Publique</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{--bg:#080612;--card:#1a1230;--border:rgba(157,80,187,0.2);--purple:#9d50bb;--text:#e8e0f5;--muted:#6b5f8a}
        body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem}
        .logo{font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:700;background:linear-gradient(135deg,#9d50bb,#00d4ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;text-align:center;margin-bottom:0.5rem}
        .subtitle{color:var(--muted);font-size:0.9rem;text-align:center;margin-bottom:2.5rem}
        .card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:520px}
        .card-title{font-size:1.1rem;font-weight:700;margin-bottom:0.5rem}
        .card-sub{font-size:0.82rem;color:var(--muted);margin-bottom:1.75rem}
        .form-group{display:flex;flex-direction:column;gap:0.4rem;margin-bottom:1.25rem}
        .form-label{font-size:0.78rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em}
        .form-input{background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:0.85rem 1rem;color:var(--text);font-size:0.95rem;font-family:'Inter',sans-serif;outline:none;transition:all 0.25s;width:100%}
        .form-input:focus{border-color:#9d50bb;box-shadow:0 0 0 3px rgba(157,80,187,0.1)}
        .form-input::placeholder{color:var(--muted)}
        .btn{width:100%;background:linear-gradient(135deg,#9d50bb,#6e30a0);color:white;border:none;border-radius:10px;padding:0.9rem;font-size:0.95rem;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.2s}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(157,80,187,0.4)}
        .info-box{background:rgba(157,80,187,0.06);border:1px solid rgba(157,80,187,0.2);border-radius:12px;padding:1rem 1.25rem;margin-top:1.5rem;font-size:0.82rem;color:var(--muted)}
        .back-link{color:var(--muted);text-decoration:none;font-size:0.82rem;margin-top:1.5rem;display:inline-flex;align-items:center;gap:0.4rem;transition:color 0.2s}
        .back-link:hover{color:var(--text)}
        .badge{display:inline-flex;align-items:center;gap:5px;background:rgba(0,230,118,0.1);border:1px solid rgba(0,230,118,0.2);border-radius:20px;padding:3px 10px;font-size:0.7rem;color:#00e676;margin-bottom:1.5rem}
    </style>
</head>
<body>
    <div class="logo">⛓ AutoChain Emma+</div>
    <div class="subtitle">Système de vérification certifié blockchain</div>

    <div class="card">
        <div class="badge"><span style="width:6px;height:6px;border-radius:50%;background:#00e676;display:inline-block"></span> Accès Public — Lecture seule</div>
        <div class="card-title">🔍 Vérifier l'historique d'un véhicule</div>
        <div class="card-sub">Entrez le numéro VIN du véhicule pour consulter son historique certifié blockchain (kilométrage, maintenances, documents).</div>

        <form method="GET" action="{{ route('audit.show', '__VIN__') }}" id="search-form">
            <div class="form-group">
                <label class="form-label">Numéro VIN</label>
                <input type="text" id="vin-input" class="form-input" placeholder="Ex: VF1RFD00H00000000" maxlength="17" style="text-transform:uppercase" required>
            </div>
            <button type="submit" class="btn">🔍 Consulter l'historique</button>
        </form>

        <div class="info-box">
            <strong style="color:var(--text)">ℹ️ Données disponibles en lecture seule :</strong>
            <ul style="margin-top:0.5rem;padding-left:1.25rem;display:flex;flex-direction:column;gap:0.3rem">
                <li>Historique complet des maintenances certifiées</li>
                <li>Relevés kilométriques horodatés (anti-fraude)</li>
                <li>Statut des certifications blockchain</li>
                <li>Informations générales du véhicule</li>
            </ul>
        </div>
    </div>

    <a href="{{ route('login') }}" class="back-link">← Espace gestionnaire</a>

    <script>
    document.getElementById('search-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const vin = document.getElementById('vin-input').value.trim().toUpperCase();
        if (!vin) return;
        window.location.href = '{{ route('audit.search') }}'.replace('audit', 'audit') + '/' + vin;
    });
    </script>
</body>
</html>
