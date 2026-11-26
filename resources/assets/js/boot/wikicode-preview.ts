export function updateMarker(wikicodeInput: Element) {
    if (!wikicodeInput.classList.contains('full-screen-wikicode-editor')) return;

    const ta = wikicodeInput.querySelector<HTMLTextAreaElement>('textarea');
    const panel = wikicodeInput.querySelector<HTMLDivElement>('div.card-body.bbcode');
    if (!ta || !panel) return;

    const active = document.activeElement as HTMLTextAreaElement;
    if (!active || active !== ta) return;

    const allLines = active.value.slice(0, active.selectionStart).split('\n');
    const cursorLine = allLines.length;

    // get all the markers on the line that is closest to the cursor without going past it
    let closestLine = -1;
    let markers: HTMLElement[] = [];
    for (const el of panel.querySelectorAll<HTMLElement>('[data-line]')) {
        const line = parseInt(el.dataset.line!, 10);
        if (line > cursorLine) continue;
        if (line < closestLine) continue;
        if (line > closestLine) [closestLine, markers] = [line, []];
        markers.push(el);
    }

    if (!markers.length) return;

    panel.querySelectorAll('.current-cursor').forEach((el) => el.classList.remove('current-cursor'));

    // get the marker closest to the cursor column without going past it
    const col = allLines[allLines.length - 1].length;
    let marker = markers[markers.length - 1];
    if (closestLine == cursorLine) {
        // if we found markers on the same line, then find the one closest to it
        const sorted = markers
            .map((el) => ({ el, col: parseInt(el.dataset.column!, 10) }))
            .filter((x) => x.col <= col)
            .toSorted((a, b) => a.col - b.col);
        marker = sorted.length > 0 ? sorted[sorted.length - 1].el : markers[0];
    }
    marker.classList.add('current-cursor');
    marker.scrollIntoView({ block: 'center', behavior: 'smooth' });
}
