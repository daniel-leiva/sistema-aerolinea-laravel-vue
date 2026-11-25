<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <title>Inicio</title>
</head>
<body>

    <nav class="navbar navbar-dark sticky-top bg-dark" style="border: solid gray 1px;">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <img src="/imagenes/logo-avion.png" alt="" style="width: 40px; height:40px;">
    </div>
    </nav>
    <div class="collapse" id="navbarToggleExternalContent">
    <div class="bg-dark p-4">
        <div class="navbar-nav">
            <button class="btn btn-secondary" style="border: solid black 1px; margin-bottom:2px;">
                <a class="nav-link" href="/lista_vuelos">Lista Vuelos</a>
            </button>
            <button class="btn btn-secondary" style="border: solid black 1px; margin-bottom:2px;">
                <a class="nav-link btn bnt-secondary" href="/vuelos_reservados">Vuelos Reservados</a>
            </button>
        </div>
    </div>
    </div>

    <div class="container container-fluid">
        <div class="row">
            <div class="col-6">
                <div class="row">
                    <div class="col-6">
                        <img src="/imagenes/servicios.jpg" alt="" style="width: 100%; height:250px;">
                    </div>
                    <div class="col-6">
                        <img src="/imagenes/caracteristicas.jpg" alt="" style="width: 100%; height:250px;">
                    </div>
                </div>
                <div class="row">
                    <p>
                    Somos una empresa 100% guatemalteca que desde hace más de 50 años nos dedicamos a satisfacer las necesidades de transporte aéreo de nuestros clientes, prestando servicios de aviación comercial y privada a nivel nacional e internacional.

                    TAG Airlines fue fundada en 1961 como una empresa familiar, siendo la compañía pionera de la aviación civil en Guatemala. En 1972, TAG rompió el monopolio de la entonces empresa estatal Aviateca, al incorporar a su flota un DC3.

                    Fue la primera empresa guatemalteca certificada como Operador Aéreo bajo las regulaciones de Aviación Civil y fundadora de la Asociación de Líneas Aéreas y Gremial de Líneas Aéreas de Carga de la Cámara de Industria, entre otras.
                    </p>
                </div>
                <div class="row">
                    <div class="col-6">
                        <img src="/imagenes/servicios.jpg" alt="" style="width: 100%; height:250px;">
                    </div>
                    <div class="col-6">
                        <img src="/imagenes/caracteristicas.jpg" alt="" style="width: 100%; height:250px;">
                    </div>
                </div>
            </div>
            <div class="col-lg">
                <img src="/imagenes/aerolinea-portada1.jpg" alt="" style="width: 100%; height:350px;">
                <img src="/imagenes/aerolinea-portada1.jpg" alt="" style="width: 100%; height:350px;">
            </div>
        </div>
    </div>

    <footer class="d-flex sticky-bottom justify-content-between align-items-center py-3 border-top" style="background-color: #212529; color: white;">
        <div class="col-md-4 d-flex align-items-center">
            <img src="/imagenes/logo-avion.png" alt="" style="width:40px; height:40px;">
        <span class="mb-3 mb-md-0 text-muted">© 2022 Company, Inc</span>
        </div>

        <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
            <li class="ms-3">Redes Sociales:</li>
            <li class="ms-3">
                <a href="https://www.facebook.com/" target="_blank"><i class="bi bi-facebook"></i></a>
            </li>
            <li class="ms-3">
                <a href="https://www.instagram.com/" target="_blank"><i class="bi bi-instagram"></i></a>
            </li>
            <li class="ms-3">
                <a href="#"><i class="bi bi-twitter"></i></a>
            </li>
        </ul>
    </footer>

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
<script>
    Vue.createApp({

    }).mount('#app')
</script>
</body>
</html>