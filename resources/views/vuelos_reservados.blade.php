<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <title>Reservas</title>
</head>
<body>

    <!-- NavBar -->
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
                    <a class="nav-link" href="/inicio">Inicio</a>
                </button>
                <button class="btn btn-secondary" style="border: solid black 1px; margin-bottom:2px;">
                    <a class="nav-link" href="/lista_vuelos">Lista Vuelos</a>
                </button>
                <button class="btn btn-secondary" style="border: solid black 1px; margin-bottom:2px;">
                    <a class="nav-link btn bnt-secondary" href="/vuelos_reservados">Vuelos Reservados</a>
                </button>
            </div>
        </div>
    </div>
    <!-- NavBar -->

    <div id="app">
        <div class="container-fluid">
            <table class="table table-primary table-striped" style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th>Tipo de Vuelo</th>
                        <th>Fecha de Salida</th>
                        <th>Hora de Salida</th>
                        <th>Fecha de Regreso</th>
                        <th>Hora de Regreso</th>
                        <th>Ciudad de Salida</th>
                        <th>Ciudad de Destino</th>
                        <th>Clase</th>
                        <th>Adultos</th>
                        <th>Niños</th>
                        <th>Vuelo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="x in lista_reservas.data" :key="x.id">
                        <td>[[x.tipo_vuelo]]</td>
                        <td>[[x.fecha_salida]]</td>
                        <td>[[x.hora_salida]]</td>
                        <td>[[x.fecha_regreso]]</td>
                        <td>[[x.hora_regreso]]</td>
                        <td>[[x.ciudad_salida]]</td>
                        <td>[[x.ciudad_destino]]</td>
                        <td>[[x.clase_vuelo]]</td>
                        <td>[[x.total_adultos]]</td>
                        <td>[[x.total_niños]]</td>
                        <td>[[x.vuelo]]</td>

                    </tr>
                </tbody>
            </table>
            
        </div>

        <!-- Barra Paginación -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item" v-for="(links, index) in lista_reservas.links" :key="links.label">
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-if="index == 0">Anterior</a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index !== 0 && index !== lista_reservas.links.length - 1"> [[links.label]] </a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index == lista_reservas.links.length - 1">Anterior</a>
                </li>
            </ul>
        </nav>
        <!-- Barra Paginación -->

    </div> <!-- DIV VUE JS -->
    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-dark text-white fixed-bottom">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="/imagenes/logo-avion.png" alt="" style="width:40px; height:40px; margin-right:10px;">
                <span class="mb-3 mb-md-0 text-muted">© 2022 Company, Inc</span>
            </div>

            <ul class="nav list-unstyled d-flex">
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
        </div>
    </footer>
    <!-- Footer -->

    <!-- JavaScript Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>

    <!-- Vue JS -->
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <!-- JavaScript Bootstrap -->
    <script>
        Vue.createApp({
            delimiters: ['[[', ']]'],
            data() {
                return {
                    lista_reservas: [],
                    url: 'http://127.0.0.1:8000/api/reservas/lista?page=1',
                };
            },
            watch: {
                url: function () {
                    this.getListaReservas();
                }
            },
            methods: {
                async getListaReservas() {
                    try {
                        const response = await fetch(this.url);
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        this.lista_reservas = await response.json();
                        console.log(this.lista_reservas); // Add this line
                    } catch (error) {
                        console.error('Error fetching data:', error);
                    }
                },
                async cambiarUrl(link) {
                    this.url = link;
                }
            },
            created() {
                this.getListaReservas();
            },
        }).mount('#app');
    </script>
</body>
</html>
