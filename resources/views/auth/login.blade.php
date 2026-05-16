<x-guest-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; display: flex; align-items: center; min-height: 100vh; justify-content: center; }
        .auth-card { background: white; border-radius: 24px; padding: 3rem; box-shadow: 0 20px 40px rgba(0,0,0,0.05); width: 450px; max-width: 420px; margin: auto; border: 1px solid #f1f5f9; }
        .icon-circle { width: 64px; height: 64px; background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
        .btn-auth { background: #4f46e5; color: white; border-radius: 12px; padding: 14px; font-weight: 700; width: 100%; border: none; }
    </style>

    <div class="auth-card">
        <div class="icon-circle"><i class="material-icons-round fs-2">login</i></div>
        <h2 class="text-center fw-bold mb-2">Acesso Aluno</h2>
        
        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus />
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Senha</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password" />
            </div>
            <button type="submit" class="btn-auth shadow">Entrar no Painel</button>
            
            <div class="mt-4 text-center small">
                <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Criar Conta</a>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ url('/') }}" class="text-secondary small text-decoration-none">← Voltar ao portal</a>
            </div>
        </form>
    </div>
</x-guest-layout>