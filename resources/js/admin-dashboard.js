import Chart from 'chart.js/auto';

const COLORES_ESTAT = {
    pendent: { fondo: '#FEF3C7', borde: '#7A3E07' },
    tramitada: { fondo: '#DCE9FB', borde: '#1C3F86' },
    tancada: { fondo: '#E7EBED', borde: '#3A4A52' },
};

const OPCIONES_COMUNES = {
    maintainAspectRatio: false,
};

function mostrarGraficoOMensajeVacio(idCanvas, idVacio, hayDatos, dibujar) {
    const canvas = document.getElementById(idCanvas);
    const mensajeVacio = document.getElementById(idVacio);

    if (!canvas) {
        return;
    }

    if (!hayDatos) {
        canvas.hidden = true;

        if (mensajeVacio) {
            mensajeVacio.hidden = false;
        }

        return;
    }

    dibujar(canvas);
}

function iniciarGraficoSolicitudsPerEstat(datos) {
    const estats = Object.keys(datos.estatsEtiquetes);
    const valores = estats.map((estat) => datos.solicitudsPerEstat[estat] ?? 0);
    const total = valores.reduce((suma, valor) => suma + valor, 0);

    mostrarGraficoOMensajeVacio('chart-solicituds-estat', 'chart-solicituds-estat-empty', total > 0, (canvas) => {
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: estats.map((estat) => datos.estatsEtiquetes[estat]),
                datasets: [{
                    data: valores,
                    backgroundColor: estats.map((estat) => COLORES_ESTAT[estat].fondo),
                    borderColor: estats.map((estat) => COLORES_ESTAT[estat].borde),
                    borderWidth: 1,
                }],
            },
            options: {
                ...OPCIONES_COMUNES,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    });
}

function iniciarGraficoSolicitudsPerServei(datos) {
    const serveis = Object.keys(datos.solicitudsPerServei);
    const valores = Object.values(datos.solicitudsPerServei);
    const total = valores.reduce((suma, valor) => suma + valor, 0);

    mostrarGraficoOMensajeVacio('chart-solicituds-servei', 'chart-solicituds-servei-empty', total > 0, (canvas) => {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: serveis,
                datasets: [{
                    label: 'Sol·licituds',
                    data: valores,
                    backgroundColor: '#0F6E74',
                }],
            },
            options: {
                ...OPCIONES_COMUNES,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    });
}

function iniciarGraficoSolicitudsPerMes(datos) {
    const mesos = Object.keys(datos.solicitudsPerMes);
    const valores = Object.values(datos.solicitudsPerMes);
    const total = valores.reduce((suma, valor) => suma + valor, 0);

    mostrarGraficoOMensajeVacio('chart-solicituds-mes', 'chart-solicituds-mes-empty', total > 0, (canvas) => {
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: mesos,
                datasets: [{
                    label: 'Sol·licituds',
                    data: valores,
                    borderColor: '#0F6E74',
                    backgroundColor: 'rgba(15, 110, 116, 0.15)',
                    fill: true,
                    tension: 0.3,
                }],
            },
            options: {
                ...OPCIONES_COMUNES,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    });
}

function iniciarGraficoConsentiments(datos) {
    const etiquetes = Object.keys(datos.consentiments);
    const valores = Object.values(datos.consentiments);

    mostrarGraficoOMensajeVacio('chart-consentiments', 'chart-consentiments-empty', datos.familiesCount > 0, (canvas) => {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: etiquetes,
                datasets: [{
                    label: 'Famílies amb el consentiment donat',
                    data: valores,
                    backgroundColor: '#0F6E74',
                }],
            },
            options: {
                ...OPCIONES_COMUNES,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    });
}

function iniciarHero() {
    const hero = document.querySelector('.hero');

    if (!hero) {
        return;
    }

    const track = hero.querySelector('.hero__track');
    const diapositivas = Array.from(hero.querySelectorAll('.hero__slide'));
    const botonAnterior = hero.querySelector('.hero__button--prev');
    const botonSiguiente = hero.querySelector('.hero__button--next');
    const botonPausa = hero.querySelector('.hero__pause');
    const puntos = Array.from(hero.querySelectorAll('.hero__dot'));
    const prefiereMenosMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (diapositivas.length === 0) {
        return;
    }

    const INTERVALO_MS = 6000;
    let indiceActual = 0;
    let intervalo = null;
    let pausadoManualmente = false;

    function mostrar(indice) {
        indiceActual = (indice + diapositivas.length) % diapositivas.length;
        track.style.transform = `translateX(-${indiceActual * 100}%)`;

        puntos.forEach((punto, indicePunto) => {
            if (indicePunto === indiceActual) {
                punto.setAttribute('aria-current', 'true');
            } else {
                punto.removeAttribute('aria-current');
            }
        });
    }

    function detenerAvanceAutomatico() {
        if (intervalo) {
            clearInterval(intervalo);
            intervalo = null;
        }
    }

    function iniciarAvanceAutomatico() {
        if (prefiereMenosMovimiento || pausadoManualmente || diapositivas.length < 2) {
            return;
        }

        detenerAvanceAutomatico();
        intervalo = setInterval(() => mostrar(indiceActual + 1), INTERVALO_MS);
    }

    botonAnterior?.addEventListener('click', () => {
        mostrar(indiceActual - 1);
        iniciarAvanceAutomatico();
    });

    botonSiguiente?.addEventListener('click', () => {
        mostrar(indiceActual + 1);
        iniciarAvanceAutomatico();
    });

    puntos.forEach((punto, indicePunto) => {
        punto.addEventListener('click', () => {
            mostrar(indicePunto);
            iniciarAvanceAutomatico();
        });
    });

    botonPausa?.addEventListener('click', () => {
        pausadoManualmente = !pausadoManualmente;
        botonPausa.setAttribute('aria-pressed', pausadoManualmente ? 'true' : 'false');
        botonPausa.textContent = pausadoManualmente ? '▶' : '⏸';
        botonPausa.setAttribute('aria-label', pausadoManualmente ? 'Reanudar avance automático' : 'Pausar avance automático');

        if (pausadoManualmente) {
            detenerAvanceAutomatico();
        } else {
            iniciarAvanceAutomatico();
        }
    });

    hero.addEventListener('keydown', (evento) => {
        if (evento.key === 'ArrowLeft') {
            evento.preventDefault();
            mostrar(indiceActual - 1);
            iniciarAvanceAutomatico();
        } else if (evento.key === 'ArrowRight') {
            evento.preventDefault();
            mostrar(indiceActual + 1);
            iniciarAvanceAutomatico();
        }
    });

    hero.addEventListener('mouseenter', detenerAvanceAutomatico);
    hero.addEventListener('mouseleave', iniciarAvanceAutomatico);
    hero.addEventListener('focusin', detenerAvanceAutomatico);
    hero.addEventListener('focusout', iniciarAvanceAutomatico);

    mostrar(0);
    iniciarAvanceAutomatico();
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.dashboardData) {
        iniciarGraficoSolicitudsPerEstat(window.dashboardData);
        iniciarGraficoSolicitudsPerServei(window.dashboardData);
        iniciarGraficoSolicitudsPerMes(window.dashboardData);
        iniciarGraficoConsentiments(window.dashboardData);
    }

    iniciarHero();
});
