<x-app-layout>
<x-slot name="title">Gestion Utilisateurs</x-slot>
<style>
    .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; }
    .page-heading { font-family:'Space Grotesk',sans-serif; font-size:1.6rem; font-weight:700; }
    .page-heading span { background:linear-gradient(135deg,#9d50bb,#ff4d8d); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
    .panel-header { padding:1.1rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
    .panel-title { font-size:0.92rem; font-weight:700; display:flex; align-items:center; gap:0.6rem; }
    .panel-dot { width:8px; height:8px; border-radius:50%; }
    .table { width:100%; border-collapse:collapse; }
    .table th { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; padding:0 1.5rem 0.75rem; text-align:left; font-weight:600; }
    .table td { padding:0.9rem 1.5rem; border-top:1px solid rgba(255,255,255,0.04); font-size:0.85rem; vertical-align:middle; }
    .table tr:hover td { background:rgba(157,80,187,0.04); }
    .avatar { width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg,#9d50bb,#6e30a0); display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; }
    .role-select { background:rgba(255,255,255,0.03); border:1px solid var(--border); border-radius:8px; padding:5px 10px; color:var(--text); font-size:0.82rem; font-family:'Inter',sans-serif; outline:none; cursor:pointer; }
    .role-select:focus { border-color:var(--purple); }
    .role-select option { background:#1a1230; }
    .btn-save { padding:5px 12px; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; border:1px solid rgba(0,230,118,0.3); background:rgba(0,230,118,0.1); color:#00e676; transition:all 0.2s; }
    .btn-save:hover { background:rgba(0,230,118,0.2); }
    .btn-del  { padding:5px 12px; border-radius:8px; font-size:0.75rem; font-weight:600; cursor:pointer; border:1px solid rgba(255,68,68,0.2); background:rgba(255,68,68,0.1); color:#ff4444; transition:all 0.2s; }
    .btn-del:hover { background:rgba(255,68,68,0.25); }
    .you-badge { font-size:0.65rem; background:rgba(157,80,187,0.15); color:#c084fc; border:1px solid rgba(157,80,187,0.25); border-radius:20px; padding:2px 8px; margin-left:6px; }
    .admin-notice { background:rgba(157,80,187,0.08); border:1px solid rgba(157,80,187,0.2); border-radius:12px; padding:1rem 1.25rem; font-size:0.85rem; color:#c084fc; margin-bottom:1.5rem; }
</style>

<div class="page-header">
    <div>
        <div class="page-heading">Gestion des <span>Utilisateurs</span></div>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px">{{ $users->count() }} compte(s) enregistré(s)</div>
    </div>
</div>

<div class="admin-notice">
    👑 Accès Super Admin — Vous pouvez modifier les rôles et supprimer les comptes utilisateurs.
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title"><span class="panel-dot" style="background:#9d50bb;box-shadow:0 0 8px #9d50bb"></span> Tous les utilisateurs</div>
        <span style="font-size:0.78rem;color:var(--muted)">{{ $users->count() }} utilisateur(s)</span>
    </div>
    <table class="table">
        <thead><tr>
            <th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Inscrit le</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @foreach($users as $user)
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:0.75rem">
                    <div class="avatar">{{ strtoupper(substr($user->name,0,2)) }}</div>
                    <div>
                        <div style="font-weight:600">{{ $user->name }}
                            @if($user->id === auth()->id())<span class="you-badge">Vous</span>@endif
                        </div>
                    </div>
                </div>
            </td>
            <td style="color:var(--muted)">{{ $user->email }}</td>
            <td>
                <form method="POST" action="{{ route('users.update', $user) }}" style="display:flex;align-items:center;gap:0.5rem">
                    @csrf @method('PUT')
                    <select name="role" class="role-select">
                        <option value="super_admin"  {{ $user->role=='super_admin'  ? 'selected':'' }}>👑 Super Admin</option>
                        <option value="gestionnaire" {{ $user->role=='gestionnaire' ? 'selected':'' }}>🚗 Gestionnaire</option>
                        <option value="chauffeur"    {{ $user->role=='chauffeur'    ? 'selected':'' }}>🧑‍✈️ Chauffeur</option>
                        <option value="garagiste"    {{ $user->role=='garagiste'    ? 'selected':'' }}>🔧 Garagiste</option>
                        <option value="auditeur"     {{ $user->role=='auditeur'     ? 'selected':'' }}>🔍 Auditeur</option>
                    </select>
                    <button type="submit" class="btn-save">✓</button>
                </form>
            </td>
            <td style="color:var(--muted);font-size:0.8rem">{{ $user->created_at->format('d/m/Y') }}</td>
            <td>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-del">🗑 Supprimer</button>
                </form>
                @else
                <span style="color:var(--muted);font-size:0.78rem">—</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
