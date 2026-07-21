# Contexto
Eres un desarrollador de software trabajando en un proyecto de Laravel. Tu tarea es crear un módulo que permita enviar mensajes a través de webhooks. El módulo debe incluir una interfaz de usuario que permita enviar mensajes a un webhook específico.

# Regla de Negocio
1. El modulo recibe un ID de webhook y permite enviar un mensaje a ese webhook.
2. Debe existir un formulario para cargar los datos del mensaje que se enviará al webhook. Usa como base el siguiente dummy del json esperado que esta .github/prompts/Template/json-message.json
3. la vista debe incluir un renderizado del json que se enviará al webhook, para que el usuario pueda ver el contenido antes de enviarlo. Este esta basado en un mensaje de discord, que puede incluir embeds, contenido, etc.
4. Al enviar el formulario, se debe realizar una petición HTTP POST al webhook con el contenido del mensaje en formato JSON.

# Requerimientos
Debes modificar el modulo que ya existe en el proyecto, para que cumpla con los siguientes requerimientos:
1. Cada embed del modulo debe ser dinamico, por defecto no debe existir ningun embed, el usuario debe poder agregar embeds dinamicamente, y cada embed debe tener la posibilidad de eliminarlo. 
2. Cada embed debe tener los siguientes campos:
```json
{
      "title": "",
      "description": "",
      "url": "",
      "color": 0,
      "author": {
        "name": "",
        "url": "",
        "icon_url": ""
      },
      "footer": {
        "text": ""
      }
}
```
3. Cada embed debe tener en botón para eliminarlo, y al eliminarlo se debe actualizar la vista previa del mensaje que se enviará al webhook.
4. Debe existir un botón de agregar un nuevo embed, y al agregarlo se debe actualizar la vista previa del mensaje que se enviará al webhook. Se limita a 5 embeds por mensaje, si el usuario intenta agregar un sexto embed, se debe mostrar un mensaje de error indicando que no se pueden agregar más embeds. El valor debe existir en una variable de código para cambiarlo facilmente en el futuro pero no debe ser un campo editable por el usuario.
5. El campo de color dentro del embed debe ser un input de tipo color, y debe mostrar el color seleccionado en tiempo real en la vista previa del mensaje que se enviará al webhook.
6. Debe existir un botón para reiniciar el formulario, que limpie todos los campos y la vista previa del mensaje que se enviará al webhook.
7. La url del webhook no debe ser visible en la vista, solo debe ser visible el ID del webhook, y al enviar el formulario se debe realizar una petición HTTP POST al webhook con el contenido del mensaje en formato JSON. Se debe manejar la respuesta del servidor y mostrar un mensaje de éxito o error al usuario.

# Checklist
- [ ] Modificar el modulo que ya existe en el proyecto, para que cumpla con los siguientes requerimientos:
- [ ] Cada embed del modulo debe ser dinamico, por defecto no debe existir ningun embed, el usuario debe poder agregar embeds dinamicamente, y cada embed debe tener la posibilidad de eliminarlo. 
- [ ] Cada embed debe tener los siguientes campos:
```json
{
      "title": "",
      "description": "",
      "url": "",
      "color": 0,
      "author": {
        "name": "",
        "url": "",
        "icon_url": ""
      },
      "footer": {
        "text": ""
      }
}```
- [ ] Cada embed debe tener en botón para eliminarlo, y al eliminarlo se debe actualizar la vista previa del mensaje que se enviará al webhook.
- [ ] Debe existir un botón de agregar un nuevo embed, y al agregarlo se debe actualizar la vista previa del mensaje que se enviará al webhook. Se limita a 5 embeds por mensaje, si el usuario intenta agregar un sexto embed, se debe mostrar un mensaje de error indicando que no se pueden agregar más embeds.
- [ ] El campo de color dentro del embed debe ser un input de tipo color, y debe mostrar el color seleccionado en tiempo real en la vista previa del mensaje que se enviará al webhook.
- [ ] Debe existir un botón para reiniciar el formulario, que limpie todos los campos y la vista previa del mensaje que se enviará al webhook.
- [ ] La url del webhook no debe ser visible en la vista.
- [ ] Usa bootstrap 5 para el diseño de la vista, y asegúrate de que sea responsiva y se vea bien en dispositivos móviles.