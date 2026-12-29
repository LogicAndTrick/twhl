// Keep this in sync with `Image::ACCEPTED_IMAGE_TYPES`
const imageTypesAcceptedServerSide = new Set(['image/avif', 'image/gif', 'image/jpeg', 'image/png', 'image/webp']);

export function hasImageType(file: { type?: string } | undefined): file is { type: `image/${string}` } {
    return file?.type?.startsWith('image/') ?? false;
}

function isOpaque(canvas: OffscreenCanvas): boolean {
    const rgbaData = canvas.getContext('2d')!.getImageData(0, 0, canvas.width, canvas.height).data;
    for (let dataIndex = 3; dataIndex < rgbaData.length; dataIndex += 4) {
        if (rgbaData[dataIndex] < 255) {
            return false;
        }
    }
    return true;
}

async function compressImageFromCanvas(canvas: OffscreenCanvas, quality: number, name: string): Promise<File> {
    const compressedBlob = await canvas.convertToBlob({
        quality,
        type: quality === 1 ? 'image/png' : 'image/jpeg',
    });

    // Note: compressedBlob.type is not necessarily the same as the type we requested,
    // as PNG is (at the time of writing) the only format required by the HTML specification
    const extension = compressedBlob.type === 'image/jpeg' ? 'jpg' : 'png';
    return new File([compressedBlob], `${name}.${extension}`, { type: compressedBlob.type });
}

function renderBitmapScaled(original: ImageBitmap, scale: number): OffscreenCanvas {
    const resized = new OffscreenCanvas(Math.round(original.width * scale) || 1, Math.round(original.height * scale) || 1);
    const context = resized.getContext('2d')!;
    context.imageSmoothingQuality = 'high';
    context.drawImage(original, 0, 0, resized.width, resized.height);
    return resized;
}

export interface RecompressOptions {
    maxFileSize: number;
    maxHeight: number;
    maxWidth: number;
}

/**
 * @returns The file name without extension
 */
export function imageFileBaseName(imageFile: Blob): string {
    return (imageFile instanceof File && imageFile.name.replace(/\.[^.]+$/, '')) || 'image';
}

/**
 * @returns A new image File that should be small enough. Or `undefined` if no compression was necessary
 * @throws If recompression within the specified parameters was not possible
 */
export async function recompressImageIfNeeded(imageFile: Blob, { maxFileSize, maxHeight, maxWidth }: RecompressOptions): Promise<File | undefined> {
    const fileTooLarge = imageFile.size > maxFileSize;
    const unsupportedImageFormat = !imageTypesAcceptedServerSide.has(imageFile.type);
    const bitmap = await createImageBitmap(imageFile, { premultiplyAlpha: 'none' }).catch((error) => {
        console.error('Image loading failed. Original error: %o', error);
        throw new Error('Image loading failed. Your image file may be corrupted or in an unsupported file format');
    });
    // Images with overly large dimensions need to be scaled down
    let scale = Math.min(1, maxWidth / bitmap.width, maxHeight / bitmap.height);
    if (scale === 1 && !fileTooLarge && !unsupportedImageFormat) {
        // No need to recompress. The dimensions, file size, and file format are supported by the API endpoint
        return undefined;
    }
    const baseName = imageFileBaseName(imageFile);
    let scaledCanvas = renderBitmapScaled(bitmap, scale);
    if (isOpaque(scaledCanvas)) {
        // An opaque image is - if necessary - compressed with JPEG,
        // at lower and lower quality until it's small enough
        for (let quality = 1; quality >= 0.05; quality -= 0.05) {
            let newFile = await compressImageFromCanvas(scaledCanvas, quality, baseName);
            if (newFile.size <= maxFileSize) {
                return newFile;
            }
        }
    } else {
        // A transparent image is compressed with PNG, if necessary with reduced dimensions until it's small enough
        while (scale >= 1 / maxWidth) {
            let newFile = await compressImageFromCanvas(scaledCanvas, 1, baseName);
            if (newFile.size <= maxFileSize) {
                return newFile;
            }
            scale *= 0.8;
            scaledCanvas = renderBitmapScaled(bitmap, scale);
        }
    }

    throw new Error('The image file is too large and could not be compressed enough to allow an upload');
}
