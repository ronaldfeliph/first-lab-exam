<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Characters') }}</title>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </head>
    <body>
        <nav class="nav-bar bg-light p-3">
            <h1>Character Dictionary</h1>
        </nav>

        <div class="container mt-5">
             @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <div class="justify-content-center mb-3">
                <h2 class="fw-bold mb-3">Characters</h2>
                <a href="/characters/create" class="btn btn-outline-dark"><i class="bi bi-plus-circle"></i> Create Character</a>
            </div>
            <div class="row">
                @foreach($character as $c)
                <div class="col-md-12 mb-4">
                <div class="card shadow-sm mb-1">
                    <div class="card-body p-4">
                        <h3>{{ $c->name }}
                            <div class="dropdown float-end">
                            <button class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown">Actions</button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/characters/{{ $c->id }}/edit">Edit</a>
                                </li>
                                <li>
                                    <form action="/characters/{{ $c->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item">Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        </h3>
                        <h5 class="mb-2 text-secondary">{{ $c->power }}</h5>
                        <p>{{ $c->universe }}</p>
                    </div>
                </div>
                </div>
                @endforeach
            </div>
        </div>
    </body>
</html>
