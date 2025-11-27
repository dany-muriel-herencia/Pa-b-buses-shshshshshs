#ifndef TERMINAL_H
#define TERMINAL_H

#include <string>
using namespace std;

class Terminal {
private:
    string idTerminal;
    string nombre;
    string ciudad;
    string direccion;

public:
    Terminal() {}
    Terminal(string _id, string _nombre, string _ciudad, string _dir)
        : idTerminal(_id), nombre(_nombre), ciudad(_ciudad), direccion(_dir) {}

    string getId() const { return idTerminal; }
    string getNombre() const { return nombre; }
    string getCiudad() const { return ciudad; }
    
    string toString() const {
        return idTerminal + "," + nombre + "," + ciudad + "," + direccion;
    }
};

#endif
