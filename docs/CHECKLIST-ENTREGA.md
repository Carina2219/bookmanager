# Checklist de entrega · BookManager

## Completado

- [x] Arquitectura POO (`Database`, `Tienda`, `Titulo`).
- [x] Conexión PDO con sentencias preparadas.
- [x] CRUD de tiendas: listar, crear, editar y eliminar.
- [x] CRUD de títulos: listar, crear, editar y eliminar.
- [x] Select de editoriales desde `publicadores`.
- [x] Validaciones del lado del servidor.
- [x] Protección CSRF y escapado de salida.
- [x] Dashboard Bootstrap 5 con sidebar responsive.
- [x] Script SQL local y script para InfinityFree, basados en la base de datos clásica de librería.
- [x] Capturas locales en `docs/assets/`.
- [x] Informe imprimible y PDF en `docs/`.
- [x] Guía completa en `README.md`.
- [x] Repositorio independiente en <https://github.com/Carina2219/bookmanager>.

## Despliegue completado

- [x] Crear el sitio en InfinityFree: <https://bookmanager-carina.infinityfreeapp.com>.
- [x] Crear la base de datos remota y configurar el host y las credenciales en InfinityFree.
- [x] Importar `database/dblibreria_infinityfree.sql` en la base remota.
- [x] Crear `config/config.local.php` con las credenciales remotas (fuera de Git).
- [x] Subir a `htdocs` el contenido de `bookmanager/` (sin `docs/` ni `database/`).
- [x] Probar el CRUD en la URL pública: alta, edición y eliminación de tiendas y títulos.
- [x] Verificar validaciones remotas: precio negativo y POST sin token CSRF rechazados.
- [x] Restaurar los conteos: 7 tiendas, 18 títulos y 3 editoriales.
- [x] Tomar capturas reales del sitio público en producción.
- [x] Completar en `docs/informe.html`: estudiante, matrícula, docente, asignatura y URL.
- [x] Insertar las capturas remotas en la página 3 del informe.
- [x] Regenerar el PDF de 3 páginas (`docs/Informe-BookManager.pdf`).
- [x] Crear un repositorio independiente para `bookmanager/` y subir el código.
- [x] Confirmar que `config/config.local.php` no está en el repositorio.
- [x] Entregar la URL pública y el PDF.

## Comprobaciones rápidas antes de entregar

```text
[x] La página de inicio carga sin errores.
[x] El menú lateral navega a Tiendas y Títulos.
[x] Crear una tienda muestra el mensaje de éxito y aparece en la tabla.
[x] Editar una tienda conserva los cambios.
[x] Eliminar una tienda pide confirmación y la borra.
[x] Crear un título permite escoger una editorial del select.
[x] Un precio negativo muestra el error de validación.
[x] Editar un título conserva los cambios.
[x] Eliminar un título pide confirmación y lo borra.
[x] La búsqueda de tiendas y títulos funciona.
[x] La web se ve correctamente en el celular.
```
