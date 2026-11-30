import './bootstrap';

import Alpine from 'alpinejs';
import Collapse from '@alpinejs/collapse';

Alpine.plugin(Collapse);

Alpine.data('toggleSwitch', (initialActive = false, url = null, disabled = false) => ({
    active: Boolean(initialActive),
    loading: false,
    async toggle() {
        if (this.loading || disabled || !url) return;
        this.loading = true;
        const previousState = this.active;
        this.active = !this.active;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            if (data.is_active !== undefined) {
                this.active = Boolean(data.is_active);
            } else if (data.status !== undefined) {
                this.active = (data.status === 'terbit');
            }
        } catch (err) {
            this.active = previousState;
            alert('Gagal mengubah status. Silakan coba lagi.');
            console.error(err);
        } finally {
            this.loading = false;
        }
    },
}));

window.Alpine = Alpine;

Alpine.start();
