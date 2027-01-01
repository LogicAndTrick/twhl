export type InsertIntoInputOptions = {
    /** The string template to insert - may contain the placeholders CUR1 and CUR2 */
    template: string;
    /** Like `template`, but used when multiple lines are selected */
    multiline_template?: string;
    /** The string to replace CUR1 with */
    cursor: string;
    /** The string to replace CUR2 with */
    cursor2: string;
    /** Whether to ignore the text between the selection when replacing CUR1 */
    ignore_between?: boolean;
    /** Whether to force a newline before inserting the template */
    force_newline?: boolean;
};

/**
 * Inserts text into a textarea at the current cursor position, replacing placeholders with supplied values.
 *
 * @param textarea The textarea element
 * @param options The options for inserting text into the textarea
 */
export function insertIntoInput(
    textarea: HTMLTextAreaElement,
    { template, cursor, cursor2, ignore_between, force_newline, multiline_template }: InsertIntoInputOptions,
) {
    let val = textarea.value || '',
        st = textarea.selectionStart || 0,
        end = textarea.selectionEnd || 0;

    // Selecting a whole line often includes a line break at the end. Exclude that
    const extra_line_break_at_end = /[^\n]\n$/.test(val.slice(st, end));
    if (extra_line_break_at_end) {
        --end;
    }

    const multiline_selection = val.slice(st, end).includes('\n');
    if (multiline_template && multiline_selection) {
        force_newline = true;
        template = multiline_template;
        if (end < val.length && val[end] !== '\n') {
            template += '\n';
        }
    }

    let prev = val.substring(0, st),
        is_newline = prev.length === 0 || prev[prev.length - 1] === '\n',
        before = force_newline === true && !is_newline ? prev + '\n' : prev,
        between = ignore_between === true ? null : val.substring(st, end),
        curVal = between || cursor,
        after = val.substring(end),
        c1i = template.indexOf('CUR1'),
        c2i = template.indexOf('CUR2'),
        cur = template.replace(/CUR[12]/g, (placeholder) => (placeholder === 'CUR1' ? curVal : cursor2));
    textarea.focus();
    textarea.setSelectionRange(st, end);

    // the only way for this to support undo is to use execCommand, even though its deprecated
    const inserted = before.substring(st) + cur;
    let success = false;
    if (document.queryCommandSupported?.('insertText') && document.execCommand) {
        try {
            success = document.execCommand('insertText', false, inserted);
        } catch {
            success = false;
        }
    }
    // fallback if execCommand failed
    if (!success || textarea.value !== before + cur + after) {
        textarea.value = before + cur + after;
    }

    if (c2i < 0) c2i = Number.MAX_VALUE;

    let cstart = before.length + c1i + (c2i < c1i ? cursor2.length - 4 : 0),
        cend = cstart + curVal.length;

    if (between && c2i <= val.length) {
        cstart = before.length + c2i + (c2i > c1i ? between.length - 4 : 0);
        cend = cstart + cursor2.length;
    }

    textarea.setSelectionRange(cstart, cend);
    textarea.dispatchEvent(new Event('change', { bubbles: true }));
}
