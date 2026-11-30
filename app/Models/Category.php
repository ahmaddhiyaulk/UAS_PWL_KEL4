<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'code_prefix', 'description'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Membuat awalan kode buku (3 huruf) dari nama kategori, misal "Agama" => "AGM".
     * Dijamin unik terhadap kategori lain.
     */
    public static function makePrefix(string $name, ?int $ignoreId = null): string
    {
        $letters = strtoupper(preg_replace('/[^A-Za-z]/', '', Str::ascii($name)));
        if ($letters === '') {
            $letters = 'KTG';
        }

        // Huruf pertama + konsonan berikutnya; jika kurang dari 3, dilengkapi huruf yang tersisa.
        $first = $letters[0];
        $rest = substr($letters, 1);
        $consonants = preg_replace('/[AEIOU]/', '', $rest);
        $base = substr($first.$consonants.preg_replace('/[^AEIOU]/', '', $rest).'XX', 0, 3);

        $candidates = [$base, substr($letters.'XX', 0, 3)];
        foreach (str_split($letters.'ABCDEFGHIJKLMNOPQRSTUVWXYZ') as $ch) {
            $candidates[] = substr($base, 0, 2).$ch;
        }
        for ($d = 1; $d <= 9; $d++) {
            $candidates[] = substr($base, 0, 2).$d;
        }

        foreach ($candidates as $c) {
            $taken = static::where('code_prefix', $c)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists();
            if (! $taken) {
                return $c;
            }
        }

        return $base.random_int(10, 99);
    }

    /**
     * Kode buku berikutnya untuk kategori ini, mis. "AGM-003".
     * Nomor yang kosong (karena buku dihapus) dipakai lagi lebih dulu.
     */
    public function nextBookCode(): string
    {
        $prefix = $this->code_prefix;
        $used = Book::where('code', 'like', $prefix.'-%')->pluck('code')
            ->map(fn ($c) => preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $c, $m) ? (int) $m[1] : null)
            ->filter()->flip();

        $n = 1;
        while ($used->has($n)) {
            $n++;
        }

        return $prefix.'-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT);
    }
}
