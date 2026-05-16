<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestão de Disciplinas</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons+Round">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --main-green: #16a34a; --soft-green: #dcfce7; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .navbar-custom { background: white; border-bottom: 2px solid var(--main-green); }
        .brand-logo i { color: var(--main-green); font-size: 2rem; }
        .btn-primary { background-color: var(--main-green); border: none; }
        .btn-primary:hover { background-color: #15803d; }
        .section-title { color: #1e293b; font-weight: 700; border-left: 5px solid var(--main-green); padding-left: 15px; }
        .custom-table thead { background: var(--soft-green); color: #166534; }
        .badge-subject { background: var(--soft-green); color: var(--main-green); padding: 5px 12px; border-radius: 20px; font-weight: 600; }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top mb-4">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <div class="brand-logo me-2"><i class="material-icons-round">auto_stories</i></div>
                <h4 class="mb-0 fw-bold">Gestão de <span style="color: var(--main-green)">Disciplinas</span></h4>
            </div>
            <a href="http://127.0.0.1:8000/admin/usuarios" class="btn btn-sm btn-outline-secondary ms-auto">Voltar ao Painel</a>
        </div>
    </nav>

    <main class="container">
        <div class="card border-0 shadow-sm p-4">
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <h2 class="section-title">Disciplinas Ativas</h2>
                </div>
                <div class="col-md-6 text-md-end">
                    <button class="btn btn-primary d-flex align-items-center ms-auto" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                        <i class="material-icons-round me-1">add_circle</i> Nova Disciplina
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Nome da Disciplina</th>
                            <th>Data de Criação</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                        <tr>
                            <td><span class="badge-subject">{{ $subject->SubjectName }}</span></td>
                            <td class="text-muted small">{{ $subject->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0">
                                        <i class="material-icons-round">delete_forever</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Nenhuma disciplina cadastrada.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('subjects.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Cadastrar Nova Disciplina</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Nome da Disciplina</label>
                        <input type="text" name="SubjectName" class="form-control" placeholder="Ex: Matemática, Programação..." required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Disciplina</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
