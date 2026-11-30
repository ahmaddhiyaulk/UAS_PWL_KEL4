<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public const LOW_STOCK = 5;

    protected $fillable = [
        'code', 'title', 'author', 'publisher', 'year', 'category_id',
        'buy_price', 'sell_price', 'stock', 'cover', 'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($w) use ($term) {
                $w->where('title', 'like', "%{$term}%")
                  ->orWhere('code', 'like', "%{$term}%")
                  ->orWhere('author', 'like', "%{$term}%");
            });
        });
    }

    /**
     * URL sampul. Disajikan lewat route aplikasi (bukan symlink public/storage) agar
     * selalu tampil tanpa perlu `php artisan storage:link`, dan memakai host yang sedang dibuka.
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover) {
            return route('book.cover', ['filename' => basename($this->cover)], false);
        }

        // Placeholder lokal (SVG) agar tidak bergantung pada internet.
        $lines = array_slice(explode("\n", wordwrap(mb_substr($this->title ?? 'Buku', 0, 48), 14, "\n", true)), 0, 4);
        $text = '';
        foreach ($lines as $i => $line) {
            $text .= '<tspan x="150" dy="'.($i === 0 ? 0 : 30).'">'.e($line).'</tspan>';
        }
        $y = 210 - (count($lines) - 1) * 15;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="300" height="400" viewBox="0 0 300 400">'
            .'<rect width="300" height="400" fill="#1f3a2c"/><rect x="14" y="14" width="272" height="372" fill="none" stroke="#b8935a" stroke-width="2"/>'
            .'<text x="150" y="'.$y.'" text-anchor="middle" font-family="Georgia,serif" font-size="24" fill="#f1e8d8">'.$text.'</text></svg>';

        return 'data:image/svg+xml;charset=utf-8,'.rawurlencode($svg);
    }
}
