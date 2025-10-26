<?= $this->extend($config->viewLayout) ?>
<?= $this->section('title') ?><?=lang('Auth.loginTitle')?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="auth-card fade-in">
    <div class="auth-header">
        <i class="bi bi-box-arrow-in-right"></i>
        <h3>Masuk ke Sistem</h3>
        <p class="text-muted">Silakan login untuk melanjutkan</p>
    </div>

    <?= view('Myth\Auth\Views\_message_block') ?>

    <form action="<?= url_to('login') ?>" method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>

        <div class="form-floating">
            <?php if ($config->validFields === ['email']): ?>
                <input type="email" 
                       class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>" 
                       id="login" 
                       name="login" 
                       placeholder="<?=lang('Auth.email')?>" 
                       value="<?= old('login') ?>" 
                       required>
                <label for="login"><?=lang('Auth.email')?></label>
            <?php else: ?>
                <input type="text" 
                       class="form-control <?php if (session('errors.login')) : ?>is-invalid<?php endif ?>" 
                       id="login" 
                       name="login" 
                       placeholder="<?=lang('Auth.emailOrUsername')?>" 
                       value="<?= old('login') ?>" 
                       required>
                <label for="login"><?=lang('Auth.emailOrUsername')?></label>
            <?php endif; ?>
            <?php if (session('errors.login')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.login') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-floating">
            <input type="password" 
                   class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" 
                   id="password" 
                   name="password" 
                   placeholder="<?=lang('Auth.password')?>" 
                   required>
            <label for="password"><?=lang('Auth.password')?></label>
            <?php if (session('errors.password')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($config->allowRemembering): ?>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" <?php if (old('remember')) : ?> checked <?php endif ?>>
                <label class="form-check-label" for="remember">
                    <?=lang('Auth.rememberMe')?>
                </label>
            </div>
        <?php endif; ?>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-auth">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                <?=lang('Auth.loginAction')?>
            </button>
        </div>

    </form>

    <div class="auth-links mt-4">
        <div class="row">
            <?php if ($config->allowRegistration) : ?>
                <div class="col-6 text-start">
                    <a href="<?= url_to('register') ?>">
                        <i class="bi bi-person-plus me-1"></i>Daftar Akun
                    </a>
                </div>
            <?php endif; ?>
            <?php if ($config->activeResetter): ?>
                <div class="col-6 text-end">
                    <a href="<?= url_to('forgot') ?>">
                        <i class="bi bi-key me-1"></i>Lupa Password?
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Demo Credentials (optional - remove in production) -->
    <div class="mt-4 p-3 bg-light rounded">
        <small class="text-muted">
            <strong>Demo Access:</strong><br>
            Email: admin@desa.caringin<br>
            Password: demo123
        </small>
    </div>
</div>

<?= $this->endSection() ?>