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

    <style>
        .row{
            margin-bottom: 20px;
        }
    </style>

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

    <div id="app"> <!-- DIV Vue JS -->
        <div class="container" style="margin-top: 10px; margin-bottom:10px;"> <!-- DIV  Container -->
            <div class="row">
                <div class="col-2">
                    Tipo de Vuelo
                </div>
                <div class="col-4">
                    <select class="form-select" v-model="tipo_vuelo" aria-label="Default select example">
                        <option value="Ida">Ida</option>
                        <option value="Ida y Retorno">Ida y Retorno</option>
                    </select>
                </div>
                <div class="col-2">
                    Ciudad de Salida
                </div>
                <div class="col-4">
                    <input readonly class="form-control" v-model="ciudad_salida" type="text">
                </div>
            </div>

            <div class="row">
                <div class="col-2">
                    Ciudad de Destino
                </div>
                <div class="col-4">
                    <input readonly class="form-control" v-model="ciudad_destino" type="text">
                </div>
                <div class="col-2">
                    Fecha de Salida
                </div>
                <div class="col-4">
                    <input readonly class="form-control" v-model="fecha_salida" type="text">
                </div>
            </div>

            <div class="row">
                <div class="col-2">
                    <label for="" v-if="tipo_vuelo == 'Ida y Retorno'">
                        Fecha de Retorno
                    </label>
                </div>
                <div class="col-4">
                    <input readonly class="form-control" v-if="tipo_vuelo == 'Ida y Retorno'" :value="vueloReserva.fecha_regreso" type="text">
                </div>
                <div class="col-2">
                    Adultos
                </div>
                <div class="col-4">
                    <input class="form-control" v-model="total_adultos" type="number">
                </div>
            </div>

            <div class="row">
                <div class="col-2">
                    <label for="" v-if="tipo_vuelo == 'Ida y Retorno'">
                        Hora de Retorno
                    </label>
                </div>
                <div class="col-4">
                    <input readonly class="form-control" v-if="tipo_vuelo == 'Ida y Retorno'" :value="vueloReserva.hora_regreso" type="text">
                </div>
                <div class="col-2"></div>
                <div class="col-4"></div>
            </div>

            <div class="row">
                <div class="col-2">
                    Niños
                </div>
                <div class="col-4">
                    <input class="form-control" v-model="total_niños" type="number">
                </div>
                <div class="col-2">
                    Clase de Vuelo
                </div>
                <div class="col-4">
                    <select class="form-select" v-model="clase_vuelo" aria-label="Default select example">
                        <option value="Turista">Turista</option>
                        <option value="Primera Clase">Primera Clase</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-2"></div>
                <div class="col-4"></div>
                <div class="col-2"></div>
                <div class="col-4">
                    <button class="btn btn-primary" style="width: 100%;" :disabled="tipo_vuelo == 0 || total_adultos == 0 || total_niños == 0 || clase_vuelo == 0" data-bs-toggle="modal" data-bs-target="#modalConfirmar">
                        Aceptar
                    </button>
                </div>
            </div>

            <!-- Modal Confirmar -->
            <div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" style="margin-right:20px;">
                <div class="modal-content" style="padding-top: 10px; padding-bottom:10px; background-color:lightgray">
                <div class="modal-body">
                    <h3 style="text-align: center; margin-bottom:30px;">Confimar</h3>
                    <div class="row">
                        <div class="col-6">
                            <button class="btn btn-danger" data-bs-dismiss="modal" style="width: 100%;">
                                No
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTransaccion" style="width: 100%;">
                                Si
                            </button>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            </div><!-- Modal Confirmar -->

            <!-- Modal Transaccion -->
            <div class="modal fade" id="modalTransaccion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-body">

                    <div class="container">

                        <div class="row">
                            <div class="col-2">
                                Forma de Pago
                            </div>
                            <div class="col-4">
                                <select class="form-select" v-model="metodo_pago" aria-label="Default select example">
                                    <option value="Paypal">Paypal</option>
                                    <option value="Transferencia">Transferencia</option>
                                    <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                                </select>
                            </div>
                            <div class="col-2">
                                Titulo de Contacto
                            </div>
                            <div class="col-4">
                                <input class="form-control" v-model="titulo_contacto" type="text">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-2">
                                Nombre del Contacto
                            </div>
                            <div class="col-4">
                                <input class="form-control" v-model="nombre_contacto" type="text">
                            </div>
                            <div class="col-2">
                                Apellido del Contacto
                            </div>
                            <div class="col-4">
                                <input class="form-control" v-model="apellido_contacto" type="text">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-2">
                                Correo Electrónico
                            </div>
                            <div class="col-4">
                                <input class="form-control" v-model="email" type="text">
                            </div>
                            <div class="col-2">
                                Número de teléfono
                            </div>
                            <div class="col-4">
                                <input class="form-control" v-model="telefono" type="number">
                            </div>
                        </div>

                        <div class="container" style="border-top: solid black 3px; margin-top:30px;">
                            <div class="row" v-if="metodo_pago == 'Tarjeta de Crédito'" style="margin-top:20px;">
                                <div class="col-2">
                                    Número de la Tarjeta
                                </div>
                                <div class="col-4">
                                    <input class="form-control" v-model="numero_tarjeta" type="number">
                                </div>
                                <div class="col-2">
                                    Nombre de la Tarjeta
                                </div>
                                <div class="col-4">
                                    <input class="form-control" v-model="nombre_tarjeta" type="text">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-2">
                                    <label for="" v-if="metodo_pago == 'Tarjeta de Crédito'">
                                        CCV de la Tarjeta
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input v-if="metodo_pago == 'Tarjeta de Crédito'" class="form-control" v-model="ccv_tarjeta" type="number">
                                </div>
                                <div class="col-2"></div>
                                <div class="col-4">
                                    <!-- Con Tarjeta -->
                                    <button type="button" class="btn btn-primary" v-if="metodo_pago == 'Tarjeta de Crédito'" style="width: 100%; margin-top: 20px;" @click="reservarVuelo()" :disabled="metodo_pago == 0 || titulo_contacto == 0 || nombre_contacto == 0 || apellido_contacto == 0 || email == 0 || telefono == 0 || numero_tarjeta == 0 || nombre_tarjeta == 0 || ccv_tarjeta == 0" data-bs-toggle="modal" data-bs-target="#modalDetalleFinal">
                                        Aceptar
                                    </button>
                                    <!-- Sin Tarjeta -->
                                    <button type="button" class="btn btn-primary" v-else style="width: 100%; margin-top: 20px;" @click="reservarVuelo()" :disabled="metodo_pago == 0 || titulo_contacto == 0 || nombre_contacto == 0 || apellido_contacto == 0 || email == 0 || telefono == 0" data-bs-toggle="modal" data-bs-target="#modalDetalleFinal">
                                        Aceptar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            </div><!-- Modal Transaccion -->

            <!-- Modal Detalle Final -->
            <div class="modal fade" id="modalDetalleFinal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Detalles de la Reserva</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                
                    <table class="table">
                        <thead v-if="resultado_reserva">
                            <th>Tipo de Vuelo</th>
                            <th>Ciudad de Salida</th>
                            <th>Ciudad de Destino</th>
                            <th>Fecha de Salida</th>
                            <th v-if="resultado_reserva.tipo_vuelo == 'Ida y Retorno'">Fecha de Retorno</th>
                            <th v-if="resultado_reserva.tipo_vuelo == 'Ida y Retorno'">Hora de Retorno</th>
                            <th>Adultos</th>
                            <th>Niños</th>
                            <th>Clase de Vuelo</th>
                        </thead>
                        <tbody v-if="resultado_reserva">
                            <td> [[resultado_reserva.tipo_vuelo]] </td>
                            <td> [[resultado_reserva.ciudad_salida]] </td>
                            <td> [[resultado_reserva.ciudad_destino]] </td>
                            <td> [[resultado_reserva.fecha_salida]] </td>
                            <td v-if="resultado_reserva.tipo_vuelo == 'Ida y Retorno'">
                                [[resultado_reserva.fecha_regreso]]
                            </td>
                            <td v-if="resultado_reserva.tipo_vuelo == 'Ida y Retorno'">
                                [[resultado_reserva.hora_regreso]]
                            </td>
                            <td> [[resultado_reserva.total_adultos]] </td>
                            <td> [[resultado_reserva.total_niños]] </td>
                            <td> [[resultado_reserva.clase_vuelo]] </td>
                        </tbody>
                    </table>
                    <h5>Detalles de la Transacción</h5>
                    <table class="table">
                        <thead v-if="resultado_transaccion">
                            <th>Forma de Pago</th>
                            <th>Nombre Completo del Contacto</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                        </thead>
                        <tbody v-if="resultado_transaccion">
                            <td> [[resultado_transaccion[0].metodo_pago]] </td>
                            <td> [[resultado_transaccion[0].titulo_usuario]] [[resultado_transaccion[0].nombres]] [[resultado_transaccion[0].apellidos]]</td>
                            <td> [[resultado_transaccion[0].email]] </td>
                            <td> [[resultado_transaccion[0].telefono]] </td>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning">Ver Reservas</button>
                </div>
                </div>
            </div>
            </div>



        </div> <!-- DIV  Container -->
    </div> <!-- DIV Vue JS -->

    <!-- Footer -->
    <footer class="d-flex fixed-bottom justify-content-between align-items-center py-3 border-top" style="background-color: #212529; color: white;">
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
    <!-- Footer -->

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
<script>
    Vue.createApp({
        delimiters:['[[', ']]'],
        data(){
            return{
                //Datos Vuelo
                vueloReserva:[],
                vuelo: {!! json_encode($id) !!},
                tipo_vuelo: "",
                total_adultos: 0,
                total_niños: 0,
                clase_vuelo: "",
                resultado_reserva: null,
                //Datos Transferencia
                metodo_pago: "",
                fecha_salida: "",
                fecha_regreso: "",
                ciudad_salida: "",
                ciudad_destino: "",
                titulo_contacto: "",
                nombre_contacto: "",
                apellido_contacto: "",
                email: "",
                telefono: 0,
                numero_tarjeta: 0,
                nombre_tarjeta: "",
                ccv_tarjeta: 0,
                hora_salida: "",
                hora_regreso: "",
                reserva: null,
                resultado_transaccion: null

            }
        },
        methods:{
            async getVueloReserva(){
                const response = await fetch('http://127.0.0.1:8000/api/vuelo/'+this.vuelo+'');
                this.vueloReserva = await response.json();
                this.fecha_salida=this.vueloReserva.fecha_salida;
                this.fecha_regreso=this.vueloReserva.fecha_regreso;
                this.ciudad_salida=this.vueloReserva.ciudad_salida;
                this.ciudad_destino=this.vueloReserva.ciudad_destino;
                this.hora_salida=this.vueloReserva.hora_salida;
                this.hora_regreso=this.vueloReserva.hora_regreso;
            },
            async reservarVuelo(){
                if(this.metodo_pago == 'Tarjeta de Crédito'){
                    if(this.numero_tarjeta.toString().lenght < 13 || this.numero_tarjeta.toString().lenght > 19 || this.ccv_tarjeta.toString().lenght < 3 ||this.ccv_tarjeta.toString().lenght > 4){
                        return console.log(error);
                    }
                }

                try{
                    const formData = new FormData();
                    formData.append("vuelo", this.vuelo);
                    formData.append("tipo_vuelo", this.tipo_vuelo);
                    formData.append("fecha_salida", this.fecha_salida);
                    formData.append("hora_salida", this.hora_salida);
                    formData.append("fecha_regreso", this.fecha_regreso);
                    formData.append("hora_regreso", this.hora_regreso);
                    formData.append("ciudad_salida", this.ciudad_salida);
                    formData.append("ciudad_destino", this.ciudad_destino);
                    formData.append("clase_vuelo", this.clase_vuelo);
                    formData.append("total_adultos", this.total_adultos);
                    formData.append("total_niños", this.total_niños);
                    
                    await fetch('http://127.0.0.1:8000/api/reservar_vuelo',{
                        method: 'post',
                        headers:{
                        }, body: formData
                    })
                    .then(response => response.json()).then(json => this.resultado_reserva = json).catch(err => console.log(err));
                    }catch(error){
                        console.log(error);
                    }
                    console.log(this.resultado_reserva);
                    this.reserva = this.resultado_reserva.id;
                    console.log('error', this.reserva);
                    try{
                        const transData = new FormData();
                        transData.append("metodo_pago", this.metodo_pago);
                        transData.append("titulo_contacto", this.titulo_contacto);
                        transData.append("nombre_contacto", this.nombre_contacto);
                        transData.append("apellido_contacto", this.apellido_contacto);
                        transData.append("email", this.email);
                        transData.append("telefono", this.telefono);
                        transData.append("numero_tarjeta", this.numero_tarjeta);
                        transData.append("nombre_tarjeta", this.nombre_tarjeta);
                        transData.append("ccv_tarjeta", this.ccv_tarjeta);
                        transData.append("reserva", this.reserva);

                        await fetch('http://127.0.0.1:8000/api/crear_transaccion_vuelo',{
                            method: 'post',
                            headers:{
                            }, body: transData
                        })
                        .then(response => response.json()).then(json => this.resultado_transaccion = json).catch(err => console.log(err));
                    }catch(error){
                        console.log(error);
                    }
                    console.log(this.resultado_transaccion);
            }
        },
        created(){
            this.getVueloReserva();
        },
    }).mount('#app')
</script>
</body>
</html>
