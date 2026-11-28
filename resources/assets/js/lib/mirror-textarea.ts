// https://github.com/phuocng/mirror-a-text-area
// MIT

type MirrorSyncJob = 'Text' | 'Rectangle' | 'Scroll' | 'Caret';

/**
 * Mirrors a textarea into an off-screen div so we can do various
 * measurements of the textarea's content.
 */
export class MirrorTextarea {
    private readonly textarea: HTMLTextAreaElement;
    private readonly resizeObserver: ResizeObserver;
    public readonly mirror: HTMLElement;
    public readonly caret: HTMLElement;

    get caretVisible() {
        return this.caret.style.display === 'block';
    }

    // batch sync updates to avoid duplicate dependent calculations
    // and have caret events fire in the right order
    private pendingJobs: Set<MirrorSyncJob> = new Set();
    private queuedAnimFrame?: number;

    constructor(textarea: HTMLTextAreaElement) {
        this.textarea = textarea;

        [this.mirror, this.caret] = MirrorTextarea.createElements(textarea);
        document.body.append(this.mirror, this.caret);

        this.resizeObserver = new ResizeObserver(this.queueSyncRectangle);
        this.resizeObserver.observe(this.textarea);

        this.queueSyncText();
        this.queueSyncRectangle();

        window.addEventListener('resize', this.queueSyncRectangle);
        document.addEventListener('scroll', this.onDocumentScroll, { capture: true, passive: true });
        document.addEventListener('selectionchange', this.queueSyncCaret);

        this.textarea.addEventListener('input', this.queueSyncText);
        this.textarea.addEventListener('change', this.queueSyncText);
        this.textarea.addEventListener('selectionchange', this.queueSyncCaret);
        this.textarea.addEventListener('focus', this.queueSyncCaret);
        this.textarea.addEventListener('blur', this.queueSyncCaret);
        this.textarea.addEventListener('scroll', this.queueSyncScroll);
    }

    public destroy() {
        if (this.queuedAnimFrame !== undefined) cancelAnimationFrame(this.queuedAnimFrame);
        this.queuedAnimFrame = undefined;

        this.resizeObserver.disconnect();

        window.removeEventListener('resize', this.queueSyncRectangle);
        document.removeEventListener('scroll', this.onDocumentScroll, { capture: true });
        document.removeEventListener('selectionchange', this.queueSyncCaret);

        this.textarea.removeEventListener('input', this.queueSyncText);
        this.textarea.removeEventListener('change', this.queueSyncText);
        this.textarea.removeEventListener('selectionchange', this.queueSyncCaret);
        this.textarea.removeEventListener('focus', this.queueSyncCaret);
        this.textarea.removeEventListener('blur', this.queueSyncCaret);
        this.textarea.removeEventListener('scroll', this.queueSyncScroll);

        this.caret.remove();
        this.mirror.remove();
    }

    // job queue - so we only do each job once even if multiple events fire

    private queueSyncJob(job: MirrorSyncJob) {
        this.pendingJobs.add(job);
        if (this.queuedAnimFrame === undefined) {
            this.queuedAnimFrame = requestAnimationFrame(() => this.runSyncJobs());
        }
    }

    private runSyncJobs() {
        const jobs = this.pendingJobs;
        this.pendingJobs = new Set();
        this.queuedAnimFrame = undefined;

        // scroll and caret should run if the text or rectangle change
        // caret should also run if the scroll changes
        const text = jobs.has('Text');
        const rectangle = jobs.has('Rectangle');
        const scroll = jobs.has('Scroll') || text || rectangle;
        const caret = jobs.has('Caret') || text || scroll || rectangle;

        // order is important here, later jobs depend on the earlier ones
        if (text) this.syncText();
        if (rectangle) this.syncRectangle();
        if (scroll) this.syncScroll();
        if (caret) this.syncCaret();
    }

    // store event handlers as lambda functions so they are bound to `this` and can be removed in the destroy method

    private readonly onDocumentScroll = (event: Event) => {
        if (event.target !== this.mirror && event.target !== this.textarea) this.queueSyncRectangle();
    };

    private readonly queueSyncText = () => this.queueSyncJob('Text');
    private readonly queueSyncRectangle = () => this.queueSyncJob('Rectangle');
    private readonly queueSyncScroll = () => this.queueSyncJob('Scroll');
    private readonly queueSyncCaret = () => {
        // skip if the caret is hidden and the textarea is not focused
        if (document.activeElement !== this.textarea && this.caret.style.display !== 'block') return;
        this.queueSyncJob('Caret');
    };

    // sync tasks

    private static readonly zeroWidthSpace = '\u200B';
    private static readonly nonBreakingSpace = '\u00A0';

    private syncText() {
        let val = this.textarea.value;
        if (val === '') val = MirrorTextarea.zeroWidthSpace;
        else if (val.endsWith('\n')) val += MirrorTextarea.nonBreakingSpace;
        this.mirror.textContent = val;
    }

    private syncRectangle() {
        const rect = this.textarea.getBoundingClientRect();
        this.mirror.style.width = `${rect.width}px`;
        this.mirror.style.height = `${rect.height}px`;
        this.mirror.style.top = `${rect.top + window.scrollY}px`;
        this.mirror.style.left = `${rect.left + window.scrollX}px`;
    }

    private syncScroll() {
        const textareaMaxScrollTop = this.textarea.scrollHeight - this.textarea.clientHeight;
        const textareaMaxScrollLeft = this.textarea.scrollWidth - this.textarea.clientWidth;
        const mirrorMaxScrollTop = this.mirror.scrollHeight - this.mirror.clientHeight;
        const mirrorMaxScrollLeft = this.mirror.scrollWidth - this.mirror.clientWidth;

        const scrollTopRatio = textareaMaxScrollTop > 0 ? this.textarea.scrollTop / textareaMaxScrollTop : 0;
        const scrollLeftRatio = textareaMaxScrollLeft > 0 ? this.textarea.scrollLeft / textareaMaxScrollLeft : 0;

        this.mirror.scrollTop = scrollTopRatio * mirrorMaxScrollTop;
        this.mirror.scrollLeft = scrollLeftRatio * mirrorMaxScrollLeft;
    }

    private syncCaret() {
        // I wasn't expecting this to be as complicated as this...
        const node = this.mirror.firstChild;

        if (document.activeElement !== this.textarea || !(node instanceof Text)) {
            if (this.caret.style.display != 'none') {
                this.caret.style.display = 'none';
                this.textarea.dispatchEvent(new CustomEvent('mirror.caret-hidden'));
            }
            return;
        }

        // the browser's caret can do a "soft wrap" at the end of a line
        // and the DOM API is not able to do the same soft wrap with a range.
        // unfortunately the soft-wrap only happens if the user navigates using
        // the keyboard arrows, and not when the mouse is clicked or the home/end
        // keys are pressed, so while we could attempt to replicate the behavior,
        // it is not worth the effort here since we only need the cared position
        // after a keypress of a visible character (which will never soft wrap),
        // not for clicks/navigation/whitespace.
        //
        // in theory we could track the last event type that affects selection
        // (eg mousedown, click, keypress, etc) and depending on which one was last,
        // it could either soft-wrap or not based on that. (eg to soft wrap, get the range
        // rect for the next character, and see if it has wrapped based on its position)
        // different browsers behave differently as well, so this is a waste of time.

        const pos = this.textarea.selectionDirection == 'backward' ? this.textarea.selectionStart : this.textarea.selectionEnd;
        const range = document.createRange();
        range.setStart(node, pos);

        // however, some soft-wrapping behaviour pops up for hard-wrapped lines as well.
        // if the caret is at the start of a new line (or is on a blank line),
        // then the range behaviour behaves differently depending on the browser:
        // - firefox puts the range at the end of the previous line
        // - chromium returns an empty range (all values in the rect are 0)
        // - no clue what webkit does. most likely, the same as chrome
        // regardless of the behaviour, we can unify them all by checking if the
        // caret is at the start of a line, and if so, use a range based on the current
        // and the next character, which will create a non-empty range even if its only
        // a newline character.
        const prevChar = pos > 0 ? node.textContent[pos - 1] : '\n';
        const startOfNewLine = prevChar === '\n';

        let rect: DOMRect = new DOMRect();

        // always try the normal behaviour if we're not at the start of a line
        if (!startOfNewLine) {
            range.collapse(true);
            rect = range.getBoundingClientRect();
        }

        // range is empty so either the range can't be calculated, or we're at the start of a new line
        if (rect.width === 0 && rect.height === 0 && node.textContent.length > 0) {
            // use the previous character if we're at the end of the text
            range.setStart(node, pos < node.textContent.length ? pos : pos - 1);
            range.setEnd(node, pos < node.textContent.length ? pos + 1 : pos);
            rect = range.getBoundingClientRect();
        } else {
            range.collapse(true);
        }

        // if we have an empty rect, then just give up and put it at the start of the element.
        if (rect.width === 0 && rect.height === 0) {
            rect = this.mirror.getBoundingClientRect();
        }

        const wasVisible = this.caret.style.display === 'block';

        // update the caret
        this.caret.style.display = 'block';
        this.caret.style.left = `${rect.left + window.scrollX}px`;
        this.caret.style.top = `${rect.top + window.scrollY}px`;

        if (!wasVisible) this.textarea.dispatchEvent(new CustomEvent('mirror.caret-shown'));
        this.textarea.dispatchEvent(new CustomEvent('mirror.caret-updated'));
    }

    // static helpers

    private static readonly styleProperties: string[] = [
        // list out the full properties to try and stay consistent between browsers
        'border-top-width',
        'border-right-width',
        'border-bottom-width',
        'border-left-width',
        'border-top-style',
        'border-right-style',
        'border-bottom-style',
        'border-left-style',
        'border-top-color',
        'border-right-color',
        'border-bottom-color',
        'border-left-color',
        'box-sizing',
        'direction',
        'font-family',
        'font-size',
        'font-stretch',
        'font-style',
        'font-weight',
        'hyphens',
        'letter-spacing',
        'line-height',
        'overflow-wrap',
        'padding-top',
        'padding-right',
        'padding-bottom',
        'padding-left',
        'scrollbar-gutter',
        'tab-size',
        'text-align',
        'text-indent',
        'text-transform',
        'white-space',
        'word-break',
        'word-spacing',
        'writing-mode',
    ];

    private static createElements(textarea: HTMLTextAreaElement): [HTMLDivElement, HTMLSpanElement] {
        // create the mirror element and its style
        const mirror = document.createElement('div');
        mirror.inert = true;
        mirror.classList.add('mirror-textarea');
        mirror.ariaHidden = 'true';

        const style = getComputedStyle(textarea);
        for (const prop of MirrorTextarea.styleProperties) {
            mirror.style[prop as any] = style[prop as any];
        }
        mirror.style.visibility = 'hidden';
        mirror.style.pointerEvents = 'none';
        mirror.style.userSelect = 'none';
        mirror.style.position = 'absolute';
        //mirror.style.background = 'rgb(255 0 0 / 0.5)';
        mirror.style.background = 'transparent';
        mirror.style.color = 'transparent';
        mirror.style.zIndex = '999999';
        mirror.style.overflow = 'auto'; // can't use overflow from the calculated styles, chrome is fine but firefox doesn't like it

        // measure the size of the caret (we use monospace, so measuring the width of a space is fine)
        // (not that we actually care about the width of it, since it'll be invisible)
        const canvas = new OffscreenCanvas(1, 1);
        const context = canvas.getContext('2d')!;
        context.font = `${style.fontStyle} ${style.fontWeight} ${style.fontSize} ${style.fontFamily}`;
        const measure = context.measureText(' ');
        const caretWidth = measure.width;
        const caretHeight = measure.fontBoundingBoxAscent + measure.fontBoundingBoxDescent;

        // create the caret element and its style
        const caret = document.createElement('span');
        caret.inert = true;
        caret.classList.add('mirror-caret');
        caret.ariaHidden = 'true';

        caret.style.pointerEvents = 'none';
        caret.style.position = 'absolute';
        caret.style.zIndex = '1000000';
        caret.style.display = 'none';
        // caret.style.backgroundColor = 'green';
        // caret.style.opacity = '0.5';
        caret.style.width = `${caretWidth}px`;
        caret.style.height = `${caretHeight}px`;

        // done
        return [mirror, caret];
    }
}
