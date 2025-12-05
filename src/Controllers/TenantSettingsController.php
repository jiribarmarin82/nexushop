<?php
//src/controllers/TenantSettingsController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class TenantSettingsController {
    private $pdo;
    private $view;
    private $flash;

    // Fíjate que inyectamos Flash Messages aquí también
    public function __construct(PDO $pdo, Blade $view, \Slim\Flash\Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. MOSTRAR FORMULARIO
    public function index(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        
        // Refrescamos datos de la DB por si cambiaron
        $stmt = $this->pdo->prepare("SELECT * FROM negocios WHERE id = ?");
        $stmt->execute([$negocio['id']]);
        $negocioActualizado = $stmt->fetch();

        $html = $this->view->make('admin.settings.index', [
            'negocio' => $negocioActualizado
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // 2. GUARDAR CAMBIOS
    public function update(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $data = (array)$request->getParsedBody();
        $uploadedFiles = $request->getUploadedFiles();

        // A. Manejo de Logo
        $logoFilename = $negocio['logo']; // Mantener el viejo por defecto
        $uploadedFile = $uploadedFiles['logo'] ?? null;
        
        if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
            $extension = pathinfo($uploadedFile->getClientFilename(), PATHINFO_EXTENSION);
            $logoFilename = 'logo_' . $negocio['id'] . '_' . uniqid() . '.' . $extension;
            $directory = __DIR__ . '/../../public/uploads/logos'; 
            if (!is_dir($directory)) mkdir($directory, 0777, true);
            $uploadedFile->moveTo($directory . DIRECTORY_SEPARATOR . $logoFilename);
        }

        // B. Actualizar DB
        $stmt = $this->pdo->prepare("UPDATE negocios SET nombre = ?, descripcion = ?, logo = ? WHERE id = ?");
        $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $logoFilename,
            $negocio['id']
        ]);

        // ACTUALIZAR SQL CON EL NUEVO CAMPO
        $stmt = $this->pdo->prepare("UPDATE negocios SET nombre = ?, descripcion = ?, logo = ?, costo_envio = ? WHERE id = ?");
        $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $logoFilename,
            $data['costo_envio'] ?? 0, // <--- NUEVO DATO
            $negocio['id']
        ]);

        $this->flash->addMessage('success', 'Configuración de la tienda actualizada.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/configuracion")->withStatus(302);
    }
}