import { nanoTemplate, nanoTemplateHtml, nanoTemplateReplace } from '../lib/nano-templating';
import { parser } from '../lib/parser';
import { filteredEventListener } from '../lib/utils';
import { promptWhenClosing } from './prompt-when-closing';
import { insertIntoInput } from './wikicode-utils';

Object.assign(window, {
    filteredEventListener,
    nanoTemplate,
    nanoTemplateHtml,
    nanoTemplateReplace,
    promptWhenClosing,
    parser,
    insertIntoInput,
});
