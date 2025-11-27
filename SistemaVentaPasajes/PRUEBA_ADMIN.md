# 🔧 PRUEBA: Registro de Empleados por Admin

## ✅ Confirmación de Cambios

**SÍ**, ya modifiqué el archivo `registro_empleado.php` con todas las mejoras:

- ✅ Rutas absolutas
- ✅ Verificación de permisos
- ✅ Creación automática de archivos
- ✅ Sistema de debugging
- ✅ Logging en `empleados_log.txt`

---

## 🧪 Cómo Probar el Registro de Empleados

### Opción 1: Página de Prueba Automática (RECOMENDADO)

Abre en tu navegador:
```
http://localhost/Games/SistemaVentaPasajes/web/test_admin_empleados.php
```

Esta página:
- ✅ Simula que eres administrador
- ✅ Muestra toda la información de rutas y permisos
- ✅ Tiene un botón para probar el guardado
- ✅ Muestra el contenido actual del CSV
- ✅ Te dice exactamente qué está fallando si hay error

**Pasos:**
1. Abre la URL arriba
2. Haz clic en "🚀 Probar Guardar Empleado"
3. Verás si se guardó correctamente o qué error ocurrió

---

### Opción 2: Página Real de Registro

Para usar la página real necesitas:

1. **Primero iniciar sesión como administrador:**
   ```
   http://localhost/Games/SistemaVentaPasajes/web/pages/login_empleado.php
   ```
   
   Credenciales:
   - Usuario: `admin`
   - Password: `1234`

2. **Luego ir a registro de empleados:**
   ```
   http://localhost/Games/SistemaVentaPasajes/web/pages/registro_empleado.php
   ```

3. **Llenar el formulario** con datos de prueba

4. **Hacer clic en "🔍 Ver información de debugging"** para ver qué pasó

---

## 📋 Qué Buscar en el Debugging

Si funciona correctamente, verás:
```
✅ La carpeta data existe
✅ La carpeta data tiene permisos de escritura
✅ Archivo empleados.csv existe
✅ Usuario disponible
✅ Empleado guardado exitosamente en CSV
```

Si hay error, verás algo como:
```
❌ No hay permisos de escritura
❌ No se pudo abrir archivo para escritura
❌ fputcsv() falló
```

---

## 🔍 Verificar que se Guardó

Después de registrar un empleado, verifica:

1. **Abre el archivo CSV directamente:**
   ```
   C:\xampp\htdocs\Games\SistemaVentaPasajes\data\empleados.csv
   ```

2. **O usa la página de diagnóstico:**
   ```
   http://localhost/Games/SistemaVentaPasajes/web/test_guardado.php
   ```

3. **O revisa el log:**
   ```
   C:\xampp\htdocs\Games\SistemaVentaPasajes\data\empleados_log.txt
   ```

---

## ⚠️ Si No Funciona

Si después de probar con `test_admin_empleados.php` sigue sin funcionar:

1. **Copia TODO el texto** que aparece en la sección "📁 Información del Sistema"
2. **Copia el mensaje de error** que aparece
3. **Pégamelo** para que pueda ver exactamente qué está fallando

---

## 🎯 Resumen Rápido

1. Ve a: `http://localhost/Games/SistemaVentaPasajes/web/test_admin_empleados.php`
2. Haz clic en "🚀 Probar Guardar Empleado"
3. Dime qué mensaje aparece (✅ ÉXITO o ❌ ERROR)
4. Si hay error, cópiame toda la información que muestra

¡Prueba y dime qué pasa! 🚀
