# PROMPT PARA DESARROLLO DE SISTEMA DE VENTA DE PASAJES EN C++ CON PERSISTENCIA EN ARCHIVOS Y PÁGINA WEB

## OBJETIVO GENERAL:
Desarrollar un sistema completo de venta de pasajes de buses interprovinciales que incluva:
- Un sistema en C++ con programación orientada a objetos (POO)
- Persistencia de datos en archivos de texto y Excel
- Una página web funcional para la empresa

## REQUISITOS ESPECÍFICOS:

### PARTE 1: SISTEMA EN C++ CON POO

**Estructura de Clases (basada en el modelo E-R):**
- Implementar todas las entidades del diccionario de datos como clases
- Clase principal: SistemaBuses que coordine todas las operaciones
- Clases requeridas:
  - Cliente, Empleado, Administrador, Cajero, Conductor
  - Servicio, Viaje, Encomienda
  - Bus, Ruta, Terminal
  - Pago, Comprobante, Factura, Boleta
  - Boleto

**Características POO:**
- Herencia: Empleado → Administrador, Cajero, Conductor
- Polimorfismo para métodos de gestión
- Encapsulación con getters/setters
- Composiciones y agregaciones según relaciones del E-R

**Persistencia en Archivos:**
- Guardar datos en archivos .txt con formato estructurado
- Generar reportes en .csv compatible con Excel
- Mecanismo de backup automático
- Archivos separados por entidades: clientes.txt, buses.txt, rutas.txt, etc.

**Funcionalidades por Actor (Casos de Uso):**
- Administrador: CRUD empleados, gestión buses, consulta estados
- Cajero: Procesar pagos, emitir facturas, confirmar viajes
- Conductor: Reportar estado, iniciar viaje, ver rutas asignadas
- Cliente: Consultar rutas, horarios, buses disponibles

### PARTE 2: PÁGINA WEB DE LA EMPRESA

**Diseño y Estructura:**
- Nombre: "BusInterprovincial - Viajes Seguros"
- Layout responsive con menú de navegación
- Secciones principales:
  - Inicio con servicios destacados
  - Consulta de rutas y horarios
  - Compra de pasajes online
  - Seguimiento de encomiendas
  - Portal empleados (con login)

**Funcionalidades Web:**
- Formulario de búsqueda de rutas (origen, destino, fecha)
- Visualización de buses disponibles con asientos
- Sistema de reservas online
- Consulta estado de viajes en tiempo real
- Área administrativa para gestión interna

**Tecnologías Sugeridas:**
- Frontend: HTML5, CSS3, JavaScript, Bootstrap
- Backend: PHP o Node.js para lógica de negocio
- Base de datos: MySQL (derivada del modelo E-R)
- Hosting compatible con archivos planos para integración con C++

## ENTREGABLES ESPERADOS:
- Código fuente C++ con todas las clases implementadas
- Sistema de archivos para persistencia (.txt y .csv)
- Página web completa y funcional
- Documentación técnica y manual de usuario
- Scripts de integración entre sistema C++ y web

**NOTA:** Mantener la coherencia con el diagrama de casos de uso y el modelo entidad-relación proporcionado. Priorizar la usabilidad y la robustez del sistema de persistencia en archivos
