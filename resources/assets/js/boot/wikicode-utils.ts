/**
 * Inserts text into a textarea at the current cursor position, replacing placeholders with supplied values.
 *
 * @param textarea The textarea element
 * @param template The string template to insert - may contain the placeholders CUR1 and CUR2
 * @param cursor The string to replace CUR1 with
 * @param cursor2 The string to replace CUR2 with
 * @param force_newline Whether to force a newline before inserting the template
 */
export function insertIntoInput(textarea: HTMLTextAreaElement, template: string, cursor: string, cursor2: string, force_newline?: boolean) {
    let val = textarea.value || '',
        st = textarea.selectionStart || 0,
        end = textarea.selectionEnd || 0,
        prev = val.substring(0, st),
        is_newline = prev.length === 0 || prev[prev.length] === '\n',
        before = force_newline === true && !is_newline ? prev + '\n' : prev,
        between = val.substring(st, end),
        curVal = between || cursor,
        after = val.substring(end),
        c1i = template.indexOf('CUR1'),
        c2i = template.indexOf('CUR2'),
        cur = template.replace('CUR1', curVal).replace('CUR2', cursor2);
    textarea.value = before + cur + after;
    textarea.focus();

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
