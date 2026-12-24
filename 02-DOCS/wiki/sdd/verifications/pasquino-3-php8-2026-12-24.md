---
type: verification
title: Verificación — Pasquino 3 en PHP 8 — 2026-12-24
description: Cierre de las etapas 1 y 2, con lo probado, lo no probado y cómo volver atrás.
tags: [sdd, verification]
timestamp: 2026-12-24T17:00:00Z
topic: sdd
slug: pasquino-3-php8
source_state: aef25f12 (solo documentación sin commitear)
---

# Verificación — Pasquino 3 en PHP 8 — 2026-12-24

Las imágenes 8.3 y 8.4 se construyeron desde `aef25f12` y se probó el framework que quedó adentro.

## Criterios

- [x] **La imagen construye y las pruebas pasan en 8.3 y 8.4:** 184 casos, 146 iguales, 38 declaradas, 0 distintos en cada una.
- [x] **0 diferencias salvo las documentadas:** motivos en `pruebas/diferencias.php`.
- [x] **La inyección SQL no tiene efecto:** casos `inyeccion-*`, `web-entrar` y `web-ordenar-mal`.
- [x] **Una aplicación mínima entra, lista, guarda y exporta a Excel:** casos `web-*`, y a mano por Apache en las dos
  imágenes (corrida sobre `7a256dfa`, antes de corregir los anchos de columna).
- [x] **`main` sin commits, rama al día:** `main` y `origin/main` siguen en `ad75d59c`, incluido en la rama.

## No ejecutado

- LiClinica, econtrol, PAD y horarios corriendo sobre esta versión. Las plantillas de LiClinica se compilaron, pero
  la aplicación no se levantó.
- Análisis de tipos y cobertura de líneas: el proyecto no tiene esas herramientas.
- `php -l`: fallan 4 páginas de demostración en `visual/xajax/tests/suite`, que ningún código carga.
- Revisión del código por otra persona.

## Volver atrás

Nada está publicado. Las aplicaciones siguen en las imágenes 2.1. Cada pieza es un commit aparte (`git revert`).
Al cambiar de versión en cualquier sentido, vaciar las plantillas compiladas de Smarty.

## Veredicto

Se cumplen los cinco criterios del plan. No alcanza para producción: antes hay que probar cada aplicación.
