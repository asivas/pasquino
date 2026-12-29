# Planillas: PhpSpreadsheet 1.30.9 con la API de PHPExcel

PHPExcel 1.8 dejó de mantenerse y lee archivos que suben los usuarios. `formato/xls` ahora usa
[PhpSpreadsheet 1.30.9](https://github.com/PHPOffice/PhpSpreadsheet/releases/tag/1.30.9). **Las aplicaciones no cambian
nada:** siguen con `require_once 'formato/xls/PHPExcel.php'` y las clases `PHPExcel_*`.

| Dónde | Qué |
|---|---|
| `formato/xls/PHPExcel.php` | Carga las clases y registra el nombre viejo de cada una |
| `formato/xls/PHPExcel/compat.php` | Las que cambiaron demasiado: `Settings`, `IOFactory`, `Shared_Date`, PDF |
| `formato/xls/PhpSpreadsheet/` | La librería y sus dependencias, sin Composer |

## Cambios dentro de la librería

Llevan la marca `PASQUINO`. Sin ellos las planillas cambiarían sin dar error:

- Las columnas por número (`*ByColumnAndRow`, `getColumnDimensionByColumn`, `insertNewColumnBeforeByIndex`,
  `removeColumnByIndex`) y las claves al recorrer una fila van desde 0. Los usos internos siguen desde 1.
- `'00123'` se guarda como número y `'1e5'` como texto.
- `FORMAT_CURRENCY_USD_SIMPLE` y otras nueve constantes conservan su valor; la nueva sacaba los centavos.
- `toArray` devuelve los números como números. Los formatos de moneda no agregan un espacio al final.
- Se aceptan los nombres viejos en los estilos (`'type'`, `'wrap'`, `'code'`...).
- No se incluye HTMLPurifier: los comentarios de celda en HTML se escapan enteros.
- El PDF se genera con el dompdf 0.8 del framework. En 5.6 esa salida fallaba siempre.

## Qué se probó

`pruebas/comparar 8.3 excel`: 19 casos copiados del uso real en LiClinica (honorarios, liquidación, estadísticas,
importar precios en `.xls` y `.xlsx`). El `.xlsx` se revisa por su XML, no con la librería que lo escribió. Con 4000 filas
tarda 1,2 s contra 4,9 s en 5.6, y usa 49 MB contra 67.

## Qué no está cubierto

Funciones internas que LiClinica no usa y ya no existen: `PHPExcel_Calculation_Function`, nombres viejos de algunas
fórmulas (`IS_ERROR`, `DAYOFWEEK`), `setChartRendererName`, `setTempDir`. Falta mirar si las usan econtrol, PAD u horarios
([cola, 7](cola-de-decisiones.md)).
