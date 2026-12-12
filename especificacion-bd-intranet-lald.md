# Intranet LAL-D — Especificación de la base de datos y tareas pendientes

Este documento describe el estado **final** de la base de datos (ya migrada) y las decisiones de diseño que el código tiene que respetar. Léelo entero antes de tocar nada.

## Instrucciones de trabajo

1. **No modifiques el esquema de la base de datos.** Las migraciones ya están aplicadas. La única migración nueva permitida es la de borrar `users` (ver tarea 9), y solo cuando la autenticación funcione sin ella.
2. **Nunca edites migraciones existentes.** Cualquier cambio de esquema va en una migración nueva.
3. Antes de cambiar código, **lee el proyecto y propón un plan** con la lista de archivos que vas a tocar. Espera confirmación.
4. Trabaja por tareas pequeñas. Cada cambio de un modelo va junto con el código que lo usa.
5. Arquitectura del proyecto: **MVC con capa de servicios y patrón repositorio**. Respétala: la lógica de negocio va en servicios, el acceso a datos en repositorios y los controladores quedan finos.

---

## Esquema final

### `administradors`: tabla aislada, sin relaciones
| columna | tipo |
|---|---|
| `id` | bigint, PK |
| `user` | varchar(50), único |
| `correu` | varchar(255), único |
| `pwd` | varchar(255), hash |
| `created_at` / `updated_at` | timestamps |

Los administradores no se relacionan con ninguna tabla. Su acceso a todo se controla en el código (middleware), no con claves foráneas.

### `usuaris`: datos comunes de médicos y familias
| columna | tipo |
|---|---|
| `id` | bigint, PK |
| `nom` | varchar(100) |
| `correu` | varchar(255), único |
| `pwd` | varchar(255), hash |
| `telefon` | varchar(20) |
| `rol` | ENUM(`metge`, `familia`), sin valor por defecto |
| `actiu` | boolean, por defecto true |
| `created_at` / `updated_at` | timestamps |

### `metges`: 1 a 1 con `usuaris`
| columna | tipo |
|---|---|
| `user_id` | bigint, PK + FK → `usuaris.id`, ON DELETE CASCADE |
| `hospital` | varchar(255) |
| `comite_experts` | boolean, por defecto false |
| `created_at` / `updated_at` | timestamps |

### `families`: 1 a 1 con `usuaris`
| columna | tipo |
|---|---|
| `user_id` | bigint, PK + FK → `usuaris.id`, ON DELETE CASCADE |
| `consent_fotos` | boolean, por defecto false |
| `consent_fotos_at` | timestamp, nullable |
| `consent_whatsapp` | boolean, por defecto false |
| `consent_whatsapp_at` | timestamp, nullable |
| `consent_dades` | boolean, por defecto false |
| `consent_dades_at` | timestamp, nullable |
| `poblacio` | varchar(255) |
| `created_at` / `updated_at` | timestamps |

### `pacients`: 1 a N con `families`
| columna | tipo |
|---|---|
| `pac_id` | bigint, PK |
| `fam_id` | FK → `families.user_id`, ON DELETE CASCADE |
| `nom` | varchar(100) |
| `data_naix` | date |
| `created_at` / `updated_at` | timestamps |

### `serveis`: catálogo, se llena con `ServeiSeeder`
| columna | tipo |
|---|---|
| `servei_id` | bigint, PK |
| `tipus` | varchar(50), único |
| `created_at` / `updated_at` | timestamps |

### `solicitud`
| columna | tipo |
|---|---|
| `sol_id` | bigint, PK |
| `fam_id` | FK → `families.user_id`, ON DELETE CASCADE |
| `servei_id` | FK → `serveis.servei_id`, RESTRICT (sin cascade) |
| `estat` | ENUM(`pendent`, `tramitada`, `tancada`), por defecto `pendent` |
| `observacions` | text, nullable |
| `created_at` / `updated_at` | timestamps (`created_at` = fecha de la solicitud) |

### `presentacions`: sesiones médicas
| columna | tipo |
|---|---|
| `pre_id` | bigint, PK |
| `titol` | varchar(255) |
| `ponent` | varchar(100) |
| `data` | date |
| `created_at` / `updated_at` | timestamps |

### `documents_pre`: un archivo por fila
| columna | tipo |
|---|---|
| `doc_id` | bigint, PK |
| `pre_id` | FK → `presentacions.pre_id`, ON DELETE CASCADE |
| `tipus` | ENUM(`presentacio`, `acta`, `ordre_del_dia`) |
| `ruta` | varchar(255) |
| `nom_original` | varchar(255) |
| `created_at` / `updated_at` | timestamps |

### `fotos_pre`
| columna | tipo |
|---|---|
| `foto_id` | bigint, PK |
| `pre_id` | FK → `presentacions.pre_id`, ON DELETE CASCADE |
| `ruta` | varchar(255) |
| `created_at` / `updated_at` | timestamps |

### `publicacions`
| columna | tipo |
|---|---|
| `pub_id` | bigint, PK |
| `autor` | varchar(100), investigador principal |
| `titol` | varchar(255) |
| `any` | year |
| `url` | varchar(2048) |
| `revista` | varchar(150) |
| `created_at` / `updated_at` | timestamps |

### `trobades`: encuentros con familias
| columna | tipo |
|---|---|
| `trob_id` | bigint, PK |
| `data` | date |
| `hora` | time |
| `ciutat` | varchar(100) |
| `descripcio` | text |
| `pdf_info` | varchar(255) |
| `created_at` / `updated_at` | timestamps |

### `fotos`: fotos de trobades
| columna | tipo |
|---|---|
| `foto_id` | bigint, PK |
| `trob_id` | FK → `trobades.trob_id`, ON DELETE CASCADE |
| `ruta` | varchar(255) |
| `created_at` / `updated_at` | timestamps |

### `users`: heredada de Laravel, NO se usa
Se borrará en la tarea 9. No escribas código nuevo que la use.

---

## Tareas

### 1. Modelos
Para cada modelo: `$table`, `$primaryKey` (y `public $incrementing = false` si la PK no es autoincremental), `$fillable`, `casts()` y relaciones, según el esquema de arriba.

- **Casts:** todos los booleanos → `boolean`. Los `consent_*_at` → `datetime`. `data`/`data_naix` → `date`.
- **`$hidden = ['pwd']`** en `Usuari` y `Administrador`.
- **`Metge` y `Familia`:** `$primaryKey = 'user_id'`, `$incrementing = false`.
- **Relaciones** (todas con la clave foránea explícita, porque no siguen la convención de Laravel):
  - `Usuari` hasOne `Metge` (`user_id`) · hasOne `Familia` (`user_id`)
  - `Metge` / `Familia` belongsTo `Usuari` (`user_id`)
  - `Familia` hasMany `Pacient` (`fam_id`) · hasMany `Solicitud` (`fam_id`)
  - `Solicitud` belongsTo `Familia` (`fam_id`) · belongsTo `Servei` (`servei_id`)
  - `Presentacio` hasMany `DocumentPre` (`pre_id`) · hasMany `FotoPre` (`pre_id`)
  - `Trobada` hasMany `Foto` (`trob_id`)
- Hay que corregir la relación que existe en `Usuari`: ahora es `belongsTo(Metge::class)`, que está al revés.

### 2. Renombrados en el código
Busca en todo el proyecto (modelos, servicios, repositorios, controladores, validaciones, vistas Blade, JS, seeders) y actualiza:

| antes | ahora |
|---|---|
| `direccio` | `poblacio` |
| `foto_csns` | `consent_fotos` |
| `what_csns` | `consent_whatsapp` |
| `dades_csns` | `consent_dades` |
| `pertinenca` | `comite_experts` |
| `presentacions.ciutat`, `.acta`, `.ordre` | eliminadas (los documentos van en `documents_pre`) |
| `usuaris.dni` | eliminada |
| `rol = 'soci'` | ya no existe; solo `metge` / `familia` |

### 3. Validación
Las reglas de validación tienen que coincidir con los ENUM: `rol` → `in:metge,familia`, `estat` → `in:pendent,tramitada,tancada`, `tipus` de documento → `in:presentacio,acta,ordre_del_dia`. `observacions` es opcional.

### 4. Autenticación
- Login global con un único formulario. Hay dos tipos de cuenta: administradores (`administradors`) y usuarios (`usuaris`, médicos y familias). Usa **guards separados**.
- `Usuari` y `Administrador` tienen que extender `Illuminate\Foundation\Auth\User` (Authenticatable).
- La columna de la contraseña se llama **`pwd`** y se mantiene: adapta los modelos (`getAuthPasswordName()` / `getAuthPassword()`). No hay columna `remember_token`.
- **Un usuario con `actiu = false` no puede iniciar sesión**, aunque la contraseña sea correcta.
- Tras el login, se redirige según el rol: administrador, `metge` o `familia`.

### 5. Alta de médicos y familias
Crear un médico o una familia inserta una fila en `usuaris` y otra en `metges`/`families` **dentro de una única transacción y en un único servicio**. Es el único camino de alta, para que `rol` y la tabla de rol no queden nunca incoherentes.

### 6. Permisos
- Solo el administrador puede activar o desactivar usuarios y modificar `comite_experts`. Un médico nunca puede cambiar su propio `comite_experts`.
- Consentimientos: `*_at` es la **fecha del último cambio** de ese consentimiento. Al cambiarlo, en cualquier sentido, se actualiza su `*_at` a `now()`. Así, `true` + fecha = lo dio en esa fecha; `false` + fecha = lo retiró en esa fecha; `false` + null = nunca lo ha dado.

### 7. Documentos y fotos de presentaciones
- Se guardan en el **disco privado** (`storage/app/private`), nunca en `public`.
- Se descargan a través de una ruta de controlador que antes comprueba que el usuario es administrador, o médico con `comite_experts = true`.
- Un médico que no es del comité ve que el apartado existe, pero al entrar recibe el mensaje de que la documentación está reservada a los miembros del Comité de Expertos y la invitación a formar parte.
- Al subir un documento, el administrador elige el `tipus` en un desplegable. Se guarda también el `nom_original` para descargarlo con su nombre.

### 8. Borrado de archivos
ON DELETE CASCADE solo borra **filas**. Al borrar una presentación, una trobada, un documento o una foto, el código tiene que borrar también **los archivos del disco**.

### 9. Recuperación de contraseña y borrado de `users`
- La recuperación de contraseña por correo tiene que funcionar para `usuaris` y para `administradors` (ambos tienen `correu`). Configura los providers y password brokers en `config/auth.php` para estas tablas.
- Cuando el login y la recuperación funcionen sin `users`, crea una migración nueva que borre `users`. `password_reset_tokens` se mantiene.

### 10. Seeders
`DatabaseSeeder` llama a `AdminSeeder` y `ServeiSeeder`. Los seeders tienen que ser idempotentes (se pueden ejecutar varias veces sin duplicar datos).
