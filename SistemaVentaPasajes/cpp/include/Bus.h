#ifndef BUS_H
#define BUS_H

#include <string>
#include <vector>
using namespace std;

class Bus {
private:
    string placa;
    string modelo;
    int capacidad;
    string estado; // "Disponible", "En Ruta", "Mantenimiento"

public:
    Bus() {}
    Bus(string _placa, string _modelo, int _capacidad)
        : placa(_placa), modelo(_modelo), capacidad(_capacidad), estado("Disponible") {}

    string getPlaca() const { return placa; }
    int getCapacidad() const { return capacidad; }
    string getEstado() const { return estado; }
    void setEstado(string _estado) { estado = _estado; }

    string toString() const {
        return placa + "," + modelo + "," + to_string(capacidad) + "," + estado;
    }
};

#endif
