<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Encode the Smarsto logo as a base64 data URI for PDF rendering.
     */
    protected function logoDataUri(): ?string
    {
        $logoPath = public_path('assets/img/logo/smarsto-logo.png');

        if (! is_file($logoPath)) {
            return null;
        }

        $contents = file_get_contents($logoPath);

        if ($contents === false) {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode($contents);
    }
}
