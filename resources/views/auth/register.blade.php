<x-guest-layout>
<style>
    .auth-bg {
        min-height: 100vh;
        background: radial-gradient(ellipse at 80% 20%, rgba(110,48,160,0.3) 0%, transparent 60%),
                    radial-gradient(ellipse at 20% 80%, rgba(0,212,255,0.12) 0%, transparent 50%),
                    radial-gradient(ellipse at 50% 50%, rgba(255,77,141,0.08) 0%, transparent 60%),
                    #0d0a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .auth-card {
        background: rgba(22,15,43,0.92);
        border: 1px solid rgba(157,80,187,0.3);
        border-radius: 24px;
        padding: 3rem;
        width: 100%;
        max-width: 500px;
        position: relative;
        z-index: 1;
        backdrop-filter: blur(20px);
        box-shadow: 0 0 60px rgba(157,80,187,0.2), 0 25px 50px rgba(0,0,0,0.5);
    }
    .logo-area { text-align: center; margin-bottom: 2rem; }
    .logo-icon {
        width: 64px; height: 64px;
        background: linear-gradient(135deg, #9d50bb, #6e30a0);
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 0.75rem;
        box-shadow: 0 0 25px rgba(157,80,187,0.5);
    }
    .logo-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        background: linear-gradient(135deg, #9d50bb, #00d4ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .logo-sub { color: #7a6d9a; font-size: 0.82rem; margin-top: 0.2rem; }
    .form-group { margin-bottom: 1.1rem; }
    .form-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #9d50bb;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.45rem;
    }
    .form-input, .form-select {
        width: 100%;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(157,80,187,0.3);
        border-radius: 12px;
        padding: 0.8rem 1rem;
        color: #e8e0f5;
        font-size: 0.92rem;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s;
        outline: none;
    }
    .form-input:focus, .form-select:focus {
        border-color: #9d50bb;
        background: rgba(157,80,187,0.08);
        box-shadow: 0 0 0 3px rgba(157,80,187,0.15);
    }
    .form-input::placeholder { color: #4a3d6a; }
    .form-select option { background: #1e1438; color: #e8e0f5; }
    .role-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.6rem;
        margin-top: 0.45rem;
    }
    .role-card {
        border: 1px solid rgba(157,80,187,0.25);
        border-radius: 10px;
        padding: 0.7rem 0.8rem;
        cursor: pointer;
        transition: all 0.25s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.02);
    }
    .role-card:hover { border-color: #9d50bb; background: rgba(157,80,187,0.08); }
    .role-card input[type="radio"] { display: none; }
    .role-card.selected {
        border-color: #9d50bb;
        background: rgba(157,80,187,0.15);
        box-shadow: 0 0 12px rgba(157,80,187,0.2);
    }
    .role-icon { font-size: 1.2rem; }
    .role-name { font-size: 0.78rem; font-weight: 600; color: #e8e0f5; }
    .role-desc { font-size: 0.68rem; color: #7a6d9a; }
    .btn-primary {
        width: 100%;
        padding: 0.9rem;
        background: linear-gradient(135deg, #9d50bb, #6e30a0);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 0.75rem;
        position: relative;
        overflow: hidden;
    }
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }
    .btn-primary:hover::before { left: 100%; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(157,80,187,0.5); }
    .link-login { text-align: center; color: #7a6d9a; font-size: 0.88rem; margin-top: 1.25rem; }
    .link-login a { color: #9d50bb; text-decoration: none; font-weight: 600; }
    .link-login a:hover { color: #00d4ff; }
    .error-msg {
        background: rgba(255,77,141,0.1);
        border: 1px solid rgba(255,77,141,0.3);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: #ff4d8d;
        font-size: 0.85rem;
        margin-bottom: 1rem;
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 480px) {
        .form-row { grid-template-columns: 1fr; }
        .role-grid { grid-template-columns: 1fr; }
        .auth-card { padding: 2rem 1.5rem; }
    }
</style>

<div class="auth-bg">
    <div class="auth-card">
        <div class="logo-area">
            <div class="logo-icon">⛓️</div>
            <div class="logo-title">AutoChain Emma+</div>
            <div class="logo-sub">Créer votre compte opérateur</div>
        </div>

        @if($errors->any())
        <div class="error-msg">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-input" placeholder="Jean Dupont" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="vous@exemple.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 caractères" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmer</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Répéter" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Votre rôle dans le système</label>
                <div class="role-grid" id="roleGrid">
                    @php
                    $roles = [
                        ['value' => 'super_admin',  'icon' => '👑', 'name' => 'Super Admin',   'desc' => 'Accès total'],
                        ['value' => 'gestionnaire', 'icon' => '🚗', 'name' => 'Gestionnaire',  'desc' => 'Gestion du parc'],
                        ['value' => 'chauffeur',    'icon' => '🧑‍✈️', 'name' => 'Chauffeur',    'desc' => 'Missions & km'],
                        ['value' => 'garagiste',    'icon' => '🔧', 'name' => 'Garagiste',     'desc' => 'Maintenance'],
                        ['value' => 'auditeur',     'icon' => '🔍', 'name' => 'Auditeur',      'desc' => 'Lecture seule'],
                    ];
                    @endphp
                    @foreach($roles as $role)
                    <label class="role-card {{ old('role') === $role['value'] ? 'selected' : '' }}" onclick="selectRole(this, '{{ $role['value'] }}')">
                        <input type="radio" name="role" value="{{ $role['value'] }}" {{ old('role') === $role['value'] ? 'checked' : '' }}>
                        <span class="role-icon">{{ $role['icon'] }}</span>
                        <div>
                            <div class="role-name">{{ $role['name'] }}</div>
                            <div class="role-desc">{{ $role['desc'] }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn-primary">🚀 Créer mon compte</button>
        </form>

        <div class="link-login">
            Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</div>

<script>
function selectRole(el, val) {
    document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
}
</script>
</x-guest-layout>
