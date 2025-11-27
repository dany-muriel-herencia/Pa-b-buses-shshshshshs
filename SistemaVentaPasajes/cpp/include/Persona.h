#ifndef PERSONA_H
#define PERSONA_H

#include <string>
#include <iostream>

using namespace std;

class Persona {
protected:
    string dni;
    string nombre;
    string apellidos;
    string telefono;
    string email;

public:
    Persona() {}
    Persona(string _dni, string _nombre, string _apellidos, string _telefono, string _email)
        : dni(_dni), nombre(_nombre), apellidos(_apellidos), telefono(_telefono), email(_email) {}

    virtual ~Persona() {}

    // Getters
    string getDni() const { return dni; }
    string getNombre() const { return nombre; }
    string getApellidos() const { return apellidos; }
    string getTelefono() const { return telefono; }
    string getEmail() const { return email; }

    // Setters
    void setDni(string _dni) { dni = _dni; }
    void setNombre(string _nombre) { nombre = _nombre; }
    void setApellidos(string _apellidos) { apellidos = _apellidos; }
    void setTelefono(string _telefono) { telefono = _telefono; }
    void setEmail(string _email) { email = _email; }

    virtual string toString() const {
        return dni + "," + nombre + "," + apellidos + "," + telefono + "," + email;
    }
};

#endif
