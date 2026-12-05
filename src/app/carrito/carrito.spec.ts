import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Router } from '@angular/router';
import { of } from 'rxjs';
import { ProductoCarrito } from '../model/productoCarrito';
import { ServicioTienda } from '../servicio-tienda';
import { Carrito } from './carrito';

describe('Carrito', () => {
  let component: Carrito;
  let fixture: ComponentFixture<Carrito>;
  let productoCarrito: ProductoCarrito;
  let cantidadActualizada: { id: number; cantidad: number } | null;
  let productoEliminado: number | null;

  beforeEach(async () => {
    productoCarrito = new ProductoCarrito();
    productoCarrito.producto = { id: 8, precio: 120, stock: 5 };
    cantidadActualizada = null;
    productoEliminado = null;

    await TestBed.configureTestingModule({
      imports: [Carrito],
      providers: [
        {
          provide: ServicioTienda,
          useValue: {
            obtenerProductosCarrito: () => of([productoCarrito]),
            actualizarCantidadProductoCarrito: (id: number, cantidad: number) => {
              cantidadActualizada = { id, cantidad };
              return of('ok');
            },
            eliminarProductoCarrito: (id: number) => {
              productoEliminado = id;
              return of('ok');
            },
            vaciarCarrito: () => of('ok'),
          },
        },
        { provide: Router, useValue: { navigate: () => Promise.resolve(true) } },
      ],
    }).compileComponents();

    fixture = TestBed.createComponent(Carrito);
    component = fixture.componentInstance;
    fixture.detectChanges();
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });

  it('updates the quantity and rejects quantities above available stock', () => {
    const input = document.createElement('input');
    input.type = 'number';
    input.value = '3';
    component.cambiarCantidad(productoCarrito, input);

    expect(cantidadActualizada).toEqual({ id: 8, cantidad: 3 });
    expect(component.productosCarrito()[0].cantidad).toBe(3);

    input.value = '6';
    component.cambiarCantidad(component.productosCarrito()[0], input);

    expect(cantidadActualizada).toEqual({ id: 8, cantidad: 3 });
    expect(component.mensajeError()).toContain('Solo hay 5');
    expect(input.value).toBe('3');
  });

  it('removes a product from the cart after the server confirms', () => {
    component.eliminarProducto(productoCarrito);

    expect(productoEliminado).toBe(8);
    expect(component.productosCarrito()).toEqual([]);
  });
});
