<?php
/**
 * JavaScript del plugin - Búsqueda en tiempo real, filtros y paginación avanzada
 */

if (!defined('ABSPATH')) {
    exit;
}

function ccn_biblioteca_scripts() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        var containers = document.querySelectorAll('.ccn-biblioteca-container');
        
        containers.forEach(function(container) {
            
            var tabla = container.querySelector('.ccn-tabla-libros');
            if (!tabla) return;
            
            var tbody = tabla.querySelector('tbody');
            var inputBuscar = container.querySelector('[id$="-buscar"]');
            var selectAutor = container.querySelector('[id$="-autor"]');
            var selectDisponibilidad = container.querySelector('[id$="-disponibilidad"]');
            var contadorSpan = container.querySelector('[id$="-contador"]');
            var btnLimpiar = container.querySelector('[id$="-limpiar"]');
            var paginacionContainer = container.querySelector('[id$="-paginacion"]');
            
            // Obtener todas las filas originales
            var todasLasFilas = Array.from(tbody.querySelectorAll('tr'));
            var filasFiltradas = todasLasFilas.slice();
            
            // Configuración de paginación
            var paginaActual = 1;
            var filasPorPagina = 10;
            
            // ==================== FUNCIONES DE FILTRADO ====================
            
            function filtrarTabla() {
                var textoBusqueda = inputBuscar ? inputBuscar.value.toLowerCase().trim() : '';
                var autorFiltro = selectAutor ? selectAutor.value : '';
                var disponibilidadFiltro = selectDisponibilidad ? selectDisponibilidad.value : '';
                
                filasFiltradas = todasLasFilas.filter(function(fila) {
                    var textoFila = fila.textContent.toLowerCase();
                    var autorFila = fila.getAttribute('data-autor') || '';
                    var disponibilidadFila = fila.getAttribute('data-disponibilidad') || '';
                    
                    var coincideTexto = textoBusqueda === '' || textoFila.indexOf(textoBusqueda) !== -1;
                    var coincideAutor = autorFiltro === '' || autorFila === autorFiltro;
                    var coincideDisponibilidad = disponibilidadFiltro === '' || disponibilidadFila === disponibilidadFiltro;
                    
                    return coincideTexto && coincideAutor && coincideDisponibilidad;
                });
                
                // Actualizar contador
                if (contadorSpan) {
                    contadorSpan.textContent = filasFiltradas.length;
                }
                
                // Reiniciar a página 1 cuando se filtra
                paginaActual = 1;
                renderizarPagina();
                renderizarPaginacion();
            }
            
            // ==================== FUNCIONES DE PAGINACIÓN ====================
            
            function getTotalPaginas() {
                return Math.ceil(filasFiltradas.length / filasPorPagina) || 1;
            }
            
            function renderizarPagina() {
                var inicio = (paginaActual - 1) * filasPorPagina;
                var fin = inicio + filasPorPagina;
                
                // Ocultar todas las filas primero
                todasLasFilas.forEach(function(fila) {
                    fila.style.display = 'none';
                });
                
                // Mostrar solo las filas de la página actual
                filasFiltradas.slice(inicio, fin).forEach(function(fila) {
                    fila.style.display = '';
                });
            }
            
            function renderizarPaginacion() {
                if (!paginacionContainer) return;
                
                var totalPaginas = getTotalPaginas();
                var totalFilas = filasFiltradas.length;
                var inicio = ((paginaActual - 1) * filasPorPagina) + 1;
                var fin = Math.min(paginaActual * filasPorPagina, totalFilas);
                
                if (totalFilas === 0) {
                    inicio = 0;
                    fin = 0;
                }
                
                var html = '<div class="ccn-paginacion-wrapper">';
                
                // Selector de filas por página
                html += '<div class="ccn-paginacion-filas">';
                html += '<label>Mostrar:</label>';
                html += '<select class="ccn-select-filas-pagina">';
                [10, 25, 50, 100].forEach(function(num) {
                    var selected = num === filasPorPagina ? ' selected' : '';
                    html += '<option value="' + num + '"' + selected + '>' + num + '</option>';
                });
                html += '</select>';
                html += '<span>filas por página</span>';
                html += '</div>';
                
                // Info de resultados
                html += '<div class="ccn-paginacion-info">';
                html += 'Mostrando <strong>' + inicio + '</strong> - <strong>' + fin + '</strong> de <strong>' + totalFilas + '</strong> resultados';
                html += '</div>';
                
                // Controles de navegación
                html += '<div class="ccn-paginacion-controles">';
                
                // Botón primera página
                html += '<button type="button" class="ccn-btn-pag ccn-btn-primera" ' + (paginaActual === 1 ? 'disabled' : '') + ' title="Primera página">';
                html += '<span>«</span>';
                html += '</button>';
                
                // Botón anterior
                html += '<button type="button" class="ccn-btn-pag ccn-btn-anterior" ' + (paginaActual === 1 ? 'disabled' : '') + ' title="Página anterior">';
                html += '<span>‹</span>';
                html += '</button>';
                
                // Input de página actual
                html += '<div class="ccn-paginacion-pagina">';
                html += '<span>Página</span>';
                html += '<input type="number" class="ccn-input-pagina" value="' + paginaActual + '" min="1" max="' + totalPaginas + '">';
                html += '<span>de ' + totalPaginas + '</span>';
                html += '</div>';
                
                // Botón siguiente
                html += '<button type="button" class="ccn-btn-pag ccn-btn-siguiente" ' + (paginaActual === totalPaginas ? 'disabled' : '') + ' title="Página siguiente">';
                html += '<span>›</span>';
                html += '</button>';
                
                // Botón última página
                html += '<button type="button" class="ccn-btn-pag ccn-btn-ultima" ' + (paginaActual === totalPaginas ? 'disabled' : '') + ' title="Última página">';
                html += '<span>»</span>';
                html += '</button>';
                
                html += '</div>'; // ccn-paginacion-controles
                html += '</div>'; // ccn-paginacion-wrapper
                
                paginacionContainer.innerHTML = html;
                
                // Agregar event listeners a los controles de paginación
                agregarEventosPaginacion();
            }
            
            function agregarEventosPaginacion() {
                if (!paginacionContainer) return;
                
                var selectFilas = paginacionContainer.querySelector('.ccn-select-filas-pagina');
                var btnPrimera = paginacionContainer.querySelector('.ccn-btn-primera');
                var btnAnterior = paginacionContainer.querySelector('.ccn-btn-anterior');
                var btnSiguiente = paginacionContainer.querySelector('.ccn-btn-siguiente');
                var btnUltima = paginacionContainer.querySelector('.ccn-btn-ultima');
                var inputPagina = paginacionContainer.querySelector('.ccn-input-pagina');
                
                // Cambiar filas por página
                if (selectFilas) {
                    selectFilas.addEventListener('change', function() {
                        filasPorPagina = parseInt(this.value);
                        paginaActual = 1;
                        renderizarPagina();
                        renderizarPaginacion();
                    });
                }
                
                // Primera página
                if (btnPrimera) {
                    btnPrimera.addEventListener('click', function() {
                        if (paginaActual !== 1) {
                            paginaActual = 1;
                            renderizarPagina();
                            renderizarPaginacion();
                        }
                    });
                }
                
                // Página anterior
                if (btnAnterior) {
                    btnAnterior.addEventListener('click', function() {
                        if (paginaActual > 1) {
                            paginaActual--;
                            renderizarPagina();
                            renderizarPaginacion();
                        }
                    });
                }
                
                // Página siguiente
                if (btnSiguiente) {
                    btnSiguiente.addEventListener('click', function() {
                        if (paginaActual < getTotalPaginas()) {
                            paginaActual++;
                            renderizarPagina();
                            renderizarPaginacion();
                        }
                    });
                }
                
                // Última página
                if (btnUltima) {
                    btnUltima.addEventListener('click', function() {
                        var totalPaginas = getTotalPaginas();
                        if (paginaActual !== totalPaginas) {
                            paginaActual = totalPaginas;
                            renderizarPagina();
                            renderizarPaginacion();
                        }
                    });
                }
                
                // Input para ir a página específica
                if (inputPagina) {
                    inputPagina.addEventListener('change', function() {
                        var nuevaPagina = parseInt(this.value);
                        var totalPaginas = getTotalPaginas();
                        
                        if (nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
                            paginaActual = nuevaPagina;
                            renderizarPagina();
                            renderizarPaginacion();
                        } else {
                            this.value = paginaActual;
                        }
                    });
                    
                    inputPagina.addEventListener('keypress', function(e) {
                        if (e.key === 'Enter') {
                            this.blur();
                        }
                    });
                }
            }
            
            // ==================== EVENT LISTENERS ====================
            
            // Búsqueda en tiempo real (con debounce)
            var debounceTimer;
            if (inputBuscar) {
                inputBuscar.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(filtrarTabla, 300);
                });
            }
            
            // Filtro por autor
            if (selectAutor) {
                selectAutor.addEventListener('change', filtrarTabla);
            }
            
            // Filtro por disponibilidad
            if (selectDisponibilidad) {
                selectDisponibilidad.addEventListener('change', filtrarTabla);
            }
            
            // Botón limpiar filtros
            if (btnLimpiar) {
                btnLimpiar.addEventListener('click', function() {
                    if (inputBuscar) inputBuscar.value = '';
                    if (selectAutor) selectAutor.value = '';
                    if (selectDisponibilidad) selectDisponibilidad.value = '';
                    filtrarTabla();
                });
            }
            
            // ==================== ORDENAMIENTO DE COLUMNAS ====================
            
            var ordenActual = { columna: null, ascendente: true };
            var headers = tabla.querySelectorAll('th[data-sort]');
            
            function ordenarFilas(filas, columna, indice, ascendente) {
                return filas.slice().sort(function(a, b) {
                    var celdaA = a.children[indice];
                    var celdaB = b.children[indice];
                    
                    // Columnas que deben ordenarse numéricamente
                    if (columna === 'codigo' || columna === 'id') {
                        var aNum, bNum;
                        
                        // Intentar obtener de data-value primero
                        if (celdaA && celdaA.hasAttribute('data-value')) {
                            aNum = parseInt(celdaA.getAttribute('data-value'), 10);
                        } else {
                            aNum = parseInt((celdaA ? celdaA.textContent : '').replace(/\D/g, ''), 10) || 0;
                        }
                        
                        if (celdaB && celdaB.hasAttribute('data-value')) {
                            bNum = parseInt(celdaB.getAttribute('data-value'), 10);
                        } else {
                            bNum = parseInt((celdaB ? celdaB.textContent : '').replace(/\D/g, ''), 10) || 0;
                        }
                        
                        if (ascendente) {
                            return aNum - bNum;
                        } else {
                            return bNum - aNum;
                        }
                    }
                    
                    // Para el resto, ordenar alfabéticamente
                    var aVal = celdaA ? celdaA.textContent.trim().toLowerCase() : '';
                    var bVal = celdaB ? celdaB.textContent.trim().toLowerCase() : '';
                    
                    if (ascendente) {
                        return aVal.localeCompare(bVal, 'es');
                    } else {
                        return bVal.localeCompare(aVal, 'es');
                    }
                });
            }
            
            headers.forEach(function(th) {
                th.style.cursor = 'pointer';
                th.addEventListener('click', function() {
                    var columna = th.getAttribute('data-sort');
                    var ascendente = !th.classList.contains('ccn-sort-asc');
                    
                    // Limpiar clases de ordenamiento de todos los headers
                    headers.forEach(function(header) {
                        header.classList.remove('ccn-sort-asc', 'ccn-sort-desc');
                    });
                    
                    th.classList.add(ascendente ? 'ccn-sort-asc' : 'ccn-sort-desc');
                    
                    // Obtener índice de la columna
                    var indice = Array.from(th.parentNode.children).indexOf(th);
                    
                    // Guardar estado de ordenamiento
                    ordenActual.columna = columna;
                    ordenActual.indice = indice;
                    ordenActual.ascendente = ascendente;
                    
                    // Ordenar ambas listas
                    todasLasFilas = ordenarFilas(todasLasFilas, columna, indice, ascendente);
                    filasFiltradas = ordenarFilas(filasFiltradas, columna, indice, ascendente);
                    
                    // Re-renderizar
                    paginaActual = 1;
                    renderizarPagina();
                    renderizarPaginacion();
                });
            });
            
            // ==================== BOTONES COPIAR ====================
            
            container.addEventListener('click', function(e) {
                var btnCopiar = e.target.closest('.ccn-btn-copiar');
                if (btnCopiar) {
                    var info = btnCopiar.getAttribute('data-info');
                    if (info) {
                        navigator.clipboard.writeText(info).then(function() {
                            // Cambiar icono temporalmente
                            var iconoOriginal = btnCopiar.textContent;
                            btnCopiar.textContent = '✓';
                            btnCopiar.classList.add('copiado');
                            setTimeout(function() {
                                btnCopiar.textContent = iconoOriginal;
                                btnCopiar.classList.remove('copiado');
                            }, 1500);
                        }).catch(function(err) {
                            console.error('Error al copiar:', err);
                            // Fallback para navegadores antiguos
                            var textArea = document.createElement('textarea');
                            textArea.value = info;
                            textArea.style.position = 'fixed';
                            textArea.style.left = '-999999px';
                            document.body.appendChild(textArea);
                            textArea.select();
                            try {
                                document.execCommand('copy');
                                btnCopiar.textContent = '✓';
                                btnCopiar.classList.add('copiado');
                                setTimeout(function() {
                                    btnCopiar.textContent = '📋';
                                    btnCopiar.classList.remove('copiado');
                                }, 1500);
                            } catch (e) {
                                console.error('Fallback copy failed:', e);
                            }
                            document.body.removeChild(textArea);
                        });
                    }
                }
            });
            
            // ==================== INICIALIZACIÓN ====================
            
            renderizarPagina();
            renderizarPaginacion();
            
        });
        
    });
    </script>
    <?php
}
add_action('wp_footer', 'ccn_biblioteca_scripts');