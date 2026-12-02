{{--
    Bloque "Estado + Conectar/Desconectar/Buscar Datos" compartido por todos
    los paneles de simulador. Los IDs se reciben explícitos (no se derivan de
    un sufijo) para no alterar ningún ID que el JS de cada módulo ya espera.

    Props:
    - idConectar     ID del botón Conectar (requerido)
    - idDesconectar  ID del botón Desconectar (requerido)
    - idCsrf         ID del input hidden de csrf_token (requerido)
    - mostrarBuscar  Mostrar botón "Buscar Datos" (default: true)
    - small          Botones tamaño btn-sm (default: false)
--}}
@props([
    'idConectar',
    'idDesconectar',
    'idCsrf',
    'mostrarBuscar' => true,
    'small' => false,
])
@php $claseTamano = $small ? ' btn-sm' : ''; @endphp

<input type="hidden" name="_token" value="{{ csrf_token() }}" id="{{ $idCsrf }}">
<div class="col-12 mb-3">
    {{-- Estilos .sim-conexion en panel-pruebas.css --}}
    <div class="row g-2 sim-conexion">
        <div class="col-12 col-xl-5">
            <div class="sim-conexion-estado">
                <span class="fw-bold">Estado:</span>
                <span id="estadoConexionSimulador" class="badge bg-danger">
                    <i class="bi bi-plug"></i> Desconectado
                </span>
                {{-- Abre el modal de <x-instrucciones-simulador> --}}
                <button type="button" class="btn-instrucciones-modal" data-bs-toggle="modal" data-bs-target="#instruccionesModal">
                    <i class="bi bi-question-circle-fill"></i> Instrucciones
                </button>
            </div>
        </div>
        <div class="col-12 col-xl-7">
            <div class="sim-conexion-botones">
                <button id="{{ $idConectar }}" class="btn btn-success{{ $claseTamano }} flex-fill">
                    <i class="bi bi-bluetooth"></i> Conectar
                </button>
                <button id="{{ $idDesconectar }}" class="btn btn-danger{{ $claseTamano }} flex-fill" disabled>
                    <i class="bi bi-bluetooth-off"></i> Desconectar
                </button>
                @if ($mostrarBuscar)
                <button id="btnBuscarDatos" class="btn btn-primary flex-fill sim-buscar">
                    <i class="bi bi-search"></i> Buscar Datos
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Lo llena avisarEnvio() en responseserver.js --}}
    <div id="simUltimoEnvio" class="sim-ultimo-envio d-none" role="status">
        <i class="bi bi-check-circle-fill"></i>
        <div>
            <div><strong>Último envío: <span class="sim-envio-titulo"></span></strong>
                <small class="sim-envio-hora"></small></div>
            <div class="sim-envio-detalle"></div>
        </div>
    </div>
</div>

{{-- Si el usuario cambia de prueba / cierra sesión sin pulsar Desconectar, se
     dispara el Desconectar del módulo (el botón solo está habilitado si hay
     conexión activa). Los fetch de desconexión usan keepalive para sobrevivir
     a la navegación. --}}
<script>
    (function () {
        let desconectado = false;
        function autoDesconectar() {
            if (desconectado) return;
            const btn = document.getElementById(@json($idDesconectar));
            if (btn && !btn.disabled) {
                desconectado = true;
                btn.click();
            }
        }
        window.addEventListener('pagehide', autoDesconectar);
        window.addEventListener('beforeunload', autoDesconectar);
    })();
</script>
