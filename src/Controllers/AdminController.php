<?php
//src/controllers/AdminController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class AdminController
{
    private $pdo;
    private $view;

    public function __construct(PDO $pdo, Blade $view)
    {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    // 1. DASHBOARD: Ver lista de tiendas
    // 1. DASHBOARD GLOBAL
    public function dashboard(Request $request, Response $response)
    {
        // CORRECCIÓN: Forzamos que 'negocio' sea null para que la vista
        // sepa que estamos en el Admin Global y no en una tienda.
        $this->view->share('negocio', null);
        $this->view->share('userStoreRole', null); // Limpiamos roles de tienda

        // Obtener estadísticas globales
        $sql = "SELECT n.*, COUNT(p.id) as total_productos 
                FROM negocios n 
                LEFT JOIN productos p ON n.id = p.negocio_id 
                GROUP BY n.id 
                ORDER BY n.created_at DESC";

        $stmt = $this->pdo->query($sql);
        $negocios = $stmt->fetchAll();

        $html = $this->view->make('admin.dashboard', ['negocios' => $negocios])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO: Crear nueva tienda (GET)
    public function createStore(Request $request, Response $response)
    {
        $html = $this->view->make('admin.create_store')->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR: Procesar nueva tienda (POST)
    public function storeStore(Request $request, Response $response)
    {
        $data = (array) $request->getParsedBody();

        $nombre = $data['nombre'];
        $emailPropietario = $data['email_propietario']; // <--- Nuevo campo
        $descripcion = $data['descripcion'];

        // 1. Crear slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nombre)));

        try {
            $this->pdo->beginTransaction();

            // 2. Buscar al usuario propietario
            $stmtUser = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmtUser->execute([$emailPropietario]);
            $usuario = $stmtUser->fetch();

            if (!$usuario) {
                // Si el usuario no existe, cancelamos todo
                // (Podrías crearlo aquí, pero es más seguro obligar a que se registre primero)
                $this->pdo->rollBack();
                $response->getBody()->write("Error: El usuario con email '$emailPropietario' no está registrado en la plataforma.");
                return $response->withStatus(400);
            }

            // 3. Crear la Tienda
            $stmt = $this->pdo->prepare("INSERT INTO negocios (nombre, negocio_slug, descripcion) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $slug, $descripcion]);
            $negocioId = $this->pdo->lastInsertId();

            // 4. ASIGNAR EL ROL DE DUEÑO (admin_tienda)
            // Esto es lo que le da acceso al Dashboard
            $stmtRel = $this->pdo->prepare("
                INSERT INTO negocio_usuario (negocio_id, usuario_id, tipo) 
                VALUES (?, ?, 'admin_tienda')
                ON DUPLICATE KEY UPDATE tipo = 'admin_tienda'
            ");
            $stmtRel->execute([$negocioId, $usuario['id']]);

            $this->pdo->commit();

            // Usar flash message si lo tienes configurado, o redirect simple
            return $response->withHeader('Location', '/admin')->withStatus(302);

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $response->getBody()->write("Error al crear tienda: " . $e->getMessage());
            return $response->withStatus(500);
        }
    }

    // 4. FORMULARIO DE EDICIÓN
    public function editStore(Request $request, Response $response, $args)
    {
        // Asegurar que no hay contexto de tienda en la vista
        $this->view->share('negocio', null);

        $tiendaId = $args['id'];

        // A. Obtener datos de la tienda
        $stmt = $this->pdo->prepare("SELECT * FROM negocios WHERE id = ?");
        $stmt->execute([$tiendaId]);
        $tienda = $stmt->fetch();

        if (!$tienda) {
            // Si no existe, volver al dashboard
            return $response->withHeader('Location', '/admin')->withStatus(302);
        }

        // B. Obtener el email del dueño actual (Si tiene)
        // Buscamos en negocio_usuario quien tenga el rol 'admin_tienda'
        $stmtOwner = $this->pdo->prepare("
            SELECT u.email 
            FROM negocio_usuario nu
            JOIN usuarios u ON nu.usuario_id = u.id
            WHERE nu.negocio_id = ? AND nu.tipo = 'admin_tienda'
            LIMIT 1
        ");
        $stmtOwner->execute([$tiendaId]);
        $dueno = $stmtOwner->fetch();

        $emailDueno = $dueno['email'] ?? '';

        $stmtPlanes = $this->pdo->query("SELECT * FROM planes");
        $planes = $stmtPlanes->fetchAll();

        $html = $this->view->make('admin.edit_store', [
            'tienda' => $tienda,
            'emailDueno' => $emailDueno,
            'planes' => $planes // <--- Pasar planes a la vista
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 5. PROCESAR ACTUALIZACIÓN
    public function updateStore(Request $request, Response $response, $args)
    {
        $tiendaId = $args['id'];
        $data = (array) $request->getParsedBody();
        $planId = $data['plan_id']; // <--- Nuevo campo

        $nombre = $data['nombre'];
        $descripcion = $data['descripcion'];
        $emailNuevo = trim($data['email_propietario']);

        try {
            $this->pdo->beginTransaction();

            // 1. Actualizar datos básicos de la tienda
            // Nota: No actualizamos el slug para no romper enlaces existentes
            $stmt = $this->pdo->prepare("UPDATE negocios SET nombre = ?, descripcion = ?, plan_id = ? WHERE id = ?");
            $stmt->execute([$nombre, $descripcion, $planId, $tiendaId]);

            // 2. Gestionar Cambio de Dueño
            // Primero, buscamos el usuario nuevo
            $stmtUser = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmtUser->execute([$emailNuevo]);
            $nuevoUsuario = $stmtUser->fetch();

            if (!$nuevoUsuario) {
                throw new \Exception("El usuario con email '$emailNuevo' no existe.");
            }

            // 3. Actualizar la tabla de relaciones
            // Borramos al dueño anterior (limpieza)
            $stmtDel = $this->pdo->prepare("DELETE FROM negocio_usuario WHERE negocio_id = ? AND tipo = 'admin_tienda'");
            $stmtDel->execute([$tiendaId]);

            // Insertamos al nuevo dueño
            $stmtIns = $this->pdo->prepare("INSERT INTO negocio_usuario (negocio_id, usuario_id, tipo) VALUES (?, ?, 'admin_tienda')");
            $stmtIns->execute([$tiendaId, $nuevoUsuario['id']]);

            $this->pdo->commit();

            // Mensaje flash si lo tienes configurado, si no, redirect simple
            return $response->withHeader('Location', '/admin')->withStatus(302);

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $response->getBody()->write("Error al actualizar: " . $e->getMessage());
            return $response->withStatus(500);
        }
    }

    // TOGGLE SUSPENSIÓN (Activar/Desactivar)
    public function toggleStatus(Request $request, Response $response, $args)
    {
        $tiendaId = $args['id'];

        // Buscar estado actual
        $stmt = $this->pdo->prepare("SELECT estado FROM negocios WHERE id = ?");
        $stmt->execute([$tiendaId]);
        $estadoActual = $stmt->fetchColumn();

        // Invertir estado
        $nuevoEstado = ($estadoActual === 'activo') ? 'suspendido' : 'activo';

        $stmt = $this->pdo->prepare("UPDATE negocios SET estado = ? WHERE id = ?");
        $stmt->execute([$nuevoEstado, $tiendaId]);

        // Redirigir
        return $response->withHeader('Location', '/admin')->withStatus(302);
    }
}