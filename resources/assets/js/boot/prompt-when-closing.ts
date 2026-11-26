export const promptWhenClosing = function (form: HTMLFormElement) {
    const names = ['title', 'file', 'content_text'];
    let changed = new Set();

    const promptBeforeUnloadListener = (event: Event) => {
        if (changed.size > 0) {
            event.preventDefault();
        }
    };

    const watch = function (input: HTMLInputElement | HTMLTextAreaElement) {
        const initial = input.value || '';
        input.addEventListener('input', () => {
            const current = input.value || '';
            if (initial === current) changed.delete(input);
            else changed.add(input);
        });
    };

    for (const name of names) {
        const el = form.querySelector(`[name="${name}"]`);
        if (el) watch(el as HTMLInputElement | HTMLTextAreaElement);
    }

    window.addEventListener('beforeunload', promptBeforeUnloadListener);

    // Remove the prompt if submitting the form
    form.addEventListener('submit', () => {
        window.removeEventListener('beforeunload', promptBeforeUnloadListener);
    });
};
