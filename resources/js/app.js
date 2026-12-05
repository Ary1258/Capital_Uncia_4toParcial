import './bootstrap';

import { initApiHealth } from './modules/api-health';
import { initConfirmActions } from './modules/confirm-actions';
import { initFormValidation } from './modules/form-validation';
import { initOfficeFields } from './modules/office-fields';

function boot() {
    initApiHealth();
    initConfirmActions();
    initFormValidation();
    initOfficeFields();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}
