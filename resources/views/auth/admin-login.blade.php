<x-guest-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    
    <style>
        .admin-auth-card { 
            background: #1e293b; color: white; border-radius: 28px; 
            padding: 3.5rem; width: 450px; max-width: 800px; margin: auto;
        }

        body{
            background: #1e293b;
            font-family: 'Inter', sans-serif;
            display: flex; align-items: center;justify-content: center;
        }
        .form-control { 
            background: #334155; border: 1px solid #475569; color: white;
            border-radius: 12px; padding: 12px;
        }
        .form-control:focus { background: #334155; color: white; border-color: #6366f1; box-shadow: none; }
        .btn-admin { 
            background: #6366f1; border: none; border-radius: 12px; 
            padding: 14px; font-weight: 700; width: 100%; color: white;
        }
        .btn-admin:hover { background: #4f46e5; }
    </style>

    <div class="admin-auth-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex p-3 bg-white bg-opacity-10 rounded-circle mb-3">
                <i class="material-icons-round text-info fs-1">shield</i>
            </div>
            <h2 class="fw-bold">Terminal Admin</h2>
            <p class="text-secondary small">Autenticação de Segurança Nível 1</p>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-uppercase fw-bold opacity-50">E-mail Corporativo</label>
                <input type="email" name="email" class="form-control" required autofocus />
            </div>
            
            <div class="mb-4">
                <label class="form-label small text-uppercase fw-bold opacity-50">Senha de Acesso</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password" />
            </div>

            <button type="submit" class="btn-admin">Acessar Painel de Controle</button>
            
            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-secondary small text-decoration-none">← Voltar ao portal</a>
            </div>
        </form>
    </div>
</x-guest-layout>
