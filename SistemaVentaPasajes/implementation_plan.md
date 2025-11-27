# Plan de Implementación: Sistema de Venta de Pasajes

## Fase 1: Sistema Core en C++ (POO y Persistencia)

### 1.1 Estructura de Clases y Headers
- Definir clases base: `Persona`, `Entidad`
- Definir clases derivadas: `Cliente`, `Empleado` (`Administrador`, `Cajero`, `Conductor`)
- Definir clases de negocio: `Bus`, `Ruta`, `Terminal`, `Viaje`, `Servicio`, `Encomienda`
- Definir clases transaccionales: `Boleto`, `Pago`, `Comprobante` (`Factura`, `Boleta`)
- Definir clase gestora: `SistemaBuses`

### 1.2 Persistencia de Datos
- Implementar `FileManager` para manejo de archivos `.txt`
- Implementar funciones de serialización y deserialización para cada clase
- Implementar generación de reportes `.csv`
- Implementar sistema de backup

### 1.3 Lógica de Negocio y Menús
- Implementar lógica de `SistemaBuses` (CRUDs, asignaciones)
- Crear interfaz de consola para los diferentes actores (Login, Menús)
- Pruebas unitarias de flujos principales (Venta de pasaje, Asignación de ruta)

## Fase 2: Página Web (Frontend y Backend)

### 2.1 Diseño y Estructura Web
- Crear estructura de carpetas (`css`, `js`, `img`, `php`)
- Implementar layout principal con Bootstrap (Navbar, Footer)
- Crear página de Inicio (`index.php`)

### 2.2 Funcionalidades Cliente
- Implementar búsqueda de rutas y horarios
- Implementar visualización de asientos
- Implementar formulario de compra/reserva

### 2.3 Portal Administrativo y Empleados
- Login de empleados
- Panel de control para gestión web

### 2.4 Integración
- Configurar Base de Datos MySQL (según requerimientos)
- Crear scripts de sincronización (C++ txt <-> MySQL o lectura directa)

## Fase 3: Documentación y Entrega
- Generar documentación técnica (Doxygen o Markdown)
- Manual de usuario
- Empaquetado final
