php bin/console debug:router
 ------------------- -------- -------------------------- 
  Name                Method   Path                      
 ------------------- -------- -------------------------- 
  _preview_error      ANY      /_error/{code}.{_format}  
  solicitud_lista     GET      /solicitudes              
  solicitud_nueva     GET      /solicitudes/nueva        
  solicitud_crear     POST     /solicitudes/crear        
  solicitud_cerrar    POST     /solicitudes/cerrar/{id}  
  solicitud_detalle   GET      /solicitudes/{id}         
 ------------------- -------- -------------------------- 


php bin/console debug:autowiring
 Autowirable Types
=================

 The following classes & interfaces can be used as type-hints when autowiring:
 
 App\Kernel - alias:kernel
 
 App\Service\Notificador\Notificador - alias:App\Service\Notificador\NotificadorEmail
 
 CacheItemPoolInterface generates CacheItemInterface objects.
 Psr\Cache\CacheItemPoolInterface - alias:cache.app
 
 Describes the interface of a container that exposes methods to read its entries.
 Psr\Container\ContainerInterface $parameterBag - target:parameter_bag
 
 Defines a dispatcher for events.
 Psr\EventDispatcher\EventDispatcherInterface - alias:event_dispatcher
 
 Describes a logger instance.
 Psr\Log\LoggerInterface - alias:monolog.logger
 Psr\Log\LoggerInterface $cacheLogger - target:cache - alias:monolog.logger.cache
 Psr\Log\LoggerInterface $consoleLogger - target:console - alias:monolog.logger.console
 Psr\Log\LoggerInterface $deprecationLogger - target:deprecation - alias:monolog.logger.deprecation
 Psr\Log\LoggerInterface $phpLogger - target:php - alias:monolog.logger.php
 Psr\Log\LoggerInterface $requestLogger - target:request - alias:monolog.logger.request
 Psr\Log\LoggerInterface $routerLogger - target:router - alias:monolog.logger.router
 
 SessionHandlerInterface - alias:session.handler.native
 
 Provides the helpers from AbstractControler as a standalone service.
 Symfony\Bundle\FrameworkBundle\Controller\ControllerHelper - alias:controller.helper
 
 ContainerBagInterface is the interface implemented by objects that manage service container parameters.
 Symfony\Component\DependencyInjection\ParameterBag\ContainerBagInterface - alias:parameter_bag
 
 ParameterBagInterface is the interface implemented by objects that manage service container parameters.
 Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface - alias:parameter_bag
 
 Turns public and "container.reversible" services back to their ids.
 Symfony\Component\DependencyInjection\ReverseContainer - alias:reverse_container
 
 Formats debug file links.
 Symfony\Component\ErrorHandler\ErrorRenderer\FileLinkFormatter - alias:debug.file_link_formatter
 
 The EventDispatcherInterface is the central point of Symfony's event listener system. Listeners are registered on the manager and events are dispatched through the manager.
 Symfony\Component\EventDispatcher\EventDispatcherInterface - alias:event_dispatcher
 
 Provides basic utility to manipulate the file system.
 Symfony\Component\Filesystem\Filesystem - alias:filesystem
 
 Request stack that controls the lifecycle of requests.
 Symfony\Component\HttpFoundation\RequestStack - alias:request_stack
 
 Symfony\Component\HttpFoundation\UriSigner - alias:uri_signer
 
 A helper service for manipulating URLs within and outside the request scope.
 Symfony\Component\HttpFoundation\UrlHelper - alias:url_helper
 
 FileLocator uses the KernelInterface to locate resources in bundles.
 Symfony\Component\HttpKernel\Config\FileLocator - alias:file_locator
 
 Resets provided services.
 Symfony\Component\HttpKernel\DependencyInjection\ServicesResetterInterface - alias:services_resetter
 
 Interface implemented by rendering strategies able to generate a URL for a fragment.
 Symfony\Component\HttpKernel\Fragment\FragmentUriGeneratorInterface - alias:fragment.uri_generator
 
 Interface implemented by HTTP cache stores.
 Symfony\Component\HttpKernel\HttpCache\StoreInterface - alias:http_cache.store
 
 HttpKernelInterface handles a Request to convert it to a Response.
 Symfony\Component\HttpKernel\HttpKernelInterface - alias:http_kernel
 
 The Kernel is the heart of the Symfony system.
 Symfony\Component\HttpKernel\KernelInterface - alias:kernel
 
 UrlGeneratorInterface is the interface that all URL generator classes must implement.
 Symfony\Component\Routing\Generator\UrlGeneratorInterface - alias:router.default
 
 UrlMatcherInterface is the interface that all URL matcher classes must implement.
 Symfony\Component\Routing\Matcher\UrlMatcherInterface - alias:router.default
 
 Holds information about the current request.
 Symfony\Component\Routing\RequestContext - alias:router.request_context
 
 Symfony\Component\Routing\RequestContextAwareInterface - alias:router.default
 
 RouterInterface is the interface that all Router classes must implement.
 Symfony\Component\Routing\RouterInterface - alias:router.default
 
 Creates a URL-friendly slug from a given string.
 Symfony\Component\String\Slugger\SluggerInterface - alias:slugger
 
 Covers most simple to advanced caching needs.
 Symfony\Contracts\Cache\CacheInterface - alias:cache.app
 
 Enables namespace-based invalidation by prefixing keys with backend-native namespace separators.
 Symfony\Contracts\Cache\NamespacedPoolInterface - alias:cache.app
 
 Allows invalidating cached items using tags.
 Symfony\Contracts\Cache\TagAwareCacheInterface - alias:cache.app.taggable
 
 Allows providing hooks on domain-specific lifecycles by dispatching events.
 Symfony\Contracts\EventDispatcher\EventDispatcherInterface - alias:event_dispatcher
 
 Stores the Twig configuration and renders templates.
 Twig\Environment - alias:twig



php bin/console debug:container 
Symfony Container Services
==========================

 ---------------------------------------------------------------------------- ---------------------------------------------------------------------------------------- 
  Service ID                                                                   Class name                                                                              
 ---------------------------------------------------------------------------- ---------------------------------------------------------------------------------------- 
  App\Controller\SolicitudController                                           App\Controller\SolicitudController                                                      
  App\EventSubscriber\AuditoriaSubscriber                                      App\EventSubscriber\AuditoriaSubscriber                                                 
  App\EventSubscriber\TelegramSubscriber                                       App\EventSubscriber\TelegramSubscriber                                                  
  App\EventSubscriber\WhatsAppSubscriber                                       App\EventSubscriber\WhatsAppSubscriber                                                  
  App\Event\SolicitudRegistrada                                                App\Event\SolicitudRegistrada                                                           
  App\Exception\ReglaNegocioException                                          App\Exception\ReglaNegocioException                                                     
  App\Kernel                                                                   alias for "kernel"                                                                      
  App\Repository\SolicitudRepository                                           App\Repository\SolicitudRepository                                                      
  App\Service\CierreSolicitudService                                           App\Service\CierreSolicitudService                                                      
  App\Service\Notificador\Notificador                                          alias for "App\Service\Notificador\NotificadorEmail"                                    
  App\Service\Notificador\NotificadorEmail                                     App\Service\Notificador\NotificadorEmail                                                
  App\Service\Notificador\NotificadorWhatsApp                                  App\Service\Notificador\NotificadorWhatsApp                                             
  App\Service\RegistroSolicitudService                                         App\Service\RegistroSolicitudService                                                    
  Psr\Cache\CacheItemPoolInterface                                             alias for "cache.app"                                                                   
  Psr\Container\ContainerInterface $parameterBag                               alias for "parameter_bag"                                                               
  Psr\EventDispatcher\EventDispatcherInterface                                 alias for "event_dispatcher"                                                            
  Psr\Log\LoggerInterface                                                      alias for "monolog.logger"                                                              
  Psr\Log\LoggerInterface $cacheLogger                                         alias for "monolog.logger.cache"                                                        
  Psr\Log\LoggerInterface $consoleLogger                                       alias for "monolog.logger.console"                                                      
  Psr\Log\LoggerInterface $deprecationLogger                                   alias for "monolog.logger.deprecation"                                                  
  Psr\Log\LoggerInterface $phpLogger                                           alias for "monolog.logger.php"                                                          
  Psr\Log\LoggerInterface $requestLogger                                       alias for "monolog.logger.request"                                                      
  Psr\Log\LoggerInterface $routerLogger                                        alias for "monolog.logger.router"                                                       
  SessionHandlerInterface                                                      alias for "session.handler.native"                                                      
  Symfony\Bundle\FrameworkBundle\Controller\ControllerHelper                   alias for "controller.helper"                                                           
  Symfony\Bundle\FrameworkBundle\Controller\RedirectController                 Symfony\Bundle\FrameworkBundle\Controller\RedirectController                            
  Symfony\Bundle\FrameworkBundle\Controller\TemplateController                 Symfony\Bundle\FrameworkBundle\Controller\TemplateController                            
  Symfony\Component\DependencyInjection\ParameterBag\ContainerBagInterface     alias for "parameter_bag"                                                               
  Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface     alias for "parameter_bag"                                                               
  Symfony\Component\DependencyInjection\ReverseContainer                       alias for "reverse_container"                                                           
  Symfony\Component\ErrorHandler\ErrorRenderer\FileLinkFormatter               alias for "debug.file_link_formatter"                                                   
  Symfony\Component\EventDispatcher\EventDispatcherInterface                   alias for "event_dispatcher"                                                            
  Symfony\Component\Filesystem\Filesystem                                      alias for "filesystem"                                                                  
  Symfony\Component\HttpFoundation\RequestStack                                alias for "request_stack"                                                               
  Symfony\Component\HttpFoundation\UriSigner                                   alias for "uri_signer"                                                                  
  Symfony\Component\HttpFoundation\UrlHelper                                   alias for "url_helper"                                                                  
  Symfony\Component\HttpKernel\Config\FileLocator                              alias for "file_locator"                                                                
  Symfony\Component\HttpKernel\DependencyInjection\ServicesResetterInterface   alias for "services_resetter"                                                           
  Symfony\Component\HttpKernel\Fragment\FragmentUriGeneratorInterface          alias for "fragment.uri_generator"                                                      
  Symfony\Component\HttpKernel\HttpCache\StoreInterface                        alias for "http_cache.store"                                                            
  Symfony\Component\HttpKernel\HttpKernelInterface                             alias for "http_kernel"                                                                 
  Symfony\Component\HttpKernel\KernelInterface                                 alias for "kernel"                                                                      
  Symfony\Component\Routing\Generator\UrlGeneratorInterface                    alias for "router.default"                                                              
  Symfony\Component\Routing\Matcher\UrlMatcherInterface                        alias for "router.default"                                                              
  Symfony\Component\Routing\RequestContext                                     alias for "router.request_context"                                                      
  Symfony\Component\Routing\RequestContextAwareInterface                       alias for "router.default"                                                              
  Symfony\Component\Routing\RouterInterface                                    alias for "router.default"                                                              
  Symfony\Component\String\Slugger\SluggerInterface                            alias for "slugger"                                                                     
  Symfony\Contracts\Cache\CacheInterface                                       alias for "cache.app"                                                                   
  Symfony\Contracts\Cache\NamespacedPoolInterface                              alias for "cache.app"                                                                   
  Symfony\Contracts\Cache\TagAwareCacheInterface                               alias for "cache.app.taggable"                                                          
  Symfony\Contracts\EventDispatcher\EventDispatcherInterface                   alias for "event_dispatcher"                                                            
  Twig\Environment                                                             alias for "twig"                                                                        
  argument_metadata_factory                                                    Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadataFactory                 
  argument_resolver                                                            Symfony\Component\HttpKernel\Controller\ArgumentResolver                                
  argument_resolver.backed_enum_resolver                                       Symfony\Component\HttpKernel\Controller\ArgumentResolver\BackedEnumValueResolver        
  argument_resolver.controller_locator                                         alias for ".service_locator.8JS6QTA"                                                    
  argument_resolver.datetime                                                   Symfony\Component\HttpKernel\Controller\ArgumentResolver\DateTimeValueResolver          
  argument_resolver.default                                                    Symfony\Component\HttpKernel\Controller\ArgumentResolver\DefaultValueResolver           
  argument_resolver.query_parameter_value_resolver                             Symfony\Component\HttpKernel\Controller\ArgumentResolver\QueryParameterValueResolver    
  argument_resolver.request                                                    Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestValueResolver           
  argument_resolver.request_attribute                                          Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestAttributeValueResolver  
  argument_resolver.request_payload                                            Symfony\Component\HttpKernel\Controller\ArgumentResolver\RequestPayloadValueResolver    
  argument_resolver.service                                                    Symfony\Component\HttpKernel\Controller\ArgumentResolver\ServiceValueResolver           
  argument_resolver.session                                                    Symfony\Component\HttpKernel\Controller\ArgumentResolver\SessionValueResolver           
  argument_resolver.variadic                                                   Symfony\Component\HttpKernel\Controller\ArgumentResolver\VariadicValueResolver          
  cache.adapter.apcu                                                           Symfony\Component\Cache\Adapter\ApcuAdapter                                             
  cache.adapter.array                                                          Symfony\Component\Cache\Adapter\ArrayAdapter                                            
  cache.adapter.doctrine_dbal                                                  Symfony\Component\Cache\Adapter\DoctrineDbalAdapter                                     
  cache.adapter.filesystem                                                     Symfony\Component\Cache\Adapter\FilesystemAdapter                                       
  cache.adapter.memcached                                                      Symfony\Component\Cache\Adapter\MemcachedAdapter                                        
  cache.adapter.pdo                                                            Symfony\Component\Cache\Adapter\PdoAdapter                                              
  cache.adapter.psr6                                                           Symfony\Component\Cache\Adapter\ProxyAdapter                                            
  cache.adapter.redis                                                          Symfony\Component\Cache\Adapter\RedisAdapter                                            
  cache.adapter.redis_tag_aware                                                Symfony\Component\Cache\Adapter\RedisTagAwareAdapter                                    
  cache.adapter.system                                                         Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache.adapter.valkey                                                         Symfony\Component\Cache\Adapter\RedisAdapter                                            
  cache.adapter.valkey_tag_aware                                               Symfony\Component\Cache\Adapter\RedisTagAwareAdapter                                    
  cache.app                                                                    Symfony\Component\Cache\Adapter\FilesystemAdapter                                       
  cache.app.taggable                                                           Symfony\Component\Cache\Adapter\TagAwareAdapter                                         
  cache.app_clearer                                                            alias for "cache.default_clearer"                                                       
  cache.controller_expression_language                                         Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache.default_clearer                                                        Symfony\Component\HttpKernel\CacheClearer\Psr6CacheClearer                              
  cache.default_doctrine_dbal_provider                                         alias for "database_connection"                                                         
  cache.default_marshaller                                                     Symfony\Component\Cache\Marshaller\DefaultMarshaller                                    
  cache.default_memcached_provider                                             alias for ".cache_connection.8kvDmRs"                                                   
  cache.default_redis_provider                                                 alias for ".cache_connection.MfCypIA"                                                   
  cache.default_valkey_provider                                                alias for ".cache_connection.H8vabc8"                                                   
  cache.global_clearer                                                         Symfony\Component\HttpKernel\CacheClearer\Psr6CacheClearer                              
  cache.property_info                                                          Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache.serializer                                                             Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache.system                                                                 Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache.system_clearer                                                         Symfony\Component\HttpKernel\CacheClearer\Psr6CacheClearer                              
  cache.validator                                                              Symfony\Component\Cache\Adapter\AdapterInterface                                        
  cache_clearer                                                                Symfony\Component\HttpKernel\CacheClearer\ChainCacheClearer                             
  cache_pool_clearer.cache_warmer                                              Symfony\Bundle\FrameworkBundle\CacheWarmer\CachePoolClearerCacheWarmer                  
  cache_warmer                                                                 Symfony\Component\HttpKernel\CacheWarmer\CacheWarmerAggregate                           
  config.resource.self_checking_resource_checker                               Symfony\Component\Config\Resource\SelfCheckingResourceChecker                           
  config_builder.warmer                                                        Symfony\Bundle\FrameworkBundle\CacheWarmer\ConfigBuilderCacheWarmer                     
  config_cache_factory                                                         Symfony\Component\Config\ResourceCheckerConfigCacheFactory                              
  console.command.about                                                        Symfony\Bundle\FrameworkBundle\Command\AboutCommand                                     
  console.command.assets_install                                               Symfony\Bundle\FrameworkBundle\Command\AssetsInstallCommand                             
  console.command.cache_clear                                                  Symfony\Bundle\FrameworkBundle\Command\CacheClearCommand                                
  console.command.cache_pool_clear                                             Symfony\Bundle\FrameworkBundle\Command\CachePoolClearCommand                            
  console.command.cache_pool_delete                                            Symfony\Bundle\FrameworkBundle\Command\CachePoolDeleteCommand                           
  console.command.cache_pool_invalidate_tags                                   Symfony\Bundle\FrameworkBundle\Command\CachePoolInvalidateTagsCommand                   
  console.command.cache_pool_list                                              Symfony\Bundle\FrameworkBundle\Command\CachePoolListCommand                             
  console.command.cache_pool_prune                                             Symfony\Bundle\FrameworkBundle\Command\CachePoolPruneCommand                            
  console.command.cache_warmup                                                 Symfony\Bundle\FrameworkBundle\Command\CacheWarmupCommand                               
  console.command.config_debug                                                 Symfony\Bundle\FrameworkBundle\Command\ConfigDebugCommand                               
  console.command.config_dump_reference                                        Symfony\Bundle\FrameworkBundle\Command\ConfigDumpReferenceCommand                       
  console.command.container_debug                                              Symfony\Bundle\FrameworkBundle\Command\ContainerDebugCommand                            
  console.command.container_lint                                               Symfony\Bundle\FrameworkBundle\Command\ContainerLintCommand                             
  console.command.debug_autowiring                                             Symfony\Bundle\FrameworkBundle\Command\DebugAutowiringCommand                           
  console.command.dotenv_debug                                                 Symfony\Component\Dotenv\Command\DebugCommand                                           
  console.command.error_dumper                                                 Symfony\Component\ErrorHandler\Command\ErrorDumpCommand                                 
  console.command.event_dispatcher_debug                                       Symfony\Bundle\FrameworkBundle\Command\EventDispatcherDebugCommand                      
  console.command.router_debug                                                 Symfony\Bundle\FrameworkBundle\Command\RouterDebugCommand                               
  console.command.router_match                                                 Symfony\Bundle\FrameworkBundle\Command\RouterMatchCommand                               
  console.command.secrets_decrypt_to_local                                     Symfony\Bundle\FrameworkBundle\Command\SecretsDecryptToLocalCommand                     
  console.command.secrets_encrypt_from_local                                   Symfony\Bundle\FrameworkBundle\Command\SecretsEncryptFromLocalCommand                   
  console.command.secrets_generate_key                                         Symfony\Bundle\FrameworkBundle\Command\SecretsGenerateKeysCommand                       
  console.command.secrets_list                                                 Symfony\Bundle\FrameworkBundle\Command\SecretsListCommand                               
  console.command.secrets_remove                                               Symfony\Bundle\FrameworkBundle\Command\SecretsRemoveCommand                             
  console.command.secrets_reveal                                               Symfony\Bundle\FrameworkBundle\Command\SecretsRevealCommand                             
  console.command.secrets_set                                                  Symfony\Bundle\FrameworkBundle\Command\SecretsSetCommand                                
  console.command.yaml_lint                                                    Symfony\Bundle\FrameworkBundle\Command\YamlLintCommand                                  
  console.command_loader                                                       Symfony\Component\Console\CommandLoader\ContainerCommandLoader                          
  console.error_listener                                                       Symfony\Component\Console\EventListener\ErrorListener                                   
  console.messenger.application                                                Symfony\Bundle\FrameworkBundle\Console\Application                                      
  console.messenger.execute_command_handler                                    Symfony\Component\Console\Messenger\RunCommandMessageHandler                            
  console.suggest_missing_package_subscriber                                   Symfony\Bundle\FrameworkBundle\EventListener\SuggestMissingPackageSubscriber            
  container.env                                                                Symfony\Component\String\LazyString                                                     
  container.env_var_processor                                                  Symfony\Component\DependencyInjection\EnvVarProcessor                                   
  container.env_var_processors_locator                                         alias for ".service_locator.ryAvHi4"                                                    
  container.get_routing_condition_service                                      Closure                                                                                 
  container.getenv                                                             Closure                                                                                 
  controller.cache_attribute_listener                                          Symfony\Component\HttpKernel\EventListener\CacheAttributeListener                       
  controller.helper                                                            Symfony\Bundle\FrameworkBundle\Controller\ControllerHelper                              
  controller.is_signature_valid_attribute_listener                             Symfony\Component\HttpKernel\EventListener\IsSignatureValidAttributeListener            
  controller.template_attribute_listener                                       Symfony\Bridge\Twig\EventListener\TemplateAttributeListener                             
  controller_resolver                                                          Symfony\Bundle\FrameworkBundle\Controller\ControllerResolver                            
  data_collector.twig                                                          Symfony\Bridge\Twig\DataCollector\TwigDataCollector                                     
  debug.debug_handlers_listener                                                Symfony\Component\HttpKernel\EventListener\DebugHandlersListener                        
  debug.debug_logger_configurator                                              Symfony\Component\HttpKernel\Log\DebugLoggerConfigurator                                
  debug.error_handler_configurator                                             Symfony\Component\HttpKernel\Debug\ErrorHandlerConfigurator                             
  debug.file_link_formatter                                                    Symfony\Component\ErrorHandler\ErrorRenderer\FileLinkFormatter                          
  debug.log_processor                                                          Symfony\Bridge\Monolog\Processor\DebugProcessor                                         
  dependency_injection.config.container_parameters_resource_checker            Symfony\Component\DependencyInjection\Config\ContainerParametersResourceChecker         
  disallow_search_engine_index_response_listener                               Symfony\Component\HttpKernel\EventListener\DisallowRobotsIndexingListener               
  error_controller                                                             Symfony\Component\HttpKernel\Controller\ErrorController                                 
  error_handler.error_renderer.cli                                             Symfony\Component\ErrorHandler\ErrorRenderer\CliErrorRenderer                           
  error_handler.error_renderer.default                                         Symfony\Component\ErrorHandler\ErrorRenderer\ErrorRendererInterface                     
  error_handler.error_renderer.html                                            Symfony\Component\ErrorHandler\ErrorRenderer\HtmlErrorRenderer                          
  error_renderer                                                               alias for "error_handler.error_renderer.default"                                        
  error_renderer.cli                                                           alias for "error_handler.error_renderer.cli"                                            
  error_renderer.default                                                       alias for "error_handler.error_renderer.default"                                        
  error_renderer.html                                                          alias for "twig.error_renderer.html"                                                    
  event_dispatcher                                                             Symfony\Component\EventDispatcher\EventDispatcher                                       
  exception_listener                                                           Symfony\Component\HttpKernel\EventListener\ErrorListener                                
  file_locator                                                                 Symfony\Component\HttpKernel\Config\FileLocator                                         
  filesystem                                                                   Symfony\Component\Filesystem\Filesystem                                                 
  fragment.handler                                                             Symfony\Component\HttpKernel\DependencyInjection\LazyLoadingFragmentHandler             
  fragment.renderer.inline                                                     Symfony\Component\HttpKernel\Fragment\InlineFragmentRenderer                            
  fragment.uri_generator                                                       Symfony\Component\HttpKernel\Fragment\FragmentUriGenerator                              
  http_cache                                                                   Symfony\Bundle\FrameworkBundle\HttpCache\HttpCache                                      
  http_cache.store                                                             Symfony\Component\HttpKernel\HttpCache\Store                                            
  http_kernel                                                                  Symfony\Component\HttpKernel\HttpKernel                                                 
  kernel                                                                       App\Kernel                                                                              
  locale_aware_listener                                                        Symfony\Component\HttpKernel\EventListener\LocaleAwareListener                          
  locale_listener                                                              Symfony\Component\HttpKernel\EventListener\LocaleListener                               
  logger                                                                       alias for "monolog.logger"                                                              
  monolog.formatter.chrome_php                                                 Monolog\Formatter\ChromePHPFormatter                                                    
  monolog.formatter.gelf_message                                               Monolog\Formatter\GelfMessageFormatter                                                  
  monolog.formatter.google                                                     Monolog\Formatter\GoogleCloudLoggingFormatter                                           
  monolog.formatter.html                                                       Monolog\Formatter\HtmlFormatter                                                         
  monolog.formatter.json                                                       Monolog\Formatter\JsonFormatter                                                         
  monolog.formatter.line                                                       Monolog\Formatter\LineFormatter                                                         
  monolog.formatter.loggly                                                     Monolog\Formatter\LogglyFormatter                                                       
  monolog.formatter.logstash                                                   Monolog\Formatter\LogstashFormatter                                                     
  monolog.formatter.normalizer                                                 Monolog\Formatter\NormalizerFormatter                                                   
  monolog.formatter.scalar                                                     Monolog\Formatter\ScalarFormatter                                                       
  monolog.formatter.syslog                                                     Monolog\Formatter\SyslogFormatter                                                       
  monolog.formatter.wildfire                                                   Monolog\Formatter\WildfireFormatter                                                     
  monolog.handler.console                                                      Symfony\Bridge\Monolog\Handler\ConsoleHandler                                           
  monolog.handler.main                                                         Monolog\Handler\StreamHandler                                                           
  monolog.handler_lifecycle_manager                                            Symfony\Bundle\MonologBundle\HandlerLifecycleManager                                    
  monolog.http_client                                                          Symfony\Contracts\HttpClient\HttpClientInterface                                        
  monolog.logger                                                               Monolog\Logger                                                                          
  monolog.logger.cache                                                         Monolog\Logger                                                                          
  monolog.logger.console                                                       Monolog\Logger                                                                          
  monolog.logger.deprecation                                                   Monolog\Logger                                                                          
  monolog.logger.php                                                           Monolog\Logger                                                                          
  monolog.logger.request                                                       Monolog\Logger                                                                          
  monolog.logger.router                                                        Monolog\Logger                                                                          
  monolog.logger_prototype                                                     Monolog\Logger                                                                          
  monolog.processor.psr_log_message                                            Monolog\Processor\PsrLogMessageProcessor                                                
  parameter_bag                                                                Symfony\Component\DependencyInjection\ParameterBag\ContainerBag                         
  request_stack                                                                Symfony\Component\HttpFoundation\RequestStack                                           
  response_listener                                                            Symfony\Component\HttpKernel\EventListener\ResponseListener                             
  reverse_container                                                            Symfony\Component\DependencyInjection\ReverseContainer                                  
  router                                                                       alias for "router.default"                                                              
  router.cache_warmer                                                          Symfony\Bundle\FrameworkBundle\CacheWarmer\RouterCacheWarmer                            
  router.default                                                               Symfony\Bundle\FrameworkBundle\Routing\Router                                           
  router.request_context                                                       Symfony\Component\Routing\RequestContext                                                
  router.request_context.resetter                                              Symfony\Bundle\FrameworkBundle\Routing\RequestContextResetter                           
  router_listener                                                              Symfony\Component\HttpKernel\EventListener\RouterListener                               
  routing.loader                                                               Symfony\Bundle\FrameworkBundle\Routing\DelegatingLoader                                 
  routing.loader.attribute                                                     Symfony\Bundle\FrameworkBundle\Routing\AttributeRouteControllerLoader                   
  routing.loader.attribute.directory                                           Symfony\Component\Routing\Loader\AttributeDirectoryLoader                               
  routing.loader.attribute.file                                                Symfony\Component\Routing\Loader\AttributeFileLoader                                    
  routing.loader.attribute.services                                            Symfony\Component\Routing\Loader\AttributeServicesLoader                                
  routing.loader.container                                                     Symfony\Component\Routing\Loader\ContainerLoader                                        
  routing.loader.directory                                                     Symfony\Component\Routing\Loader\DirectoryLoader                                        
  routing.loader.glob                                                          Symfony\Component\Routing\Loader\GlobFileLoader                                         
  routing.loader.php                                                           Symfony\Component\Routing\Loader\PhpFileLoader                                          
  routing.loader.psr4                                                          Symfony\Component\Routing\Loader\Psr4DirectoryLoader                                    
  routing.loader.xml                                                           Symfony\Component\Routing\Loader\XmlFileLoader                                          
  routing.loader.yml                                                           Symfony\Component\Routing\Loader\YamlFileLoader                                         
  routing.resolver                                                             Symfony\Component\Config\Loader\LoaderResolver                                          
  secrets.decryption_key                                                       Symfony\Component\String\LazyString                                                     
  secrets.env_var_loader                                                       Symfony\Component\DependencyInjection\StaticEnvVarLoader                                
  secrets.local_vault                                                          Symfony\Bundle\FrameworkBundle\Secrets\DotenvVault                                      
  secrets.vault                                                                Symfony\Bundle\FrameworkBundle\Secrets\SodiumVault                                      
  service_container                                                            Symfony\Component\DependencyInjection\ContainerInterface                                
  services_resetter                                                            Symfony\Component\HttpKernel\DependencyInjection\ServicesResetter                       
  session.abstract_handler                                                     Symfony\Component\HttpFoundation\Session\Storage\Handler\AbstractSessionHandler         
  session.factory                                                              Symfony\Component\HttpFoundation\Session\SessionFactory                                 
  session.handler                                                              alias for "session.handler.native"                                                      
  session.handler.native                                                       Symfony\Component\HttpFoundation\Session\Storage\Handler\StrictSessionHandler           
  session.handler.native_file                                                  Symfony\Component\HttpFoundation\Session\Storage\Handler\StrictSessionHandler           
  session.marshaller                                                           Symfony\Component\HttpFoundation\Session\Storage\Handler\IdentityMarshaller             
  session.storage.factory                                                      alias for "session.storage.factory.native"                                              
  session.storage.factory.mock_file                                            Symfony\Component\HttpFoundation\Session\Storage\MockFileSessionStorageFactory          
  session.storage.factory.native                                               Symfony\Component\HttpFoundation\Session\Storage\NativeSessionStorageFactory            
  session.storage.factory.php_bridge                                           Symfony\Component\HttpFoundation\Session\Storage\PhpBridgeSessionStorageFactory         
  session_listener                                                             Symfony\Component\HttpKernel\EventListener\SessionListener                              
  slugger                                                                      Symfony\Component\String\Slugger\AsciiSlugger                                           
  twig                                                                         Twig\Environment                                                                        
  twig.app_variable                                                            Symfony\Bridge\Twig\AppVariable                                                         
  twig.command.debug                                                           Symfony\Bridge\Twig\Command\DebugCommand                                                
  twig.command.lint                                                            Symfony\Bundle\TwigBundle\Command\LintCommand                                           
  twig.configurator.environment                                                Symfony\Bundle\TwigBundle\DependencyInjection\Configurator\EnvironmentConfigurator      
  twig.error_renderer.html                                                     Symfony\Bridge\Twig\ErrorRenderer\TwigErrorRenderer                                     
  twig.error_renderer.html.inner                                               alias for "error_handler.error_renderer.html"                                           
  twig.extension.debug                                                         Twig\Extension\DebugExtension                                                           
  twig.extension.debug.stopwatch                                               Symfony\Bridge\Twig\Extension\StopwatchExtension                                        
  twig.extension.htmlsanitizer                                                 Symfony\Bridge\Twig\Extension\HtmlSanitizerExtension                                    
  twig.extension.httpfoundation                                                Symfony\Bridge\Twig\Extension\HttpFoundationExtension                                   
  twig.extension.httpkernel                                                    Symfony\Bridge\Twig\Extension\HttpKernelExtension                                       
  twig.extension.profiler                                                      Symfony\Bridge\Twig\Extension\ProfilerExtension                                         
  twig.extension.routing                                                       Symfony\Bridge\Twig\Extension\RoutingExtension                                          
  twig.extension.serializer                                                    Symfony\Bridge\Twig\Extension\SerializerExtension                                       
  twig.extension.trans                                                         Symfony\Bridge\Twig\Extension\TranslationExtension                                      
  twig.extension.weblink                                                       Symfony\Bridge\Twig\Extension\WebLinkExtension                                          
  twig.extension.yaml                                                          Symfony\Bridge\Twig\Extension\YamlExtension                                             
  twig.loader                                                                  alias for "twig.loader.native_filesystem"                                               
  twig.loader.chain                                                            Twig\Loader\ChainLoader                                                                 
  twig.loader.filesystem                                                       alias for "twig.loader.native_filesystem"                                               
  twig.loader.native_filesystem                                                Twig\Loader\FilesystemLoader                                                            
  twig.missing_extension_suggestor                                             Twig\Extra\TwigExtraBundle\MissingExtensionSuggestor                                    
  twig.profile                                                                 Twig\Profiler\Profile                                                                   
  twig.runtime.httpkernel                                                      Symfony\Bridge\Twig\Extension\HttpKernelRuntime                                         
  twig.runtime.serializer                                                      Symfony\Bridge\Twig\Extension\SerializerRuntime                                         
  twig.runtime_loader                                                          Twig\RuntimeLoader\ContainerRuntimeLoader                                               
  twig.template_cache_warmer                                                   Symfony\Bundle\TwigBundle\CacheWarmer\TemplateCacheWarmer                               
  twig.template_iterator                                                       Symfony\Bundle\TwigBundle\TemplateIterator                                              
  uri_signer                                                                   Symfony\Component\HttpFoundation\UriSigner                                              
  url_helper                                                                   Symfony\Component\HttpFoundation\UrlHelper                                              
  validate_request_listener                                                    Symfony\Component\HttpKernel\EventListener\ValidateRequestListener                      
 ---------------------------------------------------------------------------- ---------------------------------------------------------------------------------------- 