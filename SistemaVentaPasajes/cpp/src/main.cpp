#include <iostream>
#include <limits>
#include "../include/SistemaBuses.h"

using namespace std;

void menuAdministrador(SistemaBuses& sistema, Administrador* admin);
void menuCajero(SistemaBuses& sistema, Cajero* cajero);
void menuConductor(SistemaBuses& sistema, Conductor* conductor);
void menuCliente(SistemaBuses& sistema);

void limpiarPantalla() {
    #ifdef _WIN32
        system("cls");
    #else
        system("clear");
    #endif
}

void pausar() {
    cout << "\nPresione Enter para continuar...";
    cin.ignore();
    cin.get();
}

int main() {
    SistemaBuses sistema;
    int opcion;

    do {
        limpiarPantalla();
        cout << "=== SISTEMA DE VENTA DE PASAJES - BUS INTERPROVINCIAL ===" << endl;
        cout << "1. Ingreso Empleados (Login)" << endl;
        cout << "2. Portal Clientes" << endl;
        cout << "3. Salir" << endl;
        cout << "Seleccione una opcion: ";
        cin >> opcion;

        switch (opcion) {
            case 1: {
                string user, pass;
                cout << "Usuario: "; cin >> user;
                cout << "Password: "; cin >> pass;
                Empleado* e = sistema.login(user, pass);
                if (e) {
                    if (e->getRol() == "Administrador") {
                        menuAdministrador(sistema, dynamic_cast<Administrador*>(e));
                    } else if (e->getRol() == "Cajero") {
                        menuCajero(sistema, dynamic_cast<Cajero*>(e));
                    } else if (e->getRol() == "Conductor") {
                        menuConductor(sistema, dynamic_cast<Conductor*>(e));
                    }
                } else {
                    cout << "Credenciales incorrectas." << endl;
                    pausar();
                }
                break;
            }
            case 2:
                menuCliente(sistema);
                break;
            case 3:
                cout << "Saliendo del sistema..." << endl;
                break;
            default:
                cout << "Opcion invalida." << endl;
                pausar();
        }
    } while (opcion != 3);

    return 0;
}

void menuAdministrador(SistemaBuses& sistema, Administrador* admin) {
    int op;
    do {
        limpiarPantalla();
        cout << "=== PANEL ADMINISTRADOR: " << admin->getNombre() << " ===" << endl;
        cout << "1. Gestionar Empleados" << endl;
        cout << "2. Gestionar Buses" << endl;
        cout << "3. Gestionar Rutas" << endl;
        cout << "4. Ver Reportes" << endl;
        cout << "5. Cerrar Sesion" << endl;
        cout << "Opcion: ";
        cin >> op;
        
        if (op != 5) {
            cout << "Funcion en desarrollo..." << endl;
            pausar();
        }
    } while (op != 5);
}

void menuCajero(SistemaBuses& sistema, Cajero* cajero) {
    int op;
    do {
        limpiarPantalla();
        cout << "=== PANEL CAJERO: " << cajero->getNombre() << " (Caja: " << cajero->getNumeroCaja() << ") ===" << endl;
        cout << "1. Vender Pasaje" << endl;
        cout << "2. Consultar Viajes" << endl;
        cout << "3. Cerrar Sesion" << endl;
        cout << "Opcion: ";
        cin >> op;

        if (op == 1) {
            string dni, idViaje;
            int asiento;
            cout << "Ingrese DNI Cliente: "; cin >> dni;
            cout << "Ingrese ID Viaje: "; cin >> idViaje;
            cout << "Ingrese Nro Asiento: "; cin >> asiento;
            try {
                sistema.venderPasaje(idViaje, dni, asiento);
            } catch (exception& e) {
                cout << "Error: " << e.what() << endl;
            }
            pausar();
        } else if (op == 2) {
            // Listar viajes
             cout << "Listado de viajes disponibles (Demo):" << endl;
             // Aquí se podría llamar a sistema.buscarViajes() sin filtros para ver todos
             pausar();
        }
    } while (op != 3);
}

void menuConductor(SistemaBuses& sistema, Conductor* conductor) {
    int op;
    do {
        limpiarPantalla();
        cout << "=== PANEL CONDUCTOR: " << conductor->getNombre() << " ===" << endl;
        cout << "1. Ver Mis Viajes Asignados" << endl;
        cout << "2. Reportar Incidencia" << endl;
        cout << "3. Cerrar Sesion" << endl;
        cout << "Opcion: ";
        cin >> op;
        
        if (op != 3) {
            cout << "Funcion en desarrollo..." << endl;
            pausar();
        }
    } while (op != 3);
}

void menuCliente(SistemaBuses& sistema) {
    int op;
    do {
        limpiarPantalla();
        cout << "=== PORTAL CLIENTES ===" << endl;
        cout << "1. Buscar Pasajes" << endl;
        cout << "2. Ver Horarios" << endl;
        cout << "3. Volver" << endl;
        cout << "Opcion: ";
        cin >> op;

        if (op == 1) {
            string origen, destino, fecha;
            cout << "Origen (Ciudad): "; cin >> origen;
            cout << "Destino (Ciudad): "; cin >> destino;
            cout << "Fecha (DD/MM/YYYY): "; cin >> fecha;

            vector<Viaje> resultados = sistema.buscarViajes(origen, destino, fecha);
            if (resultados.empty()) {
                cout << "No se encontraron viajes." << endl;
            } else {
                cout << "Viajes encontrados:" << endl;
                for (const auto& v : resultados) {
                    cout << v.toString() << endl;
                }
            }
            pausar();
        }
    } while (op != 3);
}
