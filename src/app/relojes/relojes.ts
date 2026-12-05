import { Component, signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Reloj } from '../model/reloj';
import { Router } from '@angular/router';

@Component({
  imports: [],
  selector: 'app-relojes',
  styleUrl: './relojes.css',
  templateUrl: './relojes.html',
})
export class Relojes {

  relojes = signal<Reloj[]>([]);

  constructor (
    private servicioTienda: ServicioTienda,
    private router: Router,
  ){}

  ngOnInit(){
    this.servicioTienda.obtenerRelojes().subscribe( res => this.listarRelojes(res) )
  }

  listarRelojes(res: Reloj[]): void {
    //alert("Libros recibidos, mira consola")
    console.log(res)
    this.relojes.set(res) //Asigna los libros recibidos
  }

  agregarAlCarrito(idProducto: number): void {
    this.servicioTienda.agregarProductoCarrito(idProducto).subscribe(res => this.respuestaCarrito(res))
  }

  respuestaCarrito(res:string){
    alert(res)
  }

  verDetalles(id: number): void {
    this.router.navigate(['reloj-detalles', id]);
  }

}
