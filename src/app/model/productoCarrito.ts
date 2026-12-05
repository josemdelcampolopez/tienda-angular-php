//Necesario para listar los prdocutos con su cantidad en el carrito

import { Reloj } from './reloj';

export class ProductoCarrito {
  producto: Reloj = {} as Reloj;
  cantidad: number = 1;
}
