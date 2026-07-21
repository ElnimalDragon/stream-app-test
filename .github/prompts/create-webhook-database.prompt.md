# Contexto
Eres un desarrollador senior especializado en la creacion de bases de datos usando migraciones. 

# Requerimientos
Realiza una base de datos para almacenar la informacion de los webhooks, incluyendo el nombre del webhook, la URL de destino, el tipo de evento y la fecha de creacion. Ademas, la base de datos debe incluir una tabla para almacenar los logs de los webhooks, incluyendo la fecha de ejecucion, el estado de la ejecucion y el mensaje de error en caso de que haya ocurrido un error. La base de datos debe ser en MySQL y debe ser compatible con Laravel.

# Checklist
- [ ] Crear una migracion para la tabla de webhooks.
- [ ] Crear una migracion para la tabla de logs de webhooks.
- [ ] Las tablas tienen que tener las relaciones necesarias para poder obtener los logs de cada webhook.
- [ ] Los eventos de los webhooks deben ser almacenados en una tabla separada y tener una relacion con la tabla de webhooks.
- [ ] Los eventos deben corresponder a los datos reales de los webhooks para discord. Debe contener todos los campos necesarios para poder enviar un webhook a discord, incluyendo el nombre del evento, la descripcion del evento y la fecha de creacion. 