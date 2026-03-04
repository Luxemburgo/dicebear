# DiceBear PHP Replica (MVP)

Esta carpeta contiene una réplica **MVP** de la librería core de DiceBear para PHP.

## Incluye

- API tipo `createAvatar(...)` similar a `@dicebear/core`.
- PRNG determinista por `seed`.
- Salidas:
  - `toString()`
  - `toJson()`
  - `toDataUri()`
- Opciones básicas:
  - `seed`
  - `size`
  - `backgroundColor`
  - `backgroundType` (`solid`, `gradientLinear`)
  - `rotate`
  - `flip`
  - `scale`
  - `translateX`, `translateY`

## Uso rápido

```bash
php examples/basic.php > avatar.svg
```

## Smoke test

```bash
php tests/smoke.php
```

## Nota

Esto es una base para migrar estilos completos a PHP. Aún no replica el 100% del comportamiento interno de todos los paquetes de estilos del monorepo JS.
