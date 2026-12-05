import { Component, signal } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Reloj } from '../model/reloj';
import { ServicioTienda } from '../servicio-tienda';

@Component({
  imports: [RouterLink],
  selector: 'app-reloj-detalles',
  styleUrl: './reloj-detalles.css',
  templateUrl: './reloj-detalles.html',
})
export class RelojDetalles {
  reloj = signal<Reloj | null>(null);
  cargando = signal(true);
  error = signal('');

  constructor(
    private servicioTienda: ServicioTienda,
    private activatedRoute: ActivatedRoute,
  ) {}

  ngOnInit(): void {
    const id = Number(this.activatedRoute.snapshot.paramMap.get('id'));
    if (!Number.isInteger(id) || id < 1) {
      this.error.set('El reloj solicitado no es válido.');
      this.cargando.set(false);
      return;
    }

    this.servicioTienda.obtenerRelojPorId(id).subscribe({
      next: reloj => {
        this.reloj.set(reloj);
        this.cargando.set(false);
      },
      error: () => {
        this.error.set('No se pudo encontrar el reloj solicitado.');
        this.cargando.set(false);
      },
    });
  }
}
