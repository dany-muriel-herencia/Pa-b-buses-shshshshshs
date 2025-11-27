#ifndef EMPLEADO_H
#define EMPLEADO_H

#include "Persona.h"

enum TipoEmpleado { ADMINISTRADOR, CAJERO, CONDUCTOR };

class Empleado : public Persona {
protected:
    string idEmpleado;
    string usuario;
    string password;
    double sueldo;
    TipoEmpleado tipo;

public:
    Empleado() : Persona(), sueldo(0.0) {}
    Empleado(string _dni, string _nombre, string _apellidos, string _telefono, string _email, 
             string _id, string _user, string _pass, double _sueldo, TipoEmpleado _tipo)
        : Persona(_dni, _nombre, _apellidos, _telefono, _email), 
          idEmpleado(_id), usuario(_user), password(_pass), sueldo(_sueldo), tipo(_tipo) {}

    string getIdEmpleado() const { return idEmpleado; }
    string getUsuario() const { return usuario; }
    string getPassword() const { return password; }
    double getSueldo() const { return sueldo; }
    TipoEmpleado getTipo() const { return tipo; }

    void setSueldo(double _sueldo) { sueldo = _sueldo; }
    void setPassword(string _pass) { password = _pass; }

    virtual string getRol() const = 0; // Método virtual puro

    string toString() const override {
        return Persona::toString() + "," + idEmpleado + "," + usuario + "," + password + "," + to_string(sueldo) + "," + to_string(tipo);
    }
};

class Administrador : public Empleado {
public:
    Administrador() : Empleado() {}
    Administrador(string _dni, string _nombre, string _apellidos, string _telefono, string _email, 
                  string _id, string _user, string _pass, double _sueldo)
        : Empleado(_dni, _nombre, _apellidos, _telefono, _email, _id, _user, _pass, _sueldo, ADMINISTRADOR) {}

    string getRol() const override { return "Administrador"; }
    
    // Métodos específicos de Administrador
    void gestionarUsuarios() { cout << "Gestionando usuarios..." << endl; }
};

class Cajero : public Empleado {
private:
    string numeroCaja;

public:
    Cajero() : Empleado() {}
    Cajero(string _dni, string _nombre, string _apellidos, string _telefono, string _email, 
           string _id, string _user, string _pass, double _sueldo, string _caja)
        : Empleado(_dni, _nombre, _apellidos, _telefono, _email, _id, _user, _pass, _sueldo, CAJERO), numeroCaja(_caja) {}

    string getRol() const override { return "Cajero"; }
    string getNumeroCaja() const { return numeroCaja; }

    string toString() const override {
        return Empleado::toString() + "," + numeroCaja;
    }
};

class Conductor : public Empleado {
private:
    string numeroLicencia;
    string categoriaLicencia;

public:
    Conductor() : Empleado() {}
    Conductor(string _dni, string _nombre, string _apellidos, string _telefono, string _email, 
              string _id, string _user, string _pass, double _sueldo, string _licencia, string _cat)
        : Empleado(_dni, _nombre, _apellidos, _telefono, _email, _id, _user, _pass, _sueldo, CONDUCTOR), 
          numeroLicencia(_licencia), categoriaLicencia(_cat) {}

    string getRol() const override { return "Conductor"; }
    string getNumeroLicencia() const { return numeroLicencia; }
    
    string toString() const override {
        return Empleado::toString() + "," + numeroLicencia + "," + categoriaLicencia;
    }
};

#endif
