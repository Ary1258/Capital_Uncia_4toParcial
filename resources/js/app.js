import './bootstrap';

import { initApiHealth } from './modules/api-health';
import { initConfirmActions } from './modules/confirm-actions';
import { initFormValidation } from './modules/form-validation';

function boot() {
    initApiHealth();
    initConfirmActions();
    initFormValidation();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
