import { createPopper, type Instance } from '@popperjs/core';

import { insertIntoInput } from '../boot/wikicode-utils';
import { elem } from './utils';

export interface TextareaPopupSelectionEvent<T = any> extends CustomEvent<T> {}

/** An adapter that provides items for a popup list */
export interface TextareaPopupAdapter<T = any> {
    /** Get items based on a typed filter string */
    getItems(popup: TextareaPopup, filter: string): Promise<T[]>;

    /** Render an item into a dropdown item */
    renderItem(popup: TextareaPopup, dropdownItem: HTMLButtonElement, item: T): void;

    /** Handle an item being selected and optionally prevent its default behaviour */
    onItemSelected?(popup: TextareaPopup, event: TextareaPopupSelectionEvent<T>): void;

    /** Get the text to insert into the textarea for an item */
    getItemText(popup: TextareaPopup, item: T): string;

    /** Callback to do any extra stuff after rendering the list of items */
    afterRender?(popup: TextareaPopup, element: HTMLElement): void;
}

function createItemElement(): [HTMLLIElement, HTMLButtonElement] {
    const btn = elem('button', 'dropdown-item', undefined, (x) => (x.type = 'button'));
    const li = elem('li', undefined, btn);
    return [li, btn];
}

class DefaultAdapter implements TextareaPopupAdapter<string> {
    async getItems(popup: TextareaPopup, filter: string): Promise<string[]> {
        return ['Item 1', 'Item 2', 'Item 3', 'Item 4'].filter((x) => x.toLowerCase().includes(filter.toLowerCase()));
    }
    renderItem(popup: TextareaPopup, dropdownItem: HTMLButtonElement, item: string): void {
        dropdownItem.textContent = item;
    }
    getItemText(popup: TextareaPopup, item: string): string {
        return item;
    }
}

export class TextareaPopup {
    private readonly textarea: HTMLTextAreaElement;
    private readonly popup: HTMLElement;

    private popper?: Instance;
    private adapter: TextareaPopupAdapter = new DefaultAdapter();
    private loading: boolean = false;
    private items: any[] = [];
    private startIndex: number = 0;
    private selectedItem: number = -1;

    get isVisible() {
        return this.popper !== undefined;
    }

    constructor(textarea: HTMLTextAreaElement) {
        this.textarea = textarea;

        this.popup = document.createElement('ul');
        this.popup.classList.add('textarea-popup', 'dropdown-menu');
        document.body.append(this.popup);

        this.textarea.addEventListener('keydown', this.onTextareaKeydown);
        this.textarea.addEventListener('selectionchange', this.onTextareaSelectionChange);

        this.popup.addEventListener('mousedown', this.onPopupMousedown);
        this.popup.addEventListener('click', this.onPopupClick);

        this.updateItems();
    }

    /** Shows the popup with a fresh adapter and item set */
    show(anchor: HTMLElement, startIndex: number, adapter: TextareaPopupAdapter) {
        this.startIndex = startIndex;
        this.adapter = adapter;
        this.updateItems();

        if (this.popper) {
            // swap to the new anchor (does nothing if its the same element)
            this.popper.state.elements.reference = anchor;
            this.popper.update();
            return;
        }

        this.popup.classList.toggle('show', true);
        this.popper = createPopper(anchor, this.popup, {
            placement: 'bottom-start',
            modifiers: [],
        });
    }

    /** Updates the popup */
    update(newAdapter?: TextareaPopupAdapter) {
        if (newAdapter && newAdapter !== this.adapter) {
            this.adapter = newAdapter;
            this.updateItems();
        }

        this.popper?.update();
    }

    /** Hides the popup */
    hide() {
        if (this.popper) {
            this.popper.destroy();
            this.popper = undefined;
        }
        this.popup.classList.toggle('show', false);
    }

    /** Gets the text that is currently being used for filtering the adapter */
    getTextFromStartIndex(): string | null {
        const text = this.textarea.value;
        const pos = this.textarea.selectionDirection == 'backward' ? this.textarea.selectionStart : this.textarea.selectionEnd;
        return this.startIndex <= text.length && this.startIndex <= pos ? text.slice(this.startIndex, pos) : null;
    }

    /** Destroys the popup */
    destroy() {
        this.hide();
        if (this.updateItemsTimeout) window.clearTimeout(this.updateItemsTimeout);
        this.updateItemsRequestId++; // just in case any request is in progress

        this.textarea.removeEventListener('keydown', this.onTextareaKeydown);
        this.textarea.removeEventListener('selectionchange', this.onTextareaSelectionChange);
        this.popup.removeEventListener('mousedown', this.onPopupMousedown);
        this.popup.removeEventListener('click', this.onPopupClick);
        this.popup.remove();
    }

    // updating the item list

    private updateItemsTimeout?: number;
    private updateItemsRequestId: number = 1;

    private async updateItems() {
        this.updateItemsRequestId++;
        this.loading = true;
        this.selectedItem = -1;
        this.items = [];
        this.render();

        if (this.updateItemsTimeout) window.clearTimeout(this.updateItemsTimeout);
        this.updateItemsTimeout = window.setTimeout(() => this.updateItemsImpl(), 250);
    }

    private async updateItemsImpl() {
        const requestId = this.updateItemsRequestId;
        try {
            const filter = this.getTextFromStartIndex() ?? '';
            const items = await this.adapter.getItems(this, filter);
            if (requestId === this.updateItemsRequestId) {
                this.items = items;
                this.selectedItem = this.items.length ? 0 : -1;
            }
        } catch {
            // ignore errors
        }
        if (requestId !== this.updateItemsRequestId) return; // check again here in case of an error on the await
        this.loading = false;
        this.render();
    }

    private render() {
        const children: HTMLElement[] = [];
        if (this.loading) {
            const [li, btn] = createItemElement();
            btn.disabled = true;
            const icon = elem('span', 'fas fa-circle-notch fa-spin me-1');
            btn.append(icon, 'Loading...');
            children.push(li);
        } else if (!this.items.length) {
            const [li, btn] = createItemElement();
            btn.disabled = true;
            btn.append('No matches');
            children.push(li);
        } else {
            for (let i = 0; i < this.items.length; i++) {
                const item = this.items[i];
                const [li, btn] = createItemElement();
                this.adapter.renderItem(this, btn, item);
                if (i === this.selectedItem) btn.classList.add('active');
                btn.dataset.index = i.toString();
                children.push(li);
            }
        }
        this.popup.replaceChildren(...children);
        if (this.adapter.afterRender) this.adapter.afterRender(this, this.popup);
    }

    // event handlers

    private selectItem(index: number, addToEnd?: string) {
        if (index < 0 || index >= this.items.length) return;
        const item = this.items[index];

        const event = new CustomEvent('itemSelected', { detail: item, cancelable: true });
        if (this.adapter.onItemSelected) this.adapter.onItemSelected(this, event);
        if (event.defaultPrevented) return;

        const text = this.adapter.getItemText(this, item);
        this.textarea.setSelectionRange(this.startIndex, this.textarea.selectionEnd, 'forward');
        insertIntoInput(this.textarea, { template: text + (addToEnd ?? '') + 'CUR1', cursor: '', cursor2: '', ignore_between: true });
        this.hide();
    }

    private getIndexForEvent(event: Event): number | null {
        const target = event.target as HTMLElement;
        if (!target) return null;

        const btn = target.closest('button');
        if (!btn || !this.popup.contains(btn)) return null;

        const idx = parseInt(btn.dataset.index ?? '', 10);
        if (isNaN(idx) || !Number.isInteger(idx) || idx < 0 || idx >= this.items.length) return null;

        return idx;
    }

    private readonly onPopupClick = (event: MouseEvent) => {
        const idx = this.getIndexForEvent(event);
        if (idx !== null) this.selectItem(idx);
    };

    private readonly onPopupMousedown = (event: MouseEvent) => {
        event.preventDefault();

        const idx = this.getIndexForEvent(event);
        if (idx === null) return;

        this.selectedItem = idx;
        this.popup.querySelectorAll('button').forEach((el) => {
            const i = parseInt(el.dataset.index ?? '', 10);
            if (i === this.selectedItem) el.classList.add('active');
            else el.classList.remove('active');
        });
    };

    private static readonly CommitKeys = ['Enter', 'Tab', ':'];
    private readonly onTextareaKeydown = (event: KeyboardEvent) => {
        if (!this.isVisible) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            this.hide();
        } else if (TextareaPopup.CommitKeys.includes(event.key)) {
            // if nothing is selected or results are still loading, then don't try to select an item
            if (!this.loading && this.selectedItem >= 0 && this.selectedItem < this.items.length) {
                event.preventDefault();
                this.selectItem(this.selectedItem, event.key.length == 1 ? event.key : undefined);
            } else {
                this.hide();
            }
        } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const offset = event.key === 'ArrowDown' ? 1 : -1;
            this.selectedItem += offset;
            if (this.selectedItem < 0) this.selectedItem = 0;
            if (this.selectedItem >= this.items.length) this.selectedItem = this.items.length - 1;
            this.render();
        }
    };

    private readonly onTextareaSelectionChange = () => {
        if (!this.isVisible) return;

        const start = this.textarea.selectionStart;
        const end = this.textarea.selectionEnd;
        const filter = this.getTextFromStartIndex();

        let close = start != end || start < 0 || filter === null || filter.length > 50 || filter.includes('\n') || filter.includes(' ');
        if (close) this.hide();
        else this.updateItems();
    };
}

type User = {
    id: number;
    name: string;
    avatar_inline: string;
};

function getUsersFromDocument(): Record<number, User> {
    const users: Record<number, User> = {};

    document.querySelectorAll<HTMLSpanElement>('span.avatar').forEach((el) => {
        const userId = el.dataset.userId ?? el.querySelector('a')?.href.split('/').pop();
        const id = parseInt(userId ?? '', 10);
        if (!Number.isInteger(id) || id <= 0) return;

        const name = (el.title || el.querySelector('.name')?.textContent || el.querySelector('img')?.alt || '').trim();
        if (!name) return;

        const [avFile, avCustom] = [el.dataset.avatarFile, el.dataset.avatarCustom];
        const avatar =
            avFile && avCustom
                ? `/${avCustom == '1' ? 'uploads' : 'images'}/avatars/inline/${avFile}`
                : el.querySelector('img')?.src.replace(/\/(full|small)\//gi, '/inline/');
        if (!avatar || !avatar.length) return;

        users[id] = { id, name, avatar_inline: avatar };
    });

    return users;
}

export class UserMentionPopupAdapter implements TextareaPopupAdapter<User> {
    private static readonly MaxMatchedItems = 10;
    private userCache: Record<number, User> = {};
    constructor() {
        this.userCache = getUsersFromDocument();
    }
    async getItems(_popup: TextareaPopup, filter: string): Promise<User[]> {
        filter = filter.toLowerCase();
        const matching = Object.values(this.userCache).filter((user) => user.name.toLowerCase().includes(filter));
        if (matching.length < UserMentionPopupAdapter.MaxMatchedItems && filter.length > 0) {
            console.log('filtering!', filter);
            try {
                const response = await fetch(
                    window.urls.api.users + '?filter=' + encodeURIComponent(filter) + '&count=' + UserMentionPopupAdapter.MaxMatchedItems,
                );
                const data: unknown = await response.json();
                if (response.ok && Array.isArray(data)) {
                    const existingIds = new Set(matching.map((x) => x.id));
                    (data as User[]).forEach((x) => {
                        this.userCache[x.id] = x;
                        if (!existingIds.has(x.id)) {
                            existingIds.add(x.id);
                            matching.push(x);
                        }
                    });
                }
            } catch {
                // fall back to the local matches
            }
        }
        if (matching.length > UserMentionPopupAdapter.MaxMatchedItems) matching.splice(UserMentionPopupAdapter.MaxMatchedItems);
        return matching;
    }
    renderItem(_popup: TextareaPopup, container: HTMLElement, item: User) {
        const img = elem('img', 'me-1', undefined, (x) => ([x.src, x.alt] = [item.avatar_inline, item.name]));
        const span = elem('span', 'avatar inline', [img, item.name]);
        container.append(span);
    }
    getItemText(_popup: TextareaPopup, item: User): string {
        return `<${item.name}>`;
    }
    afterRender(popup: TextareaPopup, element: HTMLElement): void {
        const text = popup.getTextFromStartIndex();
        if (!text) {
            const [item, btn] = createItemElement();
            btn.textContent = 'Type to find users...';
            btn.disabled = true;
            const icon = elem('span', 'me-1 fas fa-info-circle');
            btn.prepend(icon);
            element.append(item);
        }
    }
}
