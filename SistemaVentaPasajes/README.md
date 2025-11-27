# Sistema de Venta de Pasajes - BusInterprovincial

## 📋 Descripción del Proyecto

Sistema completo de gestión y venta de pasajes de buses interprovinciales que integra:
- **Backend en C++** con Programación Orientada a Objetos (POO)
- **Persistencia de datos** en archivos de texto (.txt y .csv)
- **Página web profesional** con PHP, HTML5, CSS3 y Bootstrap

---

## 🏗️ Estructura del Proyecto

```
SistemaVentaPasajes/
├── cpp/                        # Sistema backend en C++
│   ├── include/                # Archivos de cabecera (.h)
│   │   ├── Persona.h
│   │   ├── Cliente.h
│   │   ├── Empleado.h
│   │   ├── Bus.h
│   │   ├── Terminal.h
│   │   ├── Ruta.h
│   │   ├── Viaje.h
│   │   ├── Boleto.h
│   │   └── SistemaBuses.h
│   ├── src/                    # Implementaciones (.cpp)
│   │   ├── main.cpp
│   │   └── SistemaBuses.cpp
│   └── sistema.exe             # Ejecutable compilado
│
├── web/                        # Frontend web
│   ├── css/
│   │   └── style.css
│   ├── js/
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   ├── pages/
│   │   ├── buscar_viajes.php
│   │   ├── login_empleado.php
│   │   └── panel_empleado.php
│   ├── img/
│   └── index.php
│
├── data/                       # Persistencia de datos
│   ├── clientes.txt
│   ├── viajes.txt
│   └── boletos.txt
│
├── PROMPT.md                   # Requerimientos del proyecto
└── implementation_plan.md      # Plan de implementación
```

---

## 🎯 Características Principales

### Sistema C++ (POO)

**Clases Implementadas:**
- **Persona** (clase base)
  - Cliente
  - Empleado (clase base abstracta)
    - Administrador
    - Cajero
    - Conductor

- **Entidades de Negocio:**
  - Bus
  - Terminal
  - Ruta
  - Viaje
  - Boleto

- **SistemaBuses** (Clase controladora)

**Principios POO Aplicados:**
- ✅ Herencia: Persona → Cliente/Empleado → Administrador/Cajero/Conductor
- ✅ Polimorfismo: Métodos virtuales (getRol(), toString())
- ✅ Encapsulación: Getters/Setters, atributos private/protected
- ✅ Composición: Viaje contiene Bus, Ruta, Conductor

**Persistencia:**
- Guardar datos en archivos `.txt` con formato CSV
- Lectura y escritura automática al iniciar/cerrar sistema
- Archivos separados por entidad

### Página Web

**Funcionalidades:**
- 🏠 **Inicio:** Hero section con buscador de pasajes
- 🔍 **Búsqueda de viajes:** Filtros por origen, destino y fecha
- 🔐 **Login empleados:** Sistema de autenticación por roles
- 📊 **Paneles personalizados:**
  - Administrador: Gestión de empleados, buses, rutas
  - Cajero: Venta de pasajes, consulta de viajes
  - Conductor: Viajes asignados, reportar incidencias

**Diseño:**
- Responsive (Bootstrap 5)
- Colores modernos y gradientes
- Animaciones y efectos hover
- Google Fonts (Poppins)

---

## 🚀 Instalación y Uso

### Sistema C++

**Compilar:**
```bash
cd cpp
g++ src/main.cpp src/SistemaBuses.cpp -o sistema.exe
```

**Ejecutar:**
```bash
./sistema.exe
```

**Usuarios de prueba (en sistema C++):**
- **Administrador:** usuario: `admin` / contraseña: `1234`
- **Cajero:** usuario: `cajero` / contraseña: `1234`
- **Conductor:** usuario: `chofer` / contraseña: `1234`

### Página Web

**Requisitos:**
- Servidor web (Apache/Nginx)
- PHP 7.4 o superior

**Configuración local:**
```bash
# Con PHP integrado (dev server)
cd web
php -S localhost:8000
```

Acceder a: `http://localhost:8000`

**Usuarios de prueba (web):**
- admin / 1234
- cajero / 1234
- chofer / 1234

---

## 📦 Funcionalidades por Rol

### Administrador
- CRUD de empleados
- Gestión de buses
- Gestión de rutas
- Visualización de reportes

### Cajero
- Vender pasajes
- Consultar viajes disponibles
- Emitir boletos

### Conductor
- Ver viajes asignados
- Reportar incidencias
- Consultar rutas

### Cliente (Sin login)
- Buscar rutas y horarios
- Ver pasajes disponibles
- Consultar información

---

## 🔧 Tecnologías Utilizadas

### Backend
- C++ (estándar C++11 o superior)
- POO
- Gestión de archivos (fstream)
- STL (vector, map, string)

### Frontend
- HTML5
- CSS3 (Custom + Variables CSS)
- Bootstrap 5.3
- JavaScript (futuro: validaciones)
- PHP 7.4+

---

## 📊 Modelo de Datos

**Formato de archivos TXT (CSV):**

**clientes.txt:**
```
DNI,Nombre,Apellidos,Telefono,Email,CodigoCliente,Puntos
44444444,Maria,Lopez,966666666,maria@gmail.com,C001,0
```

**viajes.txt:**
```
IDViaje,IDRuta,PlacaBus,IDConductor,Fecha,Hora,Estado,Asientos
V01,R01,ABC-123,E03,25/12/2025,08:00,Programado,0000000000...
```

**boletos.txt:**
```
IDBoleto,IDViaje,DNICliente,Asiento,Precio,Estado
BOL-1,V01,44444444,5,50.00,Emitido
```

---

## 📝 Próximas Mejoras

- [ ] Integración C++ ↔ PHP mediante archivos compartidos
- [ ] Generación de reportes en CSV exportables
- [ ] Sistema de encomiendas completo
- [ ] Pasarela de pagos online
- [ ] Notificaciones por email
- [ ] API RESTful para integración
- [ ] Dashboard con gráficos estadísticos

---

## 👨‍💻 Desarrollo

**Desarrollado como proyecto académico**

**Principios aplicados:**
- Clean Code
- SOLID
- DRY (Don't Repeat Yourself)
- Separation of Concerns

---

## 📄 Licencia

Proyecto educativo - Libre uso para fines académicos

---

## 📞 Soporte

Para consultas sobre el proyecto, revisar los archivos:
- `PROMPT.md` - Requerimientos completos
- `implementation_plan.md` - Plan de desarrollo por fases
