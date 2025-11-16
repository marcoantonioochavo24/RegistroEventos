# Práctica AEE. Creación de un formulario completo para una aplicación de resgistro de eventos - Marco Antonio Ochavo Fernández

Esta práctica consiste en crear un formulario completo para el registro de asistentes a un evento.  
El formulario está hecho con HTML, PHP y Bootstrap, y al enviarlo muestra un pequeño resumen con los datos introducidos.

He intentado que el diseño sea sencillo y agradable, usando un color verde claro para diferenciarlo del estilo azul típico de Bootstrap.

## Archivos del proyecto

- **index.php**  
  Contiene el formulario principal dividido en varias secciones:
  - Información personal  
  - Información del evento  
  - Datos de acceso  
  - Preferencias de comida  
  - Notificaciones y términos  
  - Encuesta adicional  
  - Subida de archivo (opcional)

- **procesar_evento.php**  
  Recoge los datos enviados mediante POST y los muestra a modo de recibo.  
  También enseña el nombre del archivo subido.

## Cómo probarlo

1. Colocar la carpeta dentro de **htdocs** de XAMPP.
2. Abrir el navegador y entrar en:  
   **http://localhost/RegistroEventos/index.php**
3. Rellenar el formulario y enviarlo.

## Notas

- Requiere PHP para funcionar la parte del procesamiento.
- Solo contiene lo justo y necesario para cumplir con la práctica.
- Todo el diseño está dentro del propio archivo `index.php`.

