<x-guest-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .reg-card { background: white; border-radius: 28px; padding: 3rem; box-shadow: 0 20px 40px rgba(0,0,0,0.04); width: 100%; max-width: 580px; margin: auto; }
        .form-control { border-radius: 12px; padding: 11px 15px; border: 1.5px solid #e2e8f0; }
        .btn-reg { background: #4f46e5; color: white; border-radius: 12px; padding: 14px; font-weight: 700; width: 100%; border: none; }
    </style>

    <div class="reg-card">
        <h2 class="fw-bold text-center mb-4">Crie sua Conta</h2>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="small fw-bold text-muted">Nome Completo</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required />
                </div>
                <div class="col-md-12">
                    <label class="small fw-bold text-muted">E-mail</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required />
                </div>
                <div class="col-md-6">
                    <label class="small fw-bold text-muted">Localização</label>
                    <input type="text" name="location" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label class="small fw-bold text-muted">Telefone</label>
                    <input type="text" name="number" class="form-control" required />
                </div>
                <div class="col-md-12">
                    <label class="small fw-bold text-muted">Senha</label>
                    <input type="password" name="password" class="form-control" required autocomplete="new-password" />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="small fw-bold text-muted">Confirmar Senha</label>
                    <input type="password" name="password_confirmation" class="form-control" required />
                </div>
            </div>
            <button type="submit" class="btn-reg shadow-sm">Finalizar Cadastro</button>
        </form>
    </div>
</x-guest-layout>