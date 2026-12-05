import { Component } from '@angular/core';
import { PedidoUsuario } from '../model/pedidoUsuario';
import { FormsModule } from '@angular/forms';
import { ServicioTienda } from '../servicio-tienda';
import { Router } from '@angular/router';

@Component({
  imports: [FormsModule],
  selector: 'app-pedido',
  styleUrl: './pedido.css',
  templateUrl: './pedido.html',
})
export class Pedido {
  pedidoUsuario: PedidoUsuario = new PedidoUsuario();

  constructor(
    private servicioTienda: ServicioTienda,
    private router: Router,
  ) {}

  registrarPedido() {
    this.servicioTienda
      .registrarPedido(this.pedidoUsuario)
      .subscribe({
        next: res => this.respuestaRegistrarPedido(res),
        error: error => alert(typeof error.error === 'string' ? error.error : 'No se pudo registrar el pedido.'),
      });
  }

  respuestaRegistrarPedido(res: string) {
    alert(res);
    if (res === 'Pedido registrado correctamente') {
      this.router.navigate(['relojes']);
    }
  }
}
