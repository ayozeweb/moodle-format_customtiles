# API de estructura y progreso

Contrato para que otros plugins (en especial `local_customreport`) lean la estructura de un curso y el progreso del
alumnado sin depender de clases internas del formato. El informe del tutor no vive en este plugin: este da los datos y
`local_customreport` los presenta.

**Versión del contrato: 1** (desde la 0.9.0). Añadir campos no cambia la versión. Quitar un campo, renombrarlo o cambiar su
significado sí, y se anuncia en [CHANGES.md](../CHANGES.md).

## Desde PHP

Clase `\format_customtiles\api`. Antes de usarla, comprueba que el plugin está instalado y que el curso usa el formato: en
otro formato, las dos funciones lanzan `moodle_exception` (`notcustomtiles`).

```php
if (class_exists(\format_customtiles\api::class) && course_get_format($courseid)->get_format() === 'customtiles') {
    $structure = \format_customtiles\api::get_course_structure($courseid);
    $progress = \format_customtiles\api::get_user_progress($courseid, $userid);
}
```

| Función | Devuelve |
|---|---|
| `get_course_structure(int $courseid, bool $checkcapability = true)` | Lista de secciones, cada una seguida de sus unidades |
| `get_user_progress(int $courseid, int $userid, bool $checkcapability = true)` | Progreso de una persona |
| `can_view_progress(int $courseid, int $userid)` | Si quien está conectado puede ver ese progreso |
| `get_course_assignments(int $courseid)` | Categoría de cada actividad: `cmid => [id, code, name, color, icon]` |

`$checkcapability = false` es solo para código de confianza que ya ha comprobado sus propios permisos, o para tareas
programadas. En ese caso la estructura incluye también lo oculto.

### Estructura

| Campo | Tipo | Significado |
|---|---|---|
| `id`, `num` | int | Id y número de la sección |
| `parentid` | int | Id de la sección que contiene esta unidad; 0 si es una sección |
| `name` | string | Nombre en texto plano, sin escapar para HTML |
| `visible` | bool | Si el alumnado puede verla |
| `minutes` | int | Tiempo estimado que puso el docente; 0 si no hay |
| `activities` | lista | `cmid`, `modname`, `name`, `visible`, `tracked` (si se registra su finalización) y `category` (código, o vacío) |

### Progreso

| Campo | Tipo | Significado |
|---|---|---|
| `enabled` | bool | Si el curso registra la finalización |
| `done`, `total` | int | Actividades completadas y actividades con seguimiento que esa persona puede abrir |
| `percent` | int o null | Porcentaje, redondeado hacia abajo; null si no hay nada con seguimiento |
| `sections` | lista | `id`, `done`, `total` y `percent` de cada sección y unidad |
| `activities` | lista | `cmid`, `completed` y `timecompleted` (0 si no está completada). Solo las que tienen seguimiento |

- Las cifras son las mismas que ve el alumnado en la portada del curso.
- **La sección ya incluye las de sus unidades**: no sumes las dos.
- Lo oculto o restringido para esa persona no cuenta, así que `total` puede cambiar de una persona a otra.
- Una actividad terminada con suspenso no cuenta como completada.
- No incluye calificaciones: se leen del libro de calificaciones, con sus permisos.

## Como servicio web

| Función | Parámetros |
|---|---|
| `format_customtiles_get_course_structure` | `courseid` |
| `format_customtiles_get_user_progress` | `courseid`, `userid` (0 o sin indicar: la propia persona) |

Son de solo lectura y devuelven los mismos campos (la estructura, dentro de `sections`). No están en ningún servicio
predefinido: la administración las añade al servicio externo que las necesite.

## Permisos

- Cada persona puede leer su propio progreso si está matriculada en el curso.
- Para leer la estructura o el progreso de otras hace falta `format/customtiles:viewprogress`, que tienen por defecto el
  profesorado (con y sin edición) y el rol de gestor.
- Con grupos separados, solo se ve a quienes comparten grupo, salvo con `moodle/site:accessallgroups`.
- No se puede preguntar por personas que no están matriculadas en el curso.
- Lo oculto solo aparece en la estructura con los permisos del core `moodle/course:viewhiddensections` y
  `moodle/course:viewhiddenactivities`.

## Rendimiento

El progreso de cada persona se guarda en caché y se renueva con los eventos de finalización, o como mucho a los 15 minutos.
Las consultas propias no crecen con el número de actividades. En tareas programadas, el core añade una consulta ligera por
actividad para comprobar los permisos de cada persona.

## Pruebas

[progress_api_test.php](../tests/progress_api_test.php): estructura, cifras iguales para tutor y alumno, permisos, grupos,
otros formatos y número de consultas.
