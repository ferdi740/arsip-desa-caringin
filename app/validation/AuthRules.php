<?php

namespace App\Validation;

class AuthRules
{
    /**
     * Verifikasi bahwa password memenuhi aturan 'kuat'
     *
     * @param string $str
     * @param string|null $error
     * @return boolean
     */
    public function strong_password(string $str, ?string &$error = null): bool
    {
        // Minimal 8 karakter, harus ada huruf besar, kecil, angka, dan simbol
        // Kamu bisa sesuaikan pattern ini jika mau
        $pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/';

        if (! preg_match($pattern, $str)) {
            $error = 'Password minimal 8 karakter, harus mengandung huruf besar, huruf kecil, angka, dan simbol.';
            return false;
        }

        return true;
    }
}