@props(['clave', 'modulo', 'col' => 'col-12 col-sm-6 col-lg-3'])
{{--
    Panel de configuración de variación de un simulador (acordeón anidado dentro del acordeón del simulador).
    - $modulo: ruta del módulo en appdatamachine (analizador, frenomixto, frenomotos)
    - $clave:  clave con la que AppData guarda la configuración en el servidor (/config-variacion/{clave})
    El formulario se arma con la descripción de campos que devuelve appdatamachine (GET {modulo}/configuracion).
--}}
@php $uid = 'cfgvar_' . $clave; @endphp
<div class="accordion mb-2" id="{{ $uid }}_acc">
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#{{ $uid }}_collapse" aria-expanded="false">
                ⚙️ Configuración de variación
            </button>
        </h2>
        <div id="{{ $uid }}_collapse" class="accordion-collapse collapse">
            <div class="accordion-body">
                <div id="{{ $uid }}_lock">
                    <p class="small text-muted mb-2">🔒 Esta sección está protegida. Ingrese la contraseña de configuración.</p>
                    <div class="row g-2">
                        <div class="col-12 col-sm-8 col-lg-4">
                            <input type="password" class="form-control form-control-sm" id="{{ $uid }}_password"
                                placeholder="Contraseña" autocomplete="off">
                        </div>
                        <div class="col-12 col-sm-4 col-lg-2">
                            <button type="button" id="{{ $uid }}_entrar" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-unlock"></i> Entrar
                            </button>
                        </div>
                    </div>
                    <div class="text-danger small mt-2" id="{{ $uid }}_error"></div>
                </div>
                <div id="{{ $uid }}_form" style="display:none">
                <p class="small text-muted mb-3">
                    Controla qué tan rápido y cuánto varían los valores que se escriben en el tablero.
                    Se aplican de inmediato.
                </p>
                <div class="row g-2" id="{{ $uid }}_campos">
                    <div class="col-12 text-muted small">Cargando configuración…</div>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2 mt-3">
                    <button type="button" id="{{ $uid }}_guardar" class="btn btn-primary btn-sm">
                        <i class="bi bi-save"></i> Guardar configuración
                    </button>
                    <button type="button" id="{{ $uid }}_restablecer" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Restablecer valores por defecto
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const UID = @json($uid);
        const CLAVE = @json($clave);
        const MODULO = @json($modulo);
        const COL = @json($col);
        const URL_APPDATA = 'config-variacion/' + CLAVE;
        // URL_BASE se define en el footer (responseserver.js), después de este script: se arma al usarla
        const urlMachine = () => `${URL_BASE}${MODULO}/configuracion`;
        let campos = [];

        const $ = (id) => document.getElementById(UID + '_' + id);

        function aviso(opts) {
            if (window.Swal) {
                Swal.fire(Object.assign({
                    toast: true, position: 'top-end', showConfirmButton: false,
                    timer: 3500, timerProgressBar: true
                }, opts));
            } else {
                alert((opts.title || '') + (opts.text ? '\n' + opts.text : ''));
            }
        }

        function csrf() {
            const el = document.getElementById('csrf_token');
            return (el && el.value) || (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        }

        async function postJson(url, cuerpo, conCsrf) {
            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            if (conCsrf) headers['X-CSRF-TOKEN'] = csrf();
            const r = await fetch(url, { method: 'POST', headers, body: JSON.stringify(cuerpo) });
            let j = {};
            try { j = await r.json(); } catch (e) {}
            return { ok: r.ok, status: r.status, j };
        }

        function dibujar() {
            const cont = $('campos');
            cont.innerHTML = '';
            campos.forEach((c) => {
                const col = document.createElement('div');
                col.className = COL;
                const lab = document.createElement('label');
                lab.className = 'form-label small mb-1';
                lab.htmlFor = `${UID}_c_${c.clave}`;
                lab.textContent = c.etiqueta;
                const inp = document.createElement('input');
                inp.type = 'number';
                inp.className = 'form-control form-control-sm';
                inp.id = `${UID}_c_${c.clave}`;
                inp.min = c.min; inp.max = c.max; inp.step = c.paso;
                col.append(lab, inp);
                cont.appendChild(col);
            });
        }

        function pintar(cfg) {
            campos.forEach((c) => {
                const el = document.getElementById(`${UID}_c_${c.clave}`);
                if (el && cfg[c.clave] !== undefined) el.value = cfg[c.clave];
            });
        }

        function leer() {
            const cuerpo = {};
            campos.forEach((c) => { cuerpo[c.clave] = document.getElementById(`${UID}_c_${c.clave}`).value; });
            return cuerpo;
        }

        let guardadaServidor = null;

        function bloquear(mensaje) {
            $('form').style.display = 'none';
            $('lock').style.display = '';
            $('password').value = '';
            $('error').textContent = mensaje || '';
        }

        // Muestra el formulario (solo con acceso válido): se arma con lo que describe appdatamachine
        async function mostrarFormulario() {
            try {
                const m = await (await fetch(urlMachine())).json();
                campos = m.campos;
                dibujar();
                pintar(guardadaServidor || m.configuracion);
                $('lock').style.display = 'none';
                $('form').style.display = '';
            } catch (e) {
                $('error').textContent = 'No se pudo cargar la configuración (¿appdatamachine disponible?).';
                console.warn('Configuración de variación', e);
            }
        }

        // Al abrir la página (sin pedir contraseña): lo guardado en AppData manda y se le reenvía a appdatamachine
        async function iniciar() {
            try {
                const r = await (await fetch(URL_APPDATA, { headers: { 'Accept': 'application/json' } })).json();
                guardadaServidor = r.configuracion;
                if (guardadaServidor) {
                    try { await postJson(urlMachine(), guardadaServidor, false); } catch (e) { /* se reenvía al reabrir */ }
                }
                if (r.autorizado) mostrarFormulario(); // ya ingresó la contraseña en esta sesión
            } catch (e) {
                console.warn('Configuración de variación', e);
            }
        }

        async function entrar() {
            $('error').textContent = '';
            try {
                const { ok, j } = await postJson('config-variacion/acceso', { password: $('password').value }, true);
                if (!ok) {
                    $('error').textContent = j.message || 'No se pudo validar la contraseña';
                    return;
                }
                await mostrarFormulario();
            } catch (e) {
                $('error').textContent = 'No se pudo contactar el servidor.';
            }
        }

        // appdatamachine valida los rangos y devuelve los valores normalizados; luego se guardan en AppData
        async function guardar(url, cuerpo, okMsg) {
            let cfg;
            try {
                const { ok, j } = await postJson(url, cuerpo, false);
                if (!ok) {
                    aviso({ icon: 'error', title: 'Configuración inválida', text: (j.errores || [j.message || 'Error']).join('\n') });
                    return;
                }
                cfg = j.configuracion;
            } catch (e) {
                aviso({ icon: 'error', title: 'No se pudo contactar appdatamachine', text: 'No se guardó nada.' });
                return;
            }
            pintar(cfg);
            let res = { ok: false };
            try {
                res = await postJson(URL_APPDATA, cfg, true);
            } catch (e) {}
            if (res.ok) {
                guardadaServidor = cfg;
                aviso({ icon: 'success', title: okMsg });
            } else if (res.status === 403) {
                bloquear('La sesión de configuración venció. Ingrese la contraseña de nuevo.');
                aviso({ icon: 'warning', title: 'Sesión de configuración vencida', text: 'Aplicada en el tablero, pero no guardada en AppData.' });
            } else {
                aviso({ icon: 'warning', title: 'Aplicada, pero no se pudo guardar en AppData', text: 'Otros navegadores no verán el cambio.' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            $('entrar').addEventListener('click', entrar);
            $('password').addEventListener('keydown', (e) => { if (e.key === 'Enter') entrar(); });
            $('guardar').addEventListener('click', () => guardar(urlMachine(), leer(), 'Configuración guardada'));
            $('restablecer').addEventListener('click', () => guardar(`${urlMachine()}/restablecer`, {}, 'Valores por defecto restablecidos'));
            iniciar();
        });
    })();
</script>
