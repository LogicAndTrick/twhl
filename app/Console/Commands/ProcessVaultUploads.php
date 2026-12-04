<?php

namespace App\Console\Commands;

use App\Models\Vault\VaultItem;
use Illuminate\Console\Command;

class ProcessVaultUploads extends Command
{
    protected $name = 'process:vault_uploads';
    protected $description = 'Process uploads in the unprocessed vault uploads folder.';

    public function handle(): void
    {
        $path = storage_path('app/uploads/vault/process_uploads');
        if (!is_dir($path)) return;

        $files = glob($path . '/*');
        if (!$files) return;
        
        $count = 1;
        $total = count($files);
        foreach ($files as $file) {
            $info = pathinfo($file);
            $title = $info['basename'];         // 1234.zip
            $filename = $info['filename'];      // 1234
            $ext = $info['extension'] ?? 'zip'; // zip
            if (preg_match('/^(\d*)\.(zip|rar|7z)$/s', $title)) {
                $item = VaultItem::find($filename);
                if ($item == null) continue;

                $file_path = $item->getServerFilePath();
                if (!file_exists($file_path)) {
                    copy($file, $file_path);
                    $item->file_size = (int) filesize($file_path);
                    $item->save();
                    $this->comment("Done ({$count}/{$total}): {$title}");
                }
            }

            $count++;
        }
    }
}
