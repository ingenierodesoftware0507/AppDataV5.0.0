<style>
    /* Solo variables de acento y overrides de ancho: el resto de
       .panel-pruebas-pro vive en public/assets/css/panel-pruebas.css */
    .panel-pruebas-pro {
        --pesaje: #4361EE;
        --pesaje-bg: #EEF1FD;
        --fuerza: #F2542D;
        --fuerza-bg: #FDEEEA;
        --alineacion: #0E9AA7;
        --alineacion-bg: #E6F6F7;
        --aux: #8B5CF6;
        --aux-bg: #F3EEFE;
        --eje-chip-solo-width: 150px;
    }
</style>
<div class="container">
    <div class="section-title">
        <h2>{{ $nombreprueba }}</h2>
    </div>
    <div class="row" data-aos="fade-in">
        <div class="col-lg-12 mt-12 mt-lg-12 d-flex align-items-stretch">
            <div class="accordion w-100" id="accordionSimuladorSonometro">
                <div class="accordion-item mb-2">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseConexionSimuladorSonometro" aria-expanded="true">
                            🔌 Simulador De Pruebas
                        </button>
                    </h2>
                    <div id="collapseConexionSimuladorSonometro" class="accordion-collapse collapse show" data-bs-parent="#accordionSimuladorSonometro">
                        <div class="accordion-body">
                            <!-- Configuración de variación (acordeón dentro del simulador) -->
                            <x-config-variacion clave="frenomixto" modulo="frenomixto" />

                            <div class="row">
                                <x-conexion-simulador
                                    id-conectar="btnConectarSimuladorFrenoMotos"
                                    id-desconectar="btnDesconectarSimuladorFrenoMotos"
                                    id-csrf="csrf_tokenSonometro" />

                                <x-sim-presets-bar norma="NTC 4983 · eficacia ≥ 50%" :vehiculos="['automovil' => 'Automóvil', 'camioneta' => 'Camioneta / Campero', 'pickup' => 'Pick-up / Furgón', 'microbus' => 'Microbús / Buseta', 'camion' => 'Camión 2 ejes', 'motocarro' => 'Motocarro', 'cuatrimoto' => 'Cuatrimoto']" :modelos="['1997' => '1997 y anteriores', '2009' => '1998 – 2009', '2010' => '2010 en adelante']" />

                                <!-- Tipo de Prueba - Radio Buttons -->
                                <div class="col-12 mb-3">
                                    <div class="card">
                                        <div class="card-header">Configuracion de prueba</div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-sm-12 col-md-6 col-lg-6">
                                                    <div class="input-group mb-3" style="align-content: center;">
                                                        <label class="input-group-text" for="inputGroupSelect01">Vehiculo pesado</label>
                                                        <select class="form-select vehiculopesado" id="inputGroupSelect01" name="selPlaca">
                                                            <option value="SI">SI</option>
                                                            <option value="NO" selected>NO</option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-6">
                                                    <div class="input-group mb-3" style="align-content: center;">
                                                        <label class="input-group-text" for="selMotocarroFreno">Motocarro</label>
                                                        <select class="form-select" id="selMotocarroFreno" name="selMotocarroFreno">
                                                            <option value="0" selected>NO</option>
                                                            <option value="1">SI</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-6 col-lg-6">
                                                    <div class="input-group mb-3" style="align-content: center;">
                                                        <label class="input-group-text" for="selCuatrimotoFreno">Cuatrimoto</label>
                                                        <select class="form-select" id="selCuatrimotoFreno" name="selCuatrimotoFreno">
                                                            <option value="0" selected>NO</option>
                                                            <option value="1">SI</option>
                                                        </select>
                                                    </div>
                                                </div>


                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <div class="card panel-pruebas-pro border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                                        <i class="bi bi-database text-dark"></i>
                                        <h5 class="mb-0 fw-bold" style="font-size:1rem;">Datos de la prueba</h5>
                                    </div>
                                    <div style="text-align: center;">

                                        <label style="font-size: 0.875rem; color: #6c757d;">
                                            Todos los datos deben ingresarse en kilogramos (kg).
                                        </label>
                                    </div>
                                    <!-- ════════════ ALINEACIÓN (sin lado, sin backend todavía) ════════════ -->
                                    <div class="seccion" style="--accent: var(--alineacion); --accent-bg: var(--alineacion-bg);">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono"><i class="bi bi-rulers"></i></span>
                                            <h6>Alineación</h6>
                                            <span class="seccion-sub">5 ejes</span>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="eje-chip solo" data-grupo="alineacion_eje_1">
                                                <span class="eje-num">1</span>
                                                <div class="eje-input"><label>Valor</label><input type="number" id="sim_alineacion_eje_1" value="5.2"></div>
                                                <button class="eje-send btn-enviar" data-grupo="alineacion_eje_1" title="Enviar eje 1"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip solo" data-grupo="alineacion_eje_2">
                                                <span class="eje-num">2</span>
                                                <div class="eje-input"><label>Valor</label><input type="number" id="sim_alineacion_eje_2" value="5.9"></div>
                                                <button class="eje-send btn-enviar" data-grupo="alineacion_eje_2" title="Enviar eje 2"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip solo" data-grupo="alineacion_eje_3">
                                                <span class="eje-num">3</span>
                                                <div class="eje-input"><label>Valor</label><input type="number" id="sim_alineacion_eje_3"></div>
                                                <button class="eje-send btn-enviar" data-grupo="alineacion_eje_3" title="Enviar eje 3"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip solo" data-grupo="alineacion_eje_4">
                                                <span class="eje-num">4</span>
                                                <div class="eje-input"><label>Valor</label><input type="number" id="sim_alineacion_eje_4"></div>
                                                <button class="eje-send btn-enviar" data-grupo="alineacion_eje_4" title="Enviar eje 4"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip solo" data-grupo="alineacion_eje_5">
                                                <span class="eje-num">5</span>
                                                <div class="eje-input"><label>Valor</label><input type="number" id="sim_alineacion_eje_5"></div>
                                                <button class="eje-send btn-enviar" data-grupo="alineacion_eje_5" title="Enviar eje 5"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ════════════ PESAJES ════════════ -->
                                    <div class="seccion" style="--accent: var(--pesaje); --accent-bg: var(--pesaje-bg);">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono"><i class="bi bi-speedometer2"></i></span>
                                            <h6>Pesajes</h6>
                                            <span class="seccion-sub">5 ejes</span>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="eje-chip" data-grupo="pesaje_eje_1">
                                                <span class="eje-num">1</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_pesaje_eje_1_izq" value="258"></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_pesaje_eje_1_der" value="257"></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="pesaje_eje_1" title="Enviar eje 1"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="pesaje_eje_2">
                                                <span class="eje-num">2</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_pesaje_eje_2_izq" value="197"></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_pesaje_eje_2_der" value="194"></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="pesaje_eje_2" title="Enviar eje 2"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="pesaje_eje_3">
                                                <span class="eje-num">3</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_pesaje_eje_3_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_pesaje_eje_3_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="pesaje_eje_3" title="Enviar eje 3"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="pesaje_eje_4">
                                                <span class="eje-num">4</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_pesaje_eje_4_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_pesaje_eje_4_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="pesaje_eje_4" title="Enviar eje 4"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="pesaje_eje_5">
                                                <span class="eje-num">5</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_pesaje_eje_5_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_pesaje_eje_5_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="pesaje_eje_5" title="Enviar eje 5"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ════════════ FUERZAS ════════════ -->
                                    <div class="seccion" style="--accent: var(--fuerza); --accent-bg: var(--fuerza-bg);">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono"><i class="bi bi-disc-fill"></i></span>
                                            <h6>Fuerzas</h6>
                                            <span class="seccion-sub">5 ejes</span>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="eje-chip" data-grupo="freno_eje_1">
                                                <span class="eje-num">1</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_freno_eje_1_izq" value="157"></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_freno_eje_1_der" value="176"></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="freno_eje_1" title="Enviar eje 1"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="freno_eje_2">
                                                <span class="eje-num">2</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_freno_eje_2_izq" value="147"></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_freno_eje_2_der" value="137"></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="freno_eje_2" title="Enviar eje 2"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="freno_eje_3">
                                                <span class="eje-num">3</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_freno_eje_3_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_freno_eje_3_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="freno_eje_3" title="Enviar eje 3"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="freno_eje_4">
                                                <span class="eje-num">4</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_freno_eje_4_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_freno_eje_4_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="freno_eje_4" title="Enviar eje 4"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                            <div class="eje-chip" data-grupo="freno_eje_5">
                                                <span class="eje-num">5</span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_freno_eje_5_izq" value=""></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_freno_eje_5_der" value=""></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="freno_eje_5" title="Enviar eje 5"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ════════════ ACCIÓN: DATO TOMADO (combina Peso + Fuerza, un solo botón) ════════════ -->
                                    <div class="accion-dato-tomado">
                                        <div class="accion-dato-tomado-info">
                                            <i class="bi bi-info-circle"></i>
                                            <span>Envía Peso y Fuerza juntos al tablero</span>
                                        </div>
                                        <button class="btn-dato-tomado" id="btnDatoTomadoGeneral">
                                            <i class="bi bi-check-circle"></i> Dato tomado
                                        </button>
                                    </div>

                                    <!-- ════════════ FUERZAS AUXILIARES (sin backend todavía) ════════════ -->
                                    <div class="seccion" style="--accent: var(--aux); --accent-bg: var(--aux-bg);">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono"><i class="bi bi-lightning-charge-fill"></i></span>
                                            <h6>Fuerzas auxiliares</h6>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="eje-chip" data-grupo="fuerza_aux">
                                                <span class="eje-num"><i class="bi bi-plus-lg" style="font-size:.65rem;"></i></span>
                                                <div class="eje-inputs">
                                                    <div class="eje-input"><label>Iz</label><input type="number" id="sim_fuerza_aux_izq" value="145"></div>
                                                    <div class="eje-input"><label>Dr</label><input type="number" id="sim_fuerza_aux_der" value="146"></div>
                                                </div>
                                                <button class="eje-send btn-enviar" data-grupo="fuerza_aux" title="Enviar"><i class="bi bi-arrow-up-circle-fill"></i></button>
                                            </div>
                                        </div>
                                    </div>



                                    <!-- ════════════ DESEQUILIBRIOS (solo lectura, sin backend todavía) ════════════ -->
                                    <div class="seccion">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono" style="background-color:#F3F4F6; color:#6B7280;"><i class="bi bi-exclamation-diamond"></i></span>
                                            <h6>Desequilibrios</h6>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="stat-chip"><label>Eje 1</label><input type="number" id="sim_desequilibrio_eje_1" disabled></div>
                                            <div class="stat-chip"><label>Eje 2</label><input type="number" id="sim_desequilibrio_eje_2" disabled></div>
                                            <div class="stat-chip"><label>Eje 3</label><input type="number" id="sim_desequilibrio_eje_3" disabled></div>
                                            <div class="stat-chip"><label>Eje 4</label><input type="number" id="sim_desequilibrio_eje_4" disabled></div>
                                            <div class="stat-chip"><label>Eje 5</label><input type="number" id="sim_desequilibrio_eje_5" disabled></div>
                                        </div>
                                    </div>

                                    <!-- ════════════ EFICACIAS ════════════ -->
                                    <div class="seccion">
                                        <div class="seccion-titulo">
                                            <span class="seccion-icono" style="background-color:#F3F4F6; color:#6B7280;"><i class="bi bi-graph-up-arrow"></i></span>
                                            <h6>Eficacias</h6>
                                        </div>
                                        <div class="fila-chips">
                                            <div class="stat-chip"><label>Efic. auxiliar</label><input type="number" id="sim_eficaciaauxiliar" disabled></div>
                                            <div class="stat-chip"><label>Efic. total</label><input type="number" id="sim_eficaciatotal" disabled></div>
                                        </div>
                                    </div>

                                    <!-- Barra de acciones -->
                                    <div class="barra-acciones d-flex flex-wrap gap-2 justify-content-center">

                                        <button class="btn btn-outline-secondary rounded-pill px-4" id="btnCalcularDataSim">
                                            <i class="bi bi-calculator me-1"></i> Calcular datos
                                        </button>
                                        <!-- <button class="btn btn-outline-warning rounded-pill px-4" id="btnCorregirPlaca">
                                            <i class="bi bi-wrench-adjustable me-1"></i> Corregir placa
                                        </button>
                                    </div> -->

                                    </div>
                                </div>



                                <!-- Valor de Ruido -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-instrucciones-simulador prueba="frenos" />

<script src="https://code.jquery.com/jquery-3.6.4.min.js"
    integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
    inicializarBusquedaDatos(7, function(res) {
        if (res.observacion.trim() == 'Frenos eje 1 izquierdo' || res.observacion.trim() == 'Frenos eje 1 Izquierdo')
            $("#sim_freno_eje_1_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 1 derecho' || res.observacion.trim() == 'Frenos eje 1 Derecho')
            $("#sim_freno_eje_1_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 2 izquierdo' || res.observacion.trim() == 'Frenos eje 2 Izquierdo')
            $("#sim_freno_eje_2_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 2 derecho' || res.observacion.trim() == 'Frenos eje 2 Derecho')
            $("#sim_freno_eje_2_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 3 izquierdo' || res.observacion.trim() == 'Frenos eje 3 Izquierdo')
            $("#sim_freno_eje_3_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 3 derecho' || res.observacion.trim() == 'Frenos eje 3 Derecho')
            $("#sim_freno_eje_3_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 4 izquierdo' || res.observacion.trim() == 'Frenos eje 4 Izquierdo')
            $("#sim_freno_eje_4_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 4 derecho' || res.observacion.trim() == 'Frenos eje 4 Derecho')
            $("#sim_freno_eje_4_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 5 izquierdo' || res.observacion.trim() == 'Frenos eje 5 Izquierdo')
            $("#sim_freno_eje_5_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'Frenos eje 5 derecho' || res.observacion.trim() == 'Frenos eje 5 Derecho')
            $("#sim_freno_eje_5_der").val(Math.floor(res.valor / 9.81));

        if (res.observacion == 'Pesaje eje 1 izquierdo' || res.observacion == 'Pesaje eje 1 Izquierdo')
            $("#sim_pesaje_eje_1_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 1 derecho' || res.observacion == 'Pesaje eje 1 Derecho')
            $("#sim_pesaje_eje_1_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 2 izquierdo' || res.observacion == 'Pesaje eje 2 Izquierdo')
            $("#sim_pesaje_eje_2_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 2 derecho' || res.observacion == 'Pesaje eje 2 Derecho')
            $("#sim_pesaje_eje_2_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 3 izquierdo' || res.observacion == 'Pesaje eje 3 Izquierdo')
            $("#sim_pesaje_eje_3_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 3 derecho' || res.observacion == 'Pesaje eje 3 Derecho')
            $("#sim_pesaje_eje_3_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 4 izquierdo' || res.observacion == 'Pesaje eje 4 Izquierdo')
            $("#sim_pesaje_eje_4_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 4 derecho' || res.observacion == 'Pesaje eje 4 Derecho')
            $("#sim_pesaje_eje_4_der").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 5 izquierdo' || res.observacion == 'Pesaje eje 5 Izquierdo')
            $("#sim_pesaje_eje_5_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion == 'Pesaje eje 5 derecho' || res.observacion == 'Pesaje eje 5 Derecho')
            $("#sim_pesaje_eje_5_der").val(Math.floor(res.valor / 9.81));

        if (res.observacion.trim() == 'FrenoAuxs eje 2 izquierdo' || res.observacion.trim() == 'FrenoAuxs eje 2 Izquierdo' || res.observacion.trim() == 'FrenoAuxs eje 7 izquierdo')
            $("#sim_fuerza_aux_izq").val(Math.floor(res.valor / 9.81));
        if (res.observacion.trim() == 'FrenoAuxs eje 2 derecho' || res.observacion.trim() == 'FrenoAuxs eje 2 Derecho' || res.observacion.trim() == 'FrenoAuxs eje 7 derecho')
            $("#sim_fuerza_aux_der").val(Math.floor(res.valor / 9.81));
    }, {
        // Sin limpiar quedarían ejes del vehículo anterior metidos en los cálculos (la alineación no se toca)
        limpiar: () => $('[id^="sim_pesaje_eje_"], [id^="sim_freno_eje_"], [id^="sim_fuerza_aux_"], [id^="sim_desequilibrio_eje_"], [id^="sim_eficacia"]').val(''),
        finalizar: () => $("#btnCalcularDataSim").trigger("click")
    });
    });
</script>

<script>
    // ─── Estado global ────────────────────────────────────────────────────────────
    let simuladorConectadoFrenoMotos = false;
    let estadoPruebaFrenometro = 2;
    let tipoprueba = "frenomotos";
    let pruebainiciadaFrenoMotos = false;

    // ─── Conectar Frenometro ─────────────────────────────────
    // NOTA: la versión original validaba contra ids como "#sim_pesaje_eje_1" y
    // "#sim_freno_eje_1", que no existen en el HTML (los reales llevan sufijo
    // _izq / _der). Se corrigió para validar contra el lado derecho del eje 1
    // de pesaje y los lados derechos de freno eje 1 y 2, que es lo más cercano
    // a la intención original. Ajusta esta validación si necesitas otra regla.
    function conectarfrenometro() {
        Toast.fire({
            icon: "info",
            title: "Conectando...",
            text: "Iniciando comunicación, por favor espere.",
            timer: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });
                const sim_pesaje_eje_1_der = parseFloat($('#sim_pesaje_eje_1_der').val());
        const sim_freno_eje_1_der = parseFloat($('#sim_freno_eje_1_der').val());
        const sim_freno_eje_2_der = parseFloat($('#sim_freno_eje_2_der').val());

        if (isNaN(sim_pesaje_eje_1_der) || isNaN(sim_freno_eje_1_der) || isNaN(sim_freno_eje_2_der)) {
            Toast.fire({
                icon: "warning",
                title: "⚠️ Campos incompletos",
                text: "Complete los datos de fuerza y peso"
            });
            return;
        }

        enviarDatosConexionFrenoMotos({
            _token: $('#csrf_tokenSonometro').val()
        });

    }


    // ─── Enviar datos al tablero ──────────────────────────────────────────────────
    async function enviarDatosConexionFrenoMotos() {
        const data = obtenerIPsLinea('livianos');
        // "Data reles" es obligatorio para iniciar el freno: si falta se avisa y se vuelve a pedir al recargar
        if (data.datareles === undefined || data.datareles === '') {
            avisarFaltaConfigPista('livianos', 'Data reles');
            return null;
        }
        var datos = {
            datareles: data.datareles
        }

        return enviarDatosAlTableroGenerico('frenomixto', 'iniciar-freno', datos, {
            onExito: () => {
                simuladorConectadoFrenoMotos = true;
                setBotonesConectadoFrenoMotos(true);
            },
            onDesconectado: () => setDesconectadoFrenoMotos()
        });
    }


    // ─── Enviar el valor de un eje individual al tablero ─────────────────────────
    // "valores" llega como { der, izq } para chips dobles (Pesaje/Fuerza/Aux)
    // o { valor } para chips de un solo valor (Alineación).
    function enviarDatofrenometro(eje, valores) {
        const configBascula = obtenerPrimeraConfig('livianos', 'bascula');
        const configFreno = obtenerPrimeraConfig('livianos', 'freno');
        const configAlineacion = obtenerPrimeraConfig('livianos', 'alineador'); // solo se usa en alineación
        const configSuspension = obtenerPrimeraConfig('livianos', 'suspension'); // solo pesa vehículos livianos

        // console.log(eje, valores)

        // Validamos que exista la configuración de báscula y frenómetro
        if (!configBascula || !configFreno) {
            Toast.fire({
                icon: "warning",
                title: "⚠️ SIN INFORMACIÓN",
                text: "No se encontró la configuración de livianos_bascula / livianos_freno, comuniquese con el administrador del sistema.",
                timer: 6000
            });
            return;
        }

        // Pesado solo si el usuario lo marcó. Sin nada guardado (primer uso) es liviano, igual que el select.
        // El motocarro usa los divisores de freno de liviano y se pesa en la báscula (ver pesaPorSuspension).
        const vehiculoPesado = esVehiculoPesado();

        // dato de informacion de bascula
        let canalbasculaDER = "";
        let divisorbasculaDER = "";
        let canalbasculaIZQ = "";
        let divisorbasculaIZQ = "";
        if (pesaPorSuspension(configBascula)) {
            // El vehículo liviano se pesa en la suspensión; si no hay configuración queda vacío y el pesaje avisa
            if (configSuspension) {
                canalbasculaDER = configSuspension.canalEntradaAnalogicaDERSus;
                divisorbasculaDER = configSuspension.divisorDERSus;
                canalbasculaIZQ = configSuspension.canalEntradaAnalogicaIZQSus;
                divisorbasculaIZQ = configSuspension.divisorIZQSus;
            }
        } else {
            canalbasculaDER = configBascula.canalEntradaAnalogicaDER0Bas;
            divisorbasculaDER = configBascula.divisorDER0Bas;
            canalbasculaIZQ = configBascula.canalEntradaAnalogicaIZQ0Bas;
            divisorbasculaIZQ = configBascula.divisorIZQ0Bas;
        }




        // configuracion de frenos
        const canalfrenoDER = configFreno.canalEntradaAnalogicaDER0;
        let divisorfrenoDER = "";
        const canalfrenoIZQ = configFreno.canalEntradaAnalogicaIZQ0;
        let divisorfrenoIZQ = "";

        if (!vehiculoPesado) {
            divisorfrenoDER = configFreno.divisorEntradaLivianoDER0;
            divisorfrenoIZQ = configFreno.divisorEntradaLivianoIZQ0;
        } else {
            divisorfrenoDER = configFreno.divisorEntradaPesadoDER0;
            divisorfrenoIZQ = configFreno.divisorEntradaPesadoIZQ0;
        }

        switch (eje) {
            case 'pesaje_eje_1':
            case 'pesaje_eje_2':
            case 'pesaje_eje_3':
            case 'pesaje_eje_4':
            case 'pesaje_eje_5': {
                // El tablero solo tiene configurado un canal (DER) por ahora,
                // así que usamos el valor derecho del chip como referencia.

                if (!canalbasculaDER || !canalbasculaIZQ) {
                    Toast.fire({
                        icon: "warning",
                        title: "⚠️ SIN INFORMACIÓN",
                        text: `No se encontró la configuración de ${pesaPorSuspension(configBascula) ? 'suspensión' : 'báscula'} para pesar, comuniquese con el administrador del sistema.`,
                        timer: 6000
                    });
                    break;
                }

                let valorpesoderecho = "";
                if (divisorbasculaDER === "0" || divisorbasculaIZQ === "0") {
                    valorpesoderecho = valores.der;
                } else {
                    valorpesoderecho = valores.der / divisorbasculaDER;
                }
                let valorpesoizquiero = "";
                if (divisorbasculaIZQ === "0") {
                    valorpesoizquiero = valores.izq;
                } else {
                    valorpesoizquiero = valores.izq / divisorbasculaIZQ;
                }
                if (!valoresEnviables({ 'peso izquierdo': valorpesoizquiero, 'peso derecho': valorpesoderecho })) break;
                enviarDatosAlTableroFrenoMotos('recibir-peso', {
                    celdapesoizquierda: canalbasculaIZQ,
                    celdapesoderecha: canalbasculaDER,
                    valpesoizquiero: valorpesoizquiero,
                    valpesoderecho: valorpesoderecho
                });
                break;
            }

            case 'freno_eje_1':
            case 'freno_eje_2':
            case 'freno_eje_3':
            case 'freno_eje_4':
            case 'freno_eje_5':
            case 'fuerza_aux': {
                let valorfrenoderecho = ""
                if (divisorfrenoDER === "0" || divisorfrenoIZQ === "0") {
                    valorfrenoderecho = valores.der;
                } else {
                    valorfrenoderecho = valores.der / divisorfrenoDER;
                }

                let valorfrenoizquierdo = "";
                if (divisorfrenoDER === "0" || divisorfrenoIZQ === "0") {
                    valorfrenoizquierdo = valores.izq;
                } else {
                    valorfrenoizquierdo = valores.izq / divisorfrenoIZQ;
                }
                if (!valoresEnviables({ 'fuerza izquierda': valorfrenoizquierdo, 'fuerza derecha': valorfrenoderecho })) break;
                enviarDatosAlTableroFrenoMotos('recibir-fuerza', {
                    celdafuerzaizquierda: canalfrenoIZQ,
                    celdafuerzaderecha: canalfrenoDER,
                    valfuerzaderecha: valorfrenoderecho,
                    valfuerzaizquierda: valorfrenoizquierdo
                });
                break;
            }
            case 'alineacion_eje_1':
            case 'alineacion_eje_2':
            case 'alineacion_eje_3':
            case 'alineacion_eje_4':
            case 'alineacion_eje_5':
                if (!configAlineacion) {
                    Toast.fire({
                        icon: "warning",
                        title: "⚠️ SIN INFORMACIÓN",
                        text: "No se encontró la configuración del alineador (livianos_alineador), comuniquese con el administrador del sistema.",
                        timer: 6000
                    });
                    break;
                }
                const valorDeseado = valores.valor; // ← era valores.der, debe ser valores.valor
                const puntoCero = parseFloat(configAlineacion.puntoCeroCalibracion);
                const divisor = parseFloat(configAlineacion.divisorEntrada);
                const gananciaNeg = parseFloat(configAlineacion.gananciaValoresNegativos);
                const gananciaPos = parseFloat(configAlineacion.gananciaValoresPositivos);
                const ganancia = parseFloat(valorDeseado) < 0 ? gananciaNeg : gananciaPos;
                const valorAEnviar = (parseFloat(valorDeseado) / ganancia) * divisor + puntoCero;

                // Convertir a complemento a dos si es negativo (para Modbus uint16)
                const valorModbus = valorAEnviar < 0 ?
                    (65536 + Math.round(valorAEnviar)) // complemento a dos
                    :
                    Math.round(valorAEnviar);



                enviarDatosAlTableroFrenoMotos('recibir-alineacion', {
                    datoalineacion: valorAEnviar,
                });
                break;

            default:
                console.warn(`Grupo desconocido en enviarDatofrenometro: ${eje}`);
                break;
        }
    }


    // ─── Enviar datos al tablero de frenos ──────────────────────────────────────────────────
    async function enviarDatosAlTableroFrenoMotos(url, datos) {
        return enviarDatosAlTableroGenerico('frenomixto', url, datos, {
            onExito: () => {
                simuladorConectadoFrenoMotos = true;
                setBotonesConectadoFrenoMotos(true);
            },
            onDesconectado: () => setDesconectadoFrenoMotos()
        });
    }


    // ─── DatoTomado (combina Peso + Fuerza, un único envío) ──────────────────────
    async function datocapturado() {
        const configBascula = obtenerPrimeraConfig('livianos', 'bascula');
        const configFreno = obtenerPrimeraConfig('livianos', 'freno');

        if (!configBascula || !configFreno) {
            Toast.fire({
                icon: "warning",
                title: "⚠️ SIN INFORMACIÓN",
                text: "No se encontró la configuración de livianos_bascula / livianos_freno, comuniquese con el administrador del sistema.",
                timer: 6000
            });
            return;
        }

        // Se limpian los mismos canales en los que se escribió el peso: el liviano se pesa en la suspensión
        const configSuspension = obtenerPrimeraConfig('livianos', 'suspension');
        const usaSuspension = pesaPorSuspension(configBascula) && configSuspension;
        const canalbasculaDER = usaSuspension ? configSuspension.canalEntradaAnalogicaDERSus : configBascula.canalEntradaAnalogicaDER0Bas;
        const canalbasculaIZQ = usaSuspension ? configSuspension.canalEntradaAnalogicaIZQSus : configBascula.canalEntradaAnalogicaIZQ0Bas;



        // configuracion de frenos
        const canalfrenoDER = configFreno.canalEntradaAnalogicaDER0;
        const canalfrenoIZQ = configFreno.canalEntradaAnalogicaIZQ0;

        try {
            const response = await fetch(`${URL_BASE}frenomixto/dato-tomado`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _token: $('#csrf_tokenSonometro').val(),
                    celdapesoizquierda: canalbasculaIZQ,
                    celdapesoderecha: canalbasculaDER,
                    celdafuerzaizquierda: canalfrenoIZQ,
                    celdafuerzaderecha: canalfrenoDER
                })
            });

            const resultado = await parsearRespuestaTablero(response);
            simuladorConectadoFrenoMotos = true;
            setEstadoBadge(true);
            setBotonesConectadoFrenoMotos(true);

            avisarEnvio('Dato tomado', 'Peso y fuerza');

            return resultado;

        } catch (error) {
            console.log(error)
            if (error.tipo === 'modbus') {
                setDesconectadoFrenoMotos();
                Toast.fire({
                    icon: "warning",
                    title: "⚠️ Conexión perdida",
                    text: "Reconecte al tablero antes de continuar",
                    timer: 6000
                });
            }
            mostrarErrorTablero(error, 'enviarDatos');
            return null;
        }
    }


    // ─── Desconectar ──────────────────────────────────────────────────────────────
    function desconectarSimuladorFrenoMotos() {
        const data = obtenerIPsLinea('livianos');
        
        // console.log(data.datareles)
        var datos = {
            datareles: data.datareles,
            dataalineador: data.dataalineador,
            tipopista: data.tipopista,
            _token: $('#csrf_tokenSonometro').val()
        }
        Toast.fire({
            icon: "info",
            title: "Desconectando...",
            text: "Deteniendo la comunicacióndel frenometro",
            timer: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        fetch(`${URL_BASE}frenomixto/detener-escritura`, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(datos)
            })
            .catch(() => {
                /* el servidor puede no responder al cerrar */
            })
            .finally(() => {
                setDesconectadoFrenoMotos();
                Toast.fire({
                    icon: "info",
                    title: "🔌 Desconectado del tablero",
                    text: "La conexión se ha cerrado"
                });
            });
    }




    ///calcular datos

    $("#btnCalcularDataSim").click(function(ev) {
        ev.preventDefault()
        document.getElementById("btn-guardar").disabled = false;
        if (esMotocarro()) {
            calcularDatosMotocarro();
            return;
        }
        if (esCuatrimoto()) {
            calcularDatosCuatrimoto();
            return;
        }
        var sumFuerza = parseFloat($("#sim_freno_eje_1_der").val()) + parseFloat($("#sim_freno_eje_1_izq").val()) + parseFloat($(
            "#sim_freno_eje_2_der").val()) + parseFloat($("#sim_freno_eje_2_izq").val())
        var peso = parseFloat($("#sim_pesaje_eje_1_der").val()) + parseFloat($("#sim_pesaje_eje_1_izq").val()) + parseFloat($(
            "#sim_pesaje_eje_2_der").val()) + parseFloat($("#sim_pesaje_eje_2_izq").val())
        if ($("#sim_pesaje_eje_3_der").val() !== "" || $("#sim_pesaje_eje_3_izq").val() !== "") {
            peso = peso + (parseFloat($("#sim_pesaje_eje_3_der").val()) + parseFloat($("#sim_pesaje_eje_3_izq").val()))
        }
        if ($("#sim_pesaje_eje_4_der").val() !== "" || $("#sim_pesaje_eje_4_izq").val() !== "") {
            peso = peso + (parseFloat($("#sim_pesaje_eje_4_der").val()) + parseFloat($("#sim_pesaje_eje_4_izq").val()))
        }
        if ($("#sim_pesaje_eje_5_der").val() !== "" || $("#sim_pesaje_eje_5_izq").val() !== "") {
            peso = peso + (parseFloat($("#sim_pesaje_eje_5_der").val()) + parseFloat($("#sim_pesaje_eje_5_izq").val()))
        }
        var auxiliar = parseFloat($("#sim_fuerza_aux_der").val()) + parseFloat($("#sim_fuerza_aux_izq").val())
        if (parseFloat($("#sim_freno_eje_1_der").val()) > parseFloat($("#sim_freno_eje_1_izq").val())) {
            var des1f = parseFloat($("#sim_freno_eje_1_der").val()) - parseFloat($("#sim_freno_eje_1_izq").val())
            des1f = ((des1f / parseFloat($("#sim_freno_eje_1_der").val())) * 100)
            $("#sim_desequilibrio_eje_1").val(des1f.toFixed(2))
            $("#sim_desequilibrio_eje_1_").val(des1f.toFixed(2))
            validarRango(des1f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_1')
        } else {
            var des1f = parseFloat($("#sim_freno_eje_1_izq").val()) - parseFloat($("#sim_freno_eje_1_der").val())
            des1f = ((des1f / parseFloat($("#sim_freno_eje_1_izq").val())) * 100)
            $("#sim_desequilibrio_eje_1").val(des1f.toFixed(2))
            $("#sim_desequilibrio_eje_1_").val(des1f.toFixed(2))
            validarRango(des1f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_1')
        }

        if (parseFloat($("#sim_freno_eje_2_der").val()) > parseFloat($("#sim_freno_eje_2_izq").val())) {
            var des2f = parseFloat($("#sim_freno_eje_2_der").val()) - parseFloat($("#sim_freno_eje_2_izq").val())
            des2f = ((des2f / parseFloat($("#sim_freno_eje_2_der").val())) * 100);
            $("#sim_desequilibrio_eje_2").val(des2f.toFixed(2))
            $("#sim_desequilibrio_eje_2_").val(des2f.toFixed(2))
            validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_2')
        } else {
            var des2f = parseFloat($("#sim_freno_eje_2_izq").val()) - parseFloat($("#sim_freno_eje_2_der").val())
            des2f = ((des2f / parseFloat($("#sim_freno_eje_2_izq").val())) * 100);
            $("#sim_desequilibrio_eje_2").val(des2f.toFixed(2))
            $("#sim_desequilibrio_eje_2_").val(des2f.toFixed(2))
            validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_2')
        }
        if ($("#sim_freno_eje_3_der").val() !== "" || $("#sim_freno_eje_3_izq").val() !== "") {
            sumFuerza = sumFuerza + (parseFloat($("#sim_freno_eje_3_der").val()) + parseFloat($("#sim_freno_eje_3_izq").val()));
            if (parseFloat($("#sim_freno_eje_3_der").val()) > parseFloat($("#sim_freno_eje_3_izq").val())) {
                var des2f = parseFloat($("#sim_freno_eje_3_der").val()) - parseFloat($("#sim_freno_eje_3_izq").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_3_der").val())) * 100);
                $("#sim_desequilibrio_eje_3").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_3_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_3')
            } else {
                var des2f = parseFloat($("#sim_freno_eje_3_izq").val()) - parseFloat($("#sim_freno_eje_3_der").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_3_izq").val())) * 100);
                $("#sim_desequilibrio_eje_3").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_3_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_3')
            }
        }
        if ($("#sim_freno_eje_4_der").val() !== "" || $("#sim_freno_eje_4_izq").val() !== "") {
            sumFuerza = sumFuerza + (parseFloat($("#sim_freno_eje_4_der").val()) + parseFloat($("#sim_freno_eje_4_izq").val()));
            if (parseFloat($("#sim_freno_eje_4_der").val()) > parseFloat($("#sim_freno_eje_4_izq").val())) {
                var des2f = parseFloat($("#sim_freno_eje_4_der").val()) - parseFloat($("#sim_freno_eje_4_izq").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_4_der").val())) * 100)
                $("#sim_desequilibrio_eje_4").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_4_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_4')
            } else {
                var des2f = parseFloat($("#sim_freno_eje_4_izq").val()) - parseFloat($("#sim_freno_eje_4_der").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_4_izq").val())) * 100)
                $("#sim_desequilibrio_eje_4").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_4_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_4')
            }
        }

        if ($("#sim_freno_eje_5_der").val() !== "" || $("#sim_freno_eje_5_izq").val() !== "") {
            sumFuerza = sumFuerza + (parseFloat($("#sim_freno_eje_5_der").val()) + parseFloat($("#sim_freno_eje_5_izq").val()));
            if (parseFloat($("#sim_freno_eje_5_der").val()) > parseFloat($("#sim_freno_eje_5_izq").val())) {
                var des2f = parseFloat($("#sim_freno_eje_5_der").val()) - parseFloat($("#sim_freno_eje_5_izq").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_5_der").val())) * 100)
                $("#sim_desequilibrio_eje_5").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_5_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_5')
            } else {
                var des2f = parseFloat($("#sim_freno_eje_5_izq").val()) - parseFloat($("#sim_freno_eje_5_der").val())
                des2f = ((des2f / parseFloat($("#sim_freno_eje_5_izq").val())) * 100)
                $("#sim_desequilibrio_eje_5").val(des2f.toFixed(2))
                $("#sim_desequilibrio_eje_5_").val(des2f.toFixed(2))
                validarRango(des2f.toFixed(2), 'frenos', 'sim_desequilibrio_eje_5')
            }
        }

        var eficatotal = ((sumFuerza / peso) * 100)
        eficatotal = ((eficatotal * 100) / 100);
        $("#sim_eficaciatotal").val(eficatotal.toFixed(2));
        $("#sim_eficaciatotal_").val(eficatotal.toFixed(2));
        validarRango(eficatotal.toFixed(2), 'frenos', 'sim_eficaciatotal')
        var sim_eficaciaauxiliar = ((auxiliar / peso) * 100)
        sim_eficaciaauxiliar = ((sim_eficaciaauxiliar * 100) / 100);
        $("#sim_eficaciaauxiliar").val(sim_eficaciaauxiliar.toFixed(2));
        $("#sim_eficaciaauxiliar_").val(sim_eficaciaauxiliar.toFixed(2));
        validarRango(sim_eficaciaauxiliar.toFixed(2), 'frenos', 'sim_eficaciaauxiliar')
        Toast.fire({
            icon: "info",
            text: "Este valor representa un promedio calculado, debido a que durante el transcurso de la prueba se aplican variaciones dinámicas para simular un comportamiento en tiempo real.",
            timer: 6500
        });

    })




    // ─── Modo motocarro ───────────────────────────────────────────────────────────
    // Igual que la vista Frenometro Motocarro: eje 1 una sola rueda (derecha), eje 2 izq/der, fuerza auxiliar,
    // desequilibrio solo del eje 2 y sin alineación. Freno con divisores de liviano; peso en báscula (ver pesaPorSuspension).
    const CLAVE_MOTOCARRO_FRENO = 'motocarro_freno';

    function esMotocarro() {
        return $('#selMotocarroFreno').val() === '1';
    }

    // Cuatrimoto: tipo de vehículo 3 en la app de pista; 2 ejes con 2 ruedas cada uno (topología 2-2), fuerza auxiliar,
    // desequilibrio en ambos ejes y sin alineación. Freno con divisores de liviano; peso en báscula como el motocarro.
    const CLAVE_CUATRIMOTO_FRENO = 'cuatrimoto_freno';

    function esCuatrimoto() {
        return $('#selCuatrimotoFreno').val() === '1';
    }

    // Motocarro o cuatrimoto (tipo 3 en la app de pista)
    function esTipo3() {
        return esMotocarro() || esCuatrimoto();
    }

    function esVehiculoPesado() {
        return !esTipo3() && localStorage.getItem("vehiculopesado") == "SI";
    }

    // Dónde se pesa. Liviano: suspensión. Pesado: báscula. Motocarro/cuatrimoto: báscula (como la app de pista, que los
    // trata como moto y no usa suspensión), salvo que la báscula tenga activo 'Pesaje de motocarro por suspensión'.
    function pesaPorSuspension(configBascula) {
        if (esTipo3()) {
            const v = String(configBascula && configBascula.pesajeMotocarroSuspension).trim().toLowerCase();
            return ['1', 'true', 'si', 'sí'].includes(v);
        }
        return !esVehiculoPesado();
    }

    // Campos que el motocarro no usa
    function camposNoUsadosMotocarro() {
        // Cuatrimoto: usa ambos lados del eje 1; solo se descartan ejes 3–5 y alineación
        const ids = esMotocarro() ? ['sim_pesaje_eje_1_izq', 'sim_freno_eje_1_izq', 'sim_desequilibrio_eje_1'] : [];
        for (let e = 3; e <= 5; e++) {
            ids.push('sim_pesaje_eje_' + e + '_izq', 'sim_pesaje_eje_' + e + '_der',
                'sim_freno_eje_' + e + '_izq', 'sim_freno_eje_' + e + '_der', 'sim_desequilibrio_eje_' + e);
        }
        for (let e = 1; e <= 5; e++) ids.push('sim_alineacion_eje_' + e);
        return ids;
    }

    function aplicarModoMotocarro() {
        const moto = esMotocarro();
        const tipo3 = esTipo3();
        const ocultar = (el, oculto) => el && el.classList.toggle('d-none', oculto);

        ocultar(document.getElementById('sim_alineacion_eje_1').closest('.seccion'), tipo3);
        for (let e = 3; e <= 5; e++) {
            ocultar(document.querySelector('.eje-chip[data-grupo="pesaje_eje_' + e + '"]'), tipo3);
            ocultar(document.querySelector('.eje-chip[data-grupo="freno_eje_' + e + '"]'), tipo3);
            ocultar(document.getElementById('sim_desequilibrio_eje_' + e).closest('.stat-chip'), tipo3);
        }
        // Solo el motocarro tiene el eje 1 de una rueda
        ocultar(document.getElementById('sim_pesaje_eje_1_izq').closest('.eje-input'), moto);
        ocultar(document.getElementById('sim_freno_eje_1_izq').closest('.eje-input'), moto);
        ocultar(document.getElementById('sim_desequilibrio_eje_1').closest('.stat-chip'), moto);

        document.querySelectorAll('#collapseConexionSimuladorSonometro .seccion-sub').forEach(function(s) {
            if (/ejes$/.test(s.textContent.trim())) s.textContent = tipo3 ? '2 ejes' : '5 ejes';
        });

        // Motocarro y cuatrimoto siempre son livianos: el selector de pesado no aplica
        $('.vehiculopesado').prop('disabled', tipo3);

        if (tipo3) {
            camposNoUsadosMotocarro().forEach(function(id) {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
        }
    }

    function calcularDatosMotocarro() {
        const v = id => parseFloat($('#' + id).val());
        const sumFuerza = v('sim_freno_eje_1_der') + v('sim_freno_eje_2_der') + v('sim_freno_eje_2_izq');
        const peso = v('sim_pesaje_eje_1_der') + v('sim_pesaje_eje_2_der') + v('sim_pesaje_eje_2_izq');
        const auxiliar = v('sim_fuerza_aux_der') + v('sim_fuerza_aux_izq');

        const der = v('sim_freno_eje_2_der');
        const izq = v('sim_freno_eje_2_izq');
        const mayor = Math.max(der, izq);
        const des2 = ((mayor - Math.min(der, izq)) / mayor) * 100;
        $('#sim_desequilibrio_eje_2').val(des2.toFixed(2));
        validarRango(des2.toFixed(2), 'frenos', 'sim_desequilibrio_eje_2');

        const efiTotal = (sumFuerza / peso) * 100;
        $('#sim_eficaciatotal').val(efiTotal.toFixed(2));
        validarRango(efiTotal.toFixed(2), 'frenos', 'sim_eficaciatotal');

        const efiAux = (auxiliar / peso) * 100;
        $('#sim_eficaciaauxiliar').val(efiAux.toFixed(2));
        validarRango(efiAux.toFixed(2), 'frenos', 'sim_eficaciaauxiliar');

        Toast.fire({
            icon: "info",
            text: "Este valor representa un promedio calculado, debido a que durante el transcurso de la prueba se aplican variaciones dinámicas para simular un comportamiento en tiempo real.",
            timer: 6500
        });
    }

    // Cuatrimoto: ambos ejes con dos ruedas. Eficacia total con las 4 fuerzas, auxiliar sobre el peso total,
    // desequilibrio en ambos ejes.
    function calcularDatosCuatrimoto() {
        const v = id => parseFloat($('#' + id).val());
        const sumFuerza = v('sim_freno_eje_1_izq') + v('sim_freno_eje_1_der') + v('sim_freno_eje_2_izq') + v('sim_freno_eje_2_der');
        const peso = v('sim_pesaje_eje_1_izq') + v('sim_pesaje_eje_1_der') + v('sim_pesaje_eje_2_izq') + v('sim_pesaje_eje_2_der');
        const auxiliar = v('sim_fuerza_aux_der') + v('sim_fuerza_aux_izq');

        [1, 2].forEach(function(e) {
            const der = v('sim_freno_eje_' + e + '_der');
            const izq = v('sim_freno_eje_' + e + '_izq');
            const mayor = Math.max(der, izq);
            const des = ((mayor - Math.min(der, izq)) / mayor) * 100;
            $('#sim_desequilibrio_eje_' + e).val(des.toFixed(2));
            validarRango(des.toFixed(2), 'frenos', 'sim_desequilibrio_eje_' + e);
        });

        const efiTotal = (sumFuerza / peso) * 100;
        $('#sim_eficaciatotal').val(efiTotal.toFixed(2));
        validarRango(efiTotal.toFixed(2), 'frenos', 'sim_eficaciatotal');

        const efiAux = (auxiliar / peso) * 100;
        $('#sim_eficaciaauxiliar').val(efiAux.toFixed(2));
        validarRango(efiAux.toFixed(2), 'frenos', 'sim_eficaciaauxiliar');

        Toast.fire({
            icon: "info",
            text: "Este valor representa un promedio calculado, debido a que durante el transcurso de la prueba se aplican variaciones dinámicas para simular un comportamiento en tiempo real.",
            timer: 6500
        });
    }

    // Motocarro y cuatrimoto son excluyentes
    $('#selMotocarroFreno').on('change', function() {
        localStorage.setItem(CLAVE_MOTOCARRO_FRENO, $(this).val());
        if ($(this).val() === '1' && esCuatrimoto()) {
            $('#selCuatrimotoFreno').val('0');
            localStorage.setItem(CLAVE_CUATRIMOTO_FRENO, '0');
        }
        aplicarModoMotocarro();
    });

    $('#selCuatrimotoFreno').on('change', function() {
        localStorage.setItem(CLAVE_CUATRIMOTO_FRENO, $(this).val());
        if ($(this).val() === '1' && esMotocarro()) {
            $('#selMotocarroFreno').val('0');
            localStorage.setItem(CLAVE_MOTOCARRO_FRENO, '0');
        }
        aplicarModoMotocarro();
    });

    function setBotonesConectadoFrenoMotos(conectado) {
        $('#btnConectarSimuladorFrenoMotos').prop('disabled', conectado);
        $('.btn-enviar').prop('disabled', !conectado);
        $('#btnDatoTomadoGeneral').prop('disabled', !conectado);
        $('#btnDesconectarSimuladorFrenoMotos').prop('disabled', !conectado);

    }

    // ─── Event Listeners ──────────────────────────────────────────────────────────
    $('#btnConectarSimuladorFrenoMotos').on('click', conectarfrenometro);
    $('#btnDesconectarSimuladorFrenoMotos').on('click', desconectarSimuladorFrenoMotos);

    // ─── Init ─────────────────────────────────────────────────────────────────────
    $(document).ready(function() {
        setBotonesConectadoFrenoMotos(false);
    });



    function setDesconectadoFrenoMotos() {
        simuladorConectadoFrenoMotos = false;
        setEstadoBadge(false);
        setBotonesConectadoFrenoMotos(false);
    }
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ─── Botones "Enviar" por eje ──────────────────────────────────────────
        // Antes buscaba `.closest('.row')` + `.form-control`, que no existen en
        // esta estructura (es `.eje-chip` con inputs sin clase). Ahora lee
        // directamente del chip correcto según su tipo: chip "solo" (un valor,
        // Alineación) o chip con `.eje-inputs` (Izq/Der: Pesaje, Fuerza, Aux).
        document.querySelectorAll('.btn-enviar').forEach(button => {
            button.addEventListener('click', function() {
                const grupo = this.dataset.grupo;
                const chip = this.closest('.eje-chip');
                console.log("chip", chip)

                if (!chip) {
                    console.warn(`No se encontró el chip para el grupo "${grupo}"`);
                    return;
                }

                // Chip de un solo valor (Alineación)
                if (chip.classList.contains('solo')) {
                    const input = chip.querySelector('input[type="number"]');
                    const valor = input ? input.value : '';



                    if (valor === '') {
                        Toast.fire({
                            icon: 'warning',
                            title: '⚠️ Campo vacío',
                            text: 'Ingrese un valor antes de enviar'
                        });
                        return;
                    }

                    enviarDatofrenometro(grupo, {
                        valor: parseFloat(valor)
                    });
                    marcarEnviado(this);
                    return;
                }

                // Chip de doble valor (Pesaje / Fuerzas / Aux)
                const inputIzq = chip.querySelector('input[id$="_izq"]');
                const inputDer = chip.querySelector('input[id$="_der"]');
                // Motocarro: el eje 1 tiene una sola rueda (derecha); la izquierda se envía en 0
                const ejeUnaRueda = esMotocarro() && (grupo === 'pesaje_eje_1' || grupo === 'freno_eje_1');
                const izq = ejeUnaRueda ? '0' : (inputIzq ? inputIzq.value : '');
                const der = inputDer ? inputDer.value : '';

                if (izq === '' || der === '') {
                    Toast.fire({
                        icon: 'warning',
                        title: '⚠️ Campos incompletos',
                        text: 'Complete Izquierda y Derecha antes de enviar'
                    });
                    return;
                }

                enviarDatofrenometro(grupo, {
                    izq: parseFloat(izq),
                    der: parseFloat(der)
                });
                marcarEnviado(this);
            });
        });

        // Pequeña confirmación visual en el botón de eje sin perder su clase base
        function marcarEnviado(btn) {
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
            btn.classList.add('enviado');

            setTimeout(() => {
                btn.innerHTML = original;
                btn.classList.remove('enviado');
            }, 1500);
        }

        // ─── Botón "Dato tomado" (combina Peso + Fuerza) ───────────────────────
        document.getElementById('btnDatoTomadoGeneral').addEventListener('click', function() {

            datocapturado();

            const btn = this;
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> ¡Tomado!';
            btn.classList.add('confirmado');

            setTimeout(() => {
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Dato tomado';
                btn.classList.remove('confirmado');
            }, 2000);
        });


    });
</script>

<script src="{{ asset('assets/data/simpresets.js') }}?v={{ time() }}"></script>
<script>
SimPresets.init({
    key: 'frenos_mixto',
    exclude: ['selMotocarroFreno', 'selCuatrimotoFreno'],   // se recuerdan aparte y aplican el modo al cargar
    aplicar: function (veh, mod) {
        // El tipo de vehículo Motocarro/Cuatrimoto activa su modo; cualquier otro los desactiva
        const moto = veh === 'motocarro';
        const cuatri = veh === 'cuatrimoto';
        if (($('#selMotocarroFreno').val() === '1') !== moto) {
            $('#selMotocarroFreno').val(moto ? '1' : '0').trigger('change');
        }
        if (($('#selCuatrimotoFreno').val() === '1') !== cuatri) {
            $('#selCuatrimotoFreno').val(cuatri ? '1' : '0').trigger('change');
        }
        const out = aplicarPresetFreno(veh, mod);
        // Motocarro/cuatrimoto: los campos que no usan quedan vacíos
        if (esTipo3()) camposNoUsadosMotocarro().forEach(function (id) { out[id] = ''; });
        return out;
    }
});
function aplicarPresetFreno(veh, mod) {
        // Peso por rueda [eje1, eje2] en kg
        const pesos = { automovil: [258, 196], camioneta: [338, 298], pickup: [378, 415], microbus: [595, 890], camion: [1490, 2780], motocarro: [130, 105], cuatrimoto: [90, 110] };
        const efi = { 1997: 0.56, 2009: 0.63, 2010: 0.70 }[mod];   // eficacia objetivo (mín. 50%)
        const p = pesos[veh];
        const out = {};
        for (let i = 1; i <= 5; i++) {
            ['izq', 'der'].forEach(l => { out['sim_pesaje_eje_' + i + '_' + l] = ''; out['sim_freno_eje_' + i + '_' + l] = ''; });
            out['sim_alineacion_eje_' + i] = '';
        }
        p.forEach((w, idx) => {
            const e = idx + 1;
            out['sim_pesaje_eje_' + e + '_izq'] = w + 1; out['sim_pesaje_eje_' + e + '_der'] = w;
            const f = Math.round(w * efi * (e === 1 ? 1.08 : 0.95));   // el eje delantero frena más
            out['sim_freno_eje_' + e + '_izq'] = f; out['sim_freno_eje_' + e + '_der'] = Math.round(f * 0.96);
            out['sim_alineacion_eje_' + e] = (e === 1 ? 4.5 : 5.5);
        });
        // Motocarro: eje 1 con una sola rueda
        const total = veh === 'motocarro' ? p[0] + p[1] * 2 : p.reduce((a, b) => a + b * 2, 0);
        const aux = Math.round(total * 0.14);   // auxiliar ≥ 18% entre ambos lados
        out.sim_fuerza_aux_izq = aux; out.sim_fuerza_aux_der = Math.round(aux * 0.98);
        return out;
}

// Restaura el modo motocarro. Se registra después de SimPresets.init para correr tras su restauración
// de datos (que podría devolver valores en campos que el motocarro no usa).
window.addEventListener('load', function () {
    if (localStorage.getItem(CLAVE_MOTOCARRO_FRENO) === '1') $('#selMotocarroFreno').val('1');
    else if (localStorage.getItem(CLAVE_CUATRIMOTO_FRENO) === '1') $('#selCuatrimotoFreno').val('1');
    aplicarModoMotocarro();
});
</script>
