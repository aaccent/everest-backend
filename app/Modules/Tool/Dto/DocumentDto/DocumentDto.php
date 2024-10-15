<?php

namespace App\Modules\Tool\Dto\DocumentDto;

class DocumentDto
{
    /**
     * @param string $id
     * @param string $title
     * @param string $size
     * @param string $format
     * @param string $filePath
     */
    public function __construct(
        public string $id,
        public string $title,
        public string $size,
        public string $format,
        public string $filePath,
    ) {}
}
