
<?php $__env->startSection('title', 'Mi Perfil y Notificaciones'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-primary"><i class="fas fa-bell me-2"></i> Configurar Notificaciones</h5>
            </div>
            <div class="card-body">
                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/perfil/actualizar" method="POST">
                    
                    <h6 class="text-muted mb-3 text-uppercase small fw-bold">Canales de Comunicación</h6>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Telegram Chat ID</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fab fa-telegram text-info fa-lg"></i></span>
                            <input type="text" name="telegram_chat_id" class="form-control" 
                                   value="<?php echo e($usuario['telegram_chat_id'] ?? ''); ?>" 
                                   placeholder="Ej: 123456789">
                        </div>
                        <div class="form-text small bg-light p-2 rounded mt-1 border">
                            <strong>¿Cómo obtenerlo?</strong><br>
                            1. Busca a nuestro bot en Telegram: <strong>@TuBotName</strong> y dale "Iniciar".<br>
                            2. Busca al bot <strong>@userinfobot</strong>, dale iniciar y copia el número "Id".
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Número de WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fab fa-whatsapp text-success fa-lg"></i></span>
                            <input type="text" name="whatsapp" class="form-control" 
                                   value="<?php echo e($usuario['whatsapp'] ?? ''); ?>" 
                                   placeholder="Ej: 5355123456">
                        </div>
                        <div class="form-text">Usado para generar enlaces de contacto rápido.</div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i> Guardar Configuración
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/profile/index.blade.php ENDPATH**/ ?>