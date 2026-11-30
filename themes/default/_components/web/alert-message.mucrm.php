<?php if ($flash = flash_message()): ?>
    <div class="wyd-toasts" aria-live="polite">
        <div class="wyd-alert wyd-alert--<?= e($flash['type'] ?? 'warning') ?>" role="status" data-wyd-toast>
            <span><?= e($flash['message'] ?? '') ?></span>
            <button type="button" class="wyd-alert__close" data-wyd-toast-close aria-label="Fechar">×</button>
        </div>
    </div>
<?php endif; ?>
