# Conformidad con el Anexo IV de la Orden TMS/369/2019

> **Este plugin no cumple el Anexo IV por sí solo, y ningún formato de curso puede hacerlo.** El anexo evalúa a la
> vez la plataforma, los contenidos, la tutoría y la documentación del centro. Este documento dice qué parte toca al
> formato, qué la cubre y qué falta. No sustituye la verificación del servicio público de empleo.

Versión analizada: 0.9.0, en revisión. Fecha: 24-12-2026.

## Resumen

El Anexo IV tiene 222 indicadores: 147 en el apartado A (certificados de profesionalidad) y 75 en el B (resto de
especialidades). Muchos se repiten en los dos. Los 79 que tocan a la plataforma, a la interfaz o al seguimiento se
analizan aquí en 46 filas; los otros 143 son de contenidos, tutoría o documentación y están citados en el
[apéndice](#apéndice-indicadores-ajenos-al-formato).

| Estado | Filas | Significado |
|---|---|---|
| **Cubierto** | 10 | La parte del formato está hecha y la demuestra una prueba automática que pasa. |
| **Cubierto (a mano)** | 5 | La parte del formato está hecha y se comprobó a mano en la fecha indicada. |
| **Parcial** | 10 | Falta una parte, o falta demostrarla. |
| **Carencia** | 0 | No existe la función. |
| Otro componente | 21 | No depende del formato. |

«Cubierto» se refiere siempre a la parte del formato: un contenido mal hecho puede incumplir el mismo indicador.

Las pruebas citadas pasaron en la [integración continua del 24-12-2026](https://github.com/ayozeweb/moodle-format_customtiles/actions/runs/51593122338)
sobre `74d0f56`: 92 tests de PHPUnit y 23 escenarios de Behat.

## Carencias por prioridad

### Prioridad 1: el indicador puede fallar en una verificación

1. **Informe de seguimiento para el alumnado al terminar cada módulo o bloque (A106, B68).** Hecho en la 0.9.0: cada
   sección y unidad tiene un informe imprimible. Queda por confirmar si basta con que el alumnado lo abra o si hay que
   avisarle o enviárselo al terminar.
2. **Seguimiento del progreso para el tutor (A101).** El informe vive en `local_customreport` (decisión del 24-12-2026).
   Este plugin ya ofrece los datos ([api.md](api.md)); falta que `local_customreport` los use.
3. ~~**Aviso cuando falta el seguimiento de finalización (A107, B69).**~~ Hecho en la 0.9.0.
4. **Chat (A14, B14, A84).** No es del formato, pero afecta a cualquier sitio con Moodle 5.3: el módulo Chat ya no
   viene en el núcleo. El anexo II exige «como mínimo, de un servicio de mensajería, un foro y un chat».

### Prioridad 2: está hecho, pero falta demostrarlo

5. **Reparto 80/20 en tableta y escritorio (A10, B10).** Medir con el índice del curso abierto y cerrado, repetir la
   medida de móvil con la versión actual y automatizarla. La orden no dice cómo se mide, así que hay que fijar un criterio.
6. **Impresión (A9, B9).** Falta una prueba de la portada, la sección y el mapa impresos.
7. **Lector de pantalla (A21, B17).** Falta el recorrido con NVDA o VoiceOver, que tiene que hacer una persona.
8. **Rendimiento en el servidor real (A5, B5).** Solo se ha medido en local.

### Prioridad 3: ajustes menores

9. ~~**Título del mapa (A31, B27).**~~ Hecho en la 0.9.0.
10. ~~**Actividades restringidas en el mapa (A1, B1).**~~ Hecho en la 0.9.0.
11. **Pruebas automáticas de tamaño de letra y de enlaces (A24, A28).** Fallarían si un cambio baja de 10 puntos o quita
    la distinción visual de un enlace.
12. **Barra de contexto en ventanas emergentes y modo seguro (A2, B2).** Falta comprobar si aparece.

## La norma

- **Texto oficial**: [Orden TMS/369/2019, de 28 de marzo](https://www.boe.es/buscar/act.php?id=BOE-A-2019-4716), BOE
  núm. 78, de 1 de abril de 2019. Consultado el 24-12-2026.
- **Es el anexo que citan `CLAUDE.md` y el plan.** Su título es «Verificación de requisitos tecnológicos, pedagógicos y
  organizativos en la modalidad de teleformación». Los requisitos técnicos de la plataforma están en el anexo II.
- **Vigencia**: el BOE no la marca como derogada y el texto consolidado indica «sin modificaciones». Las citas incluyen la
  [corrección de errores de 28 de noviembre de 2019](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2019-17096).
- **Erratas del propio BOE**: el apartado A remite al «punto 1.6 del apartado C del anexo II», que no existe, y el B
  remite al «anexo I» para la accesibilidad, que trata de los datos del registro. Los requisitos de accesibilidad
  están en el anexo II.

### Qué apartado se aplica

| Apartado | Para qué formación |
|---|---|
| A | Certificados de profesionalidad |
| B | Especialidades formativas del Catálogo no vinculadas a certificados |

**El encaje actual del apartado A está por confirmar.** El [Real Decreto 659/2023](https://www.boe.es/buscar/act.php?id=BOE-A-2023-16889)
derogó el Real Decreto 34/2008, que regulaba los certificados de profesionalidad, salvo su anexo IV, y también la Orden
ESS/1897/2013 en lo que se le oponga. Su artículo 202 fija requisitos propios para la plataforma en modalidad virtual.
La orden TMS/369/2019 sigue sin derogar, pero conviene preguntar al servicio público de empleo qué norma aplica a los
certificados actuales. Esta duda no afecta al apartado B.

### Diferencias con lo que decían `CLAUDE.md` y el plan

| Lo que se decía | Lo que dice la orden |
|---|---|
| El contenido ocupa «al menos el 80 %» | «entorno al 80 %», y la navegación «no supera el 20 %» |
| Reanudar donde se dejó la sesión | Solo está en el apartado A |
| Barra de progreso por módulo o UF | Por «módulo/unidad formativa» en A y por «apartado o bloque de formación» en B |
| Mapa, contexto, saltar al contenido, impresión y 10 puntos | Correcto, en los dos apartados |
| WCAG 2.1 AA | La orden pide WCAG 2.0 AA y la norma UNE 139803:2012 «o posteriores actualizaciones». El objetivo del plugin es más exigente |
| Objetivos táctiles de 44 px | No aparece en el Anexo IV. Es una decisión de diseño |
| Categorías AF, AE, PP y PO | No aparecen en el Anexo IV. Son una convención de trabajo |

## Matriz

El BOE no numera los indicadores. Aquí «A1» es el primer guion del apartado A y «B1» el primero del B, en el orden
del texto. Cuando una fila tiene los dos números y una sola cita, el texto es idéntico en ambos.

«Material» es el material virtual de aprendizaje: SCORM, H5P, vídeos, documentos y actividades.

### Usabilidad

| N.º | Cita literal | Corresponde a | Qué lo cubre | Prueba | Estado |
|---|---|---|---|---|---|
| **A1 y B1** | «Existencia de un mapa de navegación que muestre el contenido de forma clara y organizada.» | Formato | Mapa del curso con secciones, unidades, actividades y estados, en panel y en página propia (`map.php`), a un toque desde la cabecera y la barra de contexto. Las actividades restringidas salen como bloqueadas, con el motivo, si el docente permite verlas. | [orientation_test.php](../tests/orientation_test.php): `test_course_map`, `test_map_fragment`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_map_nests_units`. [progress_report_test.php](../tests/progress_report_test.php): `test_restricted_activities`. [course_page.feature](../tests/behat/course_page.feature): «The course map lists every section and activity» | **Cubierto** |
| **A2 y B2** | «Existencia de información de contexto (que permite el alumnado identificar en todo momento su posición en relación con el contenido global de la acción formativa).» | Formato (dentro de cada recurso, el material) | Barra de contexto en la página de sección y en la de actividad: «Módulo · Unidad 2 de 2», «Actividad 2 de 3». Sin comprobar en actividades que se abren en ventana emergente o en modo seguro. | [orientation_test.php](../tests/orientation_test.php): `test_context_line_for_activity`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_unit_navigation_and_context`. [course_page.feature](../tests/behat/course_page.feature) | **Cubierto** |
| **A3 y B3** | «Navegación flexible y autónoma (acceso en cualquier momento a puntos concretos del contenido, retroceso o revisión de contenidos anteriores y avance a los futuros, acceso a recursos de aprendizaje adicionales, restauración de las acciones realizadas volviendo a un contenido ya visitado, etc.).» | Formato y material | Acceso directo desde la portada y el mapa, sección anterior y siguiente, vuelta a la sección. Las restricciones de acceso que ponga el docente limitan esta libertad. | [orientation_test.php](../tests/orientation_test.php): `test_section_view_export`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_unit_navigation_and_context`. [course_page.feature](../tests/behat/course_page.feature): «Opening a section shows its header…» | **Cubierto** |
| **A4 y B4** | «Interfaz (iconos, menús, botones, etc.) configurada de forma lógica, bien definida y con un diseño uniforme.» | Formato, tema y material | Los seis diseños comparten iconos, botones y colores. Que la interfaz sea «lógica y bien definida» es una valoración de quien inspecciona. | Sin prueba. Capturas en [screenshots](screenshots/) | **Parcial** |
| **A5 y B5** | «Navegación sin fallos o demoras.» | Servidor, formato y material | Número de consultas constante aunque crezca el curso. LCP de 0,44 a 0,66 s y CLS 0, medidos en un Moodle local con red y CPU limitadas, no en el servidor real. | [performance_test.php](../tests/performance_test.php): `test_queries_do_not_grow_with_sections`. Medición del 18-11-2026 en [rendimiento.md](rendimiento.md) | **Parcial** |
| **A6 y B6** | «Navegación sencilla e intuitiva (los íconos y botones representan claramente su propósito y se comprende su función con claridad y no precisa consultar instrucciones de ayuda).» | Formato, tema y material | Botones con icono y texto. El botón del mapa muestra solo el icono en pantallas estrechas y conserva el texto para lectores de pantalla. | Sin prueba con usuarios | **Parcial** |
| **A7 y B7** | «Correcta inserción y visualización sin dificultad de los recursos multimedia (imágenes, gráficos, audio y vídeos) utilizados en la presentación de los contenidos (tamaño adecuado y/o audición y carga de los mismos que no ralentiza su presentación en pantalla).» | Material | El formato solo responde de las portadas: tamaño reservado, WebP y carga diferida. | [performance_test.php](../tests/performance_test.php): `test_webp_covers_and_first_row` (solo portadas) | Otro componente |
| **A8 y B8** | «Funcionamiento correcto de los hiperenlaces utilizados en la presentación de los contenidos (velocidad adecuada, enlaces rotos o páginas no encontradas).» | Material | El formato solo genera enlaces internos de Moodle. | No aplica al formato | Otro componente |
| **A9 y B9** | «Posibilidad de imprimir sin dificultad por parte del alumnado el contenido de las pantallas, las tablas de contenidos y otros materiales de aprendizaje, incluidos los recursos adicionales.» | Formato y material | Hoja de impresión para portada, sección y mapa. Imprimir un SCORM, un H5P o un PDF depende de cada recurso. | Sin prueba automática ni procedimiento manual fechado | **Parcial** |
| **A10 y B10** | «El contenido ocupa entorno al 80 % del espacio de la página, mientras que el espacio destinado a la navegación no supera el 20 %.» | Formato, tema y material | Contenido medido a 360×800: 83 % en portada, 92 % en sección y 84 % en actividad. Falta medir tableta y escritorio, donde el índice del curso ocupa espacio. | Medición del 16-11-2026 con la versión 0.3.0 ([STATUS.md](../STATUS.md)), sin repetir desde entonces | **Parcial** |
| **A11 y B11** | «Existencia de caducidad en la sesión por inactividad del alumno al transcurrir un tiempo determinado.» | Configuración de Moodle | Caducidad de la sesión en la administración del sitio. | Comprobar en cada sitio | Otro componente |

### Interactividad

| N.º | Cita literal | Corresponde a | Qué lo cubre | Prueba | Estado |
|---|---|---|---|---|---|
| **A12 y B12** | A: «Recursos multimedia (imágenes, gráficos, audio y vídeos) utilizados en la presentación de los contenidos necesarios, suficientes, coherentes con el contenido textual (no solo tienen una función estética sino que añaden elementos significativos para mejorar/facilitar la comprensión y el aprendizaje del contenido al que se refieren) y adecuados al nivel de cualificación del certificado de profesionalidad.»<br><br>B: «Recursos multimedia (imágenes, gráficos, audio y vídeos) utilizados en la presentación de los contenidos necesarios, suficientes, coherentes con el contenido textual (no solo tienen una función estética sino que añaden elementos significativos para mejorar/facilitar la comprensión y el aprendizaje del contenido al que se refieren) y adecuados al nivel de cualificación de la especialidad formativa.» | Material | Nada del formato. | No aplica al formato | Otro componente |
| **A13 y B13** | «Presentación clara y concisa de todos los elementos o ideas principales del contenido, siendo mínima la necesidad de intervención manual (mediante clics o scroll o barra de desplazamiento) para visualizarlos (se controla la longitud de la página y se contrae la información, que puede ser ampliada con ventanas emergentes, títulos, viñetas, etc. sin necesidad de navegar).» | Material | Nada del formato. | No aplica al formato | Otro componente |
| **A14 y B14** | «Utilización de distintas herramientas de comunicación, tanto síncronas (chat, foro, aula virtual) como asíncronas (correo electrónico o buzón, videoconferencia) para promover la interacción durante el proceso formativo.» | Moodle y centro | Foro y mensajería son de Moodle. **El módulo Chat [salió del núcleo en Moodle 5.0](https://moodle.org/mod/forum/discuss.php?d=467335)**, así que en 5.3 hay que instalarlo aparte o usar otra herramienta. | Comprobar en cada sitio | Otro componente |
| **A15** | «Posibilidad de reanudar la sesión de formación en el punto donde se dejó la sesión anterior.» | Formato (dentro de cada recurso, el material) | Botón «Continuar donde lo dejaste»: abre la última actividad visitada o, si ya está completada, la siguiente pendiente. Llega hasta la actividad; el punto exacto dentro de un SCORM o un vídeo depende del recurso. | [course_data_test.php](../tests/course_data_test.php): `test_continue`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_continue_follows_page_order`. [mobile_test.php](../tests/mobile_test.php): `test_continue_from_app_views`. [course_page.feature](../tests/behat/course_page.feature) | **Cubierto** |
| **A16** | «Posibilidad de que el usuario (sea tutor-formador o alumno) pueda visualizar quien está conectado en cada momento.» | Configuración de Moodle | Bloque «Usuarios en línea». | Comprobar en cada sitio | Otro componente |
| **A17** | «Posibilidad de establecer contactos on line entre el alumnado.» | Moodle | Mensajería y foros. | Comprobar en cada sitio | Otro componente |
| **A18** | «Existencia de herramientas personales: blog, portfolio a disposición del alumnado.» | Moodle | Blog de usuario. El portafolio hay que comprobarlo en el sitio. | Comprobar en cada sitio | Otro componente |

### Accesibilidad

| N.º | Cita literal | Corresponde a | Qué lo cubre | Prueba | Estado |
|---|---|---|---|---|---|
| **A19 y B15** | «Imágenes y fotografías bien recortadas, con adecuada resolución y etiquetadas (se acompañan de un breve texto alternativo o disponen de pies con información complementaria o de descripciones textuales más amplias).» | Formato y material | Las portadas son decorativas (`alt=""`) y el nombre va en texto. Los logotipos llevan alternativa tomada del nombre del archivo. Las imágenes de los contenidos son del material. | [orientation_test.php](../tests/orientation_test.php): `test_logos_strip`. [design_test.php](../tests/design_test.php): `test_focus` | **Cubierto** |
| **A20 y B16** | «Animaciones de vídeo y audio acompañadas de un botón de reproducción/pausa, con subtítulos, transcripción del sonido y descripción del vídeo.» | Material | El formato no incluye vídeo ni audio. | No aplica al formato | Otro componente |
| **A21 y B17** | «Orden de lectura y navegación lógico e intuitivo (siempre el mismo que el orden visual).» | Formato, tema y material | El orden con teclado coincide con el visual. Falta el recorrido con lector de pantalla. | Recorrido con teclado del 18-11-2026 en [rendimiento.md](rendimiento.md) | **Parcial** |
| **A22 y B18** | «Instrucciones para desarrollar acciones dentro del material virtual de aprendizaje no dependientes de características visuales o auditivas (por ejemplo «haga clic en el icono de la izquierda para continuar», «el pitido indica que puede continuar», «tiene más información en la columna de la derecha» etc.).» | Material | Nada del formato. | No aplica al formato | Otro componente |
| **A23 y B19** | «Se evita el uso del color como único medio de transmitir información y mejorar la comprensión del mensaje, indicar una acción o solicitar una respuesta, puesto que algunos usuarios no serán capaces de distinguir los colores de la página.» | Formato y material | Cada estado lleva icono, texto y color. Las categorías llevan código y nombre. | [api_test.php](../tests/api_test.php): `test_cm_badge_output`. [course_data_test.php](../tests/course_data_test.php): `test_locked_section`. [course_page.feature](../tests/behat/course_page.feature) (textos «Not started» e «In progress») | **Cubierto** |
| **A24 y B20** | «Enlaces que se reconocen fácilmente y se diferencian visualmente no sólo a través del color (por ejemplo, con subrayado, cambiando el aspecto del enlace o del cursor al pasar sobre el enlace, etc.).» | Formato, tema y material | Los enlaces del formato son tarjetas, botones o títulos. No hay una comprobación específica de este punto. | Sin prueba | **Parcial** |
| **A25 y B21** | «Enlaces identificados con texto significativo que tiene sentido fuera de contexto (se evitan enlaces con texto tipo pinche aquí, haga clic aquí, más, continuar, etc.).» | Formato y material | «Continuar» y «Sección siguiente» van siempre acompañados del nombre del destino. | Lectura de [hero.mustache](../templates/local/hero.mustache) y [content.mustache](../templates/local/content.mustache), 24-12-2026 | **Cubierto (a mano)** |
| **A26 y B22** | «Contraste suficiente entre el color de fondo y el color del texto a fin de facilitar la lectura (tener especial atención con los tonos claros de gris, naranja y amarillo).» | Formato y material | Contraste AA en todos los temas, colores de sección e insignias. Los colores insuficientes se corrigen. | [skin_test.php](../tests/skin_test.php): `test_skins_have_aa_contrast`, `test_palette_adjusts_low_contrast`. [api_test.php](../tests/api_test.php): `test_badge_contrast` | **Cubierto** |
| **A27 y B23** | «Tipo y tamaño de la fuente (letra), efectos tipográficos (negrita, cursiva, etc.), ancho de línea, alineación e interlineado (espacio entre las líneas de texto) empleados para presentar los contenidos no dificultan la legibilidad y facilitan la lectura.» | Formato, tema y material | Escala tipográfica propia con texto base de 16 px. La legibilidad es una valoración de quien inspecciona. | Sin prueba | **Parcial** |
| **A28 y B24** | «Tamaño de letra (tamaño de la fuente) suficientemente grande como para no dificultar la legibilidad del texto (no es inferior a 10 puntos que se considera el tamaño mínimo aceptable).» | Formato y material | El texto más pequeño del formato es de 0,875 rem: 14 px o 10,5 puntos con el tamaño normal del navegador. | Lectura de todos los `font-size` de [scss](../scss/), 24-12-2026 | **Cubierto (a mano)** |
| **A29 y B25** | «Uso de mayúsculas restringido a lo estrictamente necesario (pueden ser difíciles de leer y puede que no se visualicen correctamente en algunos lectores de pantalla).» | Formato y material | Ningún estilo convierte texto a mayúsculas. | Búsqueda de `text-transform` en [scss](../scss/), 24-12-2026 | **Cubierto (a mano)** |
| **A30 y B26** | «Disponibilidad de cualquier funcionalidad de la página utilizando el teclado, a menos que la funcionalidad no se pueda lograr de cualquier manera conocida usando un teclado (por ejemplo, dibujo a mano alzada).» | Formato, Moodle y material | Todo se alcanza con teclado y el foco es visible. El gesto de deslizar tiene botones equivalentes. | Recorrido del 18-11-2026 en [rendimiento.md](rendimiento.md). Botones: [carousel.feature](../tests/behat/carousel.feature) | **Cubierto (a mano)** |
| **A31 y B27** | «Identificación de todas las páginas del material virtual de aprendizaje a través de su título o encabezado, que describe su temática o propósito e indica su localización.» | Formato, Moodle y material | Secciones y actividades usan el título de Moodle. El mapa y el informe de progreso llevan el nombre del curso en el título. | Comprobado en el navegador, 24-12-2026 | **Cubierto (a mano)** |
| **A32 y B28** | «Existencia de un enlace al contenido principal, visible en la parte superior de la página, que permite saltar la navegación y acceder de forma directa a dicho contenido sin necesidad de usar botones, mapa de contenidos, migas de pan (para usuarios de teclado o lector de pantalla).» | Formato | «Saltar al contenido», primer elemento de la página que recibe el foco. | [orientation_test.php](../tests/orientation_test.php): `test_skip_link`. [course_page.feature](../tests/behat/course_page.feature): «The skip link and the context line are present for students» | **Cubierto** |

### Dimensión pedagógica: lo que depende de la plataforma

| N.º | Cita literal | Corresponde a | Qué lo cubre | Prueba | Estado |
|---|---|---|---|---|---|
| **A63 y B33** | A: «Presentación organizada de los contenidos a través de índices, mapas, tablas de contenido, esquemas epígrafes o titulares de fácil discriminación (dando al alumnado la posibilidad de obtener una visión global del módulo/unidad, etc. que va a estudiar/aprender de forma que no se enfrente a una gran masa de información y sepa en todo momento donde se encuentra).»<br><br>B: «Presentación organizada de los contenidos a través de índices, mapas, tablas de contenido, esquemas epígrafes o titulares de fácil discriminación (dando al alumnado la posibilidad de obtener una visión global del apartado que va a estudiar/aprender de forma que no se enfrente a una gran masa de información y sepa en todo momento donde se encuentra).» | Material y formato | La portada y el mapa dan la visión global del curso. El índice interno de cada unidad es del material. | [orientation_test.php](../tests/orientation_test.php): `test_course_map`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_map_nests_units` | **Cubierto** |
| **A84** | «Inclusión, entre los recursos didácticos, de al menos, un foro y un chat, cuya finalidad y temática está relacionada con la actividad formativa.» | Centro | Ver A14 sobre el chat. | Comprobar en cada curso | Otro componente |
| **A99 y B59** | «Existencia de una consulta accesible al alumnado sobre los resultados obtenidos en las actividades y trabajos de evaluación desarrollados durante el proceso de aprendizaje.» | Moodle | Libro de calificaciones. | Comprobar en cada curso | Otro componente |
| **A100** | «Existencia de monitorización o registro de la entrada, duración y frecuencia de permanencia del alumnado en la acción formativa (número de accesos/visitas al contenido/recursos, tiempo y periodicidad de la conexión), mediante las que el tutor-formador puede determinar el ritmo de aprendizaje e intervenir de forma explícita para incentivarlo e impulsarlo.» | Moodle y `local_customreport` | Moodle registra los accesos. La duración de la conexión necesita un informe añadido. | No aplica al formato | Otro componente |
| **B64** | «Existencia de monitorización o registro de la entrada y tiempo de permanencia del alumnado en la acción formativa (número de accesos/visitas al contenido/recursos y duración de la conexión), cuya consulta está accesible al tutor, entre cuyas funciones, está llevar un control de estos registros.» | Moodle y `local_customreport` | Igual que A100. | No aplica al formato | Otro componente |
| **A101** | «Disponibilidad de herramientas que registran, de forma continua y sistemática, el progreso del aprendizaje de cada participante: contenidos completados, actividades de aprendizaje y evaluación realizadas y resultados obtenidos en las mismas, a disposición del tutor-formador para que efectúe el control y supervisión de la evolución del aprendizaje de cada alumno (progreso / dificultades de aprendizaje) y la determinación de su rendimiento.» | Moodle, formato y `local_customreport` | El formato ofrece la estructura del curso y el progreso de cada alumno a otros plugins, con permiso propio y respeto de los grupos ([api.md](api.md)). El informe del tutor es de `local_customreport`, que todavía no usa estos datos: calcula los suyos. | [progress_api_test.php](../tests/progress_api_test.php): `test_user_progress`, `test_permissions` | **Parcial** |
| **A102** | «Disponibilidad de herramientas que trazan, de forma continua y sistemática, la participación de cada alumno en las actividades de aprendizaje como foros, debates, chats, etc., a disposición del tutor- formador para que valore el grado en que dicha participación se produce, así como el tipo y cuantía de las aportaciones del alumnado, y realice el seguimiento y control de su participación a lo largo del módulo/unidad formativa» | Moodle y `local_customreport` | Informes de participación y registros de Moodle. | No aplica al formato | Otro componente |
| **A105 y B67** | A: «Existencia de un registro de la participación del alumnado en las actividades de aprendizaje propuestas (traza en foros, debates, chats, etc.), cuya consulta está accesible al tutor, entre cuyas funciones, está llevar un control de los registros de participación y, a partir de la valoración que el tutor-formador hace del grado en que dicha participación se produce y del tipo y cuantía de las aportaciones del alumnado, se realiza el seguimiento de su aprendizaje forma continua y sistemática a lo largo del módulo/unidad formativa.»<br><br>B: «Existencia de un registro de la participación del alumnado en las actividades de aprendizaje propuestas (traza en foros, debates, chats, etc.), cuya consulta está accesible al tutor, entre cuyas funciones, está llevar un control de los registros de participación y, a partir de la valoración que el tutor-formador hace del grado en que dicha participación se produce y del tipo y cuantía de las aportaciones del alumnado, se realiza el seguimiento de su aprendizaje forma continua y sistemática a lo largo de la especialidad formativa.» | Moodle y `local_customreport` | Igual que A102. | No aplica al formato | Otro componente |
| **A106 y B68** | A: «Suministro al alumnado, al término de cada módulo o unidad formativa, de un informe de seguimiento.»<br><br>B: «Suministro al alumnado, al término de cada apartado o bloque de formación, de un informe de seguimiento.» | Formato o `local_customreport` | Informe imprimible del curso, de cada sección y de cada unidad, con actividades, fechas y calificaciones. Se abre desde la portada y desde la sección en cualquier momento. No se envía ni se avisa al terminar. | [progress_report_test.php](../tests/progress_report_test.php): `test_course_report`, `test_section_and_unit_report`, `test_hidden_grades`. [progress_report.feature](../tests/behat/progress_report.feature): «A student follows their progress in the course and in a section» | **Parcial** |
| **A107 y B69** | A: «Existencia de una barra de progreso disponible por módulo/unidad formativa sobre el progreso en el aprendizaje del alumnado.»<br><br>B: «Existencia de una barra de progreso disponible por apartado o bloque de formación sobre el progreso en el aprendizaje del alumnado.» | Formato | Barra en cada sección, y en la página de cada unidad. La sección suma sus unidades. **Solo aparece si el curso y las actividades tienen activado el seguimiento de finalización**. En modo edición, el formato avisa al docente cuando falta y enlaza con el ajuste. | [course_data_test.php](../tests/course_data_test.php): `test_progress_and_cache`. [hierarchy_test.php](../tests/hierarchy_test.php): `test_progress_aggregates_units`. [progress_report_test.php](../tests/progress_report_test.php): `test_tracking_notice`. [course_page.feature](../tests/behat/course_page.feature): «Progress and the continue button follow the completion of activities» | **Cubierto** |
| **A108** | «Inclusión de herramientas mediante las que el tutor-formador puede establecer la agenda y calendario de la acción formativa.» | Moodle | Calendario del curso. El formato muestra las fechas del curso y los avisos de plazo. | [orientation_test.php](../tests/orientation_test.php): `test_due_states` (solo avisos) | Otro componente |
| **A109** | «A lo largo de la acción formativa/módulo formativo (generalmente a la mitad de su desarrollo) se solicita expresamente al alumnado participante que valore la calidad del propio programa de formación (contenidos, actividades de aprendizaje, tutorías, etc.).» | Centro | Encuesta en mitad del curso. | Comprobar en cada curso | Otro componente |
| **A111** | «Se dispone y está documentada la utilización de un foro/chat de tutores-formadores, no visible para el alumnado.» | Centro | Foro oculto para el alumnado. | Comprobar en cada curso | Otro componente |
| **A147** | «Accesibilidad permanente para el alumnado.» | Centro | Se refiere a la Guía del alumno, que se puede publicar en la primera sección. | Comprobar en cada curso | Otro componente |

## Anexo II: lo que toca al formato

El Anexo IV remite al anexo II para valorar la plataforma. Casi todo es del servidor, de Moodle o del centro. Esto es lo
que toca al formato:

| Cita literal | Qué aporta el formato | Estado |
|---|---|---|
| «Personalización con la imagen institucional de la administración laboral correspondiente, con las pautas de imagen corporativa que se establezcan.» | Franja de logotipos que sube la administración. Está desactivada por defecto y el plugin no incluye logotipos. Prueba: [orientation_test.php](../tests/orientation_test.php): `test_logos_strip`. | **Parcial**: las pautas de cada convocatoria las revisa el centro |
| «la plataforma de teleformación será multisoporte (accesible vía internet, mediante los siguientes dispositivos: ordenador portátil, teléfono móvil, tablet)» (solo certificados) | Diseño adaptable comprobado a 360, 768 y 1280 px con navegador. Ver [capturas](screenshots/) y [rendimiento.md](rendimiento.md). | **Parcial**: falta probar en dispositivos físicos |
| «Cumplimiento del nivel de accesibilidad (AA) en base a los estándares establecidos en la norma UNE 139803:2012 y en las Guías de Accesibilidad para Contenidos Web, en su versión WCAG 2.0.» | Contraste probado de forma automática. Auditoría con axe sin fallos propios, hecha a mano en noviembre de 2026. | **Parcial**: falta el lector de pantalla y axe no está en la integración continua |
| «estructuración por módulos y unidades» | Secciones como módulos y subsecciones como unidades. Prueba: [hierarchy_test.php](../tests/hierarchy_test.php): `test_progress_aggregates_units`. | **Cubierto** |

## Qué supone para la fase 3b

| Tarea prevista en el plan | Respaldo en la orden |
|---|---|
| Vista «Mi progreso» del alumno | **Hecha** en la 0.9.0: A106 y B68 |
| Datos para el informe del tutor | **Hechos** en la 0.9.0: A101. El informe vive en `local_customreport` |
| Declaración de accesibilidad | Útil como prueba de A19 a A32. La orden no la pide |
| Horas totales del curso | No la pide como función de la plataforma |
| Tutor, guía y calendario en la cabecera | No la pide. Ayuda a que la guía esté siempre accesible (A147) |
| Más siglas en el preset de categorías | Sin respaldo en el Anexo IV |

El aviso de finalización sin activar también está hecho. Conviene añadir la medición del 80/20 y la prueba de impresión.

## Apéndice: indicadores ajenos al formato

Citas literales de los 143 indicadores restantes. Todos están **fuera del alcance** del formato.

### Apartado A

**Planificación didáctica de la acción formativa.** Corresponde a: centro (proyecto formativo).

- **A33** «Existencia de la planificación didáctica de la acción formativa (incluida en el Proyecto Formativo en el modelo establecido en el anexo III de la Orden ESS/1897/2013, de 10 de octubre).»
- **A34** «Cumplimentación (completa) de la planificación didáctica de la acción formativa para todos los módulos/unidades formativas que configuran el certificado de profesionalidad cuya acreditación se solicita, incluyendo el módulo de formación práctica en centros de trabajo, cuando el curso sea de certificado completo.»
- **A35** «Coherencia de los períodos de impartición de todos los módulos y unidades formativas respecto de la duración de los mismos establecida en el correspondiente Real Decreto, asegurando que se contemplan todas las horas previstas en el certificado de profesionalidad.»
- **A36** «Integración de los períodos de realización de las tutorías presenciales (cuando sea obligatoria su planificación conforme a lo indicado en el anexo I de la Orden ESS/1897/2013, de 10 de octubre) en el periodo de realización del módulo formativo al que se refieren.»

**Programación didáctica de cada módulo.** Corresponde a: centro (proyecto formativo).

- **A37** «Existencia de programación didáctica (incluida en el Proyecto Formativo conforme al modelo establecido en el anexo IV de la Orden ESS/1897/2013, de 10 de octubre) para cada módulo/unidad formativa que configura el curso.»
- **A38** «Programación didáctica de cada módulo formativo completa (incluyendo para cada módulo y unidad formativa todos los elementos recogidos en el citado modelo).»
- **A39** «Formulación del objetivo general de cada módulo formativo (incluido en la programación didáctica) mediante un enunciado que describa, de forma sintética, las competencias que el alumnado debe lograr al finalizar el módulo formativo al que se refiere y, por ello, compendia el referente competencial, es decir las realizaciones profesionales, a las que se dirigen las capacidades del módulo.»
- **A40** «Existencia de Objetivos específicos del módulo/unidad formativa incluidos en la programación didáctica que transcriban las capacidades y criterios de evaluación tal como aparecen en el anexo del Real Decreto que regula el correspondiente certificado de profesionalidad.»
- **A41** «Objetivos específicos del módulo/unidad formativa completos (recogen todas las capacidades y criterios de evaluación establecidos para ese módulo formativo en el anexo del Real Decreto que regula el correspondiente certificado de profesionalidad).»
- **A42** «Ajuste de los contenidos programados a los establecidos en los módulos/unidades formativas correspondientes (se corresponden con las capacidades y criterios de evaluación a los que se asocian) y secuenciación pedagógica de los mismos.»
- **A43** «Concreción de las estrategias metodológicas, actividades y recursos didácticos recogidos en las programaciones didácticas y adecuación de los mismos para la adquisición de las capacidades y criterios de evaluación asociados.»
- **A44** «Existencia de las tutorías presenciales normativamente establecidas (según lo que indique a este respecto el anexo I de la Orden ESS/1897/2013, de 10 de octubre), programadas en el modelo del anexo IV de la citada Orden»
- **A45** «Ajuste de las tutorías presenciales programadas a lo establecido en anexo I de la Orden ESS/1897/2013, de 10 de octubre respecto a las capacidades y criterios de evaluación a los que deben referirse y a su duración.»
- **A46** «Concreción, a través de una denominación sintética, de las actividades de aprendizaje que se realizarán en las tutorías presenciales programadas.»
- **A47** «Adecuación de las actividades de aprendizaje programadas en las tutorías presenciales para la adquisición de las capacidades y criterios de evaluación a las que se refieren.»

**Planificación de la evaluación.** Corresponde a: centro (proyecto formativo).

- **A48** «Existencia de planificación de la evaluación para cada módulo/unidad formativa que configura la acción formativa (incluida en el Proyecto Formativo conforme al modelo establecido en el anexo V de la Orden ESS/1897/2013, de 10 de octubre).»
- **A49** «Cumplimentación completa de la planificación de la evaluación del aprendizaje que se prevé realizar durante cada módulo formativo (incluye para cada módulo y unidad formativa todos los elementos recogidos en el citado modelo).»
- **A50** «Existencia de planificación de actividades de evaluación durante el proceso de aprendizaje para todos y cada uno de los módulos (o en su caso, unidades formativas) que configuran la acción formativa.»
- **A51** «Los períodos planificados para llevar a cabo la evaluación durante el proceso de aprendizaje abarcan la duración del módulo o unidad formativa, no concentrándose en un solo momento.»
- **A52** «Existencia de una variedad de actividades e instrumentos de evaluación (tanto en el formato de autoevaluación con retroalimentación del sistema o del tutor-formador, de trabajos o tareas individuales y grupales, de pruebas confeccionada a este fin, de intervenciones en foros y chats, etc.) mediante los que llevar a cabo la evaluación durante proceso de aprendizaje.»
- **A53** «Adecuación de las actividades e instrumentos de evaluación planificados durante el proceso de aprendizaje al nivel de las capacidades y criterios de evaluación a comprobar.»
- **A54** «Existencia de una planificación sobre las pruebas de evaluación final para cada módulo (o en su caso, unidad formativa).»
- **A55** «Integración del período previsto para la realización de las pruebas de evaluación final de cada módulo (o en su caso, unidad formativa) en el período de realización del curso.»
- **A56** «Existencia de una previsión de fechas para la realización de la segunda convocatoria de las pruebas de evaluación final.»
- **A57** «Las pruebas de evaluación final planificadas miden tanto las competencias de carácter teórico-práctico, como práctico (pruebas objetivas, pruebas de ejecución, supuestos prácticos).»

**Objetivos.** Corresponde a: material.

- **A58** «Existencia de objetivo general de cada módulo formativo en el material virtual de aprendizaje, que concuerda con el incluido en la programación didáctica de dicho módulo formativo recogida en el Proyecto formativo.»
- **A59** «Existencia de objetivos específicos de cada módulo formativo en el material virtual de aprendizaje, que concuerdan con los incluidos en la programación didáctica de dicho módulo formativo recogida en el Proyecto formativo.»

**Contenidos.** Corresponde a: material.

- **A60** «Presentación completa de contenidos respecto de los establecidos para los correspondientes módulos o unidades formativas en el anexo del Real Decreto que regula el certificado de profesionalidad a que se refieren, que se corresponden con los indicados en la programación didáctica de dicho módulo formativo recogida en el Proyecto formativo.»
- **A61** «Coherencia de los contenidos de los módulos y unidades formativas con las capacidades y criterios de evaluación a los que se refieren (objetivos de aprendizaje) y adecuación de los mismos a las competencias que se han de adquirir.»
- **A62** «Tratamiento (complejidad, profundidad, etc.) de los contenidos ajustado al nivel de cualificación de los módulos y unidades formativas a los que se refieren.»
- **A64** «Secuenciación pedagógica de los contenidos de los módulos y unidades formativas de tal manera que permiten su comprensión y retención.»
- **A65** «Existencia de ejemplos, situaciones de la vida profesional y casos referentes a los contenidos de los módulos y unidades formativas que favorecen su comprensión práctica.»
- **A66** «Existencia de un resumen final al término de los módulos/unidades formativas o unidades de aprendizaje.»
- **A67** «Existencia de un enfoque inclusivo de género (no hay lenguaje sexista) en la redacción de los contenidos.»
- **A68** «Inclusión de diferentes contextos profesionales en los que se desempeña el alumnado participante.»
- **A69** «Redacción de los contenidos sin errores ortográficos ni gramaticales.»
- **A70** «Existencia de rigor y actualización de los contenidos de los módulos y unidades formativas.»

**Estrategias metodológicas.** Corresponde a: material y centro.

- **A71** «Ajuste de las estrategias metodológicas a las incluidas en la programación didáctica de módulo formativo recogida en el proyecto formativo.»
- **A72** «Adecuada combinación de métodos de aprendizaje (trabajo individual, grupal y mixto) respecto de las capacidades y criterios de evaluación a los que hace referencia.»
- **A73** «Apoyo explícito de la participación activa del alumnado en el proceso formativo y promoción de su contribución personal como método de aprendizaje (por ejemplo, solicitando su reflexión, conclusiones o solución a problemas y casos, a través del trabajo en grupo, mediante la retroalimentación de los compañeros, con foros de discusión, etc.).»
- **A74** «Apoyo explícito del aprendizaje colaborativo es apoyado, que forma parte de las estrategias pedagógicas (por ejemplo, a través de trabajo en grupo, foros de discusión, etc.), de manera que el alumnado deba realizar actividades de colaboración bajo la orientación y supervisión de los tutores-formadores.»

**Actividades de aprendizaje.** Corresponde a: material.

- **A75** «Adecuación de las actividades de aprendizaje contenidas en el material virtual de para la adquisición de las capacidades, coherencia con los criterios de evaluación asociados y ajuste a las descritas en la programación didáctica del módulo formativo recogida en el Proyecto formativo.»
- **A76** «Adecuada complejidad y dificultad de las actividades de aprendizaje contenidas en el material virtual de aprendizaje al nivel de cualificación del módulo formativo al que se refieren.»
- **A77** «Aplicación práctica de los contenidos mediante el planteamiento de actividades de aprendizaje (contenido no es meramente informativo).»
- **A78** «Existencia de feed-back para el alumno sobre los resultados obtenidos al realizar las actividades de aprendizaje (autoevaluables o valoradas por el tutor-formador), mediante la indicación de las respuestas erróneas y las respuestas correctas, o a través al alumnado como debe proceder para superar los fallos.»
- **A79** «Relevancia de las actividades de aprendizaje para la práctica profesional (por ejemplo a través de estudios de casos, ejemplos prácticos y de la vida profesional, buenas prácticas).»
- **A80** «Inclusión de demostraciones que permiten al alumnado observar y practicar paso a paso procesos complejos.»
- **A81** «Existencia de instrucciones, directrices o explicaciones para el alumnado sobre las actividades de aprendizaje que deben realizarse, de forma que éste se pueda comprender lo que se debe llevar a cabo y como se medirá su desempeño (que explican la tarea en detalle).»

**Recursos didácticos.** Corresponde a: material y centro.

- **A82** «Coherencia de los recursos empleados en el material virtual de aprendizaje con las capacidades y criterios de evaluación y coincidencia con los incluidos en las programaciones didácticas del Proyecto formativo.»
- **A83** «Presencia de recursos variados (video, esquemas, enlaces, ilustraciones, artículos, etc.) y ajustados al nivel de cualificación del módulo o unidad formativa en los que se insertan.»
- **A85** «Existencia de un glosario de términos (de cada unidad o módulo formativo) accesible desde cualquier parte del contenido y / o a través de hiperenlaces directos.»
- **A86** «Suministro de material adicional y de consulta (para poder ampliar y profundizar en los contenidos, realizar las actividades, etc.) para el alumnado, distinguiéndose del material de lectura obligatorio.»
- **A87** «Existencia de una bibliografía (general, básica y de ampliación) estructurada (por módulos o unidades formativas), de utilidad, actualizada y comentada.»
- **A88** «Existencia de una lista de enlaces o sitios web relevantes y relacionados con el contenido, que están actualizados y cuyo contenido se explica.»
- **A89** «Inclusión de título, breve descripción de su contenido o temática y tiempo de estudio de los vídeos existentes en el material virtual de aprendizaje.»
- **A90** «Organización de los foros de discusión o blogs por temas relacionados con los contenidos tratados.»
- **A91** «Posibilidad del acceso abierto para el alumnado a los recursos externos (artículos, capítulos de libros u otros documentos de la red) o internos (elaborados por los tutores), que se utilicen en la acción formativa, y que tengan esta naturaleza de materiales open access, permitiendo el cómputo de accesos y citas a los dispositivos recolectores de éstas.»

**Diagnóstico inicial.** Corresponde a: centro.

- **A92** «Diagnóstico, al comienzo del proceso formativo, del nivel de alfabetización tecnológica o competencia digital del alumnado participante.»
- **A93** «Diagnóstico, al inicio del módulo formativo de la situación de partida en relación con las capacidades, criterios de evaluación que se han de lograr y los contenidos que se van a aprender.»

**Evaluación durante el proceso.** Corresponde a: material y centro.

- **A94** «Coincidencia de las actividades e instrumentos de evaluación propuestos durante el proceso de aprendizaje (a través de la plataforma de teleformación y en tutorías presenciales) con las planificadas en el Proyecto formativo conforme al modelo del anexo V de la Orden ESS/1897/2013.»
- **A95** «Adecuación de las actividades e instrumentos de evaluación desarrollados durante el proceso de aprendizaje para medir los conocimientos, destrezas y habilidades recogidos en las capacidades y criterios de evaluación (ofrecen una medición adecuada de su logro).»
- **A96** «Ajuste de la complejidad y dificultad de las actividades e instrumentos de evaluación desarrollados durante el proceso de aprendizaje al nivel de cualificación de las capacidades y criterios de evaluación que se han de comprobar.»
- **A97** «Representatividad de las actividades e instrumentos de evaluación desarrollados durante el proceso respecto de las capacidades y criterios de evaluación que se han de comprobar.»
- **A98** «Existencia de explicaciones claras para el alumnado sobre las actividades e instrumentos de evaluación de forma que éste pueda comprender lo que ha de llevar a cabo y cómo se medirá su desempeño, con indicación de los plazos de presentación, la forma en que se evaluarán (criterios de corrección) y, si procede, cómo y dónde remitir la actividad.»

**Tutorización y seguimiento.** Corresponde a: centro (tutoría).

- **A103** «Existencia de un tutor que interviene de forma explícita para incentivar e impulsar la participación del alumnado.»
- **A104** «Existencia, en el material de aprendizaje, de actividades de aprendizaje propuestas de forma continua y sistemática mediante las que el tutor-formador puede llevar el control y supervisar cómo evoluciona el aprendizaje de cada alumno (progreso / dificultades y ritmo de aprendizaje).»
- **A110** «Están documentados los procedimientos mediante los que se utiliza la información recopilada sobre la satisfacción y propuestas del alumnado para tomar decisiones en relación con la calidad del programa de formación.»

**Organización de la formación.** Corresponde a: centro (documentación).

- **A112** «Proyecto formativo presentado en el modelo normalizado que a tal fin se recoge en el anexo VI, completo y debidamente paginado.»
- **A113** «Identificación, en el proyecto formativo, de los recursos tecnológicos necesarios para el desarrollo de la formación, respecto del software (plataforma de teleformación) que soporta la acción formativa y software de apoyo, y del hardware e infraestructura de red (ancho de banda, tipología de las conexiones, calidad y cantidad, accesibilidad para el alumnado).»
- **A114** «Descripción en el proyecto formativo de los recursos humanos que se emplearán para el desarrollo de la formación (estructura organizativa, funciones y tareas, equipo de tutores-formadores por módulo formativo y para el desarrollo de las tutorías presenciales, personal de administración, funcionamiento y mantenimiento de la plataforma de teleformación, personal administrativo y de gestión de la acción formativa, etc.).»
- **A115** «Descripción en el proyecto formativo del procedimiento de solicitud, inscripción, selección y matriculación del alumnado (plazos y coste, así como medios para la difusión de la acción formativa).»
- **A116** «Descripción en el proyecto formativo de los procedimientos de seguimiento de la satisfacción y de la trayectoria del alumnado (cuestionarios de satisfacción del alumnado, valoración del impacto de la formación sobre el empleo del participante o la mejora en el empleo), así como actuaciones de información, orientación y difusión sobre certificados de profesionalidad que se lleven a cabo y sus implicaciones en términos de formación y empleo.»
- **A117** «Validez de la tarjeta de identificación fiscal (o en el caso de trabajadores autónomos, Número de Identificación Fiscal –NIF–).»
- **A118** «Validez de la escritura de apoderamiento que se aporta para evidenciar que la persona que firma/presenta la solicitud de acreditación tiene poderes de representación en nombre de la entidad de formación solicitante. En el caso de trabajadores autónomos, validez de la documentación aportada para justificar la afiliación y alta en el Régimen Especial de Trabajadores Autónomos (RETA).»
- **A119** «Validez de la documentación que se aporta para acreditar la titularidad o los derechos de uso (contrato de compra, acuerdo o licencia de uso, contrato de servicios o de alquiler, derechos de explotación) de la plataforma de teleformación.»
- **A120** «Validez de la documentación que se aporta para acreditar la titularidad (declaración responsable) o los derechos de uso (contrato de compra, acuerdo o licencia de uso, contrato de servicios o de alquiler, derechos de explotación) de los materiales virtuales de aprendizaje.»
- **A121** «Validez de la documentación que se aporta para acreditar la implantación de sistemas de gestión de la calidad de la formación.»
- **A122** «Validez de la documentación que se aporta para acreditar la colaboración suscrita con los centros de sesiones presenciales, verificando que explicitan:»
- **A123** «Acreditación, incluida en el proyecto formativo, del sistema de gestión de calidad implantado por el solicitante de acreditación en la modalidad de teleformación.»
- **A124** «Acreditación, incluida en el proyecto formativo, de la titularidad o de los derechos de uso de la plataforma de teleformación.»
- **A125** «Acreditación, incluida en el proyecto formativo, de la titularidad o de los derechos de uso del material virtual de aprendizaje.»

**Guía del tutor.** Corresponde a: centro (documentación).

- **A126** «Contiene la programación didáctica y la planificación de la evaluación del módulo y, en su caso, unidad formativa, según lo establecido en los anexos IV y V de la Orden ESS/1897/2013, si procede indicando para las tutorías presenciales su programación didáctica y su organización.»
- **A127** «Describe el funcionamiento del sistema tutorial que se desarrollará durante el proceso formativo (precisando tipos de tutorías, procedimientos y medios de desarrollo, tutores-formadores responsables, etc.).»
- **A128** «Precisa la finalidad y funcionamiento de las tutorías virtuales que se desarrollarán durante el proceso de aprendizaje (procedimiento de realización, herramientas/medios a través de las que se llevan a cabo, etc.), incidiendo en las formas de detección y análisis de sus dificultades y resultados de aprendizaje, en las formas de comunicar y darles feedback sobre las dudas que planteen y el aprendizaje que están realizando, los déficits o dificultades que en el mismo se están produciendo y las actuaciones que deben realizar para superarlas y mejorar su rendimiento.»
- **A129** «Indica técnicas y estrategias para el desarrollo de sus funciones (para disminuir el anonimato de los participantes, estimular y mantener su motivación, proporcionar feedback, establecer y mantener la interacción entre los alumnos, generar una atmósfera de comunidad de aprendizaje, estimular su aprendizaje activo, etc.).»
- **A130** «Describe procedimientos y herramientas para el seguimiento del aprendizaje del alumnado (control del registro de accesos, del tipo, horarios, duración y periodicidad de los mismos, determinación, análisis e incentivación del grado de participación de cada alumno, identificación de la evolución de su aprendizaje, manejo de estadísticas, acceso y manejo de herramientas de comunicación, registro de resultados de aprendizaje y asignación de calificaciones, etc.).»
- **A131** «Prevé procedimientos para cubrir los déficits de aprendizaje del alumnado con bajo rendimiento (materiales de aprendizaje adicionales, lecturas recomendadas, orientación pedagógica / asesoramiento y otras formas de apoyo dirigidas quienes se enfrentan a dificultades particulares durante el proceso formativo).»
- **A132** «Incluye, además de las programadas y de las contenidas en el material virtual de aprendizaje, actividades de aprendizaje adicionales o faculta al tutor-formador para su realización, corrección y valoración.»
- **A133** «Describe los procesos de evaluación del alumnado las actividades de aprendizaje y las actividades e instrumentos de evaluación del aprendizaje del módulo (y, en su caso, unidad formativa) a que hace referencia, que son coincidentes con las programadas y planificadas en el Proyecto formativo.»
- **A134** «Describe aspectos relacionados con la organización y gestión del curso (confección de la lista de participantes en la acción formativa, creación de grupos de trabajo, altas y bajas de alumnos, gestión de archivos, manejo del calendario personalizable con eventos próximos, uso de herramientas de contacto y coordinación con otros tutores-formadores del curso, gestión de incidencias y gestión de reclamaciones).»
- **A135** «Detalla los procedimientos e instrumentos existentes para testar la satisfacción de los participantes respecto del proceso virtual de aprendizaje y para recopilar sus opiniones y propuestas sobre la calidad del propio programa de formación (contenidos, actividades de aprendizaje, funcionamiento del entorno virtual, tutorías, etc.).»

**Guía del alumno.** Corresponde a: centro (documentación).

- **A136** «Ofrece información sobre el certificado de profesionalidad a que la acción formativa hace referencia (denominación, Familia Profesional, nivel, cualificación profesional de referencia, entorno profesional).»
- **A137** «Proporciona información clara y concisa sobre la denominación, objetivos, estructura, duración (fechas de inicio y fin) y calendario de la acción formativa.»
- **A138** «Suministra correcta información sobre el perfil del alumnado destinatario de la formación (requisitos de acceso).»
- **A139** «Orienta al alumnado sobre el número de horas de dedicación diaria/semanal que requiere el seguimiento adecuado del programa, así como sobre cómo organizar el trabajo para un mejor aprovechamiento del esfuerzo.»
- **A140** «Proporciona adecuada información sobre el sistema de tutorías (identificación de equipo de tutores, tipo de tutorías a lo largo del proceso formativo, medios y herramientas de contacto, indicando si procede del calendario y lugar de realización de las tutorías presenciales).»
- **A141** «Proporciona información sobre el sistema de evaluación del aprendizaje que se realizará durante el proceso formativo (procedimiento de realización mediante actividades o trabajos individuales y/o grupales, calendario de realización).»
- **A142** «Informa de la realización de pruebas de evaluación final por módulo formativo (carácter presencial, calendario y lugar de realización).»
- **A143** «Da a conocer los efectos de la superación de las pruebas finales de evaluación (obtención de certificado de profesionalidad/acreditación parcial acumulable) y los trámites precisos para obtener las certificaciones correspondientes.»
- **A144** «Da al alumnado información exacta y clara sobre los requisitos técnicos necesarios para seguir la acción formativa: hardware y software (tipo de ordenador, periféricos si los hay, navegadores, conexión) y las aplicaciones y programas informáticos especificados en el Certificado de Profesionalidad y que han de proveer al alumno).»
- **A145** «Informa sobre el acceso y conexión al entorno virtual de aprendizaje (sistema autenticación y de permisos mediante credenciales de usuario y contraseña).»
- **A146** «Informa, de forma precisa, sobre la existencia, finalidad, medios de contacto, horario de funcionamiento, etc. del Centro de atención a usuarios (CAU).»

### Apartado B

**Objetivos.** Corresponde a: material.

- **B29** «Existencia, en el material virtual de aprendizaje, de los objetivos establecidos en el programa formativo asociado a la especialidad formativa.»

**Contenidos.** Corresponde a: material.

- **B30** «Presentación completa de contenidos respecto de los establecidos en el programa formativo de la especialidad formativa a la que se refieren.»
- **B31** «Coherencia de los contenidos con los objetivos de aprendizaje a los que se refieren.»
- **B32** «Tratamiento (complejidad, profundidad, etc.) de los contenidos ajustado al nivel de cualificación de la especialidad formativa a la que se refieren.»
- **B34** «Secuenciación pedagógica de los contenidos de tal manera que permiten su comprensión y retención.»
- **B35** «Existencia de ejemplos, situaciones de la vida profesional y casos referentes a los contenidos de la especialidad formativa que favorecen su comprensión práctica.»
- **B36** «Existencia de un resumen final al término de cada bloque o unidad de aprendizaje.»
- **B37** «Existencia de un enfoque inclusivo de género (no hay lenguaje sexista) en la redacción de los contenidos.»
- **B38** «Inclusión de los diferentes contextos profesionales en los que se desempeña el alumnado participante.»
- **B39** «Redacción de los contenidos sin errores ortográficos ni gramaticales.»
- **B40** «Existencia de rigor y actualización de los contenidos.»

**Orientaciones metodológicas.** Corresponde a: material y centro.

- **B41** «Apoyo explícito de la participación activa del alumnado en el proceso formativo y promoción de su contribución personal como método de aprendizaje (por ejemplo, solicitando su reflexión, conclusiones o solución a problemas y casos, a través del trabajo en grupo, mediante la retroalimentación de los compañeros, con foros de discusión, etc.).»
- **B42** «Apoyo explícito del aprendizaje colaborativo es apoyado, que forma parte de las estrategias pedagógicas (por ejemplo, a través de trabajo en grupo, foros de discusión, etc.), de manera que el alumnado deba realizar actividades de colaboración bajo la orientación y supervisión de los tutores-formadores.»

**Actividades de aprendizaje.** Corresponde a: material.

- **B43** «Existencia de actividades de aprendizaje en el material virtual de aprendizaje adecuadas para la adquisición de los objetivos (permiten poner en práctica los conocimientos, destrezas y habilidades que en cada caso haya que adquirir).»
- **B44** «Adecuada complejidad y dificultad de las actividades de aprendizaje contenidas en el material virtual de aprendizaje al nivel de cualificación de la especialidad formativa a la que se refieren.»
- **B45** «Aplicación práctica de los contenidos mediante el planteamiento de actividades de aprendizaje (contenido no es meramente informativo).»
- **B46** «Existencia de feed-back para el alumno sobre los resultados obtenidos al realizar las actividades de aprendizaje (autoevaluables o valoradas por el tutor-formador), mediante la indicación de las respuestas erróneas y las respuestas correctas, o a través al alumnado como debe proceder para superar los fallos.»
- **B47** «Relevancia de las actividades de aprendizaje para la práctica profesional (por ejemplo a través de estudios de casos, ejemplos prácticos y de la vida profesional, buenas prácticas).»
- **B48** «Inclusión de demostraciones que permiten al alumnado observar y practicar paso a paso procesos complejos.»
- **B49** «Existencia de instrucciones, directrices o explicaciones para el alumnado sobre las actividades de aprendizaje que deben realizarse, de forma que éste se pueda comprender lo que se debe llevar a cabo y como se medirá su desempeño (que explican la tarea en detalle).»

**Recursos didácticos.** Corresponde a: material.

- **B50** «Presencia de recursos variados (video, esquemas, enlaces, ilustraciones, artículos, etc.) y coherentes con los objetivos y el nivel de cualificación de la especialidad formativa en los que se insertan.»
- **B51** «Existencia de un glosario de términos (de cada unidad o bloque formativo) accesible desde cualquier parte del contenido y / o a través de hiperenlaces directos.»
- **B52** «Suministro de material adicional y de consulta (para poder ampliar y profundizar en los contenidos, realizar las actividades, etc.) para el alumnado, distinguiéndose del material de lectura obligatorio.»
- **B53** «Existencia de una bibliografía (general, básica y de ampliación) estructurada (por módulos o unidades formativas), de utilidad, actualizada y comentada.»
- **B54** «Existencia de una lista de enlaces o sitios web relevantes y relacionados con el contenido, que están actualizados y cuyo contenido se explica.»
- **B55** «Inclusión de título, breve descripción de su contenido o temática y tiempo de estudio de los vídeos existentes en el material virtual de aprendizaje.»

**Evaluación durante el proceso.** Corresponde a: material y centro.

- **B56** «Adecuación de las actividades e instrumentos de evaluación desarrollados durante el proceso de aprendizaje para medir los conocimientos, destrezas y habilidades recogidos en los objetivos (ofrecen una medición adecuada de su logro).»
- **B57** «Ajuste de la complejidad y dificultad de las actividades e instrumentos de evaluación desarrollados durante el proceso de aprendizaje al nivel de cualificación de la especialidad formativa (cuando se especifique).»
- **B58** «Existencia de explicaciones claras para el alumnado sobre las actividades e instrumentos de evaluación de forma que éste pueda comprender lo que ha de llevar a cabo y cómo se medirá su desempeño, con indicación de los plazos de presentación, la forma en que se evaluarán (criterios de corrección) y, si procede, cómo y dónde remitir la actividad.»

**Evaluación final.** Corresponde a: material y centro.

- **B60** «Existencia de actividades o pruebas de evaluación específicamente desarrolladas para valorar los resultados de aprendizaje alcanzados por el alumnado al término del proceso formativo.»
- **B61** «Adecuación de las actividades e instrumentos de evaluación desarrollados a la finalización del proceso de aprendizaje para medir los conocimientos, destrezas y habilidades recogidos en los objetivos (ofrecen una medición adecuada de su logro) y su complejidad y dificultad se ajustan al nivel de cualificación de la especialidad formativa (cuando se determine).»
- **B62** «Existencia de explicaciones claras para el alumnado sobre las actividades e instrumentos de evaluación final de forma que éste pueda comprender lo que ha de llevar a cabo y cómo se medirán sus resultados, con indicación de la forma en que se evaluarán (criterios de corrección) y, si procede, cómo y dónde remitirla.»
- **B63** «Existencia de una consulta accesible al alumnado sobre los resultados obtenidos en las pruebas finales de evaluación.»

**Tutorización y seguimiento.** Corresponde a: centro (tutoría).

- **B65** «Existencia de un tutor que interviene de forma explícita para incentivar e impulsar la participación del alumnado.»
- **B66** «Existencia, en el material de aprendizaje, de actividades de aprendizaje propuestas de forma continua y sistemática mediante las que el tutor-formador puede llevar el control y supervisar cómo evoluciona el aprendizaje de cada alumno (progreso / dificultades y ritmo de aprendizaje).»

**Organización de la formación.** Corresponde a: centro (documentación).

- **B70** «Validez de la tarjeta de identificación fiscal (o en el caso de trabajadores autónomos, Número de Identificación Fiscal –NIF–).»
- **B71** «Validez de la escritura de apoderamiento que se aporta para evidenciar que la persona que firma/presenta la solicitud de acreditación tiene poderes de representación en nombre de la entidad de formación solicitante. En el caso de trabajadores autónomos, validez de la documentación aportada para justificar la afiliación y alta en el Régimen Especial de Trabajadores Autónomos (RETA).»
- **B72** «Validez de la documentación que se aporta para acreditar la titularidad o los derechos de uso (contrato de compra, acuerdo o licencia de uso, contrato de servicios o de alquiler, derechos de explotación) de la plataforma de teleformación.»
- **B73** «Validez de la documentación que se aporta para acreditar la titularidad (declaración responsable) o los derechos de uso (contrato de compra, acuerdo o licencia de uso, contrato de servicios o de alquiler, derechos de explotación) de los materiales virtuales de aprendizaje.»
- **B74** «Validez de la documentación que se aporta para acreditar la implantación de sistemas de gestión de la calidad de la formación.»
- **B75** «En el caso de que la evaluación final de la especialidad tenga carácter presencial, de acuerdo al programa formativo correspondiente, existencia de centros presenciales para su realización y validez de la documentación que se aporta para acreditar la colaboración suscrita con los centros de sesiones presenciales, verificando que explicitan:»
