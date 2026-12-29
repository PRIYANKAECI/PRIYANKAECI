<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class EditorImageUploadService
{
    protected string $folder;

    public function __construct(string $folder = 'uploads/common-slider')
    {
        $this->folder = $folder;
    }

    /**
     * Upload image to public folder
     */
    public function upload(UploadedFile $file): string
    {
        $allowed = ['jpg','jpeg','png','pdf'];

        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, $allowed)) {
            throw new \Exception('Invalid file type');
        }

        $name = 'editor_' . time() . '_' . Str::random(6) . '.' . $ext;

        $destination = public_path($this->folder);

        if (!file_exists($destination)) {
            mkdir($destination, 0775, true);
        }

        $file->move($destination, $name);

        //return config('app.url') . '/uploads/editor/' . $name;
        return url($this->folder . '/' . $name);
    }

    /**
     * Validate file
     */
    protected function validate(UploadedFile $file): void
    {
        if (!$file->isValid()) {
            throw new \Exception('Invalid upload');
        }

        if ( !str_contains( $file->getMimeType(), 'image' ) && !str_contains( $file->getMimeType(), 'pdf' ) ) {
            throw new \Exception('Only images & pdf allowed');
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            throw new \Exception('Max 5MB allowed');
        }
    }

    protected function generateName(UploadedFile $file): string
    {
        return 'editor_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
    }
}
