import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('carousel', (totalSlides) => ({
        current: 0,
        total: totalSlides,
        next() {
            this.current = (this.current + 1) % this.total;
        },
        prev() {
            this.current = (this.current - 1 + this.total) % this.total;
        },
        go(index) {
            if (index >= 0 && index < this.total) {
                this.current = index;
            }
        },
    }));

    Alpine.data('promptModal', () => ({
        open: false,
        category: '',
        promptText: '',
        sampleResponse: '',
        copied: false,
        show(category, promptText, sampleResponse) {
            this.category = category;
            this.promptText = promptText;
            this.sampleResponse = sampleResponse;
            this.copied = false;
            this.open = true;
            document.body.classList.add('overflow-hidden');
        },
        close() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },
        async copyPrompt() {
            try {
                await navigator.clipboard.writeText(this.promptText);
                this.copied = true;
                setTimeout(() => (this.copied = false), 2000);
            } catch {
                this.copied = false;
            }
        },
    }));

    Alpine.data('faqList', (items) => ({
        items,
        search: '',
        openIndex: 0,
        get filtered() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(
                (i) => i.question.toLowerCase().includes(q) || i.answer.toLowerCase().includes(q),
            );
        },
        toggle(id) {
            this.openIndex = this.openIndex === id ? null : id;
        },
    }));

    Alpine.data('emailEligibility', (initialEmail = '') => ({
        email: initialEmail,
        status: null,
        message: '',
        checking: false,
        async check() {
            const val = this.email.trim();
            if (!val || !val.includes('@') || !val.includes('.')) {
                this.status = null;
                this.message = '';
                return;
            }
            this.checking = true;
            try {
                const res = await fetch('/api/verify/check-email', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({ email: val }),
                });
                if (!res.ok) {
                    this.status = null;
                    this.message = '';
                    return;
                }
                const payload = await res.json();
                this.status = payload.data.instant_eligible ? 'instant' : 'document';
                this.message = payload.data.message;
            } catch {
                this.status = null;
                this.message = '';
            } finally {
                this.checking = false;
            }
        },
    }));
});

Alpine.start();
