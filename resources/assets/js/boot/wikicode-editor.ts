// import { Instance, createPopper } from '@popperjs/core';
import dompurify from 'dompurify';
import throttle from 'lodash.throttle';

import hljs from '../lib/highlight';
import { MirrorTextarea } from '../lib/mirror-textarea';
import { parser } from '../lib/parser';
import { TextareaPopup, UserMentionPopupAdapter } from '../lib/textarea-popup';
import { elem as el } from '../lib/utils';
import { pasteImage } from './wikicode-image-upload';
import { updateMarker } from './wikicode-preview';
import { addToolbarButtons } from './wikicode-toolbar';

dompurify.setConfig({
    USE_PROFILES: {
        html: true,
    },
    FORCE_BODY: true,
});

function sanitise(html: string) {
    return dompurify.sanitize(html);
}

class WikiCodeEditor {
    input: Element;
    form: HTMLFormElement;
    textArea: HTMLTextAreaElement;
    panel: HTMLElement;
    fullscreenButton: HTMLElement;
    updatePreviewButton: HTMLElement;
    livePreviewInput: HTMLInputElement;
    mirror: MirrorTextarea;
    popup: TextareaPopup;
    userMentionPopupAdapter: UserMentionPopupAdapter;

    placeMarkerThrottled = throttle(() => updateMarker(this.input), 100, { leading: true, trailing: true });
    liveRefreshThrottled = throttle(() => this.liveRefresh(), 250, { leading: false, trailing: true });

    get name() {
        return this.textArea.name;
    }

    constructor(input: Element) {
        this.input = input;

        const elements = WikiCodeEditor.createElements(input);
        this.form = elements.form;
        this.textArea = elements.textArea;
        this.panel = elements.panel;
        this.fullscreenButton = elements.fullscreenButton;
        this.updatePreviewButton = elements.updatePreviewButton;
        this.livePreviewInput = elements.livePreviewInput;

        this.bind();
        this.refresh();

        this.mirror = new MirrorTextarea(this.textArea);
        this.popup = new TextareaPopup(this.textArea);
        this.userMentionPopupAdapter = new UserMentionPopupAdapter();

        this.textArea.addEventListener('mirror.caret-hidden', () => {
            this.popup.hide();
        });
        this.textArea.addEventListener('mirror.caret-updated', () => {
            this.popup.update();
        });
    }

    private static createElements(input: Element) {
        const textArea = input.querySelector('textarea')!;
        const form = input.closest('form')!;

        // formatting help link
        const help = el('a', undefined, 'Formatting help', (x) => {
            x.target = '_blank';
            x.href = window.urls.wiki.formatting_guide;
            x.style.float = 'right';
        });
        textArea.parentElement!.prepend(help);

        // toolbar buttons
        const btnCon = el('div', 'mb-1');
        addToolbarButtons(btnCon, textArea);
        textArea.before(btnCon);

        // fullscreen button on the toolbar
        const fullscreenButton = el('a', 'ms-2 hidden-sm-down', '', (x) => {
            x.href = '#';
            x.innerHTML = '<span class="fas fa-maximize"></span> Full screen editor';
        });
        const toolbar = btnCon.querySelector('.btn-toolbar')!;
        const fullscreenButtonDiv = el('div', undefined, [fullscreenButton]);
        toolbar.append(fullscreenButtonDiv);

        // preview heading and buttons
        const heading = el('h4', 'me-auto', 'Message preview');
        const updatePreviewButton = el('button', 'btn btn-info btn-xs preview-button', 'Update Preview', (x) => (x.type = 'button'));
        const livePreviewInput = el('input', 'form-check-input', undefined, (x) => {
            x.type = 'checkbox';
            x.checked = !document.cookie.split(';').some((x) => x.trim() === 'live_preview=no');
        });
        updatePreviewButton.classList.toggle('d-none', livePreviewInput.checked);
        const livePreviewLabel = el('label', 'form-check ms-3', [livePreviewInput, 'Live preview']);
        const headingCont = el('div', 'd-flex align-items-center', [heading, updatePreviewButton, livePreviewLabel]);

        // create and append the preview panel
        const panel = el('div', 'card-body bbcode');
        const card = el('div', 'card', [panel]);
        const group = el('div', 'form-group', [headingCont, card]);
        input.append(group);

        return { form, textArea, panel, fullscreenButton, updatePreviewButton, livePreviewInput };
    }

    private bind() {
        // fullscreen editor toggle
        this.fullscreenButton.addEventListener('click', (event) => {
            event.preventDefault();
            this.input.classList.toggle('full-screen-wikicode-editor');
            this.textArea.dispatchEvent(new Event('change'));
        });

        // update preview
        this.updatePreviewButton.addEventListener('click', () => this.refresh());
        this.textArea.addEventListener('input', () => this.liveRefreshThrottled());
        this.textArea.addEventListener('change', () => this.liveRefreshThrottled());
        this.livePreviewInput.addEventListener('change', () => {
            this.updatePreviewButton.classList.toggle('d-none', this.livePreviewInput.checked);
            document.cookie = `live_preview=${this.livePreviewInput.checked ? 'yes' : 'no'}; path=/; expires=Fri, 31 Dec 9999 23:59:59 GMT;`;
            this.liveRefreshThrottled();
        });

        // marker placement
        document.addEventListener('selectionchange', () => this.placeMarkerThrottled());

        // @mentions
        this.textArea.addEventListener('input', (event) => {
            if (event.isComposing) return;

            const cursor = this.textArea.selectionStart;
            if (this.textArea.value[cursor - 1] !== '@') return;

            const prev = this.textArea.value[cursor - 2];
            if (!prev || /\s/.test(prev)) {
                this.popup.show(this.mirror.caret, cursor, this.userMentionPopupAdapter);
            }
        });
    }

    async liveRefresh() {
        if (!this.livePreviewInput.checked) return;
        await this.refresh();
    }

    async refresh() {
        const formData = new FormData(this.form);
        const text = formData.get(this.name)!.toString();

        const result = parser.ParseResult(text);
        const data = result.ToHtml(sanitise);

        const event = new CustomEvent('bbcode-preview-updating', {
            detail: { html: data, element: this.panel },
        });
        this.textArea.dispatchEvent(event);
        this.panel.innerHTML = await Promise.resolve(event.detail.html);
        this.panel.querySelectorAll('pre code').forEach((x) => {
            hljs.highlightElement(x as HTMLElement);
        });
        this.textArea.dispatchEvent(
            new CustomEvent('bbcode-preview-updated', {
                detail: { element: this.panel },
            }),
        );

        this.placeMarkerThrottled();
    }
}

window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.wikicode-input').forEach((input) => {
        new WikiCodeEditor(input);
    });
    document.addEventListener('paste', pasteImage);
});
