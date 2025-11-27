# Manual de Usuario - Sistema de Venta de Pasajes

## 📘 Introducción

Bienvenido al Sistema de Venta de Pasajes **BusInterprovincial**. Este manual le guiará en el uso tanto del sistema de consola (C++) como de la página web.

---

## 🖥️ SISTEMA C++ (Consola)

### Inicio del Sistema

1. Ejecute `sistema.exe` desde la carpeta `cpp`
2. Verá el menú principal con 3 opciones

### Menú Principal

```
=== SISTEMA DE VENTA DE PASAJES - BUS INTERPROVINCIAL ===
1. Ingreso Empleados (Login)
2. Portal Clientes
3. Salir
```

---

## 👥 ACCESO PARA EMPLEADOS

### Login

**Opción 1: Ingreso Empleados**

**Credenciales disponibles:**
- **Administrador:** `admin` / `1234`
- **Cajero:** `cajero` / `1234`
- **Conductor:** `chofer` / `1234`

### Panel de Administrador

Al ingresar como administrador, tendrá acceso a:

1. **Gestionar Empleados**
   - Agregar nuevos empleados
   - Modificar datos
   - Eliminar empleados

2. **Gestionar Buses**
   - Registrar nuevos buses
   - Actualizar estado (Disponible, En Ruta, Mantenimiento)

3. **Gestionar Rutas**
   - Crear rutas entre terminales
   - Establecer precios
   - Definir duración estimada

4. **Ver Reportes**
   - Reporte de ventas
   - Estadísticas de ocupación
   - Ingresos por ruta

### Panel de Cajero

Funciones principales:

1. **Vender Pasaje**
   - Ingresar DNI del cliente
   - Seleccionar ID de viaje
   - Elegir número de asiento
   - Procesar pago
   - Emitir boleto

2. **Consultar Viajes**
   - Ver viajes disponibles del día
   - Verificar asientos disponibles

### Panel de Conductor

Opciones disponibles:

1. **Ver Mis Viajes Asignados**
   - Consultar rutas asignadas
   - Ver horarios

2. **Reportar Incidencia**
   - Informar retrasos
   - Reportar fallas mecánicas

---

## 🌐 PÁGINA WEB

### Acceso a la Web

**URL:** `http://localhost:8000` (si usa PHP dev server)

---

## 🔍 BÚSQUEDA DE PASAJES PARA CLIENTES

### Desde la Página Principal

1. Complete el formulario de búsqueda:
   - **Origen:** Ciudad de partida
   - **Destino:** Ciudad de llegada
   - **Fecha:** Fecha del viaje

2. Click en **"Buscar Pasajes"**

### Página de Resultados

Verá una lista de viajes disponibles con:
- Ruta completa
- Hora de salida
- Asientos disponibles
- Precio
- Botón **"Comprar"**

### Compra de Pasaje

1. Click en **"Comprar"** del viaje deseado
2. Se mostrará el layout del bus
3. Seleccione un asiento disponible (💺)
   - Verde (✓) = Seleccionado
   - Gris (🔒) = Ocupado

4. Complete sus datos:
   - DNI/Pasaporte
   - Nombre completo
   - Email

5. Click en **"Confirmar Compra"**

### Confirmación

Recibirá:
- Código de boleto único
- Detalles completos del viaje
- Opción de imprimir
- Copia por email

---

## 👔 INTRANET PARA EMPLEADOS (WEB)

### Login Web

1. Click en **"Intranet"** en el menú
2. Ingrese credenciales:
   - Usuario
   - Contraseña

**Usuarios de prueba:**
- `admin` / `1234`
- `cajero` / `1234`
- `chofer` / `1234`

### Panel Web - Administrador

Módulos disponibles:
- 👥 **Gestionar Empleados**
- 🚌 **Gestionar Buses**
- 🗺️ **Gestionar Rutas**
- 📊 **Ver Reportes**

### Panel Web - Cajero

**Vender Pasaje:**
1. Ingresar DNI del cliente
2. Seleccionar viaje
3. Asignar asiento
4. Click en **"Procesar Venta"**

**Ver Viajes del Día:**
- Tabla con todos los viajes activos
- Estado en tiempo real
- Asientos disponibles

### Panel Web - Conductor

**Mis Viajes:**
- Lista de viajes asignados
- Botón **"Iniciar Viaje"**

**Reportar Incidencia:**
1. Seleccionar tipo
2. Describir el problema
3. Enviar reporte

---

## 📋 FUNCIONES ESPECIALES

### Persistencia de Datos

**Automática:**
- Los datos se guardan al cerrar el sistema C++
- Se cargan automáticamente al iniciar

**Ubicación:**
- Carpeta: `data/`
- Archivos:
  - `clientes.txt`
  - `viajes.txt`
  - `boletos.txt`

### Exportar a Excel

Los archivos `.txt` usan formato CSV y pueden abrirse en Excel:
1. Abrir Excel
2. Archivo → Abrir
3. Seleccionar archivo `.txt`
4. Elegir "Delimitado" y separador "coma"

---

## ❓ PREGUNTAS FRECUENTES

**P: ¿Cómo cancelar un boleto?**  
R: Actualmente en desarrollo. Contactar a un cajero.

**P: ¿Puedo cambiar de asiento?**  
R: Sí, mediante un cajero antes de la hora de salida.

**P: ¿Cómo saber si mi pago fue procesado?**  
R: Recibirá un código de boleto único. Guárdelo.

**P: ¿Puedo comprar para otra persona?**  
R: Sí, ingrese los datos del pasajero que viajará.

**P: ¿Qué pasa si pierdo mi boleto?**  
R: Con su DNI y código, un cajero puede reimprimir.

---

## 🆘 SOPORTE TÉCNICO

**Para empleados:**
- Contactar al administrador del sistema
- Email: admin@businter.com

**Para clientes:**
- Tel: (01) 555-1234
- Email: contacto@businter.com
- WhatsApp: +51 999 888 777

---

## ⚠️ IMPORTANTE

### Antes de Viajar

✅ Llegar 30 minutos antes  
✅ Llevar DNI original  
✅ Imprimir o tener código de boleto  
✅ Verificar terminal de salida  

### Políticas

- **Cambios:** Hasta 24h antes (con cargo)
- **Cancelaciones:** Hasta 48h antes (50% reembolso)
- **Equipaje:** 1 maleta + 1 bolso de mano incluidos
- **Encomiendas:** Servicio adicional por kg

---

## 📞 CONTACTO

**Oficina Principal:**  
Av. Principal 123, Lima - Perú

**Horarios de Atención:**  
Lunes a Domingo: 24 horas

**Redes Sociales:**  
Facebook: @BusInterprovincial  
Instagram: @businter_oficial  
Twitter: @BusInterPeru

---

**Versión del Manual:** 1.0  
**Última Actualización:** Noviembre 2025
