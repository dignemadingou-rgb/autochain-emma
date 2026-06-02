<x-guest-layout>
<style>
    .auth-bg {
        min-height: 100vh;
        background: radial-gradient(ellipse at 20% 50%, rgba(110,48,160,0.3) 0%, transparent 60%),
                    radial-gradient(ellipse at 80% 20%, rgba(0,212,255,0.15) 0%, transparent 50%),
                    radial-gradient(ellipse at 60% 80%, rgba(255,77,141,0.1) 0%, transparent 50%),
                    #0d0a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }
    .auth-bg::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(157,80,187,0.08) 0%, transparent 70%);
        top: -200px; right: -200px;
        animation: pulse 6s ease-in-out infinite;
    }
    .auth-bg::after {
        content: '';
        position: absolute;
        width: 400px; height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0,212,255,0.06) 0%, transparent 70%);
        bottom: -100px; left: -100px;
        animation: pulse 8s ease-in-out infinite reverse;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.7; }
    }
    .auth-card {
        background: rgba(22,15,43,0.9);
        border: 1px solid rgba(157,80,187,0.3);
        border-radius: 24px;
        padding: 3rem;
        width: 100%;
        max-width: 440px;
        position: relative;
        z-index: 1;
        backdrop-filter: blur(20px);
        box-shadow: 0 0 60px rgba(157,80,187,0.2), 0 25px 50px rgba(0,0,0,0.5);
    }
    .logo-area { text-align: center; margin-bottom: 2.5rem; }
    .logo-icon {
        width: 72px; height: 72px;
        background: linear-gradient(135deg, #9d50bb, #6e30a0);
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1rem;
        box-shadow: 0 0 30px rgba(157,80,187,0.5);
    }
    .logo-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, #9d50bb, #00d4ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .logo-sub { color: #7a6d9a; font-size: 0.85rem; margin-top: 0.25rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #9d50bb;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.5rem;
    }
    .form-input {
        width: 100%;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(157,80,187,0.3);
        border-radius: 12px;
        padding: 0.85rem 1rem;
        color: #e8e0f5;
        font-size: 0.95rem;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s;
        outline: none;
    }
    .form-input:focus {
        border-color: #9d50bb;
        background: rgba(157,80,187,0.08);
        box-shadow: 0 0 0 3px rgba(157,80,187,0.15);
    }
    .form-input::placeholder { color: #4a3d6a; }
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
        margin-top: 0.5rem;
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
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(157,80,187,0.5);
    }
    .divider {
        text-align: center;
        color: #4a3d6a;
        font-size: 0.85rem;
        margin: 1.5rem 0;
        position: relative;
    }
    .divider::before, .divider::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 40%;
        height: 1px;
        background: rgba(157,80,187,0.2);
    }
    .divider::before { left: 0; }
    .divider::after { right: 0; }
    .link-register {
        text-align: center;
        color: #7a6d9a;
        font-size: 0.9rem;
    }
    .link-register a {
        color: #9d50bb;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }
    .link-register a:hover { color: #00d4ff; }
    .error-msg {
        background: rgba(255,77,141,0.1);
        border: 1px solid rgba(255,77,141,0.3);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: #ff4d8d;
        font-size: 0.85rem;
        margin-bottom: 1rem;
    }
    .remember-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }
    .remember-row input[type="checkbox"] { accent-color: #9d50bb; width: 16px; height: 16px; }
    .remember-row label { color: #7a6d9a; font-size: 0.85rem; cursor: pointer; }
    .particles {
        position: absolute;
        width: 100%; height: 100%;
        top: 0; left: 0;
        pointer-events: none;
        overflow: hidden;
    }
    .particle {
        position: absolute;
        width: 3px; height: 3px;
        border-radius: 50%;
        background: rgba(157,80,187,0.6);
        animation: float linear infinite;
    }
    @keyframes float {
        0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(-100px) rotate(720deg); opacity: 0; }
    }
</style>

<div class="auth-bg">
    <div class="particles">
        @for($i = 0; $i < 15; $i++)
        <div class="particle" style="
            left: {{ rand(0,100) }}%;
            animation-duration: {{ rand(8,20) }}s;
            animation-delay: {{ rand(0,10) }}s;
            width: {{ rand(2,5) }}px;
            height: {{ rand(2,5) }}px;
            background: {{ ['rgba(157,80,187,0.5)', 'rgba(0,212,255,0.4)', 'rgba(255,77,141,0.4)'][rand(0,2)] }};
        "></div>
        @endfor
    </div>

    <div class="auth-card">
        <div class="logo-area">
            <div class="logo-icon">⛓️</div>
            <div class="logo-title">AutoChain Emma+</div>
            <div class="logo-sub">Gestion de parc certifiée Blockchain</div>
        </div>

        @if($errors->any())
        <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Adresse Email</label>
                <input type="email" name="email" class="form-input" placeholder="vous@exemple.com" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn-primary">🔐 Se connecter</button>
        </form>

        <div class="divider">ou</div>
        <div class="link-register">
            Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
        </div>
    </div>
</div>
</x-guest-layout>
