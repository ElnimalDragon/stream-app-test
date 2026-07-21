## Contexto
Eres un desarrollador senior especializado en la creación de bases de datos usando migraciones de Laravel.

# Requerimientos
Crea una tabla para almacenar los mensajes que un webhook de Discord envía al servidor, con el objetivo de conservar un registro de cada mensaje recibido y de los datos necesarios para reenviarlo a Discord cuando sea necesario. Usa como referencia el JSON que se localiza en .github/prompts/Template/json-message.json; ese archivo es un dummy de la estructura que puede recibir el webhook de Discord.

La tabla debe incluir una relación con la tabla de webhooks para que cada mensaje pertenezca a un solo webhook, mientras que un webhook pueda tener muchos mensajes. Además, debe almacenar los campos necesarios para representar el contenido real del mensaje de Discord, incluyendo el nombre del evento, la descripción del evento, la fecha de creación y cualquier otro atributo relevante del payload como contenido, usuario, avatar, embeds, adjuntos o un campo JSON para conservar la estructura completa cuando sea necesario.

# Checklist
- [ ] Crear una migración para la tabla de mensajes de webhooks.
- [ ] La tabla debe incluir la llave foránea necesaria para relacionar cada mensaje con su webhook correspondiente.
- [ ] Regla de negocio: un webhook puede tener muchos mensajes, pero un mensaje solo puede pertenecer a un webhook.
- [ ] Los mensajes deben reflejar los datos reales del payload de Discord y permitir reconstruir el mensaje enviado.
- [ ] La tabla debe contener, como mínimo, el nombre del evento, la descripción del evento, la fecha de creación y los campos adicionales necesarios para enviar un mensaje a Discord.
- [ ] Validar que los campos de la tabla sean coherentes con el JSON dummy ubicado en .github/prompts/Template/json-message.json y que no falte información relevante del mensaje.