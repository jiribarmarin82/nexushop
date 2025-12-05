
<?php $__env->startSection('title', 'Nuevo Producto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Agregar Nuevo Producto</h5>
                </div>
                <div class="card-body">
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos/guardar" method="POST"
                        enctype="multipart/form-data">

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Nombre del Producto</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Camiseta de Algodón"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small">Categoría</label>
                                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/categorias"
                                        class="small text-decoration-none" target="_blank">+ Nueva</a>
                                </div>
                                <select name="categoria_id" class="form-select">
                                    <option value="">-- Sin Categoría --</option>
                                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cat['id']); ?>"><?php echo e($cat['nombre']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Precio Base ($)</label>
                                <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-muted">Precio Anterior ($)</label>
                                <input type="number" step="0.01" name="precio_antiguo" class="form-control"
                                    placeholder="Opcional (Tachado)">
                                <div class="form-text x-small">Llenar solo si es oferta.</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Cantidad en Almacén</label>
                                <input type="number" name="stock" class="form-control" placeholder="Ej: 50" min="0"
                                    required>
                                <div class="form-text">Cantidad inicial disponible para la venta.</div>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="fas fa-bullhorn me-2"></i> Marketing de Afiliados</h5>
                        <div class="alert alert-warning border p-3">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="chkAfiliado" name="tiene_afiliado"
                                    value="1" onchange="toggleAfiliado()">
                                <label class="form-check-label fw-bold" for="chkAfiliado">
                                    ¿Permitir que otros vendan este producto por comisión?
                                </label>
                            </div>

                            <div id="bloqueComision" style="display: none;">
                                <label class="form-label fw-bold">Porcentaje de Comisión (%)</label>
                                <div class="input-group" style="max-width: 200px;">
                                    <input type="number" step="0.1" name="porcentaje_afiliado" id="inputComision"
                                        class="form-control" placeholder="Ej: 5">
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">
                                    Si el producto vale $100 y pones 5%, el afiliado ganará $5.00 por venta.
                                </div>
                            </div>
                        </div>

                        <script>
                            function toggleAfiliado() {
                                const chk = document.getElementById('chkAfiliado');
                                const bloque = document.getElementById('bloqueComision');
                                const input = document.getElementById('inputComision');

                                if (chk.checked) {
                                    bloque.style.display = 'block';
                                    input.required = true;
                                } else {
                                    bloque.style.display = 'none';
                                    input.required = false;
                                    input.value = '';
                                }
                            }
                        </script>

                        <div class="col-md-8">
                            <label class="form-label fw-bold">Imagen Principal</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                placeholder="Detalles del producto..."></textarea>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="fas fa-layer-group me-2"></i> Variantes (Opcional)</h5>
                        <div class="alert alert-light border p-0">
                            <table class="table table-striped table-hover mb-0 align-middle" id="tablaVariantes">
                                <thead class="table-secondary">
                                    <tr>
                                        <th style="width: 30%">Variante (Ej: Rojo XL)</th>
                                        <th style="width: 20%">Precio</th>
                                        <th style="width: 15%">Stock</th>
                                        <th style="width: 30%">Foto Específica</th>
                                        <th style="width: 5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="contenedorVariantes">
                                </tbody>
                            </table>

                            <div class="p-3 bg-white border-top">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="agregarVariante()">
                                    <i class="fas fa-plus-circle me-1"></i> Agregar Variante
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i> Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function agregarVariante() {
            const contenedor = document.getElementById('contenedorVariantes');
            const fila = document.createElement('tr');

            fila.innerHTML = `
                    <td>
                        <input type="text" name="variantes_nombre[]" class="form-control form-control-sm" placeholder="Nombre" required>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.01" name="variantes_precio[]" class="form-control border-success" placeholder="Actual" required>
                            <input type="number" step="0.01" name="variantes_precio_antiguo[]" class="form-control text-muted" placeholder="Antes">
                        </div>
                    </td>
                    <td>
                        <input type="number" name="variantes_stock[]" class="form-control form-control-sm" value="5" required>
                    </td>
                    <td>
                        <input type="file" name="variantes_imagen[]" class="form-control form-control-sm" accept="image/*">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('tr').remove()">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                `;
            contenedor.appendChild(fila);
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/products/create.blade.php ENDPATH**/ ?>