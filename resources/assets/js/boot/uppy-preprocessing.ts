import { BasePlugin, type Body, type Meta, type PluginOpts, type Processor, type Uppy, type UppyFile } from '@uppy/core';

import { recompressImageIfNeeded } from './image-preprocessing';

interface UppyImagePreprocessorPluginOptions extends PluginOpts {
    maxFileSize: number;
    maxHeight: number;
    maxWidth: number;
}

export default class UppyImagePreprocessorPlugin<M extends Meta = Meta, B extends Body = Record<string, never>> extends BasePlugin<
    UppyImagePreprocessorPluginOptions,
    M,
    B
> {
    constructor(uppy: Uppy<M, B>, options?: UppyImagePreprocessorPluginOptions) {
        super(uppy, options);
        this.id = options?.id ?? 'Image Preprocessor';
        this.type = 'preprocessor';
    }

    /**
     * @returns The recompressed image, or `undefined` if compression failed or was not necessary (the image is already small enough)
     */
    private async tryToRecompressIfNeeded(data: Blob | File): Promise<File | void> {
        try {
            return await recompressImageIfNeeded(data, {
                maxFileSize: this.opts.maxFileSize,
                maxHeight: this.opts.maxHeight,
                maxWidth: this.opts.maxWidth,
            });
        } catch (error) {
            this.uppy.log(`[${this.id}] Failed to compress image:`, 'warning');
            this.uppy.log(error, 'warning');
        }
        return undefined;
    }

    private enforceMaxFileSize(file: UppyFile<M, B>) {
        if (file.size && file.size > this.opts.maxFileSize) {
            // Marks the file as failed
            this.uppy.emit(
                'upload-error',
                file,
                new Error(`The file is too big. The maximum file size is ${Math.round(this.opts.maxFileSize / 1024 / 1024)}MiB.`),
            );
        }
    }

    private preprocess: Processor = async (fileIds: string[]): Promise<void> => {
        for (const fileId of fileIds) {
            let file = this.uppy.getFile(fileId);

            const isImage = file.type?.startsWith('image/');
            if (!file.isRemote && isImage && file.data) {
                this.uppy.emit('preprocess-progress', file, {
                    mode: 'indeterminate',
                    message: 'Compressing image',
                });

                let compressed = await this.tryToRecompressIfNeeded(file.data);
                if (compressed) {
                    this.uppy.setFileState(file.id, {
                        data: compressed,
                        extension: compressed.name.split('.').pop(),
                        meta: {
                            ...file.meta,
                            name: compressed.name,
                            type: compressed.type,
                        },
                        name: compressed.name,
                        size: compressed.size,
                        type: compressed.type,
                    });
                    // Get a new object with the updated state
                    file = this.uppy.getFile(fileId);
                }
            }
            this.enforceMaxFileSize(file);
            this.uppy.emit('preprocess-complete', file);
        }
    };

    public override install(): void {
        this.uppy.addPreProcessor(this.preprocess);
    }

    public override uninstall(): void {
        this.uppy.removePreProcessor(this.preprocess);
    }
}
