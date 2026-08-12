import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';

Alpine.plugin(focus);
Alpine.plugin(collapse);

const siteFactory = () => ({
    init() {
        console.log('🚀 Portal Kotim loaded!');
    },
    mobileMenuOpen: false,
    searchOpen: false,
    toast: {
        show: false,
        type: 'success',
        message: '',
        showToast(type, message) {
            this.toast.type = type;
            this.toast.message = message;
            this.toast.show = true;
            setTimeout(() => {
                this.toast.show = false;
            }, 4000);
        },
    },
});

const uiStore = {
    theme: (typeof localStorage !== 'undefined' ? localStorage.getItem('theme') : null) ?? 'light',
    toggle() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        if (typeof localStorage !== 'undefined') {
            localStorage.setItem('theme', this.theme);
        }
        document.documentElement.classList.toggle('dark', this.theme === 'dark');
    },
    init() {
        if (this.theme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    },
};

Alpine.data('site', siteFactory);
Alpine.store('ui', uiStore);

if (typeof window !== 'undefined') {
    window.site = siteFactory;
    window.uiStore = uiStore;
    window.Alpine = Alpine;
}

document.addEventListener('DOMContentLoaded', () => {
    Alpine.start();

    const flashBanner = document.querySelector('[data-flash-banner]');
    if (flashBanner) {
        setTimeout(() => {
            flashBanner.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => {
                flashBanner.remove();
            }, 300);
        }, 5000);
    }
});
