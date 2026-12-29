import { hasImageType, recompressImageIfNeeded } from './image-preprocessing';
import { insertIntoInput } from './wikicode-utils';

// Note: When changing `maxImageUploadSize` you need to also change the `max:` value in
// `ApiController.php` post_image_upload()'s validation rules to the same value divided by 1024
const maxImageUploadSize = 2048 * 1024;
// Note: When changing `maxImageUploadWidth` or `maxImageUploadHeight` you need to also change
// `max_width` and `max_height` in `ApiController.php` post_image_upload()'s validation rules to
// the same values
const maxImageUploadWidth = 2000;
const maxImageUploadHeight = 2000;

function findImageFileInClipboard(clipboardData: DataTransfer | null): File | undefined {
    const items = clipboardData && clipboardData.items ? Array.from(clipboardData.items) : [];
    const item = items.find((item) => item.kind === 'file' && hasImageType(item));
    return item?.getAsFile() ?? undefined;
}

export async function pasteImage(event: ClipboardEvent): Promise<void> {
    const active = document.activeElement as HTMLTextAreaElement;
    if (!active || !active.closest('.wikicode-input')) return;

    let imageFile: File | undefined = findImageFileInClipboard(event.clipboardData);
    if (!imageFile) return;
    event.preventDefault();

    const id = Date.now();
    const tempText = 'uploading image ' + id + '...';
    insertIntoInput(active, { template: '[img:' + tempText + ']', cursor: '', cursor2: '', force_newline: true });

    let replace;

    try {
        const compressed = await recompressImageIfNeeded(imageFile, {
            maxFileSize: maxImageUploadSize,
            maxHeight: maxImageUploadHeight,
            maxWidth: maxImageUploadWidth,
        });
        imageFile = compressed ?? imageFile;
    } catch (error: any) {
        replace = `Error: ${error.message}`;
    }
    if (imageFile) {
        const form = new FormData();
        form.append('_token', window.csrfToken);
        form.append('image', imageFile);
        const response = await fetch(window.urls.api.image_upload, { method: 'post', body: form });
        const json = await response.json();

        if (!response.ok) {
            replace = 'Error: ' + json.image[0];
        } else {
            replace = json.url;
        }
    }

    let text = active.value;
    if (text.indexOf(tempText) >= 0) {
        text = text.replace(tempText, replace);
    } else {
        text += '\n[img:' + replace + ']';
    }
    active.value = text;
}
