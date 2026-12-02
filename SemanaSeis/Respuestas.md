**Ejercicio 5 - Inyección de dependencias**

*a) Los errores encontrados:* 
* Error 1: Tiene dependencias ocultas (al ver el constructor no se sabe que usa el controller, hay que leer cada uno de lo metodos para saber), no se puede probar de manera sencilla (si se quiere hacer un test no podés pasar simplemente un RegistroSolicitudService falso sin tener que armar el contrenedor completo), se rompe el modelo del framework (el contenedor es algo que maneja symfony, una herramienta interna que no esta hecha para utilizar a mano, pidiendole servicios).

* Error 2: Acoplamiento fuerte (Le da al controller la responsabilidad de elegir que clase concreta usa y saber cómo se construye, qué le tiene que pasar al constructor de la misma). También se rompe cuando el repository necesita algo, se debe de usar RequestStack si o si para que funcine, arrastrando las dependencias al repositorio. 

* Error 3: al pedir los servicios al contrenedor desde dentro de la accion se saltea el mecanismo de inyeccion, se genera una dependencia oculta y es estilo legado (los servicios privados no lo pueden obtener así y symfony desaconseja utilizarlo).

*b) Se modifico el SolicitudController de mesa-ayuda*

*c) Verficacion de los contenedores*

Information for Service "App\Controller\SolicitudController"
============================================================

 ---------------- ----------------------------------------------- 
  Option           Value                                          
 ---------------- ----------------------------------------------- 
  Service ID       App\Controller\SolicitudController             
  Class            App\Controller\SolicitudController             
  Tags             controller.service_arguments                   
                   routing.controller                             
                   container.service_subscriber                   
  Calls            setContainer                                   
  Public           yes                                            
  Synthetic        no                                             
  Lazy             no                                             
  Shared           yes                                            
  Abstract         no                                             
  Autowired        yes                                            
  Autoconfigured   yes                                            
  Arguments        Service(App\Service\RegistroSolicitudService)  
                   Service(App\Service\CierreSolicitudService)    
                   Service(App\Repository\SolicitudRepository)    
  Usages           none                                           
 ---------------- ----------------------------------------------- 



 Information for Service "App\Service\RegistroSolicitudService"
==============================================================

 ---------------- ---------------------------------------------------
  Option           Value                                              
 ---------------- ---------------------------------------------------
  Service ID       App\Service\RegistroSolicitudService               
  Class            App\Service\RegistroSolicitudService
  Tags             -                                                  
  Public           no
  Synthetic        no                                                 
  Lazy             no
  Shared           yes
  Abstract         no                                                 
  Autowired        yes
  Autoconfigured   yes
  Arguments        Service(event_dispatcher)
                   Service(App\Repository\SolicitudRepository)
                   Service(App\Service\Notificador\NotificadorEmail)
  Usages           App\Controller\SolicitudController
 ---------------- --------------------------------------------------- 


 ! [NOTE] The "App\Service\RegistroSolicitudService" service or alias has been removed or inlined when the container was
 !        compiled.                                                                                                     



Information for Service "App\Service\CierreSolicitudService"
============================================================

 ---------------- --------------------------------------------------- 
  Option           Value                                              
 ---------------- --------------------------------------------------- 
  Service ID       App\Service\CierreSolicitudService                 
  Class            App\Service\CierreSolicitudService                 
  Tags             -                                                  
  Public           no                                                 
  Synthetic        no                                                 
  Lazy             no                                                 
  Shared           yes                                                
  Abstract         no                                                 
  Autowired        yes                                                
  Autoconfigured   yes                                                
  Arguments        Service(App\Repository\SolicitudRepository)        
                   Service(App\Service\Notificador\NotificadorEmail)  
  Usages           App\Controller\SolicitudController                 
 ---------------- --------------------------------------------------- 


 ! [NOTE] The "App\Service\CierreSolicitudService" service or alias has been removed or inlined when the container was  
 !        compiled.                                        


 
Information for Service "App\Repository\SolicitudRepository"
============================================================

 ---------------- --------------------------------------
  Option           Value
 ---------------- -------------------------------------- 
  Service ID       App\Repository\SolicitudRepository    
  Class            App\Repository\SolicitudRepository
  Tags             -                                     
  Public           no                                    
  Synthetic        no
  Lazy             no
  Shared           yes                                   
  Abstract         no
  Autowired        yes
  Autoconfigured   yes
  Arguments        Service(request_stack)
  Usages           App\Controller\SolicitudController
                   App\Service\CierreSolicitudService
                   App\Service\RegistroSolicitudService
 ---------------- --------------------------------------


 ! [NOTE] The "App\Repository\SolicitudRepository" service or alias has been removed or inlined when the container was
 !        compiled.                                                                                                     