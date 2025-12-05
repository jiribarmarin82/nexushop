 <?php $__env->startSection('title', 'Crear Cuenta'); ?>

<?php $__env->startSection('content'); ?>
<section class="d-flex align-items-center min-vh-100" 
         style="background: radial-gradient(circle at 10% 20%, rgb(37, 99, 235) 0%, rgb(15, 23, 42) 90%); padding-top: 80px;">
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white text-center py-4 border-0">
                        <?php if(isset($negocio) && is_array($negocio)): ?>
                            <h5 class="mb-0 fw-bold text-dark">Únete a <span class="text-primary"><?php echo e($negocio['nombre']); ?></span></h5>
                        <?php else: ?>
                            <h5 class="mb-0 fw-bold text-dark">
                                <i class="fas fa-rocket text-primary me-2"></i> Crea tu cuenta NexusHop
                            </h5>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-4">
                        <form action="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/registrarse' : '/registrarse'); ?>" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">NOMBRE COMPLETO</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="nombre" class="form-control bg-light border-start-0" required autofocus>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">CORREO ELECTRÓNICO</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">CONTRASEÑA</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0" required minlength="6">
                                </div>
                                <div class="form-text x-small">Mínimo 6 caracteres.</div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-success btn-lg fw-bold rounded-pill shadow-sm">
                                    Registrarse Gratis
                                </button>
                            </div>

                        </form>
                    </div>
                    
                    <div class="card-footer text-center bg-light py-3 border-0">
                        <small class="text-muted">¿Ya tienes cuenta?</small> 
                        <a href="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/login' : '/login'); ?>" 
                           class="fw-bold text-primary text-decoration-none">Inicia Sesión</a>
                    </div>
                </div>

                <?php if(isset($flash_messages['error'])): ?>
                    <div class="alert alert-danger mt-3 text-center shadow-sm rounded-3 border-0">
                        <i class="fas fa-exclamation-circle me-1"></i> <?php echo e($flash_messages['error'][0]); ?>

                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/auth/register.blade.php ENDPATH**/ ?>