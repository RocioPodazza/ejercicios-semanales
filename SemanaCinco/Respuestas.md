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

