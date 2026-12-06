# LELYS Restaurant

## Definicion del proyecto

LELYS Restaurant es un sitio web para el restaurante LELYS, que cuenta con dos localidades: Santa Lucia y Ojojona. El sitio presenta la informacion del restaurante, su menu, sus ubicaciones y sus eventos, y permite hacer pedidos de retiro y reservar el local para eventos como bodas y cumpleanos.

Al entrar al sitio, lo primero que se pregunta es la localidad. Segun la que se seleccione, toda la informacion del sitio (inicio, menu, pedidos, reservas, ubicacion, galeria y eventos) cambia para mostrar solo lo de esa localidad.

Los pedidos y las reservas no se guardan en el sitio. El cliente llena un formulario y, al presionar el boton correspondiente, se abre WhatsApp con el mensaje ya escrito y el desglose completo, dirigido al restaurante. El sitio no envia el mensaje: el cliente lo revisa y lo envia desde WhatsApp. Los pedidos son solo para retirar en el local y no hay servicio de delivery.

El proyecto se desarrolla desde cero con Laravel y Blade como frontend.

## Que hace el sistema y que automatiza

Actualmente el restaurante toma los pedidos de comida y las reservas del local de forma manual, anotando todo en papel. Esto obliga a repetir preguntas, a interpretar notas escritas a mano y a confirmar datos que pudieron quedar incompletos.

El sistema automatiza la recopilacion de esa informacion:

- Pedidos de comida: el cliente elige los platos y las cantidades desde el menu de la localidad, indica su nombre, la fecha y la hora de retiro, y agrega observaciones. El sistema calcula el total estimado y arma el desglose completo del pedido.
- Reservas del local: el cliente indica su nombre, el tipo de evento (boda, cumpleanos u otro), la fecha, la hora, la cantidad de personas y los detalles del menu si los desea. El sistema ordena todos esos datos en una sola solicitud.
- Envio al restaurante: en ambos casos el sistema genera un mensaje de WhatsApp con toda la informacion ya redactada y organizada, dirigido al restaurante. El cliente solo lo revisa y lo envia.

Con esto el restaurante recibe cada solicitud completa y con el mismo formato, sin depender de notas en papel, y el cliente no tiene que explicar su pedido o su reserva desde cero. Como las solicitudes llegan por WhatsApp, el restaurante conserva su forma actual de atender y confirmar, y el sistema no almacena los datos de los clientes.

## Tecnologias

- Laravel (backend y rutas)
- Blade (vistas)
- Base de datos relacional (SQLite por defecto en desarrollo)
- Enlaces wa.me de WhatsApp para pedidos, reservas y consultas
- Google Maps (mapa insertado por localidad)

## Localidades

- Santa Lucia: menu con precios, menu descargable en PDF y carta original en imagenes.
- Ojojona: menu propio con precios, menu descargable en PDF y carta original en imagenes. Los platos sin monto (por ejemplo el pescado frito, que depende del tamano) muestran una etiqueta en lugar del precio y no se pueden pedir desde el formulario.
- En ambas, el boton Consultar el menu por WhatsApp abre un mensaje listo para preguntar por el menu y los precios vigentes.

Los datos del menu estan en la base de datos (tablas menu_categories, dishes y dish_location). La carga inicial esta en database/sql/menu.sql y despues se administran desde el panel de edicion del menu.

## Flujo general

1. El visitante entra al sitio y elige la localidad.
2. Ve el inicio de esa localidad con fotos, informacion, ubicacion y eventos.
3. Consulta el menu de la localidad.
4. Para pedir, arma su pedido con platos y cantidades, llena sus datos y presiona Realizar pedido. Se abre WhatsApp con el mensaje listo para enviar.
5. Para reservar el local, llena el formulario de reserva y presiona el boton correspondiente. Se abre WhatsApp con el mensaje listo para enviar.

## Equipo y orden de desarrollo

El desarrollo avanza en orden segun el responsable de cada requerimiento, y cada commit hace referencia al requerimiento que implementa.

1. Nain: proyecto base, layout, base de datos de localidades y menu, seleccion de localidad, inicio, historia, menu de Santa Lucia, menu de Ojojona, WhatsApp del menu de Ojojona y PDF.
2. Diego: servicio de mensajes de WhatsApp, pedidos, reservas, contacto, ubicacion, galeria y eventos en el local.
3. Darwyn: acceso de clientes y administracion, eventos externos, diseno adaptable, navegacion, privacidad, advertencias de precios y panel de edicion del menu.

## Clonar el proyecto

```bash
git clone https://github.com/<usuario>/<repositorio>.git
cd <repositorio>
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```