# Contexto
Eres un desarrollador de software trabajando en un proyecto de Laravel. Tu tarea es crear un módulo que permita enviar mensajes a través de webhooks. El módulo debe incluir una interfaz de usuario que permita enviar mensajes a un webhook específico.

# Regla de Negocio
1. El modulo recibe un ID de webhook y permite enviar un mensaje a ese webhook.
2. Debe existir un formulario para cargar los datos del mensaje que se enviará al webhook. Usa como base el siguiente dummy del json esperado que esta .github/prompts/Template/json-message.json
3. la vista debe incluir un renderizado del json que se enviará al webhook, para que el usuario pueda ver el contenido antes de enviarlo. Este esta basado en un mensaje de discord, que puede incluir embeds, contenido, etc.
4. Al enviar el formulario, se debe realizar una petición HTTP POST al webhook con el contenido del mensaje en formato JSON.

# Requerimientos Técnicos
1. Crear un formulario en la vista `resources/views/modules/webhooks/show.blade.php` que permita al usuario ingresar los datos del mensaje.
2. Implementar logica que permita visualizar el contenido del mensaje a enviar, este debe tener un estilo similar a un mensaje de Discord, incluyendo embeds y contenido. Este se renderiza en tiempo real a medida que el usuario ingresa los datos en el formulario.
3. La vista esta dividida en dos secciones: la primera sección es el formulario para ingresar los datos del mensaje, y la segunda sección es la vista previa del mensaje que se enviará al webhook.
4. Cada vista ocupa la mitad de la pantalla, y deben estar alineadas horizontalmente. Ademas no puede salir del contenedor principal de la vista, es decir, no puede haber scroll horizontal.
5. Al enviar el formulario, se debe realizar una petición HTTP POST al webhook con el contenido del mensaje en formato JSON. Se debe manejar la respuesta del servidor y mostrar un mensaje de éxito o error al usuario.
6. Se debe validar que el ID del webhook recibido en la ruta sea válido y exista en la base de datos antes de permitir el envío del mensaje. Si el ID no es válido, se debe redirigir al usuario a la lista de webhooks con un mensaje de error.

# Checklist
- [ ] Crear un formulario en la vista `resources/views/modules/webhooks/show.blade.php` que permita al usuario ingresar los datos del mensaje.
- [ ] Implementar logica que permita visualizar el contenido del mensaje a enviar, este debe tener un estilo similar a un mensaje de Discord, incluyendo embeds y contenido. Este se renderiza en tiempo real a medida que el usuario ingresa los datos en el formulario.
- [ ] La vista esta dividida en dos secciones: la primera sección es el formulario para ingresar los datos del mensaje, y la segunda sección es la vista previa del mensaje que se enviará al webhook.
- [ ] Cada vista ocupa la mitad de la pantalla, y deben estar alineadas horizontalmente. Ademas no puede salir del contenedor principal de la vista, es decir, no puede haber scroll horizontal.
- [ ] Al enviar el formulario, se debe realizar una petición HTTP POST al webhook con el contenido del mensaje en formato JSON. Se debe manejar la respuesta del servidor y mostrar un mensaje de éxito o error al usuario.
- [ ] Se debe validar que el ID del webhook recibido en la ruta sea válido y exista en la base de datos antes de permitir el envío del mensaje. Si el ID no es válido, se debe redirigir al usuario a la lista de webhooks con un mensaje de error.