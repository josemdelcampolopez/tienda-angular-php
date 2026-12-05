import { Routes } from '@angular/router';
import { Relojes } from './relojes/relojes';
import { RelojDetalles } from './reloj-detalles/reloj-detalles';
import { Carrito } from './carrito/carrito';
import { Pedido } from './pedido/pedido';

export const routes: Routes = [
  { path: 'relojes', component: Relojes },
  { path: 'reloj-detalles/:id', component: RelojDetalles },
  { path: 'carrito', component: Carrito },
  { path: 'pedido', component: Pedido },
];
