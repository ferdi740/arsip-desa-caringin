<?= $this->extend($config->viewLayout) ?>
<?= $this->section('title') ?><?=lang('Auth.register')?><?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="auth-card fade-in">
    <div class="auth-header">
        <i class="bi bi-person-plus-fill"></i>
        <h3>Daftar Akun Baru</h3>
        <p class="text-muted">Buat akun untuk mengakses sistem</p>
    </div>

    <?= view('Myth\Auth\Views\_message_block') ?>

    <form action="<?= url_to('register') ?>" method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>

        <div class="form-floating">
            <input type="email" 
                   class="form-control <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>" 
                   id="email" 
                   name="email" 
                   placeholder="<?=lang('Auth.email')?>" 
                   value="<?= old('email') ?>" 
                   required>
            <label for="email"><?=lang('Auth.email')?></label>
            <?php if (session('errors.email')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.email') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-floating">
            <input type="text" 
                   class="form-control <?php if (session('errors.username')) : ?>is-invalid<?php endif ?>" 
                   id="username" 
                   name="username" 
                   placeholder="<?=lang('Auth.username')?>" 
                   value="<?= old('username') ?>" 
                   required>
            <label for="username"><?=lang('Auth.username')?></label>
            <?php if (session('errors.username')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.username') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-floating">
            <input type="password" 
                   class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" 
                   id="password" 
                   name="password" 
                   placeholder="<?=lang('Auth.password')?>" 
                   required
                   minlength="8">
            <label for="password"><?=lang('Auth.password')?></label>
            <div class="form-text">Minimal 8 karakter</div>
            <?php if (session('errors.password')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.password') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-floating">
            <input type="password" 
                   class="form-control <?php if (session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" 
                   id="pass_confirm" 
                   name="pass_confirm" 
                   placeholder="<?=lang('Auth.repeatPassword')?>" 
                   required>
            <label for="pass_confirm"><?=lang('Auth.repeatPassword')?></label>
            <?php if (session('errors.pass_confirm')) : ?>
                <div class="invalid-feedback">
                    <?= session('errors.pass_confirm') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-auth">
                <i class="bi bi-person-plus me-2"></i>
                <?=lang('Auth.register')?>
            </button>
        </div>
    </form>

    <div class="auth-links mt-4 text-center">
        <p>Sudah punya akun? 
            <a href="<?= url_to('login') ?>">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login di sini
            </a>
        </p>
    </div>

    <!-- Terms and Conditions -->
    <div class="mt-3 text-center">
        <small class="text-muted">
            Dengan mendaftar, Anda menyetujui 
            <a href="#" class="text-decoration-none">Syarat & Ketentuan</a> 
            kami
        </small>
    </div>
</div>

<?= $this->endSection() ?>