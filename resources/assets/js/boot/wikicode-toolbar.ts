import { Dropdown } from 'bootstrap';

import { elem as el } from '../lib/utils';
import { insertIntoInput } from './wikicode-utils';

export type ButtonDefinition = {
    icon: string;
    text?: string;
    title: string;
    template: string;
    multiline_template?: string;
    cur1: string;
    cur2: string;
    force_newline?: boolean;
};

export const buttons: Array<ButtonDefinition[]> = [
    [
        { icon: 'bold', title: 'Bold text', template: '*CUR1*', cur1: 'bold text', cur2: '' },
        { icon: 'italic', title: 'Italic text', template: '/CUR1/', cur1: 'italic text', cur2: '' },
        { icon: 'underline', title: 'Underline text', template: '_CUR1_', cur1: 'underline text', cur2: '' },
        { icon: 'strikethrough', title: 'Strikethrough text', template: '~CUR1~', cur1: 'strikethrough text', cur2: '' },
        { icon: 'code', title: 'Code', template: '`CUR1`', multiline_template: '```\nCUR1\n```', cur1: 'code', cur2: '' },
    ],
    [
        { icon: 'heading', text: '1', title: 'Header 1', template: '= CUR1', cur1: 'Header', cur2: '' },
        { icon: 'heading', text: '2', title: 'Header 2', template: '== CUR1', cur1: 'Header', cur2: '' },
        { icon: 'heading', text: '3', title: 'Header 3', template: '=== CUR1', cur1: 'Header', cur2: '' },
    ],
    [
        { icon: 'link', title: 'Link', template: '[CUR2|CUR1]', cur1: 'link text', cur2: 'http://example.com/' },
        { icon: 'image', title: 'Image', template: '[img:CUR2|CUR1]', cur1: 'caption text', cur2: 'http://example.com/image.jpg' },
        { icon: 'video', title: 'Youtube', template: '[youtube:CUR2|CUR1]', cur1: 'caption text', cur2: 'youtube_id' },
        { icon: 'quote-right', title: 'Quote', template: '> CUR1', cur1: 'quoted text', cur2: '', force_newline: true },
    ],
    [
        { icon: 'list-ul', title: 'Unsorted List', template: '- CUR1', cur1: 'Item 1', cur2: '', force_newline: true },
        { icon: 'list-ol', title: 'Sorted List', template: '# CUR1', cur1: 'Item 1', cur2: '', force_newline: true },
    ],
];

export type SmileyDefinition = {
    img: string;
    code: string;
};

export const smilies: SmileyDefinition[] = [
    { img: 'aggrieved', code: ':aggrieved:' },
    { img: 'aghast', code: ':aghast:' },
    { img: 'angry', code: ':x' },
    { img: 'badass', code: ':badass:' },
    { img: 'confused', code: ':confused:' },
    { img: 'cry', code: ':cry:' },
    { img: 'cyclops', code: ':cyclops:' },
    { img: 'lol', code: ':lol:' },
    { img: 'frown', code: ':|' },
    { img: 'furious', code: ':furious:' },
    { img: 'glad', code: ':glad:' },
    { img: 'heart', code: ':heart:' },
    { img: 'grin', code: ':D' },
    { img: 'nervous', code: ':nervous:' },
    { img: 'nuke', code: ':nuke:' },
    { img: 'nuts', code: ':nuts:' },
    { img: 'quizzical', code: ':quizzical:' },
    { img: 'rollseyes', code: ':roll:' },
    { img: 'sad', code: ':(' },
    { img: 'smile', code: ':)' },
    { img: 'surprised', code: ':o' },
    { img: 'thebox', code: ':thebox:' },
    { img: 'thefinger', code: ':thefinger:' },
    { img: 'tired', code: ':tired:' },
    { img: 'tongue', code: ':P' },
    { img: 'toocool', code: ':cool:' },
    { img: 'unsure', code: ':\\' },
    { img: 'biggrin', code: ':biggrin:' },
    { img: 'wink', code: ';)' },
    { img: 'zonked', code: ':zonked:' },
    { img: 'sarcastic', code: ':sarcastic:' },
    { img: 'combine', code: ':combine:' },
    { img: 'gak', code: ':gak:' },
    { img: 'animehappy', code: ':^_^:' },
    { img: 'pwnt', code: ':pwned:' },
    { img: 'target', code: ':target:' },
    { img: 'ninja', code: ':ninja:' },
    { img: 'hammer', code: ':hammer:' },
    { img: 'pirate', code: ':pirate:' },
    { img: 'walter', code: ':walter:' },
    { img: 'plastered', code: ':plastered:' },
    { img: 'bigmouth', code: ':zomg:' },
    { img: 'brokenheart', code: ':heartbreak:' },
    { img: 'ciggiesmilie', code: ':ciggie:' },
    { img: 'combines', code: ':combines:' },
    { img: 'crowbar', code: ':crowbar:' },
    { img: 'death', code: ':death:' },
    { img: 'freeman', code: ':freeman:' },
    { img: 'hecu', code: ':hecu:' },
    { img: 'nya', code: ':nya:' },
];

export function addToolbarButtons(container: HTMLElement, textarea: HTMLTextAreaElement) {
    const toolbar = el('div', 'btn-toolbar hidden-xs-only');
    container.append(toolbar);

    for (let j = 0; j < buttons.length; j++) {
        const group = el('div', 'btn-group btn-group-xs me-2');
        toolbar.append(group);
        const a = buttons[j];
        for (let i = 0; i < a.length; i++) {
            const btn = a[i];
            const b = el('button', 'btn btn-outline-inverse btn-xs');
            b.setAttribute('type', 'button');
            b.setAttribute('title', btn.title);
            if (btn.icon) b.append(el('span', 'fas fa-' + btn.icon));
            if (btn.text) b.append(el('span', '', ' ' + btn.text));
            group.append(b);
            b.addEventListener('click', (event) => {
                insertIntoInput(textarea, {
                    cursor: btn.cur1,
                    cursor2: btn.cur2,
                    force_newline: btn.force_newline,
                    multiline_template: btn.multiline_template,
                    template: btn.template,
                });
                event.preventDefault();
            });
        }
    }

    {
        const ddm = el('div', 'dropdown-menu dropdown-menu-end p-1 smiley-dropdown');
        ddm.style.width = '300px';
        const smiley = el('button', 'btn btn-outline-inverse btn-xs dropdown-toggle');
        smiley.setAttribute('type', 'button');
        smiley.setAttribute('data-bs-toggle', 'dropdown');
        smiley.append(el('span', 'far fa-face-smile'));

        for (let i = 0; i < smilies.length; i++) {
            const s = smilies[i];
            const sma = el('a', 'btn btn-link btn-xs');
            sma.href = '#';
            sma.setAttribute('title', s.code);
            const img = document.createElement('img');
            img.src = window.urls.images.smiley_folder + '/' + s.img + '.png';
            sma.append(img);
            ddm.append(sma);

            sma.addEventListener('click', (event) => {
                insertIntoInput(textarea, { template: ' ' + s.code + ' CUR1', cursor: '', cursor2: '' });
                event.preventDefault();
            });
        }

        const smg = el('div', 'btn-group');
        smg.append(smiley);
        smg.append(ddm);
        toolbar.append(smg);

        new Dropdown(smiley);
    }
}
