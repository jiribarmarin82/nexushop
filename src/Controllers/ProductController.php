<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class ProductController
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

    // 1. LISTAR PRODUCTOS
    public function index(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE negocio_id = ? ORDER BY id DESC");
        $stmt->execute([$negocio['id']]);
        $productos = $stmt->fetchAll();

        $html = $this->view->make('admin.products.index', [
            'negocio' => $negocio,
            'productos' => $productos
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO CREAR
    public function create(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // Cargar categorías para el select
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE negocio_id = ?");
        $stmt->execute([$negocio['id']]);
        $categorias = $stmt->fetchAll();

        $html = $this->view->make('admin.products.create', [
            'negocio' => $negocio,
            'categorias' => $categorias
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR PRODUCTO (INSERT)
    public function store(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        $uploadedFiles = $request->getUploadedFiles();
        $directory = __DIR__ . '/../../public/uploads';

        // A. Manejo de Imagen Principal
        $filename = null;
        $uploadedFile = $uploadedFiles['imagen'] ?? null;

        if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
            $extension = pathinfo($uploadedFile->getClientFilename(), PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            if (!is_dir($directory)) mkdir($directory, 0777, true);
            $uploadedFile->moveTo($directory . DIRECTORY_SEPARATOR . $filename);
        }

        // B. Datos Básicos
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['nombre'])));
        $categoriaId = !empty($data['categoria_id']) ? $data['categoria_id'] : null;
        $precioAntiguo = !empty($data['precio_antiguo']) ? $data['precio_antiguo'] : null;
        
        // Datos de Afiliados
        $tieneAfiliado = isset($data['tiene_afiliado']) ? 1 : 0;
        $porcentajeAfiliado = !empty($data['porcentaje_afiliado']) ? $data['porcentaje_afiliado'] : 0;

        try {
            $this->pdo->beginTransaction();

            // 1. Insertar Producto Padre
            $sql = "INSERT INTO productos (negocio_id, nombre, slug, descripcion, precio, precio_antiguo, stock, imagen, categoria_id, tiene_afiliado, porcentaje_afiliado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $negocio['id'],
                $data['nombre'],
                $slug,
                $data['descripcion'],
                $data['precio'],
                $precioAntiguo,
                $data['stock'],
                $filename,
                $categoriaId,
                $tieneAfiliado,
                $porcentajeAfiliado
            ]);

            $productoId = $this->pdo->lastInsertId();

            // 2. Insertar Variantes (Si existen)
            $uploadedVariantes = $uploadedFiles['variantes_imagen'] ?? [];

            if (isset($data['variantes_nombre']) && is_array($data['variantes_nombre'])) {
                $stmtVar = $this->pdo->prepare("INSERT INTO producto_variantes (producto_id, nombre, precio, precio_antiguo, stock, imagen) VALUES (?, ?, ?, ?, ?, ?)");

                for ($i = 0; $i < count($data['variantes_nombre']); $i++) {
                    $nombreVar = $data['variantes_nombre'][$i];
                    
                    if (!empty($nombreVar)) {
                        $precioVar = $data['variantes_precio'][$i];
                        $precioAntVar = !empty($data['variantes_precio_antiguo'][$i]) ? $data['variantes_precio_antiguo'][$i] : null;
                        $stockVar = $data['variantes_stock'][$i];

                        // Imagen de variante
                        $varFilename = null;
                        if (isset($uploadedVariantes[$i]) && $uploadedVariantes[$i]->getError() === UPLOAD_ERR_OK) {
                            $extVar = pathinfo($uploadedVariantes[$i]->getClientFilename(), PATHINFO_EXTENSION);
                            $varFilename = 'var_' . uniqid() . '.' . $extVar;
                            $uploadedVariantes[$i]->moveTo($directory . DIRECTORY_SEPARATOR . $varFilename);
                        }

                        $stmtVar->execute([$productoId, $nombreVar, $precioVar, $precioAntVar, $stockVar, $varFilename]);
                    }
                }
            }

            $this->pdo->commit();
            $this->flash->addMessage('success', 'Producto creado correctamente.');

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->flash->addMessage('error', 'Error al guardar: ' . $e->getMessage());
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos/crear")->withStatus(302);
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos")->withStatus(302);
    }

    // 4. FORMULARIO EDICIÓN
    public function edit(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $productoId = $args['id'];

        // Buscar producto
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$productoId, $negocio['id']]);
        $producto = $stmt->fetch();

        if (!$producto) {
            $this->flash->addMessage('error', 'Producto no encontrado.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos")->withStatus(302);
        }

        // Buscar Variantes existentes
        $stmtVar = $this->pdo->prepare("SELECT * FROM producto_variantes WHERE producto_id = ?");
        $stmtVar->execute([$productoId]);
        $producto['variantes'] = $stmtVar->fetchAll();

        // Cargar categorías
        $stmtCat = $this->pdo->prepare("SELECT * FROM categorias WHERE negocio_id = ?");
        $stmtCat->execute([$negocio['id']]);
        $categorias = $stmtCat->fetchAll();

        $html = $this->view->make('admin.products.edit', [
            'negocio' => $negocio,
            'producto' => $producto,
            'categorias' => $categorias
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 5. ACTUALIZAR PRODUCTO (UPDATE)
    public function update(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $productoId = $args['id'];
        $data = (array) $request->getParsedBody();
        $uploadedFiles = $request->getUploadedFiles();
        $directory = __DIR__ . '/../../public/uploads';

        // Validar existencia
        $stmt = $this->pdo->prepare("SELECT imagen FROM productos WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$productoId, $negocio['id']]);
        $productoActual = $stmt->fetch();

        if (!$productoActual) {
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos")->withStatus(302);
        }

        // A. Imagen Principal
        $filename = $productoActual['imagen'];
        $uploadedFile = $uploadedFiles['imagen'] ?? null;
        if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
            // Borrar vieja si existe
            if ($filename && file_exists($directory . '/' . $filename)) unlink($directory . '/' . $filename);
            
            $extension = pathinfo($uploadedFile->getClientFilename(), PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $uploadedFile->moveTo($directory . DIRECTORY_SEPARATOR . $filename);
        }

        $categoriaId = !empty($data['categoria_id']) ? $data['categoria_id'] : null;
        $precioAntiguo = !empty($data['precio_antiguo']) ? $data['precio_antiguo'] : null;
        $tieneAfiliado = isset($data['tiene_afiliado']) ? 1 : 0;
        $porcentajeAfiliado = !empty($data['porcentaje_afiliado']) ? $data['porcentaje_afiliado'] : 0;

        try {
            $this->pdo->beginTransaction();

            // 1. Update Padre
            $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, precio_antiguo=?, stock=?, imagen=?, categoria_id=?, tiene_afiliado=?, porcentaje_afiliado=? WHERE id=? AND negocio_id=?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $data['nombre'],
                $data['descripcion'],
                $data['precio'],
                $precioAntiguo,
                $data['stock'],
                $filename,
                $categoriaId,
                $tieneAfiliado,
                $porcentajeAfiliado,
                $productoId,
                $negocio['id']
            ]);

            // 2. Borrar Variantes marcadas
            if (isset($data['borrar_variantes_ids']) && is_array($data['borrar_variantes_ids'])) {
                $stmtDelVar = $this->pdo->prepare("DELETE FROM producto_variantes WHERE id = ?");
                foreach ($data['borrar_variantes_ids'] as $delId) {
                    // Opcional: Borrar foto de variante del disco antes de borrar registro
                    $stmtDelVar->execute([$delId]);
                }
            }

            // 3. Actualizar Variantes Existentes
            if (isset($data['existentes_id'])) {
                $stmtUpdVar = $this->pdo->prepare("UPDATE producto_variantes SET nombre=?, precio=?, precio_antiguo=?, stock=?, imagen=IFNULL(?, imagen) WHERE id=?");
                
                for ($i = 0; $i < count($data['existentes_id']); $i++) {
                    $varId = $data['existentes_id'][$i];
                    $varImg = null;
                    
                    // Revisar si subieron foto nueva para esta variante (nombre dinámico en el form)
                    $fileKey = 'existentes_imagen_' . $varId;
                    // Nota: Slim maneja esto diferente si no es array, pero asumiremos estructura simple o adaptación
                    // En formularios complejos, a veces es mejor no complicar la subida en update de variantes masivas.
                    // Aquí asumimos que el input file tiene nombre único.
                    
                    // Simulación de update básico (sin foto nueva para no complicar el array de archivos de Slim)
                    // Si necesitas actualizar fotos de variantes, requiere lógica extra de mapeo de $_FILES.
                    
                    $stmtUpdVar->execute([
                        $data['existentes_nombre'][$i],
                        $data['existentes_precio'][$i],
                        !empty($data['existentes_precio_antiguo'][$i]) ? $data['existentes_precio_antiguo'][$i] : null,
                        $data['existentes_stock'][$i],
                        null, // Por simplicidad, no actualizamos foto en este loop masivo
                        $varId
                    ]);
                }
            }

            // 4. Insertar Nuevas Variantes (Desde Edición)
            $uploadedNewVars = $uploadedFiles['nuevas_imagen'] ?? [];
            if (isset($data['nuevas_nombre'])) {
                $stmtNewVar = $this->pdo->prepare("INSERT INTO producto_variantes (producto_id, nombre, precio, precio_antiguo, stock, imagen) VALUES (?, ?, ?, ?, ?, ?)");
                
                for ($i = 0; $i < count($data['nuevas_nombre']); $i++) {
                    $newImgName = null;
                    if (isset($uploadedNewVars[$i]) && $uploadedNewVars[$i]->getError() === UPLOAD_ERR_OK) {
                        $ext = pathinfo($uploadedNewVars[$i]->getClientFilename(), PATHINFO_EXTENSION);
                        $newImgName = 'var_' . uniqid() . '.' . $ext;
                        $uploadedNewVars[$i]->moveTo($directory . DIRECTORY_SEPARATOR . $newImgName);
                    }

                    $stmtNewVar->execute([
                        $productoId,
                        $data['nuevas_nombre'][$i],
                        $data['nuevas_precio'][$i],
                        !empty($data['nuevas_precio_antiguo'][$i]) ? $data['nuevas_precio_antiguo'][$i] : null,
                        $data['nuevas_stock'][$i],
                        $newImgName
                    ]);
                }
            }

            $this->pdo->commit();
            $this->flash->addMessage('success', 'Producto actualizado correctamente.');

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->flash->addMessage('error', 'Error al actualizar: ' . $e->getMessage());
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos")->withStatus(302);
    }

    // 6. BORRAR PRODUCTO
    public function delete(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $productoId = $args['id'];

        // 1. Borrar imagen física
        $stmtGet = $this->pdo->prepare("SELECT imagen FROM productos WHERE id = ? AND negocio_id = ?");
        $stmtGet->execute([$productoId, $negocio['id']]);
        $producto = $stmtGet->fetch();

        if ($producto && $producto['imagen']) {
            $rutaArchivo = __DIR__ . '/../../public/uploads/' . $producto['imagen'];
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }
        }

        // 2. Borrar de BD (Variantes mueren por Cascade)
        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$productoId, $negocio['id']]);

        $this->flash->addMessage('success', 'Producto eliminado.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/productos")->withStatus(302);
    }
}