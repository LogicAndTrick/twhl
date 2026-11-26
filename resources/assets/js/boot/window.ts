import { nanoTemplate, nanoTemplateHtml, nanoTemplateReplace } from '../lib/nano-templating';
import { filteredEventListener } from '../lib/utils';
import { promptWhenClosing } from './prompt-when-closing';

Object.assign(window, {
    filteredEventListener,
    nanoTemplate,
    nanoTemplateHtml,
    nanoTemplateReplace,
    promptWhenClosing,
});
