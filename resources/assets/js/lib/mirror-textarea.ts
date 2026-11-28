// https://github.com/phuocng/mirror-a-text-area
// MIT

/**
 * Mirrors a textarea into an off-screen div so we can do various
 * measurements of the textarea's content.
 */
export class MirrorTextarea {
    private readonly textarea: HTMLTextAreaElement;
    private readonly resizeObserver: ResizeObserver;
    public readonly mirror: HTMLElement;
    public readonly caret: HTMLElement;

    private textareaRect!: DOMRect;

    constructor(textarea: HTMLTextAreaElement) {
        this.textarea = textarea;

        [this.mirror, this.caret] = MirrorTextarea.createElements(textarea);
        document.body.append(this.mirror, this.caret);

        this.resizeObserver = new ResizeObserver(this.syncRectangle);
        this.resizeObserver.observe(this.textarea);

        this.syncText();
        this.syncRectangle();

        window.addEventListener('scroll', this.syncRectangle);
        window.addEventListener('resize', this.syncRectangle);
        document.addEventListener('selectionchange', this.syncCaret);

        this.textarea.addEventListener('input', this.syncText);
        this.textarea.addEventListener('change', this.syncText);
        this.textarea.addEventListener('selectionchange', this.syncCaret);
        this.textarea.addEventListener('focus', this.syncCaret);
        this.textarea.addEventListener('blur', this.syncCaret);
        this.textarea.addEventListener('scroll', this.syncScroll);
    }

    public destroy() {
        this.resizeObserver.disconnect();

        window.removeEventListener('scroll', this.syncRectangle);
        window.removeEventListener('resize', this.syncRectangle);
        document.removeEventListener('selectionchange', this.syncCaret);

        this.textarea.removeEventListener('input', this.syncText);
        this.textarea.removeEventListener('change', this.syncText);
        this.textarea.removeEventListener('selectionchange', this.syncCaret);
        this.textarea.removeEventListener('focus', this.syncCaret);
        this.textarea.removeEventListener('blur', this.syncCaret);
        this.textarea.removeEventListener('scroll', this.syncScroll);

        this.caret.remove();
        this.mirror.remove();
    }

    // store event handlers as lambda functions so they are bound to `this` and can be removed in the destroy method

    private static readonly zeroWidthSpace = '\u200B';
    private static readonly nonBreakingSpace = '\u00A0';

    private readonly syncText = () => {
        let val = this.textarea.value;
        if (val === '') val = MirrorTextarea.zeroWidthSpace;
        else if (val.endsWith('\n')) val += MirrorTextarea.nonBreakingSpace;
        this.mirror.textContent = val;
        this.syncScroll();
        this.syncCaret();
    };

    private readonly syncRectangle = () => {
        this.textareaRect = this.textarea.getBoundingClientRect();
        this.mirror.style.width = `${this.textareaRect.width}px`;
        this.mirror.style.height = `${this.textareaRect.height}px`;
        this.mirror.style.top = `${this.textareaRect.top + window.scrollY}px`;
        this.mirror.style.left = `${this.textareaRect.left + window.scrollX}px`;
        this.syncScroll();
    };

    private readonly syncScroll = () => {
        const textareaMaxScrollTop = this.textarea.scrollHeight - this.textarea.clientHeight;
        const textareaMaxScrollLeft = this.textarea.scrollWidth - this.textarea.clientWidth;
        const mirrorMaxScrollTop = this.mirror.scrollHeight - this.mirror.clientHeight;
        const mirrorMaxScrollLeft = this.mirror.scrollWidth - this.mirror.clientWidth;

        const scrollTopRatio = textareaMaxScrollTop > 0 ? this.textarea.scrollTop / textareaMaxScrollTop : 0;
        const scrollLeftRatio = textareaMaxScrollLeft > 0 ? this.textarea.scrollLeft / textareaMaxScrollLeft : 0;

        this.mirror.scrollTop = scrollTopRatio * mirrorMaxScrollTop;
        this.mirror.scrollLeft = scrollLeftRatio * mirrorMaxScrollLeft;
        this.syncCaret();
    };

    private readonly syncCaret = () => {
        if (document.activeElement !== this.textarea) {
            if (this.caret.style.display != 'none') {
                this.caret.style.display = 'none';
                this.textarea.dispatchEvent(new CustomEvent('mirror.caret-hidden'));
            }
            return;
        } else {
            if (this.caret.style.display != 'block') {
                this.caret.style.display = 'block';
                this.textarea.dispatchEvent(new CustomEvent('mirror.caret-shown'));
            }
        }

        // I wasn't expecting this to be as complicated as this...

        const node = this.mirror.firstChild;
        if (!(node instanceof Text)) return;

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

        this.caret.style.left = `${rect.left + window.scrollX}px`;
        this.caret.style.top = `${rect.top + window.scrollY}px`;
    };

    private static readonly styleProperties: string[] = [
        'border',
        'box-sizing',
        'direction',
        'font',
        'hyphens',
        'letter-spacing',
        'line-height',
        'overflow-wrap',
        'padding',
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
        context.font = style.font;
        const measure = context.measureText(' ');
        const caretWidth = measure.width;
        const caretHeight = measure.fontBoundingBoxAscent + measure.fontBoundingBoxDescent;

        // create the caret element and its style
        const caret = document.createElement('span');
        caret.inert = true;
        caret.classList.add('mirror-caret');
        caret.ariaHidden = 'true';

        caret.style.display = 'block';
        caret.style.pointerEvents = 'none';
        caret.style.position = 'absolute';
        caret.style.zIndex = '1000000';
        caret.style.display = 'block';
        // caret.style.backgroundColor = 'green';
        // caret.style.opacity = '0.5';
        caret.style.width = `${caretWidth}px`;
        caret.style.height = `${caretHeight}px`;

        // done
        return [mirror, caret];
    }
}
