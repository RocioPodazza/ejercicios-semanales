**Ejercicio 1.** Crear el proyecto del ejemplo B. Identificar las cinco carpetas y responder: ¿dónde va a ir un controller nuevo? ¿dónde un template? ¿por qué un error de PHP no se busca en public/? Borrar var/cache y verificar que se regenera.



* Repositorio con el proyecto del ejemplo B: https://github.com/RocioPodazza/mesa-ayuda.git
* Las cinco carpetas a identificar son:

  * src/ - donde se encuentra ubicado y se construye el código del proyecto (controllers, services y entities se encuentran dentro).
  * config/ - configuracion del framework y rutas globales.
  * templates/ - donde se encuentran los twigs, distintas vistas (el html).
  * public/ - lo que es accesible desde el navegador, index.php (front controller).
  * var/ - cache y logs generados automaticamente por symfony (no se edita ni manipula).
* Un controller nuevo va a estar ubicado en: mesa-ayuda/src/Controller/
* Un template va a estar ubicado en: mesa-ayuda/src/templates/
* El error de PHP no se busca en public debido a que esta carpeta se encuentra expuesta a internet, por lo que si se guardaran los errores en esta se revelaria información sensible, mostrando abiertamente posibles vulnerabilidades. 

**Ejercicio 2.** Crear las tres rutas de la actividad: listar (GET /solicitudes), ver detalle (GET /solicitudes/{id}) y mostrar formulario (GET /solicitudes/nueva). Verificar con debug:router. Después probar cada una con el método cambiado y anotar qué código HTTP devuelve. ¿Qué pasa si visitan /solicitudes/abc? (pista: el type-hint int también valida).

* GET /solicitudes - hecho con POST: No route found for "GET http://127.0.0.1:8000/solicitudes": Method Not Allowed (Allow: POST) - código de error: 405
* POST /solicitudes/crear - hecho con GET: si uno entra directamente a la url crea una nueva solicitud vacia pero si va primero a /solicitudes/nueva para completar el form te tira nuevamente el error mencionado.

* Si visitas /solicitudes/abc - te da el error: App\Controller\SolicitudController::detalle(): Argument #1 ($id) must be of type int, string given, called in C:\wamp64\www\mesa-ayuda\vendor\symfony\http-kernel\HttpKernel.php on line 195 - código: 500. Por lo que se ve que el sistema espera un int para poder realizar la busqueda de una solicitud especifica.

**Ejercicio 3.**
* a. Listar solicitudes - GET, se busca consultar sobre los datos registrados.
* b. Crear solicitud - POST, se busca agregar nuevos datos.
* c. Cambiar el estado - PUT, se busca modificar un dato ya existente.
* d. Borrar - DELETE, se busca eliminar un dato.
* e. Ver el detalle - GET, se busca consultar sobre datos especificos.

* ¿Por qué un link <a href> siempre dispara GET?
    Un link <a href> dispara GET debido que al seleccionarlo uno busca traer información del sistema; ya sea un formulario, especificación, u otro.

* ¿Y qué verbo debería usar el form de la Semana 1 (crear.php)?
    crear.php debería usar el verbo POST debido que busca agregar una nueva solicitud.

 