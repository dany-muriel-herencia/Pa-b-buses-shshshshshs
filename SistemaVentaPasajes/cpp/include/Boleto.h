#ifndef BOLETO_H
#define BOLETO_H

#include "Viaje.h"
#include "Cliente.h"

class Boleto {
private:
    string idBoleto;
    Viaje viaje;
    Cliente cliente;
    int numeroAsiento;
    double precioFinal;
    string estado; // "Emitido", "Cancelado", "Usado"

public:
    Boleto() {}
    Boleto(string _id, Viaje _viaje, Cliente _cliente, int _asiento, double _precio)
        : idBoleto(_id), viaje(_viaje), cliente(_cliente), numeroAsiento(_asiento), precioFinal(_precio), estado("Emitido") {}

    string getId() const { return idBoleto; }
    Viaje getViaje() const { return viaje; }
    Cliente getCliente() const { return cliente; }
    int getAsiento() const { return numeroAsiento; }
    double getPrecio() const { return precioFinal; }

    string toString() const {
        return idBoleto + "," + viaje.getId() + "," + cliente.getDni() + "," + to_string(numeroAsiento) + "," + to_string(precioFinal) + "," + estado;
    }
};

#endif
