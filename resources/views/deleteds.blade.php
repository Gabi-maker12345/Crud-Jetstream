<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestão de Utilizadores</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="dashboard-wrapper">
    <header class="main-header">
        <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
            <div class="container-fluid">
                <div class="brand">
                    <div class="brand-logo"><i class="material-icons-round">account_circle</i></div>
                    <h1 class="brand-title">Painel dos <span style="color: #a8a4a4;">deletados</span></h1>
                </div>

                <div class="ms-auto d-flex align-items-center">
                    <div class="text-end d-none d-sm-block me-3">
                        <div class="fw-bold mb-0" style="font-size: 0.9rem;">{{ auth()->user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Sair</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-fluid py-4">
        <div class="content-card shadow-sm p-4">
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <h2 class="section-title">Lista de usuários deletados</h2>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Identidade</th>
                            <th>Localização</th>
                            <th>Contato</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($trash->count() == 0)
                            <div class="alert alert-info text-center mt-4">
                                <i class="material-icons-round align-middle me-2">info</i>
                                Nenhum usuário deletado encontrado.
                            </div>
                        @else
                        @foreach($trash as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-table me-3">{{ substr($user->name, 0, 1) }}</div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-soft-primary"><i class="material-icons-round">place</i> {{ $user->location }}</span></td>
                            <td>{{ $user->number }}</td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-action" title="Restaurar">
                                            <i class="material-icons-round">settings_backup_restore</i>
                                        </button>
                                    </form>

                                    <button class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#forceDeleteModal{{ $user->id }}">
                                        <i class="material-icons-round">dangerous</i>
                                    </button>
                                </div>

                                <div class="modal fade" id="forceDeleteModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-body text-center p-5">
                                                <h4 class="fw-bold">Ação Irreversível!</h4>
                                                <p>Deseja apagar <strong>{{ $user->name }}</strong> para sempre?</p>
                                                <form action="{{ route('users.forceDelete', $user->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Sim, Apagar Permanentemente</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>