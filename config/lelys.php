<?php

return [

    'name' => 'LELYS',

    'tagline' => 'Restaurante, Chorizos y Pinchos',

    'history' => 'LELYS nació con la idea de compartir en un ambiente acogedor. Hoy recibimos a nuestros clientes en dos localidades, Santa Lucía y Ojojona.',

    'locations' => [

        'santa-lucia' => [
            'name' => 'Santa Lucía',
            'whatsapp' => env('LELYS_WHATSAPP_SANTA_LUCIA'),
            'phone' => '2779-0666',
            'email' => 'chorizosypinchoslelys@gmail.com',
            'instagram' => 'chorizosypinchoslelys.hn',
            'facebook' => 'Chorizosypinchoslelys.hn',
            'maps_query' => 'Santa Lucía, Francisco Morazán, Honduras',
            'maps_url' => "https://www.google.com/maps/place/Lely's+Carne+Asada/@14.1166388,-87.1124533,17z/data=!3m1!4b1!4m6!3m5!1s0x8f6fa4eff5b0d90d:0x664d8eca89d09cf3!8m2!3d14.1166388!4d-87.1124533!16s%2Fg%2F11bzyxng15",
            'maps_embed_url' => 'https://maps.google.com/maps?q=14.1166388,-87.1124533&z=17&output=embed',
            'address_note' => 'Santa Lucía F.M., Barrio El Centro, frente al parque municipal',
            'photos_are_reference' => false,
            'hero_dir' => 'santa-lucia',
            'gallery_dir' => 'santa-lucia',
            'story_images' => [
                ['gazebo-con-clientes', 'Clientes en el jardín de LELYS Santa Lucía'],
                ['chorizo-parrilla', 'Chorizo a la parrilla'],
            ],
            'flavors' => [
                ['plato-corona', 'Carne, chorizo y ensalada'],
                ['chorizo-parrilla', 'Chorizo a la parrilla'],
                ['michelada-logo', 'Bebidas frías en el local'],
            ],
            'photos' => [
                ['file' => 'jardin-gazebo', 'alt' => 'Jardín con gazebo y árbol grande', 'cat' => 'espacios'],
                ['file' => 'estacionamiento-arbol', 'alt' => 'Entrada y estacionamiento junto al jardín', 'cat' => 'espacios'],
                ['file' => 'atardecer-exterior', 'alt' => 'Exterior del restaurante al atardecer', 'cat' => 'espacios'],
                ['file' => 'terraza-vista', 'alt' => 'Terraza con vista al jardín', 'cat' => 'espacios'],
                ['file' => 'gazebo-con-clientes', 'alt' => 'Gazebo con clientes en un día soleado', 'cat' => 'espacios'],
                ['file' => 'jardin-neblina', 'alt' => 'Jardín del restaurante entre la neblina', 'cat' => 'espacios'],
                ['file' => 'venite-a-santa', 'alt' => 'Vení a Santa: la iglesia y una mesa con platillos', 'cat' => 'espacios'],
                ['file' => 'atardecer-logo', 'alt' => 'Restaurante al atardecer con el logo de Lely\'s', 'cat' => 'espacios'],
                ['file' => 'arcoiris-fachada', 'alt' => 'Fachada del restaurante con un arcoíris', 'cat' => 'espacios'],
                ['file' => 'fachada-palmas', 'alt' => 'Fachada con palmeras y estacionamiento', 'cat' => 'espacios'],
                ['file' => 'plato-corona', 'alt' => 'Plato con carne, chorizo y ensalada junto a una cerveza', 'cat' => 'platillos'],
                ['file' => 'chorizo-parrilla', 'alt' => 'Chorizo a la parrilla', 'cat' => 'platillos'],
                ['file' => 'michelada-logo', 'alt' => 'Bebida fría en jarro de barro con limón', 'cat' => 'platillos'],
            ],
            'story' => 'Santa Lucía es nuestra sede en el centro del pueblo. Aquí puedes revisar la carta completa, preparar tu pedido para retirar y reservar el local para tu evento.',
            'highlights' => ['Carta completa', 'Pedidos para retirar', 'Reserva de local'],
            'hero' => ['jardin-gazebo', 'atardecer-exterior', 'fachada-palmas', 'terraza-vista'],
        ],

        'ojojona' => [
            'name' => 'Ojojona',
            'whatsapp' => env('LELYS_WHATSAPP_OJOJONA'),
            'phone' => '2767-0010',
            'email' => 'chorizosypinchoslelys@gmail.com',
            'instagram' => 'chorizosypinchoslelys.hn',
            'facebook' => 'Chorizosypinchoslelys.hn',
            'maps_query' => 'Restaurante Lely\'s Ojojona, Honduras',
            'maps_url' => 'https://www.google.com/maps/place/lelys+ojojona/data=!4m2!3m1!1s0x8f6f95daf601b6ff:0xfdfa227b313c2584',
            'maps_embed_url' => 'https://maps.google.com/maps?q=lelys+ojojona&ftid=0x8f6f95daf601b6ff:0xfdfa227b313c2584&output=embed',
            'address_note' => 'Barrio El Junquillo, 150 metros pasando el Hospital',
            'photos_are_reference' => false,
            'story' => 'En Ojojona te recibimos entre pinos y atardeceres: un comedor acogedor, un jardín con juegos para los más pequeños y un salón preparado para tus celebraciones.',
            'highlights' => ['Comedor acogedor', 'Jardín con juegos', 'Salón para eventos'],
            'hero' => ['fachada', 'salon', 'juegos', 'comedor'],
        ],
    ],

    'photo_categories' => [
        'espacios' => 'Nuestros espacios',
        'eventos' => 'Salón de eventos',
        'juegos' => 'Jardín y juegos',
        'platillos' => 'Platillos y bebidas',
    ],

    'photos' => [
        ['file' => 'fachada-atardecer', 'alt' => 'Fachada del restaurante al atardecer', 'cat' => 'espacios'],
        ['file' => 'comedor-navidad-mesa-larga', 'alt' => 'Comedor con mesa larga y decoración navideña', 'cat' => 'espacios'],
        ['file' => 'comedor-navidad', 'alt' => 'Comedor con flores tropicales en la mesa', 'cat' => 'espacios'],
        ['file' => 'mesa-navidad-detalle', 'alt' => 'Detalle de mesa con platos dorados', 'cat' => 'espacios'],
        ['file' => 'mesa-navidad-flores', 'alt' => 'Mesa del comedor con flores y árbol de Navidad', 'cat' => 'espacios'],

        ['file' => 'salon-mesa-dorada', 'alt' => 'Mesa redonda del salón con platos dorados', 'cat' => 'eventos'],
        ['file' => 'salon-centro-de-mesa', 'alt' => 'Centro de mesa en el salón de eventos', 'cat' => 'eventos'],
        ['file' => 'salon-eventos-amplio', 'alt' => 'Vista amplia del salón de eventos', 'cat' => 'eventos'],
        ['file' => 'salon-ventanales', 'alt' => 'Salón de eventos con ventanales hacia el jardín', 'cat' => 'eventos'],
        ['file' => 'mesa-junto-a-la-ventana', 'alt' => 'Mesa de evento junto a la ventana', 'cat' => 'eventos'],

        ['file' => 'juegos-luces-atardecer', 'alt' => 'Área de juegos iluminada al atardecer', 'cat' => 'juegos'],
        ['file' => 'juegos-atardecer', 'alt' => 'Área de juegos con cielo naranja', 'cat' => 'juegos'],
        ['file' => 'juegos-columpios', 'alt' => 'Columpios y juegos para niños', 'cat' => 'juegos'],
        ['file' => 'cielo-atardecer', 'alt' => 'Atardecer visto desde el restaurante', 'cat' => 'juegos'],

        ['file' => 'plato-tipico-imperial', 'alt' => 'Plato con chorizo, carne y plátano maduro junto a una cerveza', 'cat' => 'platillos'],
        ['file' => 'plato-tipico', 'alt' => 'Plato con chorizo, carne, plátano maduro y chismol', 'cat' => 'platillos'],
        ['file' => 'michelada-terraza', 'alt' => 'Michelada en la terraza', 'cat' => 'platillos'],
        ['file' => 'arbol-navidad-carne', 'alt' => 'Plato de carne con café frente al árbol de Navidad', 'cat' => 'platillos'],
        ['file' => 'arbol-navidad-torrejas', 'alt' => 'Postre frente al árbol de Navidad', 'cat' => 'platillos'],
        ['file' => 'desayuno-tipico', 'alt' => 'Desayunos típicos servidos en platos', 'cat' => 'platillos'],
    ],

];