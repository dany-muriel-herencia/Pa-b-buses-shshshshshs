#include "../include/SistemaBuses.h"
#include <iostream>
#include <fstream>
#include <sstream>

using namespace std;

SistemaBuses::SistemaBuses() {
    cargarDatos();
    if (rutas.empty()) {
        initDatosPrueba();
    }
}

SistemaBuses::~SistemaBuses() {
    guardarDatos();
    for (Empleado* e : empleados) {
        delete e;
    }
}

void SistemaBuses::registrarCliente(const Cliente& c) {
    clientes.push_back(c);
    // Guardar en archivo append
}

Cliente* SistemaBuses::buscarCliente(string dni) {
    for (auto& c : clientes) {
        if (c.getDni() == dni) {
            return &c;
        }
    }
    return nullptr;
}

void SistemaBuses::registrarEmpleado(Empleado* e) {
    empleados.push_back(e);
}

Empleado* SistemaBuses::login(string usuario, string password) {
    for (Empleado* e : empleados) {
        if (e->getUsuario() == usuario && e->getPassword() == password) {
            return e;
        }
    }
    return nullptr;
}

void SistemaBuses::crearViaje(const Viaje& v) {
    viajes.push_back(v);
}

vector<Viaje> SistemaBuses::buscarViajes(string origen, string destino, string fecha) {
    vector<Viaje> resultados;
    for (const auto& v : viajes) {
        if (v.getRuta().getOrigen().getCiudad() == origen && 
            v.getRuta().getDestino().getCiudad() == destino &&
            v.getFecha() == fecha) {
            resultados.push_back(v);
        }
    }
    return resultados;
}

Boleto SistemaBuses::venderPasaje(string idViaje, string dniCliente, int asiento) {
    // Buscar viaje
    Viaje* viajeEncontrado = nullptr;
    for (auto& v : viajes) {
        if (v.getId() == idViaje) {
            viajeEncontrado = &v;
            break;
        }
    }

    if (!viajeEncontrado) throw runtime_error("Viaje no encontrado");

    // Buscar cliente
    Cliente* cliente = buscarCliente(dniCliente);
    if (!cliente) throw runtime_error("Cliente no encontrado");

    // Verificar asiento
    if (!viajeEncontrado->isAsientoDisponible(asiento)) {
        throw runtime_error("Asiento ocupado");
    }

    // Ocupar asiento
    viajeEncontrado->ocuparAsiento(asiento);

    // Crear boleto
    string idBoleto = "BOL-" + to_string(boletos.size() + 1);
    Boleto nuevoBoleto(idBoleto, *viajeEncontrado, *cliente, asiento, viajeEncontrado->getRuta().getPrecioBase());
    boletos.push_back(nuevoBoleto);

    cout << "Boleto generado exitosamente: " << idBoleto << endl;
    return nuevoBoleto;
}

void SistemaBuses::cargarDatos() {
    // Implementación simplificada: Cargar desde archivos de texto
    // Aquí iría la lógica de parsing de CSV/TXT
    cout << "Cargando datos del sistema..." << endl;
}

void SistemaBuses::guardarDatos() {
    // Guardar clientes
    ofstream archivoClientes("../data/clientes.txt");
    if (archivoClientes.is_open()) {
        for (const auto& c : clientes) {
            archivoClientes << c.toString() << endl;
        }
        archivoClientes.close();
        cout << "Clientes guardados." << endl;
    }

    // Guardar viajes
    ofstream archivoViajes("../data/viajes.txt");
    if (archivoViajes.is_open()) {
        for (const auto& v : viajes) {
            archivoViajes << v.toString() << endl;
        }
        archivoViajes.close();
        cout << "Viajes guardados." << endl;
    }

    // Guardar boletos
    ofstream archivoBoletos("../data/boletos.txt");
    if (archivoBoletos.is_open()) {
        for (const auto& b : boletos) {
            archivoBoletos << b.toString() << endl;
        }
        archivoBoletos.close();
        cout << "Boletos guardados." << endl;
    }
    
    cout << "Todos los datos guardados correctamente en /data." << endl;
}

void SistemaBuses::initDatosPrueba() {
    // Crear Terminales
    Terminal t1("T01", "Terminal Norte", "Lima", "Av. Norte 123");
    Terminal t2("T02", "Terminal Sur", "Arequipa", "Av. Sur 456");
    terminales.push_back(t1);
    terminales.push_back(t2);

    // Crear Rutas
    Ruta r1("R01", t1, t2, 50.0, 12);
    rutas.push_back(r1);

    // Crear Buses
    Bus b1("ABC-123", "Volvo 9700", 40);
    buses.push_back(b1);

    // Crear Empleados
    empleados.push_back(new Administrador("11111111", "Admin", "General", "999999999", "admin@bus.com", "E01", "admin", "1234", 5000));
    empleados.push_back(new Cajero("22222222", "Juan", "Perez", "988888888", "cajero@bus.com", "E02", "cajero", "1234", 2000, "Caja1"));
    Conductor* cond = new Conductor("33333333", "Carlos", "Rojas", "977777777", "chofer@bus.com", "E03", "chofer", "1234", 2500, "LIC-999", "A3C");
    empleados.push_back(cond);

    // Crear Viaje
    Viaje v1("V01", r1, b1, *cond, "25/12/2025", "08:00");
    viajes.push_back(v1);

    // Crear Cliente
    Cliente c1("44444444", "Maria", "Lopez", "966666666", "maria@gmail.com", "C001");
    clientes.push_back(c1);
}
