#ifndef ENCOMIENDA_H
#define ENCOMIENDA_H

#include "Cliente.h"
#include "Viaje.h"
#include <string>

class Encomienda {
private:
    string idEncomienda;
    Cliente remitente;
    string destinatario;
    string dniDestinatario;
    Viaje viaje;
    double peso;
    string descripcion;
    double precio;
    string estado; // "Pendiente", "En Tránsito", "Entregado"

public:
    Encomienda() : peso(0.0), precio(0.0), estado("Pendiente") {}
    Encomienda(string _id, Cliente _remitente, string _dest, string _dniDest, 
               Viaje _viaje, double _peso, string _desc, double _precio)
        : idEncomienda(_id), remitente(_remitente), destinatario(_dest), 
          dniDestinatario(_dniDest), viaje(_viaje), peso(_peso), 
          descripcion(_desc), precio(_precio), estado("Pendiente") {}

    string getId() const { return idEncomienda; }
    double getPrecio() const { return precio; }
    string getEstado() const { return estado; }
    void setEstado(string _estado) { estado = _estado; }

    string toString() const {
        return idEncomienda + "," + remitente.getDni() + "," + destinatario + "," + 
               dniDestinatario + "," + viaje.getId() + "," + to_string(peso) + "," + 
               descripcion + "," + to_string(precio) + "," + estado;
    }
};

#endif
