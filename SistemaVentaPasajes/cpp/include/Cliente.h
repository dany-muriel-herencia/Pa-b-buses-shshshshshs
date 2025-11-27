#ifndef CLIENTE_H
#define CLIENTE_H

#include "Persona.h"

class Cliente : public Persona {
private:
    string codigoCliente;
    int puntosFidelidad;

public:
    Cliente() : Persona(), puntosFidelidad(0) {}
    Cliente(string _dni, string _nombre, string _apellidos, string _telefono, string _email, string _codigo)
        : Persona(_dni, _nombre, _apellidos, _telefono, _email), codigoCliente(_codigo), puntosFidelidad(0) {}

    string getCodigoCliente() const { return codigoCliente; }
    int getPuntosFidelidad() const { return puntosFidelidad; }

    void setCodigoCliente(string _codigo) { codigoCliente = _codigo; }
    void addPuntos(int puntos) { puntosFidelidad += puntos; }

    string toString() const override {
        return Persona::toString() + "," + codigoCliente + "," + to_string(puntosFidelidad);
    }
};

#endif
