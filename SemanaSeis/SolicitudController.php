<?php
// src/Controller/SolicitudController.php — VERSIÓN PARA CHEQUEAR…

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\SolicitudRepository;
use App\Service\CierreSolicitudService;
use App\Service\RegistroSolicitudService;

final class SolicitudController extends AbstractController
{
//Error 1
public function __construct(private ContainerInterface $container)
{
}

#[Route('/solicitudes', name: 'solicitud_crear', methods: ['POST'])]
public function crear(Request $request): Response
{
    //Error 1
    $service = $this->container->get(RegistroSolicitudService::class);

    try {
        $service->registrar(
            trim((string) $request->request->get('titulo', '')),
            trim((string) $request->request->get('descripcion', ''))
        );
    } catch (\Throwable $e) {
        return new JsonResponse(['ok' => false, 'mensaje' => $e->getMessage()], 422);
    }

    return new JsonResponse(['ok' => true], 201);
}

#[Route('/solicitudes/{id}', name: 'solicitud_detalle', methods: ['GET'])]
public function detalle(int $id): Response
{
    // Error 2
    $repo = new SolicitudRepository(); // acá se conecta a la BD... ¿con quién?

    $solicitud = $repo->buscar($id);

    if ($solicitud === null) {
        return new JsonResponse(['ok' => false, 'mensaje' => 'No existe.'], 404);
    }
    return new JsonResponse($solicitud);
}

#[Route('/solicitudes/{id}/cerrar', name: 'solicitud_cerrar', methods: ['POST'])]
public function cerrar(int $id, KernelInterface $kernel): Response
{
    //Error 3
    $service = $kernel->getContainer()->get(CierreSolicitudService::class);

    $service->cerrar($id, (string) 'cierre manual');
    return new JsonResponse(['ok' => true]);
}

}