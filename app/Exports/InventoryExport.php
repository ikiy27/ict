<?php 
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\Serial;
use App\Models\SubCategory;
use App\Models\Location;

class InventoryExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Inventory::all();
    }

    public function headings(): array
    {
        return [
            '#',
            'Nama',
            'Serial No.',
            'Tag No.',
            'Url',
        ];
    }

}