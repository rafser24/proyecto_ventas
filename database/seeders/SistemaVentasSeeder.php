<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Catalogos\{Categoria, Proveedor, MetodoPago, Cliente};

class SistemaVentasSeeder extends Seeder
{
    public function run(): void
    {
        // Métodos de pago
        foreach ([
            ['nombre_metodo'=>'Efectivo',           'descripcion'=>'Pago en efectivo en caja'],
            ['nombre_metodo'=>'Tarjeta de crédito', 'descripcion'=>'Visa / Mastercard — datafono'],
            ['nombre_metodo'=>'Tarjeta de débito',  'descripcion'=>'Débito bancario — datafono'],
            ['nombre_metodo'=>'Transferencia',      'descripcion'=>'Transferencia bancaria'],
            ['nombre_metodo'=>'Vale / Cheque',      'descripcion'=>'Cheque o vale empresarial'],
        ] as $m) MetodoPago::firstOrCreate(['nombre_metodo'=>$m['nombre_metodo']], $m);

        // Categorías de tecnología
        foreach ([
            'Laptops','Computadoras de escritorio','Procesadores','Tarjetas madre',
            'Memorias RAM','Almacenamiento','Tarjetas de video','Fuentes de poder',
            'Gabinetes','Refrigeración','Monitores','Teclados','Mouse',
            'Audífonos y bocinas','Webcams','Redes y conectividad',
            'Impresoras','Accesorios y periféricos','Repuestos para laptop','Cables y adaptadores',
        ] as $cat) Categoria::firstOrCreate(['nombre_categoria'=>$cat]);

        // Proveedores
        foreach ([
            ['nombre'=>'Distribuidora TechSV', 'telefono'=>'2222-1111', 'correo'=>'ventas@techsv.com'],
            ['nombre'=>'ImportaTech S.A.',      'telefono'=>'2233-4455', 'correo'=>'compras@importatech.com'],
            ['nombre'=>'MegaComp Mayorista',    'telefono'=>'2244-5566', 'correo'=>'pedidos@megacomp.com'],
        ] as $p) Proveedor::firstOrCreate(['correo'=>$p['correo']], $p);

        // Cliente genérico para ventas al contado
        Cliente::firstOrCreate(
            ['correo'=>'consumidor@final.com'],
            ['nombre'=>'Consumidor Final', 'telefono'=>null]
        );
    }
}
