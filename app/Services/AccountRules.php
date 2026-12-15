<?php
namespace App\Services;
final class AccountRules
{
    public static function username(mixed $value): string
    {
        if(!is_string($value)||!preg_match('/^[a-z0-9_]{3,40}$/D',$value))throw new AccountException('Username harus 3–40 karakter, huruf kecil, angka atau garis bawah.');
        return $value;
    }
    public static function nickname(mixed $value): string
    {
        if(!is_string($value)||trim($value)===''||!mb_check_encoding($value,'UTF-8')||mb_strlen(trim($value))>40||preg_match('/[\x00-\x1F\x7F]/',$value))throw new AccountException('Nickname harus 1–40 karakter tanpa karakter kontrol.');
        return trim($value);
    }
    public static function password(mixed $value): string
    {
        if(!is_string($value)||!mb_check_encoding($value,'UTF-8')||mb_strlen($value)<12||strlen($value)>72||str_contains($value,"\0"))throw new AccountException('Password minimal 12 karakter, maksimal 72 byte. Gunakan passphrase yang mudah kamu ingat.');
        return $value;
    }
    public static function temporary(): string {return bin2hex(random_bytes(12));}
    public static function confirmation(mixed $value): void {if($value!=='1')throw new AccountException('Konfirmasi verifikasi pendamping diperlukan.');}
}
