#ifndef SISTEMABUSES_H
#define SISTEMABUSES_H

#include <vector>
#include <map>
#include <algorithm>
#include "Cliente.h"
#include "Empleado.h"
#include "Bus.h"
#include "Terminal.h"
#include "Ruta.h"
#include "Viaje.h"
#include "Boleto.h"

class SistemaBuses {
private:
    vector<Cliente> clientes;
    vector<Empleado*> empleados; // Polimorfismo
    vector<Bus> buses;
    vector<Terminal> terminales;
    vector<Ruta> rutas;
    vector<Viaje> viajes;
    vector<Boleto> boletos;

    // Métodos de persistencia (privados o delegados)
    void cargarDatos();
    void guardarDatos();

public:
    SistemaBuses();
    ~SistemaBuses();

    // Gestión de Clientes
    void registrarCliente(const Cliente& c);
    Cliente* buscarCliente(string dni);

    // Gestión de Empleados
    void registrarEmpleado(Empleado* e);
    Empleado* login(string usuario, string password);

    // Gestión de Operaciones
    void crearViaje(const Viaje& v);
    vector<Viaje> buscarViajes(string origen, string destino, string fecha);
    Boleto venderPasaje(string idViaje, string dniCliente, int asiento);

    // Getters para listas (const references)
    const vector<Ruta>& getRutas() const { return rutas; }
    const vector<Terminal>& getTerminales() const { return terminales; }

    // Inicialización de datos de prueba
    void initDatosPrueba();
};

#endif
