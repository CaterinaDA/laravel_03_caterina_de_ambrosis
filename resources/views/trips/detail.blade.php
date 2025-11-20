<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Travel</title>
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Smythe&display=swap"
        rel="stylesheet">
    {{-- Boostrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- icon Bootstrap CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    {{-- custom css --}}
    <link rel="stylesheet" href="/style.css">
</head>

<body>


    {{-- navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar active mx-2" href="{{ route('homepage') }}"><i class="bi bi-house-fill"></i></a>
            <button class="navbar-toggler navbar-button" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="navbar active mx-1" aria-current="page" href="{{ route('trips.index') }}">Viaggi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    {{-- navbar end --}}



    {{-- header --}}
    <header class="container-fluid header-travel">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="text-center display-1">Guida</h1>
            </div>
        </div>
    </header>
    {{-- header end --}}

    {{-- main --}}
    <main class="main-travel">
        <section class="container-fluid">
            <div class="row justify-content-evenly align-items-center">

                <div class="card mb-3  card-bg" style="max-width: 560px;">
                    <div class="row g-0 justify-content-center align-items-center">
                        <div class="col-12">
                            <img src="{{ $viaggio['img'] }}" class="img-fluid rounded-start img-custom"
                                alt="immagine di una localita'">

                            <div class="card-body">
                                <h5 class="card-title">{{ $viaggio['titolo'] }}</h5>
                                <p class="card-text">{{ $viaggio['testo'] }}</p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('trips.index') }}" class="btn btn-travel mt-3">Torna ai
                                        viaggi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </section>
    </main>
    {{-- main end --}}



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
