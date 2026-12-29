import { hasImageType, recompressImageIfNeeded } from './image-preprocessing';

document.addEventListener('DOMContentLoaded', () => {
    for (const element of document.querySelectorAll('[data-patterndescription]')) {
        element.addEventListener('invalid', ({ target }) => {
            if (!(target instanceof HTMLInputElement)) return;
            const patternDescription = target.dataset?.patterndescription;
            const { customError, patternMismatch } = target.validity ?? {};
            if (!customError && patternMismatch && patternDescription) {
                target.setCustomValidity(patternDescription);
                target.reportValidity();
            }
        });

        element.addEventListener('input', ({ target }) => {
            if (!(target instanceof HTMLInputElement)) return;
            const patternDescription = target.dataset?.patterndescription;
            const { customError, patternMismatch } = target.validity ?? {};

            if (customError && !patternMismatch && patternDescription) {
                target.setCustomValidity('');
                target.reportValidity();
            }
        });
    }

    // File size validation and image recompression for images that are too large in file size
    // or dimensions or are in an image file format that is not accepted server-side
    for (const element of document.querySelectorAll('[data-maxsize]')) {
        const latestChangeIdContainer = { value: Symbol() };
        element.addEventListener('change', async ({ target }) => {
            if (!(target instanceof HTMLInputElement)) return;

            const maxFileSizeMb = parseInt(target.dataset?.maxsize ?? '0', 10);
            if (!maxFileSizeMb) return;

            const maxFileSizeBytes = maxFileSizeMb * 1024 * 1024;

            const changeId = (latestChangeIdContainer.value = Symbol());

            const [maxWidth, maxHeight]: [number, number] = JSON.parse(target.dataset.recompressImageMaxDimensions ?? '[0,0]');
            if (maxWidth && maxHeight && target.files) {
                // This prevents form submission. Unless the user's device is a potato, the compression should
                // finish quickly, so most users will never see this message
                target.setCustomValidity('Image compression is in progress. Please try again in a second');

                const newTransfer = await recompressImages(target.files, maxFileSizeBytes, maxWidth, maxHeight);
                const userPickedOtherFilesDuringProcessing = latestChangeIdContainer.value !== changeId;
                if (userPickedOtherFilesDuringProcessing) {
                    return;
                }
                target.files = newTransfer.files;
            }

            const filesTooLarge = [...(target.files ?? [])].some(({ size }) => size > maxFileSizeBytes);
            target.setCustomValidity(filesTooLarge ? `File size must not exceed ${maxFileSizeMb} MiB` : '');
            target.reportValidity();
        });
    }
});

/**
 * Compresses images when needed. Files that fail or do not need recompression are still added (unchanged) to the `DataTransfer`
 */
async function recompressImages(files: FileList, maxFileSize: number, maxWidth: number, maxHeight: number): Promise<DataTransfer> {
    const dataTransfer = new DataTransfer();
    for (const file of files) {
        let result = file;
        if (hasImageType(file)) {
            try {
                result = (await recompressImageIfNeeded(file, { maxFileSize, maxHeight, maxWidth })) ?? result;
            } catch (error) {
                console.warn('Image recompression failed: %o', error);
            }
        }
        dataTransfer.items.add(result);
    }
    return dataTransfer;
}
