<?php include "Views/Templates/header.php"; ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4 text-primary"><span class="text-muted fw-light">SISTEMA DENTAL /</span> Citas</h4>

    <!-- 4 Cajas Métricas con Colores Tenues -->
    <div class="row g-4 mb-4">
        <!-- TOTAL CITAS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(0, 75, 147, 0.06) 0%, rgba(70, 130, 180, 0.06) 100%); border-left: 5px solid #004b93 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Citas Agendadas</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(0, 75, 147, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-calendar ti-sm" style="color: #004b93;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['total']; ?></h3>
                        <small class="text-muted">programadas</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CITAS ATENDIDAS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(40, 199, 111, 0.06) 0%, rgba(92, 225, 150, 0.06) 100%); border-left: 5px solid #28c76f !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Citas Atendidas</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(40, 199, 111, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-circle-check ti-sm" style="color: #28c76f;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['atendidas']; ?></h3>
                        <small class="text-muted">completadas</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CITAS NO ATENDIDAS -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(234, 84, 85, 0.06) 0%, rgba(248, 146, 147, 0.06) 100%); border-left: 5px solid #ea5455 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Citas No Atendidas</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(234, 84, 85, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-circle-x ti-sm" style="color: #ea5455;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['no_atendidas']; ?></h3>
                        <small class="text-muted">ausentes</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CITAS PENDIENTES -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, rgba(255, 159, 67, 0.06) 0%, rgba(255, 192, 133, 0.06) 100%); border-left: 5px solid #ff9f43 !important; transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark text-uppercase tracking-wider" style="font-size: 11px; letter-spacing: 0.5px;">Citas Pendientes</h6>
                        <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background: rgba(255, 159, 67, 0.12); width: 36px; height: 36px;">
                            <i class="ti ti-history ti-sm" style="color: #ff9f43;"></i>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-0 fw-bold text-dark me-2" style="font-size: 24px;"><?php echo $data['stats']['pendientes']; ?></h3>
                        <small class="text-muted">esperando</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Tendencia de Citas -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
            <h5 class="m-0 text-primary fw-bold"><i class="ti ti-chart-line me-1"></i> Rendimiento y Flujo de Trabajo de Citas</h5>
            <small class="text-muted">Análisis del Trabajo y Cumplimiento Mensual</small>
        </div>
        <div class="card-body p-4">
            <div id="citasTrendChart" style="min-height: 250px;"></div>
        </div>
    </div>

    <!-- Basic Bootstrap Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light border-bottom border-light py-3">
            <h5 class="m-0 text-primary fw-bold"><i class="ti ti-calendar-event me-1"></i> Control de Citas Médicas</h5>
            <button class="btn btn-primary px-4 shadow-sm" type="button" onclick="frmCita();" style="border-radius: 8px; background-color: #004b93; border-color: #004b93;"><i class="ti ti-plus me-1"></i> Agendar Cita</button>
        </div>
        
        <div class="card-body p-4">
            <!-- FullCalendar Assets -->
            <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
            <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
            <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.11.3/main.min.js'></script>
            <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js'></script>

            <style>
                .fc-day-today {
                    background-color: rgba(0, 75, 147, 0.08) !important;
                    border: 2px solid #004b93 !important;
                }
                .fc-day-past {
                    background-color: rgba(142, 142, 142, 0.05) !important;
                }
                .fc-event {
                    border-width: 2px !important;
                    border-radius: 6px !important;
                    font-weight: 500 !important;
                    padding: 2px 4px !important;
                    transition: transform 0.15s ease;
                }
                .fc-event:hover {
                    transform: scale(1.02);
                    cursor: pointer;
                }
                .fc-button-primary {
                    background-color: #004b93 !important;
                    border-color: #004b93 !important;
                    border-radius: 6px !important;
                    box-shadow: 0 2px 4px rgba(0, 75, 147, 0.2) !important;
                }
                .fc-button-primary:hover {
                    background-color: #4682b4 !important;
                    border-color: #4682b4 !important;
                }
            </style>

            <div id="calendar" class="my-2"></div>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Cargar Gráfico de Tendencia de Citas
                const trendChartEl = document.querySelector('#citasTrendChart');
                if (trendChartEl) {
                    fetch('<?php echo BASE_URL; ?>Citas/getAppointmentTrend')
                        .then(res => res.json())
                        .then(data => {
                            const options = {
                                series: [{
                                    name: 'Citas Programadas',
                                    data: data.total || []
                                }, {
                                    name: 'Atenciones Realizadas',
                                    data: data.atendidas || []
                                }],
                                chart: {
                                    height: 250,
                                    type: 'line',
                                    zoom: { enabled: false },
                                    toolbar: { show: false }
                                },
                                stroke: {
                                    width: [3, 3],
                                    curve: 'smooth',
                                    dashArray: [0, 4]
                                },
                                colors: ['#004b93', '#28c76f'],
                                markers: {
                                    size: 4,
                                    hover: { size: 6 }
                                },
                                xaxis: {
                                    categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
                                },
                                yaxis: {
                                    labels: {
                                        formatter: function (value) {
                                            return value.toFixed(0) + ' citas';
                                        }
                                    }
                                },
                                tooltip: {
                                    shared: true,
                                    intersect: false,
                                    y: {
                                        formatter: function (y) {
                                            if (typeof y !== 'undefined') {
                                                return y.toFixed(0) + ' citas';
                                            }
                                            return y;
                                        }
                                    }
                                },
                                legend: {
                                    position: 'top',
                                    horizontalAlign: 'right'
                                }
                            };

                            const chart = new ApexCharts(trendChartEl, options);
                            chart.render();
                        })
                        .catch(err => console.error('Error al cargar tendencia de citas:', err));
                }

                var calendarEl = document.getElementById('calendar');
                window.calendar = new FullCalendar.Calendar(calendarEl, {
                    locale: 'es',
                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },
                    displayEventTime: true,
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    dateClick: function(info) {
                        const today = new Date();
                        today.setHours(0,0,0,0);
                        const clickedDate = new Date(info.dateStr + 'T00:00:00');
                        
                        if (clickedDate < today) {
                            Swal.fire({
                                title: 'Fecha Bloqueada',
                                text: 'No se pueden agendar citas en fechas pasadas.',
                                icon: 'warning'
                            });
                            return;
                        }
                        if (typeof frmCita === 'function') {
                            frmCita();
                            document.getElementById("fecha").value = info.dateStr;
                            if (typeof filtrarHoras === 'function') {
                                filtrarHoras();
                            }
                        }
                    },
                    events: '<?php echo BASE_URL; ?>Citas/listarEventos',
                    eventClick: function(info) {
                        const props = info.event.extendedProps;
                        const id_cita = info.event.id;
                        
                        if (props.es_ajena) {
                            return; // No mostrar detalles de citas ajenas
                        }

                        if ('<?php echo $_SESSION['rol']; ?>' === 'Paciente') {
                            Swal.fire({
                                title: 'Detalles de la Cita',
                                html: `
                                    <div class="text-start" style="font-size: 1rem; font-family: inherit;">
                                        <p class="mb-2"><strong>Paciente:</strong> ${props.paciente}</p>
                                        <p class="mb-2"><strong>Atendido por:</strong> ${props.odontologo}</p>
                                        <p class="mb-2"><strong>Fecha y Hora:</strong> ${props.fecha} - ${props.hora}</p>
                                        <p class="mb-2"><strong>Edad del Paciente:</strong> ${props.edad}</p>
                                        <p class="mb-2"><strong>Registrado por:</strong> ${props.creado_por || 'No registrado'}</p>
                                        <p class="mb-3"><strong>Motivo:</strong> ${props.motivo || 'No registrado'}</p>
                                    </div>
                                `,
                                icon: 'info',
                                showCloseButton: true,
                                showConfirmButton: false
                            });
                            return;
                        }
                        
                        Swal.fire({
                            title: 'Detalles de la Cita',
                            html: `
                                <div class="text-start" style="font-size: 1rem; font-family: inherit;">
                                    <p class="mb-2"><strong>Paciente:</strong> ${props.paciente}</p>
                                    <p class="mb-2"><strong>Atendido por:</strong> ${props.odontologo}</p>
                                    <p class="mb-2"><strong>Fecha y Hora:</strong> ${props.fecha} - ${props.hora}</p>
                                    <p class="mb-2"><strong>Edad del Paciente:</strong> ${props.edad}</p>
                                    <p class="mb-2"><strong>Registrado por:</strong> ${props.creado_por || 'No registrado'}</p>
                                    <p class="mb-3"><strong>Motivo:</strong> ${props.motivo || 'No registrado'}</p>
                                    <hr>
                                    <div class="form-group mb-2">
                                        <label class="form-label fw-bold mb-1" for="swal_atencion">Estado de Atención:</label>
                                        <select id="swal_atencion" class="form-select">
                                            <option value="Pendiente" ${props.atencion === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
                                            <option value="Atendido" ${props.atencion === 'Atendido' ? 'selected' : ''}>Atendido</option>
                                            <option value="No Atendido" ${props.atencion === 'No Atendido' ? 'selected' : ''}>No Atendido</option>
                                        </select>
                                    </div>
                                </div>
                            `,
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonText: 'Guardar Atención',
                            cancelButtonText: 'Cerrar',
                            preConfirm: () => {
                                const selectedAtencion = document.getElementById('swal_atencion').value;
                                return { atencion: selectedAtencion };
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const newAtencion = result.value.atencion;
                                
                                const url = '<?php echo BASE_URL; ?>Citas/guardarAtencion';
                                const formData = new FormData();
                                formData.append('id', id_cita);
                                formData.append('atencion', newAtencion);
                                
                                fetch(url, {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data === "ok") {
                                        Swal.fire('Éxito!', 'Atención guardada correctamente.', 'success');
                                        if (window.calendar) {
                                            window.calendar.refetchEvents();
                                        }
                                    } else {
                                        Swal.fire('Error', 'No se pudo guardar la atención.', 'error');
                                    }
                                })
                                .catch(error => {
                                    Swal.fire('Error', 'Problema al procesar la petición.', 'error');
                                });
                            }
                        });
                    }
                });
                calendar.render();
            });
            </script>
        </div>
    </div>
</div>

<!-- Modal Cita -->
<div class="modal fade" id="nueva_cita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px;">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #004b93 0%, #4682b4 100%) !important; border-top-left-radius: 18px; border-top-right-radius: 18px; border-bottom: none;">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1" id="title"><i class="ti ti-calendar-event me-2"></i> Agendar Nueva Cita</h5>
                    <p class="text-white opacity-75 mb-0" style="font-size: 13px;">Programe la fecha, hora y personal odontológico asignado para la cita.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="top: 24px; right: 24px; position: absolute;"></button>
            </div>
            <form id="frmCita">
                <div class="modal-body px-4 py-4">
                    <input type="hidden" id="id" name="id">
                    
                    <!-- SECCIÓN 1: ASIGNACIÓN -->
                    <div class="border-start border-3 ps-2 mb-3 mt-1" style="border-left-width: 3px !important; border-left-color: #004b93 !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Asignación de Paciente & Odontólogo</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="id_paciente">Paciente <span class="text-danger">*</span></label>
                            <?php if ($_SESSION['rol'] == 'Paciente') { ?>
                                <input type="text" class="form-control px-3 py-2" value="<?php echo $data['paciente_logeado']['nombres'] . ' ' . $data['paciente_logeado']['apellidos']; ?>" readonly style="border-radius: 8px;">
                                <input type="hidden" id="id_paciente" name="id_paciente" value="<?php echo $data['paciente_logeado']['id']; ?>">
                            <?php } else { ?>
                                <select id="id_paciente" name="id_paciente" class="form-select select2" required style="border-radius: 8px;">
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($data['pacientes'] as $pac) { ?>
                                        <option value="<?php echo $pac['id']; ?>"><?php echo $pac['dni'] . ' - ' . $pac['nombres'] . ' ' . $pac['apellidos']; ?></option>
                                    <?php } ?>
                                </select>
                            <?php } ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary fw-semibold mb-1" for="id_odontologo">Odontólogo <span class="text-danger">*</span></label>
                            <select id="id_odontologo" name="id_odontologo" class="form-select select2" onchange="filtrarHoras()" required style="border-radius: 8px;">
                                <option value="">Seleccione...</option>
                                <?php foreach ($data['odontologos'] as $odon) { ?>
                                    <option value="<?php echo $odon['id']; ?>"><?php echo $odon['nombres'] . ' ' . $odon['apellidos'] . ' (' . $odon['rol_nombre'] . ')'; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: HORARIO -->
                    <div class="border-start border-3 ps-2 mb-3" style="border-left-width: 3px !important; border-left-color: #00cfe8 !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Horario y Estado</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label text-secondary fw-semibold mb-1" for="fecha">Fecha <span class="text-danger">*</span></label>
                            <input type="date" id="fecha" name="fecha" class="form-control px-3 py-2" onchange="filtrarHoras()" required style="border-radius: 8px; border: 1px solid #d1d5db;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary fw-semibold mb-1" for="hora">Hora <span class="text-danger">*</span></label>
                            <select id="hora" name="hora" class="form-select px-3 py-2" required style="border-radius: 8px; border: 1px solid #d1d5db;">
                                <option value="">Seleccione...</option>
                                <option value="" disabled>Seleccione Odontólogo y Fecha primero</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary fw-semibold mb-1" for="estado">Estado Cita</label>
                            <?php if ($_SESSION['rol'] == 'Paciente') { ?>
                                <input type="text" class="form-control px-3 py-2" value="Pendiente" disabled style="border-radius: 8px;">
                                <input type="hidden" id="estado" name="estado" value="Pendiente">
                            <?php } else { ?>
                                <select id="estado" name="estado" class="form-select px-3 py-2" style="border-radius: 8px; border: 1px solid #d1d5db;">
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="Confirmada">Confirmada</option>
                                    <option value="Cancelada">Cancelada</option>
                                    <option value="Realizada">Realizada</option>
                                </select>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: DETALLE -->
                    <div class="border-start border-3 ps-2 mb-3" style="border-left-width: 3px !important; border-left-color: #28c76f !important;">
                        <span class="fw-bold text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.8px;">Descripción</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-secondary fw-semibold mb-1" for="motivo">Motivo / Síntomas</label>
                            <textarea id="motivo" name="motivo" class="form-control px-3 py-2" rows="3" placeholder="Describa el síntoma o motivo de la consulta..." style="border-radius: 8px; border: 1px solid #d1d5db; resize: none;"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top-0 bg-light" style="border-bottom-left-radius: 18px; border-bottom-right-radius: 18px;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px;">Cerrar</button>
                    <button type="button" class="btn btn-primary px-4 shadow-sm" onclick="registrarCita(event);" id="btnAccion" style="border-radius: 8px; background-color: #004b93; border-color: #004b93;">Guardar Cita</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "Views/Templates/footer.php"; ?>
<script src="<?php echo base_url; ?>Assets/js/citas.js?v=<?php echo time(); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const savedDate = localStorage.getItem('selectedDate');
    if (savedDate) {
        localStorage.removeItem('selectedDate');
        if (typeof frmCita === 'function') {
            frmCita();
            setTimeout(() => {
                document.getElementById("fecha").value = savedDate;
                if (typeof filtrarHoras === 'function') {
                    filtrarHoras();
                }
            }, 500);
        }
    }
});
</script>
