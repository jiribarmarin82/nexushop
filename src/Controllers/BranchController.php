<?php
//src/controllers/BranchController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class BranchController
{
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // LISTAR SUCURSALES
    // LISTAR SUCURSALES Y CARGAR PROVINCIAS
    public function index(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // 1. Obtener sucursales de la tienda (Igual que antes)
        $stmt = $this->pdo->prepare("SELECT * FROM sucursales WHERE negocio_id = ? ORDER BY provincia ASC");
        $stmt->execute([$negocio['id']]);
        $sucursales = $stmt->fetchAll();

        // 2. NUEVO: Obtener lista global de provincias
        $stmtProv = $this->pdo->query("SELECT * FROM provincias ORDER BY id ASC"); // O por nombre
        $provincias = $stmtProv->fetchAll();

        // 3. Pasar ambas variables a la vista
        $html = $this->view->make('admin.branches.index', [
            'negocio' => $negocio,
            'sucursales' => $sucursales,
            'provincias' => $provincias // <--- Agregamos esto
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // GUARDAR NUEVA
    public function store(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();

        $stmt = $this->pdo->prepare("INSERT INTO sucursales (negocio_id, nombre, provincia, direccion, telefono) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $negocio['id'],
            $data['nombre'],
            $data['provincia'],
            $data['direccion'],
            $data['telefono']
        ]);

        $this->flash->addMessage('success', 'Sucursal agregada correctamente.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/sucursales")->withStatus(302);
    }

    // ELIMINAR
    public function delete(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $id = $args['id'];

        $stmt = $this->pdo->prepare("DELETE FROM sucursales WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$id, $negocio['id']]);

        $this->flash->addMessage('success', 'Sucursal eliminada.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/sucursales")->withStatus(302);
    }
}