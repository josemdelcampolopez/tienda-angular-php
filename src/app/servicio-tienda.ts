import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { Reloj } from './model/reloj';
import { ProductoCarrito } from './model/productoCarrito';
import { PedidoUsuario } from './model/pedidoUsuario';

@Service()
export class ServicioTienda {
  ruta_server_local = '/server/';
  ruta_server_hosting = '/tienda-angular-php/server/';

  ruta_server = this.ruta_server_local;
  private http = inject(HttpClient);

  obtenerRelojes(): Observable<Reloj[]> {
    return this.http.get<Reloj[]>(this.ruta_server + 'rest/obtener-relojes.php');
  }

  obtenerRelojPorId(id: number): Observable<Reloj> {
    return this.http.get<Reloj>(this.ruta_server + 'rest/obtener-reloj-por-id.php?id=' + id);
  }

  agregarProductoCarrito(id: number): Observable<string> {
    return this.http.post<string>(this.ruta_server + 'rest/agregar-producto-carrito.php', {
      id: id,
      cantidad: 1,
    });
  }

  obtenerProductosCarrito(): Observable<ProductoCarrito[]> {
    return this.http.get<ProductoCarrito[]>(
      this.ruta_server + 'rest/obtener-productos-carrito.php',
    );
  }

  actualizarCantidadProductoCarrito(id: number, cantidad: number): Observable<string> {
    return this.http.post<string>(
      this.ruta_server + 'rest/actualizar-cantidad-producto-carrito.php',
      { id, cantidad },
    );
  }

  eliminarProductoCarrito(id: number): Observable<string> {
    return this.http.post<string>(this.ruta_server + 'rest/eliminar-producto-carrito.php', { id });
  }

  vaciarCarrito(): Observable<string> {
    return this.http.post<string>(this.ruta_server + 'rest/borrar-carrito.php', {});
  }

  registrarPedido(pedidoUsuario: PedidoUsuario): Observable<string> {
    return this.http.post<string>(this.ruta_server + 'rest/registrar-pedido.php', pedidoUsuario);
  }
}
