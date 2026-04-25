<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::all()->map(function ($p) {
            return [
                $p->id,
                $p->nama_produk,
                $p->deskripsi,
                'Rp ' . number_format($p->harga, 0, ',', '.'),
                $p->stok,
                $p->created_at->format('d/m/Y'),
                $p->updated_at->format('d/m/Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Deskripsi',
            'Harga',
            'Stok',
            'Dibuat',
            'Diperbarui',
        ];
    }
}