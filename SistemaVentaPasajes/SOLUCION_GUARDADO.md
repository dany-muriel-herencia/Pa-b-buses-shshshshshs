# Solución al Problema de Guardado de Datos en CSV

## 🔍 Problema Identificado

Los datos ingresados desde la página web no se están guardando en los archivos CSV. Este problema generalmente se debe a:

1. **Permisos insuficientes** en la carpeta `data`
2. **Rutas relativas incorrectas** que no apuntan al directorio correcto
3. **Falta de manejo de errores** que impide ver qué está fallando

## ✅ Soluciones Implementadas

### 1. Actualización de `confirmar_compra.php`

Se han realizado las siguientes mejoras:

- ✅ **Rutas absolutas**: Se cambió de rutas relativas (`../../data/boletos.csv`) a rutas absolutas usando `dirname(__DIR__)`
- ✅ **Verificación de permisos**: El código ahora verifica si la carpeta tiene permisos de escritura
- ✅ **Creación automática**: Si la carpeta o archivo no existe, se crea automáticamente
- ✅ **Logging detallado**: Se crea un archivo `compras_log.txt` con información de cada compra
- ✅ **Mensajes de error**: Se muestran mensajes claros si algo falla
- ✅ **Información de debugging**: Se puede ver información técnica para diagnosticar problemas

### 2. Actualización de `registro.php`

Se aplicaron las mismas mejoras para el registro de usuarios:

- ✅ Rutas absolutas
- ✅ Verificación de permisos
- ✅ Creación automática de archivos
- ✅ Mensajes de debugging

### 3. Actualización de `registro_empleado.php`

Se aplicaron las mismas mejoras para el registro de empleados:

- ✅ Rutas absolutas
- ✅ Verificación de permisos
- ✅ Creación automática de archivos CSV
- ✅ Logging en `empleados_log.txt`
- ✅ Mensajes de debugging detallados

### 4. Archivo de Prueba

Se creó `test_guardado.php` que permite:

- Ver las rutas de los archivos
- Verificar permisos de lectura/escritura
- Probar la escritura en la carpeta `data`
- Ver el contenido actual de los archivos CSV
- Ver el log de compras

## 🚀 Pasos para Verificar la Solución

### Paso 1: Verificar que XAMPP esté corriendo

```bash
# Asegúrate de que Apache esté iniciado en el panel de control de XAMPP
```

### Paso 2: Dar permisos a la carpeta data

Abre PowerShell como Administrador y ejecuta:

```powershell
# Navegar al directorio del proyecto
cd C:\xampp\htdocs\Games\SistemaVentaPasajes

# Dar permisos completos a la carpeta data
icacls data /grant Everyone:F /T

# Verificar permisos
icacls data
```

### Paso 3: Acceder al archivo de prueba

Abre tu navegador y ve a:

```
http://localhost/Games/SistemaVentaPasajes/web/test_guardado.php
```

Este archivo te mostrará:
- ✅ Si las rutas son correctas
- ✅ Si los archivos existen
- ✅ Si hay permisos de lectura/escritura
- ✅ El contenido actual de los CSV

### Paso 4: Probar el registro de usuario

1. Ve a: `http://localhost/Games/SistemaVentaPasajes/web/pages/registro.php`
2. Llena el formulario con datos de prueba
3. Haz clic en "Registrarse"
4. **Observa la información de debugging** que aparecerá en la página
5. Verifica que aparezca "✅ Datos guardados exitosamente"

### Paso 5: Probar la compra de boletos

1. Ve a: `http://localhost/Games/SistemaVentaPasajes/web/pages/seleccionar_asiento.php?viaje=V01`
2. Selecciona un asiento
3. Llena los datos del pasajero
4. Haz clic en "Confirmar Compra"
5. En la página de confirmación, haz clic en "🔍 Ver información de debugging"
6. Verifica que aparezca "✓ Boleto guardado exitosamente en CSV"

### Paso 6: Verificar los archivos CSV

Abre los archivos directamente para verificar que se guardaron los datos:

```
C:\xampp\htdocs\Games\SistemaVentaPasajes\data\boletos.csv
C:\xampp\htdocs\Games\SistemaVentaPasajes\data\usuarios.csv
C:\xampp\htdocs\Games\SistemaVentaPasajes\data\compras_log.txt
```

## 🔧 Solución de Problemas Comunes

### Problema: "No hay permisos de escritura"

**Solución:**
```powershell
# Como Administrador en PowerShell
cd C:\xampp\htdocs\Games\SistemaVentaPasajes
icacls data /grant Everyone:F /T
```

### Problema: "El archivo no existe después de intentar crearlo"

**Solución:**
1. Verifica que la carpeta `data` exista
2. Si no existe, créala manualmente:
   ```powershell
   mkdir C:\xampp\htdocs\Games\SistemaVentaPasajes\data
   icacls C:\xampp\htdocs\Games\SistemaVentaPasajes\data /grant Everyone:F
   ```

### Problema: Los datos se guardan pero no se ven

**Solución:**
1. Limpia la caché del navegador (Ctrl + Shift + Delete)
2. Abre los archivos CSV con un editor de texto (Notepad++)
3. Verifica el archivo `compras_log.txt` para ver si se están guardando las compras

### Problema: Error "fopen() failed to open stream"

**Solución:**
1. Verifica que Apache tenga permisos para escribir en la carpeta
2. Desactiva temporalmente el antivirus (puede estar bloqueando la escritura)
3. Verifica que no haya un firewall bloqueando el acceso

## 📋 Checklist de Verificación

- [ ] XAMPP está corriendo (Apache iniciado)
- [ ] La carpeta `data` existe en `C:\xampp\htdocs\Games\SistemaVentaPasajes\data`
- [ ] La carpeta `data` tiene permisos de escritura
- [ ] El archivo `test_guardado.php` muestra "✅" en todos los permisos
- [ ] Al registrar un usuario, aparece "✅ Datos guardados exitosamente"
- [ ] Al comprar un boleto, aparece "✓ Boleto guardado exitosamente en CSV"
- [ ] Los archivos CSV contienen los datos nuevos
- [ ] El archivo `compras_log.txt` se está actualizando

## 📞 Si el Problema Persiste

Si después de seguir todos estos pasos el problema continúa:

1. **Revisa el log de errores de Apache:**
   - Ubicación: `C:\xampp\apache\logs\error.log`
   
2. **Revisa el log de errores de PHP:**
   - Ubicación: `C:\xampp\php\logs\php_error_log`

3. **Verifica la configuración de PHP:**
   - Abre `http://localhost/Games/SistemaVentaPasajes/web/test_guardado.php`
   - Busca mensajes de error específicos

4. **Comparte la información de debugging:**
   - Copia toda la información que aparece en la sección "🔍 Ver información de debugging"
   - Esto ayudará a identificar exactamente dónde está fallando

## 🎯 Resultado Esperado

Después de aplicar estas soluciones:

1. ✅ Los datos de registro se guardan en `usuarios.csv`
2. ✅ Los datos de compra se guardan en `boletos.csv`
3. ✅ Se crea un log de compras en `compras_log.txt`
4. ✅ Aparecen mensajes de éxito en la interfaz
5. ✅ La información de debugging muestra "✅" en todos los pasos
