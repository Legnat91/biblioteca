<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de biblioteca</title>
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>

<body class="library-page">
    <main class="layout">
        <div class="shell">
            <header class="hero">
                <p class="eyebrow">Biblioteca</p>
                <h1>Gestion de prestamos y devoluciones</h1>
                <p class="hero-text">
                    Registra movimientos de libros y consulta el historial reciente de la biblioteca.
                </p>
            </header>

            <div class="content-stack">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <p class="alert-title">Se ha producido un error:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-form">
                    <h2>Registrar movimiento</h2>
                    <p class="card-text">Introduce el usuario, su PIN y el libro para registrar un prestamo o una devolucion.</p>

                    <form method="POST" action="{{ route('library.process') }}" class="form-stack">
                        @csrf

                        <div class="field">
                            <label for="name">Nombre</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="field">
                            <label for="password">PIN</label>
                            <input id="password" type="password" name="password" required>
                        </div>

                        <div class="field">
                            <label for="book">Libro</label>
                            <input id="book" type="text" name="book" value="{{ old('book') }}" required>
                        </div>

                        <div class="action-grid">
                            <button class="button button-primary" type="submit" name="action" value="prestamo">
                                Prestar
                            </button>

                            <button class="button button-secondary" type="submit" name="action" value="devolucion">
                                Devolver
                            </button>
                        </div>
                    </form>
                </div>

                <div class="counter-panel">
                    <div>
                        <p class="section-tag">Contador</p>
                        <p class="counter-title">Libros prestados</p>
                        <p class="counter-subtitle">
                            @if ($userSelect)
                                Usuario: {{ $userSelect->name }}
                            @else
                                Selecciona un usuario para ver su contador actual
                            @endif
                        </p>
                    </div>
                    <p class="counter-number">{{ $userSelect?->lends ?? 0 }}</p>
                </div>

                <div class="lists-grid">
                    <div class="card">
                        <div class="card-head">
                            <div>
                                <p class="section-tag section-tag-green">Lista</p>
                                <h2>Prestamos</h2>
                            </div>
                            <span class="badge badge-green">{{ $lends->count() }}</span>
                        </div>

                        @if ($lends->isEmpty())
                            <p class="empty-state">No hay prestamos registrados.</p>
                        @else
                            <ul class="history-list">
                                @foreach ($lends as $lend)
                                    <li class="history-item">
                                        <p class="history-name">{{ $lend->user?->name ?? 'Usuario desconocido' }}</p>
                                        <p class="history-book">{{ $lend->book }}</p>
                                        <p class="history-date">{{ optional($lend->date)->format('d/m/Y H:i:s') }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <div>
                                <p class="section-tag section-tag-blue">Lista</p>
                                <h2>Devoluciones</h2>
                            </div>
                            <span class="badge badge-blue">{{ $returns->count() }}</span>
                        </div>

                        @if ($returns->isEmpty())
                            <p class="empty-state">No hay devoluciones registradas.</p>
                        @else
                            <ul class="history-list">
                                @foreach ($returns as $return)
                                    <li class="history-item">
                                        <p class="history-name">{{ $return->user?->name ?? 'Usuario desconocido' }}</p>
                                        <p class="history-book">{{ $return->book }}</p>
                                        <p class="history-date">{{ optional($return->date)->format('d/m/Y H:i:s') }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
