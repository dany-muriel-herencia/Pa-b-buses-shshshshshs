#ifndef RUTA_H
#define RUTA_H

#include "Terminal.h"
#include <string>

class Ruta {
private:
    string idRuta;
    Terminal origen;
    Terminal destino;
    double precioBase;
    int duracionEstimadaHoras;

public:
    Ruta() {}
    Ruta(string _id, Terminal _origen, Terminal _destino, double _precio, int _duracion)
        : idRuta(_id), origen(_origen), destino(_destino), precioBase(_precio), duracionEstimadaHoras(_duracion) {}

    string getId() const { return idRuta; }
    Terminal getOrigen() const { return origen; }
    Terminal getDestino() const { return destino; }
    double getPrecioBase() const { return precioBase; }

    string toString() const {
        return idRuta + "," + origen.getId() + "," + destino.getId() + "," + to_string(precioBase) + "," + to_string(duracionEstimadaHoras);
    }
};

#endif
