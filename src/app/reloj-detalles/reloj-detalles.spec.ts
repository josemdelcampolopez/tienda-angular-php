import { ComponentFixture, TestBed } from '@angular/core/testing';
import { ActivatedRoute } from '@angular/router';
import { of } from 'rxjs';
import { Reloj } from '../model/reloj';
import { ServicioTienda } from '../servicio-tienda';
import { RelojDetalles } from './reloj-detalles';

describe('RelojDetalles', () => {
  let component: RelojDetalles;
  let fixture: ComponentFixture<RelojDetalles>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [RelojDetalles],
      providers: [
        { provide: ServicioTienda, useValue: { obtenerRelojPorId: () => of(new Reloj()) } },
        { provide: ActivatedRoute, useValue: { snapshot: { paramMap: { get: () => '1' } } } },
      ],
    }).compileComponents();

    fixture = TestBed.createComponent(RelojDetalles);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
