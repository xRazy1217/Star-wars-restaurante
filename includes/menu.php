<?php
$menu = [
    'entradas' => [
        ['name' => 'Nebulosa de Camarones',   'desc' => 'Camarones salteados en salsa de cítricos con espuma de aguacate y polvo de algas.',     'price' => '$8.900',  'badge' => 'Chef'],
        ['name' => 'Meteorito Crujiente',      'desc' => 'Croquetas de queso ahumado con costra de semillas y dip de miel especiada.',             'price' => '$6.500',  'badge' => ''],
        ['name' => 'Constelación de Salmón',   'desc' => 'Tartar de salmón fresco con pepino, sésamo tostado y salsa de soya cítrica.',            'price' => '$9.200',  'badge' => 'Nuevo'],
        ['name' => 'Órbita Vegetal',           'desc' => 'Tabla de vegetales asados con hummus de remolacha y aceite de hierbas galácticas.',      'price' => '$7.100',  'badge' => 'Vegano'],
    ],
    'principales' => [
        ['name' => 'Lomo del Universo',        'desc' => 'Lomo vetado a la parrilla con reducción de vino tinto, puré de papas trufado y espárragos.',  'price' => '$18.500', 'badge' => 'Estrella'],
        ['name' => 'Pulpo Interestelar',       'desc' => 'Pulpo a la brasa con papas baby, pimentón ahumado y alioli de limón.',                        'price' => '$16.900', 'badge' => 'Chef'],
        ['name' => 'Pollo Nebulosa',           'desc' => 'Pechuga de pollo rellena de queso de cabra y espinacas, con salsa de champiñones.',           'price' => '$13.200', 'badge' => ''],
        ['name' => 'Risotto Cósmico',          'desc' => 'Risotto cremoso de hongos silvestres con parmesano añejo y aceite de trufa negra.',           'price' => '$14.800', 'badge' => 'Vegano'],
    ],
    'postres' => [
        ['name' => 'Eclipse de Chocolate',    'desc' => 'Fondant de chocolate 70% con helado de vainilla bourbon y caramelo salado.',               'price' => '$6.200',  'badge' => 'Favorito'],
        ['name' => 'Luna de Limón',           'desc' => 'Tarta de limón con merengue tostado y coulis de frutos rojos.',                            'price' => '$5.800',  'badge' => ''],
        ['name' => 'Galaxia de Frutos',       'desc' => 'Panna cotta de vainilla con compota de frutos del bosque y granola crujiente.',            'price' => '$5.500',  'badge' => 'Nuevo'],
        ['name' => 'Supernova Helada',        'desc' => 'Trío de helados artesanales con sorbete de maracuyá y galleta de mantequilla.',            'price' => '$5.900',  'badge' => ''],
    ],
    'bebidas' => [
        ['name' => 'Nebulosa Azul',           'desc' => 'Cóctel de gin, curaçao azul, limón y agua tónica con hielo seco.',                        'price' => '$7.500',  'badge' => 'Firma'],
        ['name' => 'Sangre de Dragón',        'desc' => 'Mezcal, jugo de sandía, chile tajín y sal de gusano en el borde.',                        'price' => '$8.200',  'badge' => 'Picante'],
        ['name' => 'Agua de Estrella',        'desc' => 'Agua mineral con infusión de pepino, menta y limón. Sin alcohol.',                        'price' => '$3.500',  'badge' => 'Sin Alcohol'],
        ['name' => 'Café del Cosmos',         'desc' => 'Espresso doble con leche de avena, canela y sirope de caramelo ahumado.',                 'price' => '$4.200',  'badge' => ''],
    ],
];

foreach ($menu as $category => $items):
    $isActive = $category === 'entradas' ? 'show active' : '';
?>
<div class="tab-pane fade <?= $isActive ?>" id="<?= $category ?>">
    <div class="row g-4">
        <?php foreach ($items as $i => $item): ?>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
            <div class="menu-card">
                <?php if ($item['badge']): ?>
                <span class="menu-badge"><?= $item['badge'] ?></span>
                <?php endif; ?>
                <div class="menu-card-body">
                    <div class="menu-card-header">
                        <h5 class="menu-name"><?= $item['name'] ?></h5>
                        <span class="menu-price"><?= $item['price'] ?></span>
                    </div>
                    <p class="menu-desc"><?= $item['desc'] ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>
