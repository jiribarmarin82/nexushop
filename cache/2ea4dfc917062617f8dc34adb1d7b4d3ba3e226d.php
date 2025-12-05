
<?php $__env->startSection('title', 'Iniciar Sesión'); ?>

<?php $__env->startSection('content'); ?>
<section class="d-flex align-items-center min-vh-100" 
         style="background: radial-gradient(circle at 10% 20%, rgb(37, 99, 235) 0%, rgb(15, 23, 42) 90%); padding-top: 80px;">
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white text-center py-4 border-0">
                        <?php if(isset($negocio) && is_array($negocio)): ?>
                            <h5 class="mb-0 fw-bold text-dark">Tienda <span class="text-primary"><?php echo e($negocio['nombre']); ?></span></h5>
                        <?php else: ?>
                            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-user-lock text-primary me-2"></i> Acceso Seguro</h5>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-4">
                        <form action="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/login' : '/login'); ?>" method="POST">
                            
                            <?php if(isset($redirect)): ?>
                                <input type="hidden" name="redirect" value="<?php echo e($redirect); ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">CORREO ELECTRÓNICO</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="nombre@ejemplo.com" required autofocus>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label text-muted small fw-bold">CONTRASEÑA</label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill shadow-sm">
                                    <i class="fas fa-sign-in-alt me-2"></i> Entrar
                                </button>
                            </div>

                        </form>
                    </div>
                    
                    <div class="card-footer text-center bg-light py-3 border-0">
                        <p class="mb-1 small text-muted">¿No tienes una cuenta?</p>
                        
                        <a href="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/registrarse' : '/registrarse'); ?>" 
                           class="fw-bold text-primary text-decoration-none fs-6">
                           Regístrate Gratis
                        </a>
                        
                        <?php if(!isset($negocio)): ?>
                            <div class="mt-3 pt-2 border-top">
                                <a href="/" class="text-decoration-none text-secondary small">
                                    ← Volver al inicio
                                </a>
                            </div>
                        <?php endif; ?>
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
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/auth/login.blade.php ENDPATH**/ ?>