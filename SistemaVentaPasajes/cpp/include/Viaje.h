#ifndef VIAJE_H
#define VIAJE_H

#include "Ruta.h"
#include "Bus.h"
#include "Empleado.h"
#include <vector>
#include <string>

class Viaje {
private:
    string idViaje;
    Ruta ruta;
    Bus bus;
    Conductor conductor;
    string fecha; // DD/MM/YYYY
    string horaSalida; // HH:MM
    string estado; // "Programado", "En Curso", "Finalizado", "Cancelado"
    vector<bool> asientosOcupados;

public:
    Viaje() {}
    Viaje(string _id, Ruta _ruta, Bus _bus, Conductor _conductor, string _fecha, string _hora)
        : idViaje(_id), ruta(_ruta), bus(_bus), conductor(_conductor), fecha(_fecha), horaSalida(_hora), estado("Programado") {
        // Inicializar asientos
        asientosOcupados.resize(bus.getCapacidad(), false);
    }

    string getId() const { return idViaje; }
    Ruta getRuta() const { return ruta; }
    Bus getBus() const { return bus; }
    string getFecha() const { return fecha; }
    string getHora() const { return horaSalida; }
    
    bool isAsientoDisponible(int numeroAsiento) const {
        if (numeroAsiento < 1 || numeroAsiento > bus.getCapacidad()) return false;
        return !asientosOcupados[numeroAsiento - 1];
    }

    bool ocuparAsiento(int numeroAsiento) {
        if (!isAsientoDisponible(numeroAsiento)) return false;
        asientosOcupados[numeroAsiento - 1] = true;
        return true;
    }

    void liberarAsiento(int numeroAsiento) {
        if (numeroAsiento >= 1 && numeroAsiento <= bus.getCapacidad()) {
            asientosOcupados[numeroAsiento - 1] = false;
        }
    }

    string toString() const {
        string asientosStr = "";
        for(bool ocupado : asientosOcupados) {
            asientosStr += (ocupado ? "1" : "0");
        }
        return idViaje + "," + ruta.getId() + "," + bus.getPlaca() + "," + conductor.getIdEmpleado() + "," + fecha + "," + horaSalida + "," + estado + "," + asientosStr;
    }
};

#endif
