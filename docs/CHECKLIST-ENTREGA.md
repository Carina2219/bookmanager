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

## Pendiente para la entrega final

- [ ] Crear la cuenta y el sitio en InfinityFree.
- [ ] Crear la base de datos remota y anotar host, base, usuario y contraseña.
- [ ] Importar `database/dblibreria_infinityfree.sql` desde phpMyAdmin.
- [ ] Crear `config/config.local.php` con las credenciales remotas.
- [ ] Subir a `htdocs` el contenido de `bookmanager/` (sin `docs/` ni `database/`).
- [ ] Probar el CRUD en la URL pública.
- [ ] Tomar capturas del panel de InfinityFree, de phpMyAdmin y del sitio público.
- [ ] Reemplazar en `docs/informe.html`: matrícula, docente y URL pública.
- [ ] Insertar las capturas remotas en los recuadros de la página 4 del informe.
- [ ] Regenerar el PDF desde Chrome (`Ctrl + P` → Guardar como PDF).
- [x] Crear un repositorio independiente para `bookmanager/` y subir el código.
- [x] Confirmar que `config/config.local.php` no está en el repositorio.
- [ ] Entregar la URL pública y el PDF.

## Comprobaciones rápidas antes de entregar

```text
[ ] La página de inicio carga sin errores.
[ ] El menú lateral navega a Tiendas y Títulos.
[ ] Crear una tienda muestra el mensaje de éxito y aparece en la tabla.
[ ] Editar una tienda conserva los cambios.
[ ] Eliminar una tienda pide confirmación y la borra.
[ ] Crear un título permite escoger una editorial del select.
[ ] Un precio negativo muestra el error de validación.
[ ] Editar un título conserva los cambios.
[ ] Eliminar un título pide confirmación y lo borra.
[ ] La búsqueda de tiendas y títulos funciona.
[ ] La web se ve correctamente en el celular.
```
