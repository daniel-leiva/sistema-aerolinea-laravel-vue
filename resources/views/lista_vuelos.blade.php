<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <!-- Vue JS -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <title>Inicio</title>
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

    <div id="app"> <!-- DIV VUE JS -->
        <div class="container-fluid">
            <table class="table table-primary table-striped" style="margin-top: 10px;">
                <thead>
                    <tr>
                        <th>Fecha de Salida</th>
                        <th>Fecha de Regreso</th>
                        <th>Aerolinea</th>
                        <th>Tarifa</th>
                        <th>Hora del Vuelo</th>
                        <th style="width: 200px;">Seleccionar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="x in lista_vuelos.data" :key="x.id">
                        <td> [[x.fecha_salida]] </td>
                        <td> [[x.fecha_regreso]] </td>
                        <td> [[x.aerolinea]] </td>
                        <td> [[x.precio]] </td>
                        <td> [[x.hora_salida]] </td>
                        <td>
                            <button class="btn btn-warning">
                                <a :href="'reservar_vuelo/'+x.id" style="color:black;">Seleccionar</a>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Barra Paginación -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item" v-for="(links, index) in lista_vuelos.links" :key="links.label">
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-if="index == 0">Anterior</a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index !== 0 && index !== lista_vuelos.links.length - 1"> [[links.label]] </a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index == lista_vuelos.links.length - 1">Anterior</a>
                </li>
            </ul>
        </nav>
        <!-- Barra Paginación -->

    </div> <!-- DIV VUE JS -->

    <!-- Footer -->
    <footer class="d-flex fixed-bottom justify-content-between align-items-center py-3 border-top" style="background-color: #212529; color: white;">
        <div class="col-md-4 d-flex align-items-center">
            <img src="/imagenes/logo-avion.png" alt="" style="width:40px; height:40px; margin-left:10px;">
        <span class="mb-3 mb-md-0 text-muted">© 2022 Company, Inc</span>
        </div>

        <ul class="nav col-md-4 justify-content-end list-unstyled d-flex" style="margin-right: 10px;">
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
    <!-- Footer -->

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>

<!-- JavaScript Bootstrap -->
<script>
    Vue.createApp({
        delimiters:['[[', ']]'],
        data(){
            return{
                lista_vuelos:[],
                url: 'http://127.0.0.1:8000/api/vuelos/lista?page=1',
            }
        },
        watch:{
            url: function(){
                this.getListaVuelos();
            }
        },
        methods:{
            async getListaVuelos(){
                const response = await fetch(this.url);
                this.lista_vuelos = await response.json();
            },
            async cambiarUrl(link){
                this.url = link;
            }
        },
        created(){
            this.getListaVuelos();
        },
    }).mount('#app')
</script>
</body>
</html>
