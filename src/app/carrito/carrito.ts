import { Component, signal } from '@angular/core';
import { ProductoCarrito } from '../model/productoCarrito';
import { ServicioTienda } from '../servicio-tienda';
import { Router } from '@angular/router';
import { finalize } from 'rxjs';

@Component({
  imports: [],
  selector: 'app-carrito',
  styleUrl: './carrito.css',
  templateUrl: './carrito.html',
})
export class Carrito {
  productosCarrito = signal<ProductoCarrito[]>([]);
  mensajeError = signal('');
  actualizandoId = signal<number | null>(null);

  constructor(
    private servicioTienda: ServicioTienda,
    private router: Router,
  ) {}

  ngOnInit() {
    this.listarProductosCarrito();
  }

  listarProductosCarrito() {
    this.servicioTienda
      .obtenerProductosCarrito()
      .subscribe({
        next: (res) => this.productosCarrito.set(res),
        error: () => this.mensajeError.set('No se pudo cargar el contenido de la cesta.'),
      });
  }

  cambiarCantidad(productoCarrito: ProductoCarrito, input: HTMLInputElement): void {
    const nuevaCantidad = input.valueAsNumber;
    if (this.actualizandoId() !== null) return;
    if (!Number.isInteger(nuevaCantidad) || nuevaCantidad < 1) {
      this.mensajeError.set('La cantidad debe ser un número entero mayor que cero.');
      input.value = String(productoCarrito.cantidad);
      return;
    }
    if (productoCarrito.producto.stock !== undefined && nuevaCantidad > productoCarrito.producto.stock) {
      this.mensajeError.set(`Solo hay ${productoCarrito.producto.stock} unidades disponibles.`);
      input.value = String(productoCarrito.cantidad);
      return;
    }

    this.mensajeError.set('');
    this.actualizandoId.set(productoCarrito.producto.id);
    this.servicioTienda
      .actualizarCantidadProductoCarrito(productoCarrito.producto.id, nuevaCantidad)
      .pipe(finalize(() => this.actualizandoId.set(null)))
      .subscribe({
        next: () => {
          this.productosCarrito.update((productos) =>
            productos.map((producto) =>
              producto.producto.id === productoCarrito.producto.id
                ? { ...producto, cantidad: nuevaCantidad }
                : producto,
            ),
          );
        },
        error: () => {
          input.value = String(productoCarrito.cantidad);
          this.mensajeError.set('No se pudo actualizar la cantidad. Inténtalo de nuevo.');
        },
      });
  }

  eliminarProducto(productoCarrito: ProductoCarrito): void {
    if (this.actualizandoId() !== null) return;

    this.mensajeError.set('');
    this.actualizandoId.set(productoCarrito.producto.id);
    this.servicioTienda
      .eliminarProductoCarrito(productoCarrito.producto.id)
      .pipe(finalize(() => this.actualizandoId.set(null)))
      .subscribe({
        next: () => {
          this.productosCarrito.update((productos) =>
            productos.filter((producto) => producto.producto.id !== productoCarrito.producto.id),
          );
        },
        error: () => this.mensajeError.set('No se pudo eliminar el producto. Inténtalo de nuevo.'),
      });
  }

  vaciarCarrito() {
    this.servicioTienda.vaciarCarrito().subscribe((res) => this.respuestaVaciarCarrito(res));
  }

  respuestaVaciarCarrito(res: String) {
    this.productosCarrito.set([]);
    alert(res);
    //Navegar de nuevo al listado de productos
    this.router.navigate(['relojes']);
  }

  realizarPedido() {
    if (this.productosCarrito().length ===  0) {
      alert('Agrega al menos un producto al carrito para realizar un pedido');
      return;
    }
    this.router.navigate(['pedido']);
  }
}
